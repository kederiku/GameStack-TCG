<?php

namespace App\Support\Localization;

use App\Models\Expansion;
use App\Support\Cards\CardViewSelection;
use App\Support\Catalog\CatalogRules;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\URL;

final class LocalizedRoutes
{
    /** @param array<string, mixed> $parameters */
    public static function url(string $key, array $parameters = [], ?string $locale = null, bool $absolute = false): string
    {
        $locale ??= self::locale(request());
        Locales::definition($locale);

        return route('site.'.$locale.'.'.$key, $parameters, $absolute);
    }

    /** @param array<string, mixed> $parameters */
    public static function temporarySignedUrl(string $key, \DateTimeInterface $expires, array $parameters, string $locale): string
    {
        Locales::definition($locale);

        return URL::temporarySignedRoute('site.'.$locale.'.'.$key, $expires, $parameters);
    }

    public static function locale(Request $request): string
    {
        $code = $request->attributes->get('site_locale');

        return is_string($code) && Locales::supports($code) ? $code : Locales::default();
    }

    public static function key(Request $request): ?string
    {
        $route = $request->route();
        if (! $route instanceof Route) {
            return null;
        }
        $prefix = 'site.'.self::locale($request).'.';
        $name = $route->getName();

        return is_string($name) && str_starts_with($name, $prefix) ? substr($name, strlen($prefix)) : null;
    }

    public static function isPage(string $key): bool
    {
        return in_array($key, ['home', 'dashboard', 'settings', 'profile.edit', 'security.edit', 'appearance.edit', 'games.show', 'games.expansions.show', 'games.cards.show', ...AuthRouteDefinitions::views()], true);
    }

    /** @return array<string, string> */
    public static function alternates(Request $request): array
    {
        $key = self::key($request);
        $route = $request->route();
        if ($key === null || ! self::isPage($key) || ! $route instanceof Route || $request->has('signature') || in_array('signed', $route->gatherMiddleware(), true)) {
            return [];
        }
        $parameters = $route->parameters();
        unset($parameters['_locale']);
        $effectiveQuery = match ($key) {
            'games.cards.show' => $request->attributes->get('public_card_view'),
            'games.expansions.show' => $request->attributes->get('public_card_list_query'),
            default => null,
        };
        $query = $effectiveQuery ?? self::query($request);
        unset($query['returnTo']);
        $urls = [];
        foreach (array_keys(Locales::all()) as $locale) {
            $return = in_array($key, ['games.expansions.show', 'games.cards.show'], true)
                ? CatalogReturn::normalize($request->query('returnTo'), $locale) : null;
            $urls[$locale] = self::url($key, [...$parameters, ...$query, ...($return === null ? [] : ['returnTo' => $return])], $locale);
        }

        return $urls;
    }

    /** Preserve only public navigation values, never arbitrary redirect/signature fields.
     * @return array<string, string>
     */
    public static function query(Request $request): array
    {
        // Locale preference also rebuilds URLs from a newly matched route before locale middleware runs.
        $name = $request->route()?->getName() ?? '';
        $routeKey = preg_replace('/\Asite\.[^.]+\./', '', $name);
        $allowed = match ($routeKey) {
            'home' => ['edition', 'page'],
            'games.show' => ['catalog', 'language', 'edition', 'series', 'type', 'sort', 'q', 'page'],
            'games.expansions.show' => ['edition', 'q', 'cardLanguage', 'rarity', 'finish', 'cardSort', 'cardPage'],
            'games.cards.show' => ['side', 'state', 'part', 'assembly'],
            'password.reset' => ['email'],
            default => [],
        };
        $query = [];
        foreach ($request->query() as $key => $value) {
            if (! is_string($value) || ! in_array($key, $allowed, true)) {
                continue;
            }
            $valid = match ($key) {
                'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
                'q' => mb_strlen($value) <= 150,
                'catalog', 'language', 'edition', 'series' => strlen($value) <= 255 && preg_match('/\A(?:[a-zA-Z0-9]+(?:-[a-zA-Z0-9]+)*|\*|)\z/', $value) === 1,
                'type' => in_array($value, ['all', ...Expansion::TYPES], true),
                'sort' => in_array($value, ['recent', 'oldest', 'name'], true),
                'cardLanguage' => strlen($value) <= 255 && CatalogRules::validLanguageCode($value),
                'side' => in_array($value, ['front', 'back'], true),
                'state', 'part', 'assembly', 'rarity', 'finish' => CardViewSelection::key($value) !== null,
                'cardSort' => in_array($value, ['catalog', 'name'], true),
                'page', 'cardPage' => ctype_digit($value) && (int) $value > 0,
            };
            if ($valid) {
                $query[$key] = match ($key) {
                    'page', 'cardPage' => (string) (int) $value,
                    'cardLanguage' => CatalogRules::languageCode($value),
                    default => $value,
                };
            }
        }

        if (in_array($routeKey, ['games.expansions.show', 'games.cards.show'], true)) {
            $locale = preg_match('/\Asite\.([^.]+)\./', $name, $matches) === 1
                ? $matches[1] : self::locale($request);
            $return = CatalogReturn::normalize($request->query('returnTo'), $locale);
            if ($return !== null) {
                $query['returnTo'] = $return;
            }
        }

        return $query;
    }
}
