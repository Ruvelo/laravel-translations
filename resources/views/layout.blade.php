{{--
    Every page extends this. Without a layout of yours (TRANSLATIONS_LAYOUT
    or RUVELO_LAYOUT) the editor is a page of its own; with one, it sits
    inside that layout's `section`, under your header, in your colours.
--}}
@php($transLayout = \Ruvelo\Translations\Translations::hostLayout())
@if ($transLayout['view'])
    @if ($transHead = $transLayout['head_section'])
        @section($transHead)
            {!! View::yieldContent($transHead) !!}
            <meta name="robots" content="noindex">
            @include('translations::partials.styles', ['embedded' => true])
            @stack('translations-head')
        @overwrite
    @else
        @push('translations-head')
            <meta name="robots" content="noindex">
        @endpush
    @endif
    {{-- The page's own sections are printed in the editor's frame first, so your section may have any name. --}}
    @section($transLayout['section'])
        <div class="ruvelo-translations ruvelo-translations--embedded">
            @unless ($transHead)
                @include('translations::partials.styles', ['embedded' => true])
            @endunless
            @include('translations::partials.page')
        </div>
    @overwrite
@endif
@extends($transLayout['view'] ?: 'translations::standalone')
