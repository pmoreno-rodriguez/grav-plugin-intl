<?php
namespace Grav\Plugin;

use Composer\Autoload\ClassLoader;
use Grav\Common\Plugin;
use Grav\Plugin\Intl\Twig\IntlExtension;

/**
 * Class IntlPlugin
 *
 * Registers the Symfony Intl-backed Twig extension so themes and plugins can
 * format numbers, currencies and dates, and look up localized country,
 * language, locale, currency and timezone names.
 *
 * @package Grav\Plugin
 */
class IntlPlugin extends Plugin
{
    /**
     * The core gives the plugin a list of events it wants to listen to. The
     * autoload runs at a very high priority so the bundled vendor classes are
     * available before anything else in the plugin executes.
     *
     * @return array
     */
    public static function getSubscribedEvents()
    {
        return [
            'onPluginsInitialized' => [
                ['autoload', 100000],
                ['onPluginsInitialized', 0]
            ]
        ];
    }

    /**
     * Composer autoload for the bundled symfony/intl dependency.
     *
     * @return ClassLoader
     */
    public function autoload(): ClassLoader
    {
        return require __DIR__ . '/vendor/autoload.php';
    }

    /**
     * Initialize the plugin.
     *
     * The extension is useful on both the frontend and in the admin, so it is
     * registered in every Twig environment rather than bailing out for admin.
     */
    public function onPluginsInitialized()
    {
        $this->enable([
            'onTwigInitialized' => ['onTwigInitialized', 0]
        ]);
    }

    /**
     * Register the Intl Twig extension.
     */
    public function onTwigInitialized()
    {
        // The ext-intl extension is required for the formatter filters. Bail
        // out quietly if it is missing so a template render never fatals.
        if (!extension_loaded('intl')) {
            return;
        }

        // Optionally pin a default locale for every filter/function that does
        // not receive an explicit one. When left empty PHP's default locale is
        // used (which Grav derives from the active language / server config).
        $default = (string) $this->config->get('plugins.intl.default_locale', '');
        if ($default !== '') {
            \Locale::setDefault($default);
        }

        $this->grav['twig']->twig()->addExtension(new IntlExtension());
    }
}
