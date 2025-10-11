<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

use App\Libraries\Blade;
use App\Libraries\LaravelLikeAuth;

if (! function_exists('view')) {
    function view($name, $data = [], $options = [])
    {
        $bladePath = APPPATH . 'Views/' . str_replace('.', '/', $name) . '.blade.php';

        if (file_exists($bladePath)) {
            $blade = new Blade();
            return $blade->render($name, $data);
        }

        return \Config\Services::renderer()->setData($data)->render($name, $options);
    }
}

if (! function_exists('auth')) {
    function auth(): LaravelLikeAuth
    {
        return LaravelLikeAuth::getInstance();
    }
}

function route($name, $params = []): string
{
    return route_to($name, $params);
}

if (! function_exists('blade')) {
    function blade(): Blade
    {
        return Blade::getInstance();
    }
}

if (! function_exists('asset')) {
    /**
     * Generate URL ke public assets, mis. asset('css/app.css')
     */
    function asset(string $path, ?bool $secure = null): string
    {
        $url = base_url($path);

        // optional: paksa https kalau $secure = true
        if ($secure === true) {
            $url = preg_replace('#^http://#', 'https://', $url);
        }
        return $url;
    }
}
