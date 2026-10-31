<?php

namespace Avent7\AdminUi;

use Closure;
use Illuminate\Support\Facades\Route;

/**
 * Resolve a configuração do painel: valores do config/admin-ui.php com sobrescritas em runtime.
 * Qualquer valor pode ser um Closure (avaliado a cada render, com sessão/auth já disponíveis).
 */
class AdminUiManager
{
    /** @var array */
    protected $overrides = [];

    public function set($key, $value)
    {
        $this->overrides[$key] = $value;

        return $this;
    }

    /** @param array|Closure $menu */
    public function menu($menu)
    {
        return $this->set('menu', $menu);
    }

    /** @param string|Closure $hex ex.: '#4f46e5' */
    public function brandColor($hex)
    {
        return $this->set('brand_color', $hex);
    }

    public function get($key, $default = null)
    {
        $topKey = explode('.', $key)[0];

        if (array_key_exists($topKey, $this->overrides)) {
            $value = $this->overrides[$topKey];
            $value = $value instanceof Closure ? call_user_func($value) : $value;
            $rest = substr($key, strlen($topKey) + 1);
            $value = $rest === false || $rest === '' ? $value : data_get($value, $rest, $default);
        } else {
            $value = config('admin-ui.' . $key, $default);
            $value = $value instanceof Closure ? call_user_func($value) : $value;
        }

        return $value === null ? $default : $value;
    }

    /** "r g b" para a variável CSS --brand-rgb (fallback indigo). */
    public function brandRgb()
    {
        $hex = ltrim((string) $this->get('brand_color', '4f46e5'), '#');

        if (strlen($hex) === 3 && ctype_xdigit($hex)) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (strlen($hex) === 6 && ctype_xdigit($hex)) {
            return implode(' ', array_map('hexdec', str_split($hex, 2)));
        }

        return '79 70 229';
    }

    /** URL absoluta/raiz é mantida; caminho relativo vira asset(). */
    public function assetUrl($path)
    {
        if (!$path) {
            return null;
        }

        if (preg_match('#^(https?:)?//#', $path) || strpos($path, 'data:') === 0 || $path[0] === '/') {
            return $path;
        }

        return asset($path);
    }

    /** Rota por nome (config routes.*); aceita também URL/caminho literal. Retorna null se não existir. */
    public function route($key, $parameters = [])
    {
        $target = $this->get('routes.' . $key);

        if (!$target) {
            return null;
        }

        if (Route::has($target)) {
            return route($target, $parameters);
        }

        if ($target[0] === '/' || preg_match('#^https?://#', $target)) {
            return url($target);
        }

        return null;
    }

    /** Índice do item de menu ativo: o link cujo path é o prefixo mais longo da URL atual. */
    public function activeMenuIndex(array $menu)
    {
        $currentPath = '/' . trim(request()->path(), '/');
        $active = null;
        $best = -1;

        foreach ($menu as $index => $item) {
            if (($item['type'] ?? null) !== 'link' || empty($item['url']) || !empty($item['target'])) {
                continue;
            }

            $candidate = '/' . trim((string) parse_url($item['url'], PHP_URL_PATH), '/');

            if ($currentPath === $candidate || strpos($currentPath . '/', $candidate . '/') === 0) {
                if (strlen($candidate) > $best) {
                    $best = strlen($candidate);
                    $active = $index;
                }
            }
        }

        return $active;
    }
}
