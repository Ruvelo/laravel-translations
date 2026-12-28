<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Tests\Feature;

use Illuminate\Support\Facades\Vite;
use Ruvelo\Translations\Tests\TestCase;

final class YourLayoutTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->editor());
    }

    public function test_without_a_layout_the_editor_is_a_page_of_its_own(): void
    {
        $this->get('/translations')->assertOk()
            ->assertSee('<body class="ruvelo-translations">', false)
            ->assertSee(':root {', false)
            ->assertSee('prefers-color-scheme: dark', false)
            ->assertSee('trans-bar', false)
            ->assertDontSee('ruvelo-translations--embedded');
    }

    public function test_inside_your_layout_between_your_header_and_footer(): void
    {
        config(['translations.layout.view' => 'site']);

        $html = $this->get('/translations/fr')->assertOk()
            ->assertSeeInOrder(["The site's header", 'ruvelo-translations--embedded', 'trans-bar', 'trans-table', "The site's footer"], false)
            ->assertSee('<title>French · Site</title>', false)
            ->assertSee('var(--ruvelo-accent', false)
            ->getContent();

        // It leaves your page alone: no colours on :root, no colour scheme, no OS dark mode.
        $this->assertStringNotContainsString(':root {', $html);
        $this->assertStringNotContainsString('prefers-color-scheme', $html);
        $this->assertSame(1, substr_count($html, 'class="trans-bar"'));
    }

    public function test_styles_go_in_your_head_section_when_you_name_one(): void
    {
        config(['translations.layout.view' => 'site', 'translations.layout.head_section' => 'head']);

        $this->get('/translations')->assertOk()
            ->assertSeeInOrder(['<head>', 'noindex', '<style', '</head>', "The site's header", 'ruvelo-translations--embedded'], false);
    }

    public function test_any_section_name_works(): void
    {
        file_put_contents($path = sys_get_temp_dir().'/translations-other-'.getmypid().'.blade.php', '<main>@yield(\'main\')</main>');
        $this->app['view']->getFinder()->addLocation(dirname($path));
        config(['translations.layout.view' => basename($path, '.blade.php'), 'translations.layout.section' => 'main']);

        try {
            $this->get('/translations')->assertOk()->assertSeeInOrder(['<main>', 'ruvelo-translations--embedded', 'trans-cards', '</main>'], false);
        } finally {
            unlink($path);
        }
    }

    public function test_the_shared_ruvelo_settings_work_and_translations_ones_win(): void
    {
        $this->assertSame('content', config('translations.layout.section'));

        putenv('RUVELO_LAYOUT=site');
        putenv('TRANSLATIONS_SECTION=main');
        try {
            $config = require __DIR__.'/../../config/translations.php';
        } finally {
            putenv('RUVELO_LAYOUT');
            putenv('TRANSLATIONS_SECTION');
        }

        $this->assertSame(['view' => 'site', 'section' => 'main', 'head_section' => null], $config['layout']);
    }

    public function test_a_broken_layout_still_lets_you_edit(): void
    {
        config(['translations.layout.view' => 'broken']);

        $this->get('/translations')->assertOk()
            ->assertSee('<body class="ruvelo-translations">', false)
            ->assertSee('trans-cards', false);
    }

    public function test_every_style_and_script_carries_the_csp_nonce_inside_your_layout(): void
    {
        config(['translations.layout.view' => 'site']);
        Vite::useCspNonce('n0nce');

        $html = (string) $this->get('/translations/fr')->assertOk()->getContent();

        $this->assertGreaterThan(1, substr_count($html, 'nonce="n0nce"'));
        $this->assertSame(substr_count($html, '<style') + substr_count($html, '<script'), substr_count($html, 'nonce="n0nce"'));
    }
}
