@extends('translations::'.\Ruvelo\Translations\Translations::layout())

@section('title', __('translations::ui.languages'))

@section('translations')
    @php($sourceProgress = $locales->firstWhere('code', $source)['progress'] ?? null)

    <div class="trans-head">
        <div>
            <h1>{{ __('translations::ui.languages') }}</h1>
            <p class="trans-lede">
                {{ __('translations::ui.index_lede', ['strings' => trans_choice('translations::ui.n_strings', $sourceProgress?->total ?? 0, ['number' => number_format($sourceProgress?->total ?? 0)]), 'languages' => trans_choice('translations::ui.n_languages', $locales->count()), 'source' => \Ruvelo\Translations\Translations::localeName($source)]) }}
            </p>
        </div>
    </div>

    @if ($pending > 0)
        <div class="trans-callout">
            <div>
                <strong>{{ trans_choice('translations::ui.pending_title', $pending) }}</strong>
                <p>{{ \Ruvelo\Translations\Support\Ui::html('pending_body', ['command' => '<code>php artisan translations:export</code>']) }}</p>
            </div>
            <a class="trans-btn" href="{{ route('translations.changes') }}">{{ __('translations::ui.review_changes') }}</a>
        </div>
    @endif

    <ul class="trans-cards">
        @foreach ($locales as $locale)
            @php($progress = $locale['progress'])
            <li>
                <a class="trans-card" href="{{ route('translations.editor', $locale['code']) }}">
                    <span class="trans-card-top">
                        <strong>@if ($flag = \Ruvelo\Translations\Support\Flags::for($locale['code']))<img class="trans-flag" src="{{ $flag }}" alt="" width="20" height="20">@endif{{ $locale['name'] }}</strong>
                        @if ($progress->isSource)
                            <span class="trans-chip">{{ __('translations::ui.source') }}</span>
                        @endif
                        <span class="trans-chip trans-chip--quiet">{{ $locale['code'] }}</span>
                    </span>
                    <span class="trans-percent">{{ $progress->percent() }}<small>%</small></span>
                    <span class="trans-meter @if ($progress->isComplete()) trans-meter--done @endif" role="progressbar" aria-label="{{ __('translations::ui.translated_label', ['language' => $locale['name']]) }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress->percent() }}"><span style="width: {{ $progress->percent() }}%"></span></span>
                    <span class="trans-card-meta">
                        @if ($progress->isComplete())
                            <span>{{ __('translations::ui.all_translated', ['number' => number_format($progress->total)]) }}</span>
                        @else
                            <span class="is-missing">{{ __('translations::ui.n_missing', ['number' => number_format($progress->missing())]) }}</span>
                            <span>{{ __('translations::ui.n_done', ['translated' => number_format($progress->translated), 'total' => number_format($progress->total)]) }}</span>
                        @endif
                        @if ($progress->pending > 0)
                            <span class="is-changed">{{ trans_choice('translations::ui.n_not_exported', $progress->pending) }}</span>
                        @endif
                    </span>
                </a>
            </li>
        @endforeach
        <li>
            <div class="trans-card trans-card--add">
                <form method="post" action="{{ route('translations.locales.store') }}">
                    @csrf
                    <label for="trans-new-locale">{{ __('translations::ui.add_language') }}</label>
                    <p>{{ \Ruvelo\Translations\Support\Ui::html('add_language_hint', ['examples' => '<code>it</code>, <code>pt_BR</code>, <code>zh-Hant</code>']) }}</p>
                    <input id="trans-new-locale" type="text" name="code" value="{{ old('code') }}" placeholder="{{ __('translations::ui.locale_code') }}" required maxlength="20" autocomplete="off" spellcheck="false" @error('code') aria-invalid="true" aria-describedby="trans-new-locale-error" @enderror>
                    @error('code')
                        <p class="trans-error" id="trans-new-locale-error">{{ $message }}</p>
                    @enderror
                    <button type="submit">{{ __('translations::ui.add_language_button') }}</button>
                </form>
            </div>
        </li>
    </ul>

    <div class="trans-tips">
        <section class="trans-tip">
            <h2>{{ __('translations::ui.tip_in_context_title') }}</h2>
            <p>{{ \Ruvelo\Translations\Support\Ui::html('tip_in_context', ['button' => '<strong>'.e(__('translations::ui.edit_translations')).'</strong>']) }}</p>
        </section>
        <section class="trans-tip">
            <h2>{{ __('translations::ui.tip_files_title') }}</h2>
            <p>{{ \Ruvelo\Translations\Support\Ui::html('tip_files', ['command' => '<code>translations:export</code>', 'folder' => '<code>lang/</code>']) }}</p>
        </section>
        <section class="trans-tip">
            <h2>{{ __('translations::ui.tip_scan_title') }}</h2>
            <p>{{ \Ruvelo\Translations\Support\Ui::html('tip_scan', ['command' => '<code>php artisan translations:scan</code>']) }}</p>
        </section>
    </div>
@endsection
