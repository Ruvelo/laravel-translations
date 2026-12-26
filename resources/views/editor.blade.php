@extends('translations::'.\Ruvelo\Translations\Translations::layout())

@section('title', $localeName)

@section('translations')
    @php
        $isSource = $locale === $source;
        $dir = in_array(strtok($locale, '_-'), ['ar', 'he', 'fa', 'ur', 'yi', 'ps', 'dv', 'ku', 'sd'], true) ? 'rtl' : 'ltr';
        $fileLabel = fn (string $id) => $id === '*' ? __('translations::ui.json') : $id;
        $tab = fn (string $name) => route('translations.editor', array_filter(['locale' => $locale, 'filter' => $name === 'all' ? null : $name, 'q' => $search, 'file' => $file]));
    @endphp

    <ol class="trans-crumbs">
        <li><a href="{{ route('translations.index') }}">{{ __('translations::ui.languages') }}</a></li>
        <li>{{ $localeName }}</li>
    </ol>

    <div class="trans-head">
        <div>
            <h1>@if ($flag = \Ruvelo\Translations\Support\Flags::for($locale))<img class="trans-flag trans-flag--large" src="{{ $flag }}" alt="" width="34" height="34">@endif{{ $localeName }} <span class="trans-chip trans-chip--quiet">{{ $locale }}</span> @if ($isSource)<span class="trans-chip">{{ __('translations::ui.source') }}</span>@endif</h1>
            <div class="trans-progress" style="margin-top: .6rem">
                <span class="trans-meter @if ($progress->isComplete()) trans-meter--done @endif" role="progressbar" aria-label="{{ __('translations::ui.translated') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress->percent() }}"><span style="width: {{ $progress->percent() }}%"></span></span>
                <span>{{ __('translations::ui.progress', ['percent' => $progress->percent(), 'missing' => __('translations::ui.n_missing', ['number' => number_format($progress->missing())])]) }}</span>
            </div>
        </div>
        <form class="trans-switch" method="get" action="{{ route('translations.index') }}">
            <label class="trans-sr" for="trans-locale">{{ __('translations::ui.language') }}</label>
            <select id="trans-locale" name="locale" data-trans-autosubmit>
                @foreach ($locales as $code)
                    <option value="{{ $code }}" @selected($code === $locale)>{{ \Ruvelo\Translations\Translations::localeName($code) }} ({{ $code }})</option>
                @endforeach
            </select>
            <button type="submit" class="trans-btn--quiet" data-trans-nojs>{{ __('translations::ui.open') }}</button>
        </form>
    </div>

    <nav class="trans-tabs" aria-label="{{ __('translations::ui.show') }}">
        <a href="{{ $tab('all') }}" @if ($filter === 'all') aria-current="page" @endif>{{ __('translations::ui.tab_all') }} <span>{{ number_format($counts['all']) }}</span></a>
        <a href="{{ $tab('missing') }}" @if ($filter === 'missing') aria-current="page" @endif>{{ __('translations::ui.missing') }} <span>{{ number_format($counts['missing']) }}</span></a>
        <a href="{{ $tab('changed') }}" @if ($filter === 'changed') aria-current="page" @endif>{{ __('translations::ui.not_exported') }} <span>{{ number_format($counts['changed']) }}</span></a>
        <a href="{{ $tab('warnings') }}" @if ($filter === 'warnings') aria-current="page" @endif>{{ __('translations::ui.tab_warnings') }} <span>{{ number_format($counts['warnings']) }}</span></a>
    </nav>

    <form class="trans-filters" method="get" action="{{ route('translations.editor', $locale) }}" role="search">
        @if ($filter !== 'all')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
        <label class="trans-sr" for="trans-q">{{ __('translations::ui.search_label') }}</label>
        <input id="trans-q" type="search" name="q" value="{{ $search }}" placeholder="{{ __('translations::ui.search_placeholder') }}">
        <label class="trans-sr" for="trans-file">{{ __('translations::ui.file') }}</label>
        <select id="trans-file" name="file" data-trans-autosubmit>
            <option value="">{{ __('translations::ui.all_files') }}</option>
            @foreach ($files as $id)
                <option value="{{ $id }}" @selected($id === $file)>{{ $fileLabel($id) }}</option>
            @endforeach
        </select>
        <button type="submit" class="trans-btn--quiet">{{ __('translations::ui.search') }}</button>
    </form>

    <p class="trans-keys-help" data-trans-js hidden>{{ \Ruvelo\Translations\Support\Ui::html('keys_help', ['enter' => '<kbd>Enter</kbd>', 'shift' => '<kbd>Shift</kbd>', 'esc' => '<kbd>Esc</kbd>']) }}</p>

    <div class="trans-table-wrap">
        @if ($entries->isEmpty())
            <div class="trans-empty">
                @if ($search !== '' || $file !== null)
                    <strong>{{ __('translations::ui.nothing_matches') }}</strong>
                    <a href="{{ route('translations.editor', $locale) }}">{{ __('translations::ui.show_every_string') }}</a>
                @elseif ($filter === 'missing')
                    <strong>{{ __('translations::ui.nothing_missing') }}</strong> {{ __('translations::ui.nothing_missing_body', ['language' => $localeName]) }}
                @elseif ($filter === 'changed')
                    <strong>{{ __('translations::ui.nothing_to_export') }}</strong> {{ __('translations::ui.nothing_to_export_body') }}
                @elseif ($filter === 'warnings')
                    <strong>{{ __('translations::ui.nothing_to_check') }}</strong> {{ __('translations::ui.nothing_to_check_body') }}
                @else
                    <strong>{{ __('translations::ui.no_strings_yet') }}</strong> {{ \Ruvelo\Translations\Support\Ui::html('no_strings_yet_body', ['command' => '<code>php artisan translations:scan --create</code>']) }}
                @endif
            </div>
        @else
            <table class="trans-table" data-trans-editor data-locale="{{ $locale }}">
                <colgroup>
                    <col class="trans-col-key">
                    @unless ($isSource)<col class="trans-col-source">@endunless
                    <col>
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">{{ __('translations::ui.key') }}</th>
                        @unless ($isSource)<th scope="col">{{ $sourceName }}</th>@endunless
                        <th scope="col">{{ $localeName }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        @include('translations::partials.row', ['entry' => $entry])
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($entries->lastPage() > 1)
        <div class="trans-pager">
            <span>{{ __('translations::ui.showing', ['first' => number_format($entries->firstItem() ?? 0), 'last' => number_format($entries->lastItem() ?? 0), 'total' => number_format($entries->total())]) }}</span>
            <nav aria-label="{{ __('translations::ui.pages') }}">
                @if ($entries->onFirstPage())
                    <span class="trans-btn trans-btn--quiet trans-btn--small" aria-disabled="true" style="opacity: .5">{{ __('translations::ui.previous') }}</span>
                @else
                    <a class="trans-btn trans-btn--quiet trans-btn--small" href="{{ $entries->previousPageUrl() }}" rel="prev">{{ __('translations::ui.previous') }}</a>
                @endif
                @if ($entries->hasMorePages())
                    <a class="trans-btn trans-btn--quiet trans-btn--small" href="{{ $entries->nextPageUrl() }}" rel="next">{{ __('translations::ui.next') }}</a>
                @else
                    <span class="trans-btn trans-btn--quiet trans-btn--small" aria-disabled="true" style="opacity: .5">{{ __('translations::ui.next') }}</span>
                @endif
            </nav>
        </div>
    @endif
@endsection
