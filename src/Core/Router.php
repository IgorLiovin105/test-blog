<?php

namespace App\Core;

class Router
{
	private $routes = [];

	public function add($method, $path, $handler)
	{
		$this->routes[] = [
			'method' => $method,
			'path' => $path,
			'handler' => $handler
		];
	}

	public function dispatch($requestUri, $requestMethod)
	{
		$path = parse_url($requestUri, PHP_URL_PATH);

		foreach ($this->routes as $route) {
			$pattern = $this->convertToRegex($route['path']);

			if ($route['method'] === $requestMethod && preg_match($pattern, $path, $matches)) {
				array_shift($matches);
				return call_user_func_array($route['handler'], $matches);
			}
		}

		http_response_code(404);
		echo "404 - Page Not Found";
	}

	private function convertToRegex($path)
	{
		$pattern = preg_replace('/\{[a-z]+\}/', '([^/]+)', $path);
		return '#^' . $pattern . '$#';
	}
}
