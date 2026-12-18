<?php

require_once('../autoloader.php');

define('URL_BASE', '/proyectos/clinica_php/public');

use core\Session;

Session::start();

require_once('../routes/web.php');