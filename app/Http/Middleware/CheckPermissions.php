<?php

namespace App\Http\Middleware;

use App\Models\General\Permission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if(!$user){
            return $next($request);
        }

        $permissions = $user->getAllPermissions();
        if ($user->isAdmin) {
            return $next($request);
        }

        $routeArray = app('request')->route()->getAction();

        if(!isset($routeArray['controller'])){
            return $next($request);
        }

        $controllerAction = $routeArray['controller'];
        list($controller, $action) = explode('@', $controllerAction);

        $moduleClass = Permission::where([
            'class_name' => $controller,
            'action' => $action,
        ])->first();

        if(empty($moduleClass)){
            return $next($request);
        }

        $exception = [
            'App\Http\Controllers\HomeController@index',
            'App\Http\Controllers\Auth\AuthenticatedSessionController@destroy',
        ];

        if(in_array($controllerAction, $exception)){
            return $next($request);
        }

        $isFound = false;
        foreach ($permissions as $p) {
            if ($p->class_name == $controller && $p->action == '*') {
                $isFound = true;
                break;
            }
            $class = $controller . '@' . $action;
            if ($class == $p->class_id) {
                $isFound = true;
                break;
            }

        }

        if (!$isFound) {
            if($request->ajax()){
                response()->json(['message' => 'sorry you are not allowed to access this page'], 403)->send();
                exit;
            }
            abort(403,'sorry you are not allowed to access this page');
            exit;
            // abort('401');
        }

        return $next($request);
    }
}
