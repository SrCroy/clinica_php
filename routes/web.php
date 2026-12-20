<?php

use app\controller\HomeController;
use app\controller\UserController;
use app\middleware\AuthMiddleware;
use lib\Routes;

Routes::get('/', [HomeController::class, 'index']);
Routes::post('/login', [HomeController::class, 'login']);
Routes::get('/logout', [HomeController::class, 'logout'], [AuthMiddleware::class]);

Routes::get('/panel', [HomeController::class, 'panel'], [AuthMiddleware::class]);
Routes::get('/panel/usuarios', [UserController::class, 'index'], [AuthMiddleware::class]);
Routes::get('/panel/usuarios/editar/:id', [UserController::class, 'editUser'], [AuthMiddleware::class]);
Routes::get('/panel/usuarios/agregar', [UserController::class, 'addUser'], [AuthMiddleware::class]);
Routes::post('/panel/usuarios/crear', [UserController::class, 'createUser'], [AuthMiddleware::class]);
Routes::post('/panel/usuarios/edit/:id', [UserController::class, 'edit'], [AuthMiddleware::class]);
Routes::post('/panel/usuarios/eliminar/:id', [UserController::class, 'deleteUser'], [AuthMiddleware::class]);

Routes::dispatch();