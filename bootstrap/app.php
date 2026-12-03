<?php

use App\Http\Concerns\NegotiatesMarkdown;
use App\Http\Middleware\ApplyRedirects;
use App\Http\Middleware\EnsureCmsUser;
use App\Http\Middleware\NegotiateMarkdown;
use App\Http\Middleware\RedirectIndexPhpUri;
use App\Http\Middleware\RedirectToCanonicalHost;
use App\Http\Middleware\RestrictHttpMethods;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetSiteLocale;
use App\Services\Seo\PageMarkdown;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        then: function () {
            Route::middleware('web')->group(base_path('routes/web.php'));
            Route::middleware('web')->group(base_path('routes/admin.php'));
            Route::middleware('public')->group(base_path('routes/public.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->prepend(RedirectToCanonicalHost::class);
        $middleware->prepend(RedirectIndexPhpUri::class);
        $middleware->append(ApplyRedirects::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->append(RestrictHttpMethods::class);
        $middleware->alias(['cms' => EnsureCmsUser::class]);
        $middleware->validateCsrfTokens(except: [
            't',
        ]);
        $middleware->encryptCookies(except: [
            'qv_locale',
        ]);
        $middleware->web(append: [SetSiteLocale::class]);
        $middleware->group('public', [
            NegotiateMarkdown::class,
            SetSiteLocale::class,
            SubstituteBindings::class,
        ]);
        $middleware->redirectGuestsTo(fn () => url('/'.cms_admin_path().'/login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson()
                || $request->is(cms_admin_path().'/api', cms_admin_path().'/api/*')
        );

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            $adminPath = cms_admin_path();

            if ($request->expectsJson() || $request->is($adminPath.'/api', $adminPath.'/api/*')) {
                return null;
            }

            if ($request->is($adminPath, $adminPath.'/*')) {
                return null;
            }

            $negotiator = new class
            {
                use NegotiatesMarkdown;
            };

            if ($negotiator->prefersMarkdown($request)) {
                $markdown = app(PageMarkdown::class)->notFound(rtrim((string) config('app.url'), '/') ?: $request->getSchemeAndHttpHost());

                return $negotiator->markdownResponse($markdown, 404);
            }

            return response()
                ->view('errors.404', [], 404)
                ->header('Vary', 'Accept');
        });
    })->create();
