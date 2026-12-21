<?php
namespace lib;

class Routes {
    private static $URL_BASE = URL_BASE;
    private static $routes = [];

    public static function get($uri, $callback, $middleware = []) {
        self::$routes["GET"][self::$URL_BASE.$uri] = [$callback, $middleware];
    }

    public static function post($uri, $callback, $middleware = []) {
        self::$routes["POST"][self::$URL_BASE.$uri] = [$callback, $middleware];
    }

    public static function getBaseUrl() {
        return self::$URL_BASE;
    }

    public static function dispatch(){
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        $method = $_SERVER["REQUEST_METHOD"];
        //echo "Url".$uri."<br>";
        //`echo '<pre>';
        //var_dump(self::$routes);
        //echo '</pre>';
        foreach(self::$routes[$method] ?? [] as $url=>$route){
            [$funcion, $middlewares] = $route;

            if(strpos($url, ":")!==false){
                $url = preg_replace("#:[a-zA-Z]+#","([a-zA-Z0-9_-]+)",$url);
                //echo $url;
                //return;
            }
            if(preg_match("#^$url$#",$uri, $matches)){
                // Ejecuta los middlewares antes del controlador
                foreach($middlewares as $mw){
                    (new $mw())->handle();
                }

                $params = array_slice($matches,1);
                //echo json_encode($params);
                // $response = $funcion(...$params);
                $response = null;
                if(is_callable($funcion)){
                    $response = $funcion(...$params);
                }
                elseif(is_array($funcion)){
                    $controller = new $funcion[0];
                    $response = $controller->{$funcion[1]}(...$params);
                }
                if(is_array($response) || is_object($response)){
                    header("Content-Type: application/json");
                    echo json_encode($response);
                }
                else{
                    echo $response;
                }
                return;
            }
        }
        http_response_code(404);
        echo "404";
    }
}