<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// Rutes of register and login
$router->post('api/auth/register', 'AuthController@register');
$router->post('api/auth/login', 'AuthController@login');

$router->group(['prefix' => 'api'], function () use ($router) {
    $router->group(['middleware' => 'auth'], function () use ($router) {
        $router->get('auth/me', 'AuthController@me');

        // Product routes
        $router->get('/products', 'ProductController@index');

        $router->post('/products', [
            'middleware' => 'subscription',
            'uses' => 'ProductController@store'
        ]);
        // Product routes

        // Sales routes
        $router->post('/sales', [
            'middleware' => 'subscription',
            'uses' => 'SaleController@store'
        ]);
        // Sales routes

        // Dashboard routes
        $router->get(
            '/dashboard',
            'ReportController@dashboard'
        );
        // Dashboard routes

        // Balance routes
        $router->post(
            '/cash/open',
            'CashRegisterController@open'
        );
        $router->post(
            '/cash/close',
            'CashRegisterController@close'
        );
        $router->get(
            '/cash/current',
            'CashRegisterController@current'
        );

        // Balance routes
    });
});
