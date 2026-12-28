# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.4.0] - 2026-12-28

### Added

- The editor can sit inside your own layout, in your colours, with no views to publish: `TRANSLATIONS_LAYOUT` and `TRANSLATIONS_SECTION` (or the shared `RUVELO_LAYOUT` and `RUVELO_SECTION`) name your layout and its section, `TRANSLATIONS_HEAD_SECTION` puts the styles in your `<head>`, and the `--ruvelo-*` CSS variables carry your colours, font and radius. A layout that fails to render falls back to the editor's own page. The toolbar takes the same accent, font and radius. Without them nothing changes.

### Changed

- The `layout` and `section` settings are now `layout.view` and `layout.section`. A config file you published before keeps working as it is.
- Inside your layout the editor takes your colours from the `--ruvelo-*` variables (the house colours when you set none) and no longer follows the system's dark mode on its own: point the variables at your own to follow yours.
- The pages' wrapper class is `ruvelo-translations` (was `trans`), and the state classes start with `trans-` too (`trans-is-missing`, `trans-is-focus`…), so your own styles for common names like `.is-error` don't reach them. Views you published keep working: they carry their own copy of the styles.

## [1.3.0] - 2026-12-26

### Added

- The editor, the toolbar, their messages and the placeholder warnings are translatable: `lang/en/ui.php`, published with `--tag=translations-lang` to `lang/vendor/translations/{locale}/ui.php`. English output is unchanged.
- A CSP nonce on every inline `<script>` and `<style>`, when the app sets one with `Vite::useCspNonce()`.
- CI on PHP 8.5, weekly, and on MySQL 8.4, MariaDB 11 and PostgreSQL 17.

### Changed

- On `web` pages the toolbar is injected into, keys are recorded only for people who can edit translations. The gate is asked once per request, when the page first translates something or when the response could take the toolbar, and not at all on other requests. Editors see exactly what they saw before. With `in_context.inject` off, keys are recorded on every request, as before.
- The editor's `<html lang>` and the "edited … ago" times follow the app's locale.

## [1.2.0] - 2026-12-24

### Added

- `translations:import --joedixon`: brings in the strings of joedixon/laravel-translation's database driver (its `languages` and `translations` tables, named as in its `config/translation.php` when that file is still there) as pending changes, like `--translation-manager` does for barryvdh/laravel-translation-manager.
- README: "Moving from joedixon/laravel-translation".

## [1.1.2] - 2026-10-08

### Changed

- Nicer progress bars: a touch taller, with a soft gloss and glow, a green gradient when a language is complete, and a short fill animation (skipped when reduced motion is on).

## [1.1.1] - 2026-10-08

### Changed

- The languages dashboard is back to its 1.0 layout. The round language flags from 1.1.0 stay, beside each language's name.

## [1.1.0] - 2026-10-08

### Added

- A new languages dashboard: an overall progress ring with the key numbers, a ring, status and a segmented translated / not exported / missing bar per language, a "Translate N missing" shortcut, and a recent-edits feed that flags placeholder problems.
- `Translations::editorNames()` for the display names behind a list of edits.
- Round language flags beside each language, from the bundled [circle-flags](https://github.com/HatScripts/circle-flags) set (MIT). A locale's region wins (`pt_BR` → Brazil), then its language; `translations.flags` maps a locale to another flag or turns them off.

## [1.0.0] - 2026-10-08

First release.

### Added

- Overrides edited in the browser, laid over Laravel's own loader: live at once, without writing to the server's files. PHP files (nested keys, sub-folders, `lang/vendor` packages) and JSON files.
- Compiled overrides cached per language and file, cleared when one changes.
- `translations:export` writes pending edits into the lang files in place, keeping comments, quotes, alignment and key order; `--dry-run` shows the diff, `--prune` drops the exported overrides. `translations:prune` for after a deploy.
- Language overview with percent translated, missing and not-exported counts; add a language from the browser.
- Editor table with source and translation side by side, save on blur, Enter to the next string, Esc to undo, and filters for missing, not exported and needs a look, search, and per-file view. Plain forms without JavaScript.
- Placeholder checks for `:name`, `{count}`, plural forms, `{0}` / `[1,*]` ranges and HTML tags, in PHP and as you type.
- Pending changes review with the file's text, the site's text, the editor, a revert per change, and a flag when the file changed after the edit.
- In-context editing: an "Edit translations" toolbar for editors, injected into pages or placed with `<x-translations::toolbar />`, listing the strings the page used. A `translations:saved` DOM event for apps that re-render without a reload.
- `translations:scan` finds keys used in PHP, Blade and (optionally) JS, TS, Vue and JSX, lists those missing from the source language, adds them with `--create` and reports unused ones.
- `translations:import` for JSON and PHP files, lang folders, and barryvdh/laravel-translation-manager's table.
- Optional *Suggest* button through the Laravel AI SDK, or your own `Suggester`.
- PHP API: `Translations::get()`, `set()`, `forget()`, `value()`, `entries()`, `missing()`, `progress()`, `pending()`, `locales()`, `addLocale()`, `export()`, `prune()`, `import()`, `scan()`, `check()`, `suggest()`.
- Opt-in JSON API for languages, entries and pending changes.
- `TranslationUpdated`, `TranslationsExported` and `LocaleAdded` events; `InvalidKey`, `InvalidLocale`, `LocaleAlreadyExists`, `ExportFailed`, `ImportFailed` and `SuggestionsUnavailable` exceptions.
- `Override::factory()` for tests in host apps.
- Laravel Boost guidelines.
- Ruvelo house style UI: light and dark, no build step, themable through CSS variables, usable inside your own layout.

[Unreleased]: https://github.com/Ruvelo/laravel-translations/compare/v1.4.0...HEAD
[1.4.0]: https://github.com/Ruvelo/laravel-translations/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/Ruvelo/laravel-translations/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/Ruvelo/laravel-translations/releases/tag/v1.2.0
[1.1.2]: https://github.com/Ruvelo/laravel-translations/compare/v1.1.1...v1.1.2
[1.1.1]: https://github.com/Ruvelo/laravel-translations/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/Ruvelo/laravel-translations/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/Ruvelo/laravel-translations/releases/tag/v1.0.0
