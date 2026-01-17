<?php

use Illuminate\Support\Facades\Request;

if (! function_exists('menuActive')) {
    /**
     * Return 'active' jika route cocok
     */
    function menuActive($patterns)
    {
        foreach ((array) $patterns as $pattern) {
            if (Request::routeIs($pattern)) {
                return 'active';
            }
        }
        return '';
    }
}

if (! function_exists('menuOpen')) {
    /**
     * Return 'menu-open' jika salah satu submenu aktif
     */
    function menuOpen($patterns)
    {
        foreach ((array) $patterns as $pattern) {
            if (Request::routeIs($pattern)) {
                return 'menu-open';
            }
        }
        return '';
    }
}
