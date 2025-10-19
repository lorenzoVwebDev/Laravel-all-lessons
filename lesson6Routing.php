<?php
//PRE SETTING & MONITORING

  //Cors overview: In order to set our CORS configuration we have to use the CLI command: 
  //php artisan config:publish cors
  //This CLI command create the cors.php file in the configuration that we can modify in order to set it properly based on our demands.
  //IMPORTANT: add '/*' in the path array in order to redirect request to the index.php file properly
  //cors.php file content
    return [
      'paths' => ['api/*', 'sanctum/csrf-cookie', '/*'],
      'allowed_methods' => ['*'],
      'allowed_origins' => ['https://www.lorenzo-viganego.com'],
      'allowed_origins_patterns' => [],
      'allowed_headers' => ['*'],
      'exposed_headers' => [],
      'max_age' => 0,
      'supports_credentials' => false,
    ];

  //CSFR protection exclusions
  /*By default, Laravel applies csfr protection on every route but get method routes. This implies that if you do not need; look for 
  bootstrap/app.php file.
  in the Laravel app to retrieve csfr counfiguration file and so set proper exclusions.
  */
  $middleware->withMiddleware(function (Middleware $middleware): void {
      $middleware->validateCsrfTokens(except: [
          '/*',
      ]);
  })

  //IMPORTANT: Always remember to set the request's content type headers in order to properly make Laravel parse json body data.


  //All our routes are contained in the routes/web.php file, these file manages our routes
  //the most basic route is made of a static method (whose name is the same of the http method that it will manage). Its argumerments are respectively the rout URL path and a callable. We must return a value in the callable, this value is the response body.
    use Illuminate\Support\Facades\Route;

      Route::get('/greeting', function () {
        return 'Hello World';
    });

  //We can create a file that allows to use a stateless routed api, this file can be created by using the CLI command:
  //php artisan install:api
  //Every route that is then handled by the this REST api have to be prefixed with api/, this can be changed by managing the bootstrap/app.php file in that section.
    /*   ->withRouting(
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/admin',
        // ...
      ) */

      //Router allowed methods:
    /*  Route::get($uri, $callback);
        Route::post($uri, $callback);
        Route::put($uri, $callback);
        Route::patch($uri, $callback);
        Route::delete($uri, $callback);
    Route::options($uri, $callback); */

  //Listing your routes; We have a lot of useful artisan CLI commands to list our routes. Check this docs' section to know the most common: https://laravel.com/docs/12.x/routing#listing-your-routes;

  //Routing Customization: The route configuration is contained in the bootstratp/app.php file. Here you can find the basic configuration for your routes:
    return Application::configure(basePath: dirname(__DIR__))
        withRouting(
            web: __DIR__.'/../routes/web.php',
            api: __DIR__.'/../routes/api.php',
            commands: __DIR__.'/../routes/console.php',
            health: '/up',
        );
    //we can add the 'then' property to withRouting method in order to add an entire new route file that will manage other routes;
        withRouting(
          web: __DIR__.'/../routes/web.php',
          commands: __DIR__.'/../routes/console.php',
          health: '/up',
          //In the then property we have to define a closure and within it we are going to use the Route::middleware method to specify the middleware that manages our subset of routes. The chained methods define: name() = middleware's file's name without extension, group(base_path()) = define the path of the middleware file. 
          then: function () {
              Route::middleware('api')
                  ->prefix('webhooks')
                  ->name('webhooks.')
                  ->group(base_path('routes/webhooks.php'));
          },
        );


//ROUTE METHODS
  //Route::match: This method allows to pair different http methods to the same route, this is very useful in case you need just one route to handle CRUD operations.

    Route::match(['get', 'post'], function (Application $app) {
      //Here you can use different controller methods based on the request http method
    });

  //Parameters: You can get route parameters and put them into variable by declaring them in the route's uri:
    Route::get('/tasks/{post}/{user}', function (string $post, string $user) {
      //This will take whatever we wrote in the last segment of the uri and put in the $user variable. 
      // IMPORTANT: we have to match the variable name with the parameter's name, they are in fact both named user as you can see. We can define as many parameters as we prefer.
      //IMPORTANT: If we want to inject dependencies in the route's closure we have to put the parameters' variable after the dependencies within the parameters brackets

    });
      //we can even place optional parameters by putting the ? after the parameter's name in the uri, we have also to set the variable as null by default. This will active the route even though we doesn't put parameters in the request url.
    Route::get('/tasks/{id?}', function (?string $id = null) {

    });

  //Route::redirect(): redirect() is a method that is used to redirect routes to other routes. We have to put the route uri that will be redirected in the first argument and the route that we will redirect to in the second argument.
    Route::redirect('/here', '/there');
    //By default, the http status assigned to a redirection i 302. Anyway, we can define our status code in the third function argument.
    Route::redirect('/here', '/there', 301);

  //Parameters Constraints: We can set some contrainsts that must be respected by route parameters, otherwise Laravel returns a 404 response. We can set them by using the chained method where(arg1, arg2). In argument n° 1 we have to define the param's name that must be constrained and in the arg2 a regex that constraints the param to it. As we said, Laravel will return a 404 error if the regex constraint will no be respected.
    Route::get('/user/{id}', function (string $id) {
        // ...
    })->where('id', '[0-9]+');
    //As you can see, we can define more than just one route parameter.
    Route::get('/user/{id}/{name}', function (string $id, string $name) {
        // ...
    })->where(['id' => '[0-9]+', 'name' => '[a-z]+']);

  //We also have methods that constrain params to certain predefined regex. Those methods are very useful if you want to save time by not writing regex expression to constrain route params.
    Route::get('/user/{id}/{name}', function (string $id, string $name) {
      // The whereNumber() constrains the id route param to be a numeric value whereas the whereAlpha() constrains the name param to be an alphabetic character.
      //NOTE_IMPORTANT!: I used the term 'param' for simplicity, we can set route variables from whatever url segment we want as we can see here.
  })->whereNumber('id')->whereAlpha('name');

  //Finally, we can set the a global constraint for a route param/segment in order to constraint any route param that is paired with a specific value to a certain regex. We have to define it in the boot method of the App\Providers\AppServiceProvider file.

    public function boot(): void
  {
      //This will constrain every route param/segment defined with the $id variable to the regex expression in the second argument on every route that will use the $id variable for route params.
      Route::pattern('id', '[0-9]+');
  };

  //Named Routes: We can give routes names in order easily manage them. The easiest way to give routes names is to chain the name() method and specify the name that we want to assign to the route in its argument.
  Route::get('/user/profile', function () {
      // ...
  })->name('profile');

  //Actions with named routes: Once that we have give a name to a route, we can use it to do several actions: 

    //Getting urls:
    //This is going to generate the url paired with the route named 'profile'
    $url = route('profile');
    //We can pass route params by specifing the in the second argument of the route helper function: 
    $url = route('profile', ['id' => 1, 'photos' => 'yes']);

    //Redirecting:
    //using helper function to redirect routes based on the route's name of the route that we want to redirect to.
    redirect()->route('profile');
    to_route('profile');
    //Checking routes based on name: We can return boolean from the named() method of the request service by specifing a route name. If the requested url is has been named by us in the route file like that it will return true. This is very useful inside middlewares.

    if ($request->route()->named('profile')) {
        // ...
    }


  //Prefixing routes' url: We can prefix routes' urls by using the prefix() method, this is usually chained with the group() method to define several routes within that will all be prefixed as we specified:
    Route::prefix('admin')->group(function () {
        Route::get('/users', function () {
            // Matches The "/admin/users" URL
        });
    });

    //We can also prefix route names by using the name method even at the begin of the route chain: 
    //This will give the prefix admin to every route defined in the closure of the group method
    Route::name('admin.')->group(function () {
        Route::get('/users', function () {
            // Route assigned name "admin.users"...
        })->name('users');
    });

  
  //Getting Eloquent models values(implicit binding): Laravel really simplifies getting tables' values by directly pairing route params with the the tables's id columns. By default, if we inject a model in the closure of a route and we resolve the injection with a variable's name equal to the route param, Laravel assumes that the route param is the value of the id column of the model's table (models in laraval are always paired with a single table). We can esily get values from a table in this way:
    use App\Models\Tasks;

    Route::get('/users/{user_id}', function (Tasks $user_id) {
      //Laravel assumes that it must map all values from the row that has the id specified in the route param. It is likely laravel making this query by default in the model "SELECT * FROM (table specified in the model) WHERE id = (user_id)". Then it maps (orm) all the values in a class instance and we can get it just by resolving the property (named as the column)
        return $user_id->description;
    });
 
    //We can even change the reference column. Here we are specifing that the reference column must not be "id" but "name", so the query will be "SELECT * FROM (table specified in the model) WHERE name = (route param)". To do that, we have to specify the column's name after the :.
    
    use App\Models\Tasks;

    Route::get('/users/{user:name}', function (Tasks $user) {
        return $user->description;
    });

    //we can change the default reference column in the model by overriding the getRouteKeyName() method IN THE MODEL:
    public function getRouteKeyName(): string
      {
          return 'name';
      }

    //By default, Laravel throw a 404 http response if no matches are found. By the way, we can chain the missing() method to specify a different response such as a redirection:

      Route::get('/users/{user:_id}', function (Users $user) {
          return $user->email;
      })->missing(function () {
          return redirect()->route('test_redirection');
      });

      Route::get('/', function () {
          return 'redirected from model route';
      })->name('test_redirection');

    //We can even define controller's methods arguments by using implicit binding: 
      Route::get('/users/{user}', [UserController::class, 'show']);
 
      // Controller method definition...
      public function show(User $user)
      {
          return view('user.profile', ['user' => $user]);
      }
  //Explicit Binding: With explicit binding we can directly bind a route param to a personal logic defined in the Route::bind('value', function ($value) { //logic }). So, we can bind throut our whole application this route param to that logic: 
      //IMPORTANT: We have to use the root facade in the AppServiceProvider's boot() method in order explicitely bind that method  
      public function boot(): void
      {
          Route::bind('user', function (string $user) {
            //This will bind the {user} route parameter to always return that logic below
              return Users::where('_id', $user)->get();
          });
      }

      //web.php
      //IMPORTANT: this will return the previous logic. It is very important to NOT type hint the model but just naming the closure's argument as the route parameter 
      Route::get('/{user}', function ($user) {
          return $user;
      })->name('test_redirection');

  //Route::fallback: This is useful to handle routes that don't match previous defined routes to return response different from the default 404 laravel page
  
    Route::fallback(function () {
      // return anything
    });

  //Rate limiting: We can limit the number of requests for a certain route or many routes by using the RateLimiter interface. The main method to use is the for() static method. It has two arguments that are the name of the limiter (that will be used later by the throttle middleware to assign this limit to routes) and the classic laravel closure that must return a Limit interface instace. The limit interface provides methods as well in order to define the limits' conditions. https://laravel.com/docs/12.x/routing#rate-limiting

    //boot the limits in the boot method of the AppServiceProvider 
    use Illuminate\Cache\RateLimiting\Limit;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\RateLimiter;
    public function boot(): void
    {
        RateLimiter::for('test', function () {
            //Here we must return a limit instance, as you can se we can use very obvious methods to express conditions to limit incoming requests
            //perMinute() it limits the amout of requests per minute that we can do to the routes
            return Limit::perMinute(1);
        });
    }
    
    //Assigning limits to routes: As anticipated before, we must use the throttle middleware to assign limits to routes.
    //We must define in the argument of the middleware method an array whose value is string made of 'throttle:limitname' where limitname is whatever name we assigned to the limit.

    //Then we have to chain it with the group method whose argument is a closure that gathers all the routes that we want to assign the limit to.
    Route::middleware(['throttle:test'])->group(function () {
    Route::get('/test', function () {
        return 'hello';
      });
    });

    //Useful Limit interface methods:
    //response(): It allows to create custom response to be rendered, views are allowed to be used
    Limit::perMinute(1)->response(function (Request $request, array $headers) {
        return response('Custom response...', 429, $headers);
    });

    //by(): It is useful to give a further condition to the amount of requests permitted in a certain amount of time. You can for instance bind the amount of requests to an ip in order to allow just a certain number of request per minutes for a specifi ip:
    RateLimiter::for('uploads', function (Request $request) {
    return $request->user()->vipCustomer()
        //Here we are also using the ternary operator to give different limits based on the type of user
        ? Limit::none()
        : Limit::perMinute(100)->by($request->ip());
    });


    //More info and methods: https://laravel.com/docs/12.x/routing#rate-limiting
    