# clinica_php

# clinica_php

Miniframework MVC en PHP puro, creado para estudiar cómo funciona un framework por dentro. Cada sección muestra una parte del código, qué hace y por qué.

## Índice

1. [Estructura](#1-estructura-de-carpetas)
2. [Entrada](#2-la-puerta-de-entrada)
3. [Autoloader](#3-autoloader)
4. [Rutas](#4-definición-de-rutas)
5. [Enrutador](#5-el-enrutador)
6. [Middlewares](#6-middlewares)
7. [Controladores y vistas](#7-controladores-y-vistas)
8. [Base de datos](#8-base-de-datos)
9. [Sesiones y peticiones](#9-sesiones-y-peticiones)
10. [Configuración](#10-configuración)
11. [Puntos a mejorar](#11-puntos-a-mejorar)

## 1. Estructura de carpetas

```
clinica_php/
├── public/            # Lo único que el navegador debería alcanzar
│   ├── index.php
│   └── .htaccess
├── app/               # Código de la aplicación
│   ├── controller/
│   ├── middleware/
│   ├── models/
│   └── views/
├── core/              # Servicios base: BD, sesión, petición
├── lib/Routes.php     # Enrutador
├── routes/web.php     # Lista de rutas
└── autoloader.php
```

**Por qué así:** cada carpeta tiene una sola responsabilidad, por lo que sabes dónde buscar. Para que `app/` y `core/` no se puedan pedir desde el navegador, el servidor debe publicar solo `public/`.

Flujo general:

```mermaid
flowchart LR
    A[Navegador] --> B[index.php] --> C[Router] --> D[Middleware] --> E[Controlador]
    E --> F[Modelo] --> G[(PostgreSQL)]
    E --> H[Vista]
```

## 2. La puerta de entrada

Apache aplica primero `public/.htaccess`:

```apache
Options -MultiViews
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [QSA,L]
```

- `!-f` significa "si no es un archivo real". Así las imágenes o CSS se sirven directamente.
- Todo lo demás va a `index.php`. `QSA` conserva los parámetros `?a=1` y `L` detiene las reglas.

Luego se ejecuta `public/index.php`:

```php
require_once('../autoloader.php');

define('URL_BASE', '/proyectos/clinica_php/public');

use core\Session;

Session::start();

require_once('../routes/web.php');
```

**Por qué un solo punto de entrada:** la configuración y la sesión se preparan en un único lugar, y no en cada página. El orden importa: el autoloader va antes de usar clases y `URL_BASE` antes de cargar el enrutador, que la utiliza.

## 3. Autoloader

```php
spl_autoload_register(function($clase){
    $ruta ="../".str_replace("\\","/",$clase).".php";
    if(file_exists($ruta)){
        require_once($ruta);
    }else{
        die("No se pudo cargar la ruta $ruta");
    }
});
```

PHP llama a esta función cuando usas una clase que aún no está cargada.

```
core\Session  →  ../core/Session.php
```

**Por qué:** evita escribir un `require` por cada clase. La condición es que el namespace coincida con la carpeta, y la clase con el archivo (cuidado con las mayúsculas en Linux).

## 4. Definición de rutas

Fragmento de `routes/web.php`:

```php
Routes::get('/', [HomeController::class, 'index']);
Routes::post('/login', [HomeController::class, 'login']);
Routes::get('/panel', [HomeController::class, 'panel'], [AuthMiddleware::class]);

Routes::dispatch();
```

Cada ruta dice: método HTTP, URL, quién responde y qué filtros aplica.

**Por qué:** todas las URL están en un solo archivo. `dispatch()` va al final porque solo puede buscar entre las rutas ya registradas. `::class` entrega el nombre completo de la clase sin escribirlo como texto.

## 5. El enrutador

### Registro

```php
private static $routes = [];

public static function get($uri, $callback, $middleware = []) {
    self::$routes["GET"][self::$URL_BASE.$uri] = [$callback, $middleware];
}
```

Las rutas se guardan en un arreglo agrupado por método. `post()` es igual, con `"POST"`.

**Por qué estático:** hay una sola tabla de rutas y no necesitas crear objetos para usarla.

### Búsqueda

```php
$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];
```

`parse_url` se queda solo con la ruta, para que `?pagina=2` no impida la coincidencia.

```php
if(strpos($url, ":")!==false){
    $url = preg_replace("#:[a-zA-Z]+#","([a-zA-Z0-9_-]+)",$url);
}
if(preg_match("#^$url$#",$uri, $matches)){
```

`/algo/:id` se convierte en `/algo/([a-zA-Z0-9_-]+)`.

- Los paréntesis capturan el valor.
- `^` y `$` exigen que coincida la URL completa, no solo una parte.

### Ejecución

```php
foreach($middlewares as $mw){
    (new $mw())->handle();
}

$params = array_slice($matches,1);

$response = null;
if(is_callable($funcion)){
    $response = $funcion(...$params);
}
elseif(is_array($funcion)){
    $controller = new $funcion[0];
    $response = $controller->{$funcion[1]}(...$params);
}
```

- `array_slice($matches,1)` descarta la coincidencia completa y deja solo los parámetros.
- `...$params` los pasa como argumentos separados.
- Una ruta acepta una función anónima o un par `[Clase, 'método']`.

### Respuesta

```php
if(is_array($response) || is_object($response)){
    header("Content-Type: application/json");
    echo json_encode($response);
}
else{
    echo $response;
}
return;
```

**Por qué:** el controlador solo devuelve datos y el enrutador decide cómo enviarlos. `return` detiene la búsqueda. Si nada coincide, se ejecuta `http_response_code(404)`.

## 6. Middlewares

```php
class AuthMiddleware {
    public function handle() {
        if (!Session::has('id')) {
            header('Location: /proyectos/clinica_php/public');
            exit;
        }
    }
}
```

**Por qué:** la comprobación de sesión se escribe una vez y se añade a las rutas que la necesiten. El `exit` es esencial: `header()` solo envía la redirección y, sin `exit`, el controlador se ejecutaría igual.

## 7. Controladores y vistas

```php
public function view($vista, $datos = []) {
    $ruta = "../app/views/$vista.php";

    if(file_exists($ruta)){
        extract($datos);
        ob_start();
        include $ruta;
        return ob_get_clean();
    }

    return "Vista no encontrada: $ruta";
}
```

Un controlador la usa heredando de `ControllerView`:

```php
class HomeController extends ControllerView{
    public function panel() {
        return $this->view('HomeViews/panel');
    }
}
```

- `extract` convierte `['titulo' => 'Hola']` en la variable `$titulo`.
- `ob_start` guarda la salida en memoria en vez de enviarla.
- `ob_get_clean` devuelve ese HTML como texto y cierra el búfer.

**Por qué:** separa la lógica (controlador) del HTML (vista), y permite que la vista se devuelva como cualquier otra respuesta.

## 8. Base de datos

### El contrato

```php
interface PeticionesSql {
    public function consul($sql, $parameters = []);
    public function execute($sql, $parameters = []);
    public function fetchOne($sql, $parameters = []);
}
```

**Por qué una interfaz:** obliga a que la clase que la implemente tenga esos tres métodos.

### La conexión

```php
private static ?PDO $pdo = null;

public function connection() {
    if (self::$pdo === null) {
        $dns = sprintf('pgsql:host=%s;port=%d;dbname=%s', self::$host, self::$port, self::$dbname);
        $option = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        self::$pdo = new PDO($dns,self::$user, self::$pass, $option);
    }
    return self::$pdo;
}
```

- `static` y el `if` hacen que se cree **una sola conexión por petición**, aunque uses varios modelos.
- `ERRMODE_EXCEPTION`: los errores no pasan en silencio.
- `FETCH_ASSOC`: las filas llegan como `$fila['nombre']`.
- `EMULATE_PREPARES => false`: las consultas preparadas las hace PostgreSQL.

### Las consultas

```php
public function fetchOne($sql, $parameters = []) {
    $stmt = $this->connection()->prepare($sql);
    $stmt->execute($parameters);
    return $stmt->fetch();
}
```

| Método | Para qué | Devuelve |
|---|---|---|
| `consul` | Varias filas | Arreglo (`fetchAll`) |
| `fetchOne` | Una fila | Fila o `false` |
| `execute` | Escribir | `true` o excepción |

**Por qué `prepare`:** el SQL y los datos viajan separados, lo que protege contra la inyección SQL. Los modelos heredan de `ConnectionDB` para reutilizar estos métodos.

## 9. Sesiones y peticiones

```php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
```

- `httponly`: JavaScript no puede leer la cookie.
- `samesite=Lax`: limita su envío desde otros sitios.

```php
public static function regenerate() {
    session_regenerate_id(true);
}
```

**Por qué:** al iniciar sesión cambia el identificador, lo que evita la fijación de sesión.

```php
public function input($key, $default = null) {
    return $_REQUEST[$key] ?? $default;
}
```

`??` devuelve el valor por defecto si la clave no existe, sin generar avisos.

## 10. Configuración

Necesitas PHP 8 con `pdo_pgsql`, Apache con `mod_rewrite` y PostgreSQL.

1. Ajusta la conexión en `core/ConnectionDB.php`.
2. Cambia la ruta base en `public/index.php`, `AuthMiddleware.php` y `HomeController.php`.
3. Abre la ruta base en el navegador.

## 11. Puntos a mejorar

- Usar `URL_BASE` en vez de repetir la ruta escrita a mano.
- Mover las credenciales a variables de entorno, fuera del repositorio.
- En el autoloader, usar `__DIR__` en vez de `../`, que depende de desde dónde se ejecute.
- `Request::query()` hace lo mismo que `input()`; podría leer solo `$_GET`.
- Añadir un token CSRF a los formularios `POST`.
