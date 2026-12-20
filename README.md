## Necessary:

    - .htaccess(in root project folder)?

## Install library:

```bash
    composer require nigr/router:@dev
```

## Scheme URI

```text
	[method] [protocol]://[host]/[path]/[{param}]?[queryParams]
	---
	[GET] [https]://[www.example.ru]/
	[GET] [https]://[www.example.ru]/[test]?[age=20]
	[GET] [https]://[www.example.ru]/[test]/[2]?[age=20]
```

## Start router:

```php
use Nigr\Router\Route;
use Nigr\Router\Router;
use Nigr\Router\Routes;
  
$routes = new Routes();
$routes->add(new Route("GET", 'auth/login', [AuthController::class, 'login']));

$router = new Router($routes->get());
list($controller, $action, $params) = $router->run();
OR
list($controller, $action, $params) = $router->start();

return (new $controller())->$action($params);
```

## Route structure:

```php
return [
	'controller' => 'ControllerName', 
	'action' => 'actionName', 
	'params' => ['param' => 'value', 'query' => ['param' => "value"]]
];
```
