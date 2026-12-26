<?php

declare(strict_types=1);

namespace Ruvelo\Translations\Support;

use Illuminate\Container\Container;
use Illuminate\Support\HtmlString;

/**
 * Lines of the package's own UI, from lang/en/ui.php or the app's
 * lang/vendor/translations/{locale}/ui.php.
 *
 * @internal
 */
final class Ui
{
    /** @var array<string, string>|null */
    private static ?array $english = null;

    /**
     * A line, translated. Outside a Laravel app (no translator), the English one.
     *
     * @param  array<string, string|int>  $replace
     */
    public static function line(string $key, array $replace = []): string
    {
        $container = Container::getInstance();

        if ($container->bound('translator')) {
            $line = $container->make('translator')->get('translations::ui.'.$key, $replace);

            if (is_string($line)) {
                return $line;
            }
        }

        $line = (self::$english ??= require __DIR__.'/../../lang/en/ui.php')[$key] ?? $key;
        $pairs = [];
        foreach ($replace as $name => $value) {
            $pairs[':'.$name] = (string) $value;
        }

        return strtr($line, $pairs);
    }

    /**
     * A line for an element's text that carries markup, such as a <code>
     * command. The translated text is escaped; only the markup given here
     * goes in raw, for the placeholders it names. Quotes are left as they
     * are: this is text, not an attribute.
     *
     * @param  array<string, string>  $html  Placeholder => markup
     * @param  array<string, string|int>  $replace  Placeholder => text, escaped
     */
    public static function html(string $key, array $html = [], array $replace = [], ?int $count = null): HtmlString
    {
        $key = 'translations::ui.'.$key;
        $line = $count === null ? __($key, $replace) : trans_choice($key, $count, $replace);

        $markup = [];
        foreach ($html as $name => $value) {
            $markup[':'.$name] = $value;
        }

        return new HtmlString(strtr(htmlspecialchars(is_string($line) ? $line : $key, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8'), $markup));
    }
}
