<?php

use app\controller\HomeController;
use lib\Routes;

Routes::get('/', [HomeController::class, 'index']);
Routes::post('/login', [HomeController::class, 'login']);
Routes::get('/usuarios', [HomeController::class, 'users']);

Routes::dispatch();