<?php

return [

    'name' => 'Task Manager',
    'env' => 'production',
    'debug' => false,
    'url' => 'http://localhost',
    'timezone' => 'UTC',
    'locale' => 'es',
    'fallback_locale' => 'en',
    'faker_locale' => 'es_ES',

    'cipher' => 'AES-256-CBC',

    'key' => 'base64:Xk2sPb3R5uI7vKw8nRmFpL9xZ1cV4bH6jK0dE8qW5Y=',

    'maintenance' => [
        'driver' => 'file',
    ],

];
