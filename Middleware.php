<?php
//Middlewares are layers of logic that handle the request before passing it down to the actual application (mvc). They are used for a lot of commitments such as verify tokens, parse json data, logging requests and so on and so forth. We can create a middleware that will be put in the app/Http/Middleware folder by using the CLI command: php artisan make:middleware MiddlewareName

//Middlewares are automatically built like that:

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    //By default, they are provided with both a Request instance and a Closure instace. The closure instance is a callable that allows to pass the request to the next middleware or the route stack
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}

//Middlewares can be everywhere, usually they are positioned BEFORE the mvc logic in order to prepare the request/response cycle to be properly managed. They are ordered in stack from the first to the last and the request follow this order. Rarely, we will use middlewares that handle logic after having drilled the response deeper in the application
class AfterMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {   
        //The Closure instance will return the response after it is handled by the application
        $response = $next($request);
 
        // Perform action
        
        return $response;
    }
}

//Registering middleware: We can register global middlewares (middlewares that will be added to all the http requests) by directly appending them in the withMiddleware's closure. This will append the middleware after all the default middlewares and the previous inserted ones.

    use App\Http\Middleware\EnsureTokenIsValid;
    
    ->withMiddleware(function (Middleware $middleware): void {
        //this will append (last in the list) a middleware
        $middleware->append(EnsureTokenIsValid::class);
        //this will add a middleware at the beginning of the list
        $middleware->prepend(EnsureTokenIsValid::class)
    });

    //We can even define the default middlewares as we prefer, anyway this isn't suggested. By the way, this is very useful if we want to exclude certatin middlewares from the list
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->use([
            \Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks::class,
            // \Illuminate\Http\Middleware\TrustHosts::class,
            \Illuminate\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);
    });

    //Assign Middlewares To Single Routes: we can assign middlewares to single routes by chaining them with the middleware() method 

        use App\Http\Middleware\TestMiddleware;
        use App\Http\Middleware\TestMiddleware2;

        Route::get('/', function (Request $request) {

        })->middleware(TestMiddleware::class); 

        Route::get('/array', function (Request $request) {

            //We can even add more than one middleware to pass the response in before responding from the route, the routes will be executed from left to right
        })->middleware([TestMiddleware::class, TestMiddleware2::class]); 

        //Route::middleware: This is used assign a middleware to a group of routes that have to be put in the group method closure. 
        use App\Http\Middleware\EnsureTokenIsValid;

        Route::middleware([EnsureTokenIsValid::class])->group(function () {
            Route::get('/', function () {
                // ...
            });

            Route::get('/profile', function () {
                // ...

                //IMPORTANT: the withoutMiddleware method avoid a middleware to be applied from the route that uses it
            })->withoutMiddleware([EnsureTokenIsValid::class]);
        });

    //Middleware groups: We can assign middleware groups to routes (the request flow will follow the order in which they have been registered).
    //We have to define them in the withMiddleware()'s closure in the bootstrap/app.php file.
        ->withMiddleware(function (Middleware $middleware): void {
            //using the appendToGroup or prependToGroup methods will create the group that we can then assign to whatever route we want
        $middleware->appendToGroup('testmiddlewaregroup', [
            TestMiddleware2::class
        ]);

        
        $middleware->prependToGroup('testmiddlewaregroup', [
            TestMiddleware2::class
        ]);
        })

        Route::post('/test', function () {
            return "hello";
        })->middleware(['testmiddlewaregroup']);
        //assigning groups:
        Route::get('/', function () {
            // ...
        })->middleware('group-name');
        
        Route::middleware(['group-name'])->group(function () {
            // ...
        });

    //NOTE: we can even change the default middlewares (that are NOT the GLOBAL middlewares previously mentioned) assigned to thw web and api middlewares https://laravel.com/docs/12.x/middleware#laravels-default-middleware-groups

    //NOTE: Here you can find middleware aliases and a list of many useful built in middlewares: https://laravel.com/docs/12.x/middleware#middleware-aliases

    //Middleware Parameters: Another very useful feature are the middleware parameters. This allow to pass string data from the route to the middleware. Laravel automatically implies by adding further string type parameters to the handle method that those must be interpreted as params.
        class TestMiddleware2 {

            public function handle(Request $request, Closure $next, string $role, string $role2): Response {
                //param 1
                $role;
                //param 2
                $role2;
            }
        }   
        //defining parameters on routes
        Route::post('/test', function () {
            return "hello";
            //to define route parameters we have to follow the middleware definition by a dot signature "." and a string that contains the parameters. To add more than one parameter we have to divide them with a comma as we can see below
        })->middleware([TestMiddleware2::class.':editor,user']);

    //Terminate Method: in the middleware we can even define the terminate() method that handles logic after the response has been sent to the browser
    class TerminatingMiddleware {
        /**
         * Handle an incoming request.
         *
         * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
         */
        public function handle(Request $request, Closure $next): Response
        {
            return $next($request);
        }
    
        /**
         * Handle tasks after the response has been sent to the browser.
         */
        public function terminate(Request $request, Response $response): void
        {
            // ...
        }
    }