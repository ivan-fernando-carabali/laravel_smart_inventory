<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paths habilitados para CORS
    |--------------------------------------------------------------------------
    | Define qué rutas pueden recibir solicitudes desde otros orígenes.
    | Por ejemplo, todas las rutas de la API y las de autenticación.
    */
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout', 'register'],

    /*
    |--------------------------------------------------------------------------
    | Métodos permitidos
    |--------------------------------------------------------------------------
    | Puedes usar '*' para permitir todos (GET, POST, PUT, DELETE, etc.).
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Orígenes permitidos
    |--------------------------------------------------------------------------
    | Cambia esta URL por la de tu frontend Angular o tu dominio de producción.
    */
    'allowed_origins' => ['http://localhost:4200'],

    /*
    |--------------------------------------------------------------------------
    | Patrones de orígenes permitidos
    |--------------------------------------------------------------------------
    | Puedes usar expresiones regulares para definir varios orígenes dinámicos.
    */
    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Encabezados permitidos
    |--------------------------------------------------------------------------
    | Define qué headers puede enviar el cliente.
    */
    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Encabezados expuestos
    |--------------------------------------------------------------------------
    | Si necesitas que el frontend lea ciertos headers personalizados.
    */
    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Tiempo máximo del preflight (en segundos)
    |--------------------------------------------------------------------------
    | Controla cuánto dura en caché la respuesta del preflight (OPTIONS).
    */
    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Soporte para credenciales
    |--------------------------------------------------------------------------
    | Si necesitas enviar cookies, tokens o encabezados de autenticación.
    */
    'supports_credentials' => true,
];
