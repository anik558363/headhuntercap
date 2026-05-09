<?php

return [
    'enabled' => env('INVENTORY_ENABLED', true),
    'fallback_single' => env('INVENTORY_FALLBACK_SINGLE', false),
    'timeout' => env('INVENTORY_TIMEOUT', 3),
    'connect_timeout' => env('INVENTORY_CONNECT_TIMEOUT', 2),
    'cache_ttl' => env('INVENTORY_CACHE_TTL', 60),
];
