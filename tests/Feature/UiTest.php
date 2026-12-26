<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Ruvelo\Translations\Support\Placeholders;
use Ruvelo\Translations\Tests\TestCase;

class UiTest extends TestCase
{
    public function test_inline_scripts_and_styles_carry_the_csp_nonce(): void
    {
        $this->actingAs($this->editor())->withSession(['translations.edit_mode' => true]);
        Route::middleware('web')->get('/invoice', fn () => view('page'));
        Vite::useCspNonce('n0nce');

        foreach (['/translations', '/translations/fr', '/translations/changes', '/invoice'] as $url) {
            $html = (string) $this->get($url)->assertOk()->getContent();

            preg_match_all('/<(script|style)\b[^>]*>/', $html, $tags);
            $this->assertNotEmpty($tags[0], $url);
            foreach ($tags[0] as $tag) {
                $this->assertStringContainsString('nonce="n0nce"', $tag, $url);
            }
        }
    }

    public function test_no_nonce_attribute_without_a_nonce(): void
    {
        $this->actingAs($this->editor());

        $this->get('/translations')->assertOk()->assertDontSee('nonce=', false);
    }

    public function test_the_editor_speaks_the_apps_language(): void
    {
        $this->actingAs($this->editor());
        @mkdir($this->lang.'/vendor/translations/fr', 0777, true);
        file_put_contents($this->lang.'/vendor/translations/fr/ui.php', "<?php return ['languages' => 'Langues', 'n_missing' => ':number manquantes', 'warning_adds' => 'Ajoute :placeholder.'];");
        app()->setLocale('fr');

        $this->get('/translations')->assertOk()->assertSee('<h1>Langues</h1>', false)->assertSee('<html lang="fr">', false);
        // Lines it doesn't translate stay in English.
        $this->get('/translations/fr')->assertOk()->assertSee('manquantes')->assertSee('Search keys and text');

        $this->assertSame(['Ajoute :extra.'], Placeholders::check('a', 'b :extra'));
    }

    public function test_the_strings_can_be_published(): void
    {
        $this->artisan('vendor:publish', ['--tag' => 'translations-lang'])->assertSuccessful();

        $this->assertFileExists($this->lang.'/vendor/translations/en/ui.php');
    }
}
