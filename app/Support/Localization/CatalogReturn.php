<?php

namespace App\Support\Localization;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class CatalogReturn
{
    public static function normalize(mixed $value, string $locale, int $depth = 0): ?string
    {
        if (! is_string($value) || strlen($value) > 3000 || ! str_starts_with($value, '/')
            || str_starts_with($value, '//') || preg_match('/[\\\\\x00-\x20]/', $value)) {
            return null;
        }
        $request = Request::create($value);
        if ($request->has('signature')) {
            return null;
        }
        try {
            $route = Route::getRoutes()->match($request);
        } catch (HttpExceptionInterface) {
            return null;
        }
        $key = preg_replace('/\Asite\.[^.]+\./', '', $route->getName() ?? '');
        if (! in_array($key, ['games.show', 'games.expansions.show'], true)) {
            return null;
        }
        $nested = $request->query('returnTo');
        $request->query->remove('returnTo');
        $request->setRouteResolver(fn () => $route);
        $parameters = $route->parameters();
        unset($parameters['_locale']);
        $query = LocalizedRoutes::query($request);
        if ($depth === 0 && $key === 'games.expansions.show' && ($parent = self::normalize($nested, $locale, 1)) !== null) {
            $query['returnTo'] = $parent;
        }

        return LocalizedRoutes::url($key, [...$parameters, ...$query], $locale);
    }
}
