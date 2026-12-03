<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301 de /index.php e /index.php/<slug> para / e /<slug>, preservando a query string.
 * Só age quando a URI pública pedida pelo cliente começa com /index.php.
 */
class RedirectIndexPhpUri
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $requestUri = (string) $request->server->get('REQUEST_URI', '');
        if ($requestUri === '' || ! preg_match('#^/index\.php(?:/|\?|$)#i', $requestUri)) {
            return $next($request);
        }

        if (! preg_match('#^/index\.php(?:/(.*?))?(?:\?(.*))?$#i', $requestUri, $match)) {
            return $next($request);
        }

        $suffix = trim((string) ($match[1] ?? ''), '/');
        $path = $suffix === '' ? '/' : '/'.$suffix;
        $query = (string) ($match[2] ?? '');

        $base = rtrim((string) config('app.url'), '/');
        if ($base !== '') {
            $absolute = $path === '/' ? $base.'/' : $base.$path;
            if ($query !== '') {
                $absolute .= '?'.$query;
            }

            return redirect()->away($absolute, 301);
        }

        return redirect()->to($path.($query !== '' ? '?'.$query : ''), 301);
    }
}
