<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Orchestra\Testbench\TestCase as Orchestra;
use Ruvelo\Comments\CommentsServiceProvider;
use Ruvelo\Feedback\FeedbackServiceProvider;
use Ruvelo\Feedback\Markdown\Renderer;
use Ruvelo\Feedback\Notifications\RequestStatusChanged;
use Ruvelo\Feedback\Tests\Fixtures\User;
use Ruvelo\Inbox\InboxServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [FeedbackServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('f', 32)));
        $app['config']->set('app.url', 'https://app.test');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', self::database());
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('feedback.name', 'Halyard');
    }

    /**
     * SQLite in memory, or the MySQL, MariaDB or PostgreSQL that
     * DB_CONNECTION names (CI runs the suite on each).
     *
     * @return array<string, mixed>
     */
    private static function database(): array
    {
        $driver = getenv('DB_CONNECTION') ?: 'sqlite';
        $driver = $driver === 'testing' ? 'sqlite' : $driver;

        if ($driver === 'sqlite') {
            return ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true];
        }

        return [
            'driver' => $driver,
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'port' => getenv('DB_PORT') ?: ($driver === 'pgsql' ? '5432' : '3306'),
            'database' => getenv('DB_DATABASE') ?: 'feedback_test',
            'username' => getenv('DB_USERNAME') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: '',
            'charset' => $driver === 'pgsql' ? 'utf8' : 'utf8mb4',
            'collation' => $driver === 'pgsql' ? null : 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ];
    }

    /**
     * The app's users and notifications tables are a fixture migration, so
     * RefreshDatabase builds them with the package's.
     */
    protected function defineDatabaseMigrations(): void
    {
        $this->app->afterResolving('migrator', function ($migrator): void {
            $migrator->path(__DIR__.'/Fixtures/migrations');

            // laravel-inbox's and laravel-comments' tables too, so their
            // integration tests find them on databases that are migrated
            // once for the whole suite.
            foreach ([InboxServiceProvider::class, CommentsServiceProvider::class] as $provider) {
                if (class_exists($provider)) {
                    $migrator->path(dirname((string) (new \ReflectionClass($provider))->getFileName(), 2).'/database/migrations');
                }
            }
        });
    }

    /**
     * Whether schema changes roll back with the test's transaction
     * (MySQL and MariaDB commit on any DDL).
     */
    protected function transactionalDdl(): bool
    {
        return in_array(DB::connection()->getDriverName(), ['sqlite', 'pgsql'], true);
    }

    protected function setUp(): void
    {
        parent::setUp();

        app(Renderer::class)->reset();
        RequestStatusChanged::flush();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function user(string $name = 'Ada Lovelace', array $attributes = []): User
    {
        $first = strtolower(explode(' ', $name)[0]);

        return User::forceCreate([
            'name' => $name,
            'email' => $first.'@example.com',
            'password' => 'secret',
            ...$attributes,
        ]);
    }

    protected function managers(string ...$names): void
    {
        Gate::define('feedback-manage', fn (User $user) => in_array($user->name, $names, true));
    }
}
