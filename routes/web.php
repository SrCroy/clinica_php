<?php

use app\controller\HomeController;
use app\controller\UserController;
use app\middleware\AuthMiddleware;
use lib\Routes;

Routes::get('/', [HomeController::class, 'index']);
Routes::post('/login', [HomeController::class, 'login']);

Routes::get('/panel', [HomeController::class, 'panel'], [AuthMiddleware::class]);
Routes::get('/panel/usuarios', [UserController::class, 'index'], [AuthMiddleware::class]);
Routes::get('/logout', [HomeController::class, 'logout'], [AuthMiddleware::class]);

Routes::dispatch();