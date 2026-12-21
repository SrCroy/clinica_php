<?php

use app\controller\HomeController;
use app\controller\RolController;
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

Routes::get('/panel/roles', [RolController::class, 'index'], [AuthMiddleware::class]);
Routes::get('/panel/roles/agregar', [RolController::class, 'addRol'], [AuthMiddleware::class]);
Routes::post('/panel/roles/crear', [RolController::class, 'create'], [AuthMiddleware::class]);
Routes::get('/panel/roles/editar/:id', [RolController::class, 'editRol'], [AuthMiddleware::class]);
Routes::post('/panel/roles/edit/:id', [RolController::class,'edit'], [AuthMiddleware::class]);
Routes::post('/panel/roles/delete/:id', [RolController::class, 'delete'], [AuthMiddleware::class]);

Routes::dispatch();