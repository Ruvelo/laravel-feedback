<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\ViewException;
use Ruvelo\Feedback\Feedback;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the admin area and every manager action: the `feedback-manage`
 * gate, which lets nobody in until you define it. Guests are sent to the
 * app's login page when it has one, never to a 500.
 *
 * Inside your layout, an admin page your layout fails to render is shown
 * again on its own, so you can still manage feedback while the layout is
 * broken. The failure is reported like any other.
 */
class AuthorizeManaging
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Feedback::canManage($request->user())) {
            $response = $next($request);

            if ($request->isMethod('GET') && (config('feedback.layout.view') || is_string(config('feedback.layout')))
                && ($response->exception ?? null) instanceof ViewException) {
                config(['feedback.layout' => null]);
                $response = $next($request);
            }

            return $response;
        }

        if ($request->user() === null) {
            abort_if($request->expectsJson(), 401);

            if (Route::has('login')) {
                return redirect()->guest(route('login'));
            }
        }

        abort(403);
    }
}
