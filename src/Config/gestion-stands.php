<?php

return [
    'api_base_url' => env('GESTION_STANDS_API_BASE_URL', 'http://localhost:8000/api'),
    'middleware' => ['auth'], // Middleware para proteger las rutas API
];