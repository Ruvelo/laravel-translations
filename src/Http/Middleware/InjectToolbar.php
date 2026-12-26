<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as IlluminateResponse;
use Ruvelo\Translations\Support\KeyRecorder;
use Ruvelo\Translations\Translations;
use Ruvelo\Translations\View\Components\Toolbar;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds the "Edit translations" button to your app's pages, for editors
 * only, just before </body>. Pages that already render
 * <x-translations::toolbar /> are left alone.
 *
 * It also tells the key recorder to record only for editors, on pages that
 * could show the toolbar: whether the person can edit is asked once, when
 * the page first translates something or when the response could take the
 * toolbar, and not at all otherwise.
 */
class InjectToolbar
{
    public function handle(Request $request, Closure $next): Response
    {
        // Keys are recorded only where the toolbar could show them.
        app(KeyRecorder::class)->recordWhen($this->mayShowToolbar($request)
            ? fn (): bool => Translations::canEdit($request->user())
            : false);

        $response = $next($request);

        if (! $this->shouldInject($request, $response)) {
            return $response;
        }

        $content = (string) $response->getContent();
        $position = strripos($content, '</body>');

        if ($position === false || str_contains($content, Toolbar::MARKER)) {
            return $response;
        }

        $toolbar = (new Toolbar)->render()->render();
        $response->setContent(substr($content, 0, $position).$toolbar.substr($content, $position));

        return $response;
    }

    private function shouldInject(Request $request, Response $response): bool
    {
        return $this->mayShowToolbar($request)
            && $response instanceof IlluminateResponse
            && $response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'text/html')
            && app(KeyRecorder::class)->isRecording();
    }

    private function mayShowToolbar(Request $request): bool
    {
        return config('translations.in_context.enabled', true)
            && $request->isMethod('GET')
            && ! $request->expectsJson()
            && ! $request->routeIs('translations.*');
    }
}
