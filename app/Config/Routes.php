<?php

use CodeIgniter\Router\RouteCollection;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\YoutubeController;
// use Illuminate\Support\Facades\Route;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->resource('students');
$routes->post('students/create', 'Students::create');
$routes->post('students/update/(:num)', 'Students::update/$1');

# DASHBOARD
$routes->get('/', 'DashboardController::home', ['as' => 'home']);

# AUTH
$routes->get('auth/login', 'AuthController::loginForm', ['as' => 'login']);
$routes->get('auth/login2', 'AuthController::loginForm', ['as' => 'login2']);
$routes->post('auth/login', 'AuthController::login', ['as' => 'login-post']);
$routes->get('auth/send-email-verification', 'AuthController::verificationForm', ['as' => 'send-email-verification']);
$routes->post('auth/verification', 'AuthController::sendEmailVerification');
// $routes->get('auth/verify/{token}', 'AuthController::verify', ['as'=>>get('auth/verify/{token}', 'AuthController::verify')->name('verify'])->name('verify');
$routes->get('auth/register', 'AuthController::registerForm', ['as' => 'register']);
$routes->post('auth/register', 'AuthController::register');
// $routes->get('auth/logout', 'AuthController::logout')->middleware('auth', ['as'=>>get('auth/logout', 'AuthController::logout')->middleware('auth')->name('logout'])->name('logout');
$routes->get('auth/forgot-password', 'AuthController::forgotPasswordForm', ['as' => 'forgot-password']);
$routes->post('auth/forgot-password', 'AuthController::forgotPassword');
// $routes->get('auth/reset-password/{token}', 'AuthController::resetPasswordForm')->name(, ['as'=>>get('auth/reset-password/{token}', 'AuthController::resetPasswordForm')->name('reset-password']'reset-password');
$routes->post('auth/reset-password/{token}', 'AuthController::resetPassword');
// $routes->get('deposito', 'AuthController::deposito', ['as'=>>get('deposito', 'AuthController::deposito')->name('deposito'])->name('deposito');

# SOCIAL LOGIN AND REGISTER
$routes->get('auth/social-login/{provider}', 'AuthController::socialLogin', ['as' => 'social-login']);
$routes->get('auth/social-register/{provider}', 'AuthController::socialRegister', ['as' => 'social-register']);
$routes->get('auth/social/{provider}/callback', 'AuthController::socialCallback', ['as' => 'social-callback']);

service('auth')->routes($routes);

# CRUD GENERATOR
// $routes->get('crud-generator', 'CrudController::index', ['as' => 'auth'])->middleware('auth');
// $routes->post('crud-generator', 'CrudController::generateJson', ['as' => 'auth'])->middleware('auth');

# YOUTUBE
// $routes->get('youtube/view-sync', 'YoutubeController::viewSync')->name('youtube.view-sync', ['as'=>'youtube.view-sync')->middleware('auth'])->middleware('auth');

# TEST
// $routes->get('test', 'TestingController::test', ['as' => 'test'])->name('test');
