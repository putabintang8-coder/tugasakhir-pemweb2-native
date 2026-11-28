<?php
namespace Arsip\Core;

use Arsip\Policies\WorkspacePolicy;

final class Router
{
    private array $routes = [];

    public function __construct(private readonly Auth $auth) {}

    /** A null role list denotes a public route. */
    public function add(string $method, string $path, callable $handler, ?array $roles = null): void
    {
        $segments = explode('/', $path);
        foreach ($segments as &$segment) {
            $segment = preg_match('/^\{([a-z][a-z0-9_]*)\}$/iD', $segment, $match)
                ? '(?P<'.$match[1].'>[^/]+)' : preg_quote($segment, '~');
        }
        $this->routes[] = [$method, '~^'.implode('/', $segments).'$~D', $handler, $roles];
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as [$method, $pattern, $handler, $roles]) {
            if ($request->method !== $method || !preg_match($pattern, $request->path, $params)) {
                continue;
            }
            if ($method === 'POST' && !Csrf::accepts($request)) {
                return View::error(403);
            }
            $user = $this->auth->user();
            if ($roles !== null && !$user) {
                return Response::redirect('/masuk');
            }
            if ($roles !== null && !WorkspacePolicy::allows($user, $roles)) {
                return View::error(403);
            }
            return $handler($request, $user, array_filter($params, 'is_string', ARRAY_FILTER_USE_KEY));
        }
        return View::error(404);
    }
}
