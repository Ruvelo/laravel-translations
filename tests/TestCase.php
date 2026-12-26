<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Gate;
use Orchestra\Testbench\TestCase as Orchestra;
use Ruvelo\Translations\Tests\Fixtures\User;
use Ruvelo\Translations\TranslationsServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected string $lang = '';

    protected function setUp(): void
    {
        // A fresh copy of the fixture lang folder per test: exports write to it.
        $this->lang = sys_get_temp_dir().'/ruvelo-translations-'.bin2hex(random_bytes(6)).'/lang';
        (new Filesystem)->copyDirectory(__DIR__.'/Fixtures/lang', $this->lang);

        parent::setUp();
    }

    protected function tearDown(): void
    {
        if ($this->lang !== '') {
            (new Filesystem)->deleteDirectory(dirname($this->lang));
        }

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [TranslationsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app->useLangPath($this->lang);
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('t', 32)));
        $app['config']->set('app.locale', 'en');
        $app['config']->set('app.fallback_locale', 'en');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', self::database());
        $app['config']->set('cache.default', 'array');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('view.paths', [__DIR__.'/Fixtures/views', ...$app['config']->get('view.paths', [])]);
    }

    /**
     * SQLite in memory, or the MySQL, MariaDB or PostgreSQL that
     * DB_CONNECTION names (CI runs the suite on each).
     *
     * @return array<string, mixed>
     */
    private static function database(): array
    {
        $driver = getenv('DB_CONNECTION') ?: 'sqlite';
        $driver = $driver === 'testing' ? 'sqlite' : $driver;

        if ($driver === 'sqlite') {
            return ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true];
        }

        return [
            'driver' => $driver,
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'port' => getenv('DB_PORT') ?: ($driver === 'pgsql' ? '5432' : '3306'),
            'database' => getenv('DB_DATABASE') ?: 'translations_test',
            'username' => getenv('DB_USERNAME') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: '',
            'charset' => $driver === 'pgsql' ? 'utf8' : 'utf8mb4',
            'collation' => $driver === 'pgsql' ? null : 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ];
    }

    /**
     * The app's users table is a fixture migration, so RefreshDatabase
     * builds it with the package's tables.
     */
    protected function defineDatabaseMigrations(): void
    {
        $this->app->afterResolving('migrator', fn ($migrator) => $migrator->path(__DIR__.'/Fixtures/migrations'));
    }

    /**
     * For a test that creates or drops tables: MySQL and MariaDB commit
     * there, out of RefreshDatabase's transaction, so the next test starts
     * from a fresh database.
     */
    protected function changesTheSchema(): void
    {
        RefreshDatabaseState::$migrated = false;
    }

    protected function user(string $name = 'Ada', bool $translator = false): User
    {
        return User::forceCreate([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
            'password' => 'secret',
            'is_translator' => $translator,
        ]);
    }

    /**
     * Defines the gate the way a host app would, and returns an editor.
     */
    protected function editor(string $name = 'Maya Okafor'): User
    {
        Gate::define('translations-edit', fn (User $user) => (bool) $user->is_translator);

        return $this->user($name, translator: true);
    }

    protected function langFile(string $relative): string
    {
        return (string) file_get_contents($this->lang.'/'.$relative);
    }
}
