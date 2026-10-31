<?php

namespace Avent7\AdminUi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Avent7\AdminUi\AdminUiManager set(string $key, $value)
 * @method static \Avent7\AdminUi\AdminUiManager menu(array|\Closure $menu)
 * @method static \Avent7\AdminUi\AdminUiManager brandColor(string|\Closure $hex)
 * @method static mixed get(string $key, $default = null)
 */
class AdminUi extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'admin-ui';
    }
}
