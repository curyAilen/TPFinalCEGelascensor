session_start();

define('URL_BASE', '/Ailu/tp_ailenc/');

// Autoload simple
spl_autoload_register(function ($class_name) {
    if (file_exists('../controllers/' . $class_name . '.php')) {
        require_once '../controllers/' . $class_name . '.php';
    } elseif (file_exists('../models/' . $class_name . '.php')) {
        require_once '../models/' . $class_name . '.php';
    } elseif (file_exists('../config/' . $class_name . '.php')) {
        require_once '../config/' . $class_name . '.php';
    }
});

// Enrutador básico
$url = isset($_GET['url']) ? explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : ['home'];

$controllerName = ucfirst($url[0]) . 'Controller';
$methodName = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $methodName)) {
        call_user_func_array([$controller, $methodName], $params);
    } else {
        // 404
        echo "404 - Método no encontrado";
    }
} else {
    // 404
    echo "404 - Controlador no encontrado: $controllerName";
}
