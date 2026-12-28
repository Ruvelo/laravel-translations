<p align="center">
  <a href="https://ruvelo.github.io/laravel-translations/"><img src="art/banner.png" alt="Laravel Translations: translate your Laravel app where it runs" width="100%"></a>
</p>

<p align="center">
  <a href="https://ruvelo.github.io/laravel-translations/"><strong>Live demo</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="#configuration"><strong>Configuration</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="#for-developers"><strong>Developer guide</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="CHANGELOG.md"><strong>Changelog</strong></a>
</p>

<p align="center">
  <a href="https://github.com/Ruvelo/laravel-translations/actions/workflows/tests.yml"><img src="https://github.com/Ruvelo/laravel-translations/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
  <img src="https://img.shields.io/badge/Laravel-12%20%7C%2013-3d4eff" alt="Laravel 12 | 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-3d4eff" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/PHPStan-level%208-3d4eff" alt="PHPStan level 8">
  <img src="https://img.shields.io/badge/dependencies-laravel%2Fframework%20only-3d4eff" alt="No dependencies beyond laravel/framework">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-3d4eff" alt="MIT license"></a>
</p>

# Laravel Translations

**A translation manager for your Laravel app.** See how far each language has got, fill in what's missing in a fast editor, or turn on edit mode and fix the strings right on the page where you see them. Your `lang/` files stay the source of truth: edits go live at once, and one command writes them back into the files so you can commit them.

```
composer require ruvelo/laravel-translations
php artisan migrate
```

Built to [the Ruvelo Five](https://ruvelo.github.io/#five): compact, correct, clear, complete, customisable.

Then let someone in, for example in your `AppServiceProvider`: `Gate::define('translations-edit', fn ($user) => $user->is_admin);` and open `/translations`. Or click around the [live demo](https://ruvelo.github.io/laravel-translations/) first.

**No dependencies beyond `laravel/framework`.** Translation packages run inside every request of your app, and after the 2026 supply-chain attack on `laravel-lang` release tags, fewer packages in that path is a feature. This one installs nothing else. Machine suggestions use the Laravel AI SDK only if you already have it.

## A quick tour

<img src="art/screenshot-overview.png" alt="Five languages as cards, each with a percentage, a progress bar and how many strings are missing">

**See where every language stands.** Each language shows how much is translated, what's missing and what hasn't been exported yet.

<img src="art/screenshot-editor.png" alt="The editor: key, English source and French translation side by side, with a warning that the translation drops :amount">

**Translate in a fast table.** Key, source text and translation side by side. Changes save when you leave a field, Enter moves to the next string, and a warning shows the moment a translation drops a placeholder like `:amount` or a plural form.

<img src="art/screenshot-panel.png" alt="A Halyard billing page in French with a side panel listing the 36 strings on the page, missing ones first">

**Fix text where you see it.** Turn on *Edit translations* on any page of your app. A panel lists every string that page used, missing ones first, each ready to edit. Save, and the page shows the new text.

<img src="art/screenshot-changes.png" alt="Pending changes: each edit with the text in the file and the text on the site, who made it, and a revert button">

**Review before you commit.** Every edit not yet in your lang files, with what the file says, what the site shows, who changed it and when. Revert any of them in a click, then run `php artisan translations:export`.

<table>
  <tr>
    <td width="62%"><img src="art/screenshot-dark.png" alt="The editor in dark mode"></td>
    <td width="38%"><img src="art/screenshot-mobile.png" alt="The in-context panel on a phone"></td>
  </tr>
  <tr>
    <td><strong>Light and dark</strong>, following each editor's system setting.</td>
    <td><strong>Works on a phone</strong>, panel and all.</td>
  </tr>
</table>

## Features

- **Your lang files stay in charge.** PHP files (nested keys, sub-folders, `lang/vendor/{package}`) and JSON files are read as Laravel reads them. Edits are stored as overrides and laid over Laravel's own loader, so they apply instantly in production without writing to the server's filesystem.
- **Export back to the files.** `translations:export` edits the files in place: changed strings are swapped where they stand, new keys slot in next to their neighbour in the source language, and comments, quotes and alignment survive. `--dry-run` shows the diff.
- **Edit in context.** A small "Edit translations" button for editors only, injected into your pages (or placed with `<x-translations::toolbar />`). It records which keys the page used and lists them in a side panel. Nothing is wrapped in markup, so attributes, titles and buttons are covered and nothing breaks.
- **Placeholder checks.** `:name` (any case), `{count}`, plural forms separated by `|`, `{0}` / `[1,*]` ranges and HTML tags. Warnings show as you type and in a "Needs a look" filter.
- **Locale progress.** Percent translated, missing count and pending changes per language. Languages are detected from your lang folder, or set in config; add a new one from the overview.
- **Filters and search.** Missing, not exported or needs a look; search across keys and text; narrow to one file or package.
- **Missing key scanner.** `translations:scan` finds keys used with `__()`, `trans()`, `trans_choice()`, `@lang`, `@choice` and `Lang::get()` in PHP and Blade, and `$t()` / `t()` / `i18n.t()` in JS, TS, Vue and JSX when asked. It lists what the source language lacks, adds it with `--create`, and reports unused keys.
- **Imports.** A file back from a translator, another lang folder, or the database of barryvdh/laravel-translation-manager, all as pending changes to review.
- **Suggestions, if you want them.** With the [Laravel AI SDK](https://laravel.com/docs/ai-sdk) installed and configured, a *Suggest* button drafts a translation that keeps the placeholders. It never saves on its own.
- **Fast.** Overrides are compiled per language and file, cached, and cleared the moment one changes.
- **Safe.** Only users who pass the `translations-edit` gate get in (nobody until you define it), every value is escaped in the UI, and guests get your login page or a 403, never an error.
- **No build step, no JavaScript required.** Plain forms work everywhere; a little inline JavaScript makes them quicker. Light and dark, readable at phone width.

## Requirements

- PHP 8.3+
- Laravel 12 or 13
- Any database Laravel supports (tested on SQLite)
- Optional: `laravel/ai` for suggestions

## How it fits your workflow

1. Developers add strings to the source language's lang files, as always.
2. Translators and editors fill in the rest at `/translations`, or on the page itself. It's live straight away.
3. Someone with the code runs `php artisan translations:export --dry-run`, then `translations:export`, and commits the files. If your editors work in production, run the export there and download the files, or have a script read `GET /api/translations/changes` and apply them to a checkout.
4. After that deploy, `php artisan translations:prune` (add it to your deploy script) deletes the overrides the files now hold.

If someone changes a string in the code after it was edited in the browser, the review page flags it so nobody's work is silently lost.

## Configuration

Publish the config file if you want to change the defaults:

```
php artisan vendor:publish --tag=translations-config
```

| Key | Default | |
|---|---|---|
| `name` | `Translations` (`TRANSLATIONS_NAME`) | Shown in the header and page titles |
| `enabled` | `true` (`TRANSLATIONS_ENABLED`) | Apply overrides at runtime |
| `source_locale` | your `app.fallback_locale` | The language every other is measured against |
| `locales` | `null` | `null` detects them from the lang folder; or a list |
| `names` | `[]` | Display names by code, e.g. `['pt_BR' => 'Português (Brasil)']` |
| `lang_path` | your app's lang path | Where the lang files live |
| `vendor` | `true` | Include `lang/vendor/{package}` translations |
| `namespaces` | `[]` | Packages with their own translations to include |
| `ignore_groups` | `[]` | Files to hide from the editor, e.g. `['validation']` |
| `path` | `translations` (`TRANSLATIONS_PATH`) | URL prefix |
| `domain` | `null` | Serve the editor on its own (sub)domain |
| `middleware` | `['web']` | Applied to every route (the gate is always checked) |
| `flags` | `[]` | Map a locale to another round flag (`'en' => 'en-us'`), or `false` to hide flags |
| `layout.view` | `null` (`TRANSLATIONS_LAYOUT`) | Your layout to sit inside, e.g. `layouts.app`: see [Making it look like your app](#making-it-look-like-your-app) |
| `layout.section` | `content` (`TRANSLATIONS_SECTION`) | The section of that layout to fill |
| `layout.head_section` | `null` (`TRANSLATIONS_HEAD_SECTION`) | A section in your `<head>` for the styles |
| `per_page` | `50` | Strings per page in the editor |
| `in_context.enabled` | `true` | Record the keys each page uses; the toolbar |
| `in_context.inject` | `true` | Add the toolbar to every HTML page in the `web` group |
| `in_context.max_keys` | `300` | Most keys listed per page |
| `cache.enabled` | `true` | Cache compiled overrides |
| `cache.store` | `null` | Cache store; `null` for the default |
| `cache.ttl` | `86400` | Seconds; changes clear it anyway |
| `scan.paths` | `app`, `resources/views`, `routes` | Where `translations:scan` looks |
| `scan.js` | `false` | Also read JS, TS, Vue and JSX files |
| `scan.js_paths` | `resources/js` | Where to find them |
| `scan.js_functions` | `$t`, `t`, `$tc`, `tc`, `trans`, `__`, `wTrans`, `i18n.t` | Functions that take a key |
| `scan.framework_groups` | `validation`, `auth`, `pagination`, `passwords` | Never reported as unused |
| `suggestions.enabled` | `true` (`TRANSLATIONS_SUGGESTIONS`) | Show *Suggest* when the AI SDK is configured |
| `suggestions.provider` / `model` | `null` | Override the AI SDK's defaults |
| `suggestions.per_minute` | `30` | Rate limit per editor |
| `api.enabled` | `false` (`TRANSLATIONS_API`) | Turn on the JSON API |
| `api.prefix` | `api/translations` | Where the JSON API lives |
| `api.middleware` | `['api', 'auth:sanctum']` | Applied to every API route |
| `table_prefix` | `translations_` | Tables are `{prefix}overrides` and `{prefix}locales` |
| `run_migrations` | `true` | Set to `false` to publish (`--tag=translations-migrations`) and run them yourself |
| `user_model` | your `users` provider model | Who edits are attributed to |
| `user_name_attribute` | `name` | Shown in the review |

## Who can edit

Nobody, until you define the `translations-edit` gate:

```php
use Illuminate\Support\Facades\Gate;

Gate::define('translations-edit', fn ($user) => $user->hasRole('translator'));
```

The editor, the in-context toolbar and the JSON API all use it. Guests go to your `login` route if you have one, or get a 403.

## Editing in context

The toolbar is added to every HTML page your `web` routes return, for editors only. To place it yourself instead, set `in_context.inject` to `false` and put the component last in your layout's `<body>`, so the page has been rendered by the time it runs:

```blade
    <x-translations::toolbar />
</body>
```

After a save the panel reloads the page. Livewire or Inertia apps can re-render instead:

```js
document.addEventListener('translations:saved', (event) => {
    event.preventDefault();          // no reload
    Livewire.dispatch('$refresh');   // or router.reload() with Inertia
});
```

The panel shows the strings for the current `app()->getLocale()`. Keys are recorded by a translator that extends Laravel's; if another package replaces the translator with its own, that one is left alone and the panel has nothing to list (set `in_context.enabled` to `false` to turn the toolbar off entirely).

On `web` pages the toolbar is added to, keys are recorded only for editors: whether someone can edit is asked once per request, when the page first translates something or when it could take the toolbar, so other people's requests cost at most that one check. With `in_context.inject` set to `false`, keys are recorded on every request, as before; add the `translations.toolbar` middleware to your routes to record for editors only there too.

### Content Security Policy

The editor and the toolbar use inline `<script>` and `<style>` tags. With a strict CSP, set a nonce with `Vite::useCspNonce()` (as Laravel's CSP packages do) and every one of them carries it. Without a nonce the markup is as before.

## Making it look like your app

Two lines in `.env` put the editor inside your own layout, under your header and above your footer:

```
TRANSLATIONS_LAYOUT=layouts.app
TRANSLATIONS_SECTION=content
```

`TRANSLATIONS_LAYOUT` is your Blade layout and `TRANSLATIONS_SECTION` the section it prints the page in (`content` by default). The editor's styles are printed at the top of the editor; set `TRANSLATIONS_HEAD_SECTION=head` to put them in your layout's `<head>` section instead. Page titles go in your layout's `title` section, and a `noindex` tag in a `translations-head` stack if your layout has one. If your layout itself fails to render, the editor is shown on its own instead.

Then give it your colours, once, in your own CSS:

```css
:root {
    --ruvelo-bg: var(--your-background);
    --ruvelo-ink: var(--your-text);
    --ruvelo-line: var(--your-borders);
    --ruvelo-muted: var(--your-secondary-text);
    --ruvelo-accent: var(--your-brand);
    --ruvelo-on-accent: #fff;            /* text on the accent */
    --ruvelo-font: var(--your-font);
    --ruvelo-mono: var(--your-code-font);
    --ruvelo-radius: 10px;
}
```

Point them at your own variables and the editor follows your dark mode, whatever switches it; the [toolbar](#editing-in-context) on your pages takes the accent, font and radius too. Every one is optional; the rest of the editor's shades are worked out from them. The editor doesn't change your page: its rules only apply inside `.ruvelo-translations` and carry no extra weight, so any rule of yours wins (`.ruvelo-translations h1 { … }`).

These settings are shared by every Ruvelo package with pages: `RUVELO_LAYOUT`, `RUVELO_SECTION` and `RUVELO_HEAD_SECTION` work for all of them, and the `TRANSLATIONS_*` ones override them for the editor alone. Nothing is copied into your app, so updates keep working.

Without `TRANSLATIONS_LAYOUT` the editor is a page of its own in the Ruvelo house style, light or dark with the system. To change it beyond that, publish the views (`php artisan vendor:publish --tag=translations-views`) and edit them in `resources/views/vendor/translations`; you then keep them up to date yourself.

## Translations

The editor, the toolbar and their messages follow the app's locale. They ship in English; to translate them or change a word, publish the strings to `lang/vendor/translations/{locale}/ui.php`:

```
php artisan vendor:publish --tag=translations-lang
```

Once published, the editor lists them under `translations::ui` like any other package's strings, so you can translate the editor with the editor. Lines a locale doesn't have fall back to the app's fallback locale.

## For developers

### PHP API

```php
use Ruvelo\Translations\Translations;

Translations::set('fr', 'billing.invoice.title', 'Facture :number', $user); // live at once
Translations::set('fr', 'Pay now', 'Payer maintenant');                    // a JSON key
Translations::set('fr', 'courier::messages.sent', 'Envoyé');                // a package key
Translations::get('fr', 'billing.invoice.title');      // the override, or null
Translations::value('fr', 'billing.invoice.title');    // what the app shows
Translations::forget('fr', 'billing.invoice.title');   // back to the lang file

Translations::locales();                 // ['en', 'de', 'fr', …], source first
Translations::addLocale('pt_BR');
Translations::progress('fr')->percent(); // also ->missing(), ->translated, ->pending
Translations::missing('de');             // Collection of Entry
Translations::entries('fr', 'missing', 'invoice', 'billing');
Translations::pending();                 // edits not in the lang files yet
Translations::check('Hi :name', 'Salut'); // ['Missing :name, which the source text uses.']

Translations::export(['fr'], dryRun: true)->files[0]->diff();
Translations::import(storage_path('fr.json'));
Translations::scan()->missing;           // list of Key
Translations::suggest('fr', 'billing.invoice.title');
```

Keys are written as you'd pass them to `__()`. To be explicit, pass a `Ruvelo\Translations\Key`: `Key::group('billing', 'invoice.title')`, `Key::group('messages', 'sent', 'courier')` or `Key::json('Pay now')`.

**Events:** `TranslationUpdated` (with `wasReverted()`), `TranslationsExported` and `LocaleAdded`.
**Exceptions:** `InvalidKey`, `InvalidLocale`, `LocaleAlreadyExists`, `ExportFailed`, `ImportFailed` and `SuggestionsUnavailable`, all extending `TranslationsException`.

### JSON API

Off by default. Set `TRANSLATIONS_API=true` and you get the routes below under `/api/translations`, protected by Sanctum and the `translations-edit` gate. Useful for CI, scripts, or a React/Vue/Inertia front end of your own.

| Request | Does |
|---|---|
| `GET /locales` | Every language with `total`, `translated`, `missing`, `percent` and `pending` |
| `POST /locales` | Add one: `{"code": "it"}`. `201`, or `422` |
| `GET /locales/{locale}/entries` | Strings, with `filter` (`all`, `missing`, `changed`, `warnings`), `q`, `file`, `per_page` (up to 500), `page` |
| `PUT /locales/{locale}/entries` | Save: `{"key": "billing.cancel", "value": "…"}`, or `group`/`namespace`/`key` to be explicit |
| `DELETE /locales/{locale}/entries` | Revert to the lang file. `204` |
| `GET /changes` | Pending changes, optionally `?locale=fr` |

Each entry looks like `{"key", "namespace", "group", "item", "source", "value", "file_value", "status", "pending", "file_changed", "warnings", "updated_at"}`. The editor's own forms answer JSON too when asked (`Accept: application/json`), with the signed-in session.

### Commands

```bash
php artisan translations:export --dry-run          # the diff, nothing written
php artisan translations:export --locale=fr        # write; --prune to drop the overrides after
php artisan translations:prune                     # after deploying an export
php artisan translations:scan --js --unused        # missing and unused keys
php artisan translations:scan --create             # add the missing keys to the source language
php artisan translations:import ~/Downloads/fr.json
php artisan translations:import --translation-manager   # from barryvdh/laravel-translation-manager
php artisan translations:import --joedixon               # from joedixon/laravel-translation's database driver
```

### Suggestions

Install the [Laravel AI SDK](https://laravel.com/docs/ai-sdk) and configure a provider, and editors get a *Suggest* button. To use another service, bind your own `Ruvelo\Translations\Suggestions\Suggester`. In tests, fake the agent: `TranslationAgent::fake(['Bonjour'])`.

### In your tests

```php
use Ruvelo\Translations\Models\Override;

Override::factory()->locale('fr')->key('billing.title')->value('Facturation')->create();
Override::factory()->json('Pay now')->create();
```

### AI assistants

The package ships [Laravel Boost](https://laravel.com/docs/boost) guidelines in `resources/boost/guidelines/core.blade.php`; `php artisan boost:install` picks them up.

## URLs

| | |
|---|---|
| `/translations` | Languages and their progress |
| `/translations/{locale}` | The editor (`?filter=missing`, `?q=`, `?file=billing`) |
| `/translations/changes` | Pending changes |

## Contributing

Pull requests are welcome. Clone, `composer install`, then `composer check` runs code style (Pint), static analysis (PHPStan level 8) and the tests, exactly as CI does. See [CONTRIBUTING.md](CONTRIBUTING.md) and the [changelog](CHANGELOG.md).

The demo and screenshots are built from the package itself: `composer demo` writes the static demo into `build/`, and `demo/screenshots.sh` regenerates `art/`.

## Moving from joedixon/laravel-translation

joedixon/laravel-translation stops at Laravel 10. This package does the same job on Laravel 12 and 13: a browser editor for your lang files, a missing-key scanner, and adding languages.

```
composer require ruvelo/laravel-translations
php artisan migrate
```

- **File driver:** nothing to bring over. Your lang files were the store, and they still are.
- **Database driver:** before you drop its tables, run `php artisan translations:import --joedixon`. Every string it holds arrives as a pending change: review it under "Pending changes", then `translations:export` writes it into your lang files. The table names come from its `config/translation.php` if that file is still there, otherwise `languages` and `translations`.
- Then `composer remove joedixon/laravel-translation`, and delete `config/translation.php` and its two tables.

| joedixon/laravel-translation | Here |
|---|---|
| The editor at `/languages`, behind the `web` middleware only: anyone who can reach it can edit | `/translations` (`path`), and only users who pass the `translations-edit` gate (see [Who can edit](#who-can-edit)) |
| `translation:list-missing-translation-keys` | `translations:scan` |
| `translation:sync-missing-translation-keys` | `translations:scan --create` |
| `translation:add-language` | "Add a language" on the overview |
| `translation:add-translation-key` | Add it to the source language's lang file, as usual |
| `translation:sync-translations` (files ⇄ database) | `translations:import` one way, `translations:export` the other |
| `scan_paths`, `translation_methods` | `scan.paths`, and the functions listed under [Missing key scanner](#features) |
| The database driver serving strings from the database | Overrides laid over Laravel's loader, cached per language and file, until you export them |

## Credits

Built by [François Bultez](https://github.com/francoisbultez) at [Valtry](https://valtry.co.uk/?utm_source=ruvelo&utm_medium=github&utm_campaign=laravel-translations), the website security scanner, and everyone who [contributes](https://github.com/Ruvelo/laravel-translations/graphs/contributors).

## Credits for bundled assets

The round language flags are from [circle-flags](https://github.com/HatScripts/circle-flags) by HatScripts, MIT licensed; their licence is in `resources/flags/LICENSE.md`. Set `translations.flags` to `false` to hide them, or map a locale to another flag, e.g. `'en' => 'en-us'`.

## License

MIT. See [LICENSE](LICENSE).
