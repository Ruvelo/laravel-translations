<header class="trans-bar">
    <a class="trans-brand" href="{{ route('translations.index') }}"><span class="trans-mark" aria-hidden="true">{{ mb_strtoupper(mb_substr(config('translations.name'), 0, 1)) }}</span>{{ config('translations.name') }}</a>
    <nav aria-label="{{ __('translations::ui.translations') }}">
        <a href="{{ route('translations.index') }}" @if (request()->routeIs('translations.index', 'translations.editor')) aria-current="page" @endif>{{ __('translations::ui.languages') }}</a>
        <a href="{{ route('translations.changes') }}" @if (request()->routeIs('translations.changes')) aria-current="page" @endif>
            {{ __('translations::ui.pending_changes') }}
            @if (($pendingCount ?? 0) > 0)
                <span class="trans-chip">{{ $pendingCount }}</span>
            @endif
        </a>
    </nav>
</header>

<main class="trans-page" id="translations">
    @if (session('translations.status'))
        <p class="trans-flash" role="status">{{ session('translations.status') }}</p>
    @endif

    @yield('translations')
</main>

<footer class="trans-foot">
    <div class="trans-foot-in">
        <span>{{ \Ruvelo\Translations\Support\Ui::html('footer_export', ['command' => '<code>php artisan translations:export</code>']) }}</span>
        <span>{{ \Ruvelo\Translations\Support\Ui::html('powered_by', ['link' => '<a href="https://github.com/Ruvelo/laravel-translations">Laravel Translations</a>']) }}</span>
    </div>
</footer>

@include('translations::partials.scripts')
