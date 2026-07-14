# Intl Plugin

The **Intl** Plugin is an extension for [Grav CMS](https://github.com/getgrav/grav). It adds locale-aware internationalization helpers to Twig: format numbers, currencies and dates for any locale, and look up translated country, language, locale, currency, script and timezone names.

It is a lightweight wrapper around [`symfony/intl`](https://symfony.com/components/Intl) and PHP's `intl` extension, exposing the same filter and function API as Twig's official [`twig/intl-extra`](https://github.com/twigphp/intl-extra) package. Because that package requires Twig 2+/3, this plugin ships its own compatible extension so the exact same helpers work on **both Grav 1.7 (Twig 1) and Grav 2.0 (Twig 3)**.

> [!NOTE]
> This functionality was originally proposed for Grav core in [getgrav/grav#4205](https://github.com/getgrav/grav/pull/4205). To avoid bundling several megabytes of ICU data into every Grav install, it lives here as an opt-in plugin instead.

## Requirements

* Grav `1.7.0` or higher (works with Grav 2.0)
* PHP `7.3.6` or higher
* The PHP [`intl` extension](https://www.php.net/manual/en/book.intl.php) must be enabled

## Installation

Installing the Intl plugin can be done in one of three ways: the GPM (Grav Package Manager) installation method lets you quickly install the plugin with a simple terminal command, the manual method lets you known exactly what is happening, and the admin method lets you do it all from the admin panel.

### GPM Installation (Preferred)

From the root of your Grav install type:

    bin/gpm install intl

This will install the Intl plugin into your `/user/plugins` directory within Grav. Its files can be found under `/your/site/grav/user/plugins/intl`.

### Manual Installation

Download the zip version of this repository and unzip it under `/your/site/grav/user/plugins`. Then rename the folder to `intl`. You can find these files on [GitHub](https://github.com/getgrav/grav-plugin-intl) or via [GetGrav.org](https://getgrav.org/downloads/plugins).

You should now have all the plugin files under

    /your/site/grav/user/plugins/intl

> NOTE: This plugin is a modular component for Grav which requires [Grav](https://github.com/getgrav/grav) to function.

### Admin Plugin

If you use the Admin Plugin, you can install the plugin directly by browsing the `Plugins` menu and clicking on the `Add` button.

## Configuration

Before configuring this plugin, you should copy the `user/plugins/intl/intl.yaml` to `user/config/plugins/intl.yaml` and only edit that copy.

Here is the default configuration and an explanation of available options:

```yaml
enabled: true
default_locale: ''      # Fallback locale for helpers with no explicit locale (e.g. 'en', 'fr_FR'). Empty = PHP/server default.
```

Note that if you use the admin plugin, a file with your configuration named intl.yaml will be saved in the `user/config/plugins/` folder once the configuration is saved in the admin.

`default_locale` sets the locale used by every filter and function that is not passed an explicit locale argument. Leave it empty to use PHP's default locale, which Grav derives from the active language and your server configuration.

## Usage

Every helper accepts an optional trailing `locale` argument. When omitted, the configured `default_locale` (or PHP's default) is used.

### Formatting numbers

```twig
{{ 12.345|format_number }}                                    {# 12.345 #}
{{ 12.345|format_number({rounding_mode: 'floor'}) }}          {# 12.34  #}
{{ 12.345|format_number(style='percent') }}                   {# 1,234% #}
{{ 12.345|format_decimal_number }}                            {# 12.345 #}
{{ 12.345|format_percent_number }}                            {# 1,234% #}
{{ 12|format_spellout_number }}                               {# twelve #}
```

### Formatting currencies

```twig
{{ 9.99|format_currency('EUR') }}                             {# €9.99 #}
{{ 1999.99|format_currency('USD', locale='en') }}            {# $1,999.99 #}
{{ 1999.99|format_currency('USD', {fraction_digit: 0}) }}    {# $2,000 #}
```

### Formatting dates and times

```twig
{{ '2024-06-15 14:30'|format_datetime }}                                  {# Jun 15, 2024, 2:30:00 PM #}
{{ '2024-06-15 14:30'|format_datetime('full', 'short', locale='fr') }}
{{ '2024-06-15'|format_date(locale='de') }}                               {# 15.06.2024 #}
{{ 'now'|format_time('short') }}
{{ '2024-06-15 14:30'|format_datetime(pattern="d MMMM y") }}              {# 15 June 2024 #}
```

`format_datetime`, `format_date` and `format_time` accept a date object, a timestamp, a date string, or `null`/`'now'` for the current time, plus an optional `timezone` argument.

### Localized names

```twig
{{ 'US'|country_name }}                    {# United States #}
{{ 'US'|country_name('fr') }}              {# États-Unis #}
{{ 'EUR'|currency_name }}                  {# Euro #}
{{ 'EUR'|currency_symbol }}                {# € #}
{{ 'de'|language_name('en') }}             {# German #}
{{ 'zh_Hant_TW'|locale_name('en') }}       {# Chinese (Traditional, Taiwan) #}
{{ 'Europe/Paris'|timezone_name }}         {# Central European Time (Paris) #}
```

### Lists of names

These functions return `code => name` maps, handy for building `<select>` dropdowns:

```twig
<select name="country">
  {% for code, name in country_names('en') %}
    <option value="{{ code }}">{{ name }}</option>
  {% endfor %}
</select>
```

Available functions: `country_names()`, `currency_names()`, `language_names()`, `locale_names()`, `script_names()`, `timezone_names()`, and `country_timezones('US')`.

### Formatting lists (PHP 8.5+)

```twig
{{ ['a', 'b', 'c']|format_list }}          {# a, b, and c  (requires the IntlListFormatter class, PHP 8.5+) #}
```

## Credits

* Built on [`symfony/intl`](https://github.com/symfony/intl) and mirrors the API of the excellent [`twig/intl-extra`](https://github.com/twigphp/intl-extra) by Fabien Potencier (MIT).

## License

Released under the [MIT License](LICENSE).
