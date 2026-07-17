<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Auth frontend routes
Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');
Route::view('/dashboard', 'dashboard.index');

// Basic OpenAPI docs endpoint (placeholder for l5-swagger)
Route::get('/docs', function () {
        $path = public_path('docs/openapi.json');
        if (! file_exists($path)) {
                return response()->json(['error' => 'OpenAPI file not found'], 404);
        }

        return response()->file($path, ['Content-Type' => 'application/json']);
});

// Simple Swagger UI using CDN (development convenience)
Route::get('/docs/ui', function () {
        $specUrl = url('/docs');
        $html = <<<HTML
<!doctype html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>API Docs</title>
        <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@4/swagger-ui.css" />
    </head>
    <body>
        <div id="swagger-ui"></div>
        <script src="https://unpkg.com/swagger-ui-dist@4/swagger-ui-bundle.js"></script>
        <script>
            window.ui = SwaggerUIBundle({
                url: '$specUrl',
                dom_id: '#swagger-ui',
            });
        </script>
    </body>
</html>
HTML;

        return response($html);
});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
