<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Support;

use Closure;

/**
 * The translation keys used while rendering the current request, for the
 * "Translations on this page" panel.
 *
 * Web requests that go through InjectToolbar record only for people who can
 * edit translations, decided at the first lookup; everywhere else (consoles,
 * tests, apps that place the toolbar themselves) it records as it always did.
 */
final class KeyRecorder
{
    /** @var array<string, true> */
    private array $keys = [];

    private int $paused = 0;

    /** @var bool|(Closure(): bool) Whether to record, or how to find out */
    private bool|Closure $recording = true;

    /**
     * Record only if the callback says so, asked once, when the first key
     * comes (or when isRecording() is). Until the next flush().
     *
     * @param  bool|(Closure(): bool)  $decision
     */
    public function recordWhen(bool|Closure $decision): void
    {
        $this->recording = $decision;
    }

    public function isRecording(): bool
    {
        if ($this->recording instanceof Closure) {
            $decide = $this->recording;
            // The decision may translate something itself (a gate, a policy):
            // those lookups are not recorded.
            $this->recording = false;
            $this->recording = (bool) $decide();
        }

        return $this->recording;
    }

    public function record(string $key): void
    {
        if ($this->paused > 0 || isset($this->keys[$key]) || ! $this->isRecording()) {
            return;
        }

        // Laravel probes these while building validation messages; they are
        // lookups, not text on the page.
        if (str_starts_with($key, 'validation.custom.') || str_starts_with($key, 'validation.attributes.') || $key === '') {
            return;
        }

        if (count($this->keys) < max(1, (int) config('translations.in_context.max_keys', 300))) {
            $this->keys[$key] = true;
        }
    }

    /**
     * Run the callback without recording, e.g. while rendering the panel.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function paused(callable $callback): mixed
    {
        $this->paused++;

        try {
            return $callback();
        } finally {
            $this->paused--;
        }
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_keys($this->keys);
    }

    /**
     * A fresh list, recorded again unless a middleware says otherwise.
     */
    public function flush(): void
    {
        $this->keys = [];
        $this->recording = true;
    }
}
