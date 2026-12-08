<?php

if (! function_exists('module_enabled')) {
    /** Modules not listed in config/custom/modules.php (settings, users, roles) are always on. */
    function module_enabled(string $module): bool
    {
        return (bool) config("custom.modules.$module", true);
    }
}
