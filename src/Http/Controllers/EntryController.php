<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Ruvelo\Translations\Http\Concerns\ResolvesKeys;
use Ruvelo\Translations\Translations;

/**
 * Saves and reverts single translations, for the editor table and the
 * in-context panel. Answers JSON to fetch(), redirects plain forms back.
 */
class EntryController
{
    use ResolvesKeys;

    public function update(Request $request, string $locale): JsonResponse|RedirectResponse
    {
        $this->assertLocale($locale);
        $key = $this->keyFrom($request, $locale);
        $request->validate(['value' => ['present', 'nullable', 'string', 'max:20000']]);

        $entry = Translations::set($locale, $key, (string) $request->input('value', ''), $request->user());

        if ($request->expectsJson()) {
            return response()->json(['entry' => $entry->toArray(), 'message' => __('translations::ui.saved_json')]);
        }

        $message = __('translations::ui.saved_key', ['key' => Str::limit($key->full(), 60)]);
        if ($entry->warnings() !== []) {
            $message .= ' '.__('translations::ui.check_it', ['warnings' => implode(' ', $entry->warnings())]);
        }

        return $this->back($request, $entry->id())->with('translations.status', $message);
    }

    public function destroy(Request $request, string $locale): JsonResponse|RedirectResponse
    {
        $this->assertLocale($locale);
        $key = $this->keyFrom($request, $locale);

        Translations::forget($locale, $key, $request->user());
        $entry = Translations::entry($locale, $key);

        if ($request->expectsJson()) {
            return response()->json(['entry' => $entry->toArray(), 'message' => __('translations::ui.reverted_json')]);
        }

        return $this->back($request, $entry->id())->with('translations.status', __('translations::ui.reverted_key', ['key' => Str::limit($key->full(), 60)]));
    }

    private function back(Request $request, string $anchor): RedirectResponse
    {
        $previous = url()->previous();

        // Back to the row that was saved, on the editor page.
        return redirect()->to(str_contains($previous, '#') || ! str_contains($previous, '/'.trim((string) config('translations.path', 'translations'), '/').'/')
            ? $previous
            : $previous.'#'.$anchor);
    }
}
