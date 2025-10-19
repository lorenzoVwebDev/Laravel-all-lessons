<?php
  //Service Providers

    //Service Providers are the classes that we use to register new services, we have several ways to register a new service in a provider
    //more Providers info: https://laravel.com/docs/12.x/providers

    //register method: the register method is the most common way to register a service, this is very useful because we can handle logic within it that can be used to improve (or is essential) the service that we are registering in. 

      namespace App\Providers;
      
      use App\Services\Riak\Connection;
      use Illuminate\Contracts\Foundation\Application;
      use Illuminate\Support\ServiceProvider;
      
      class RiakServiceProvider extends ServiceProvider
      {
          /**
           * Register any application services.
           */
          public function register(): void
          {
              $this->app->singleton(Connection::class, function (Application $app) {
                  return new Connection(config('riak'));
              });
          }
      }

      //Alternatively, we can use the $bindings and $singletons properties to bind Services that need no further logic. Anyway it is very useful just to redirect Services to other services (any time the ServerProvider class is called, the OceanServerProvider class is resolved in place of it).

      class AppServiceProvider extends ServiceProvider {
        public $bindings = [
          ServerProvider::class => OceanServerProvider::class
        ]
      }

    //boot method: the boot method is a method that is called after every service in the whole framework has been registered, we can use it to handle logic that must be used after all services have been registered. Commonly, we use it with view composers (methods used to give data to views when are rendering), in this way we can extract data from services that is then injected into the view composers. 
      
      namespace App\Providers;
      
      use Illuminate\Support\Facades\View;
      use Illuminate\Support\ServiceProvider;
      
      class ComposerServiceProvider extends ServiceProvider
      {
          /**
           * We use the View facade to call a view composer, the first composer's argument is the view name that we have given to, and the second a closure that injects data in the view.
           */
          public function boot(): void
          {
              View::composer('view', function () {
                  // more view composer info: https://laravel.com/docs/12.x/views#view-composers
              });
          }
      }
  
//-------------

  //Facades & Helper Functions

    //Facades and helper functions are the easier way to get services from the service container without solely relying on the App interface. We can use facades as much as we want and where we prefer with no limitations at all. Facades (and helper functions) relate to the classes bound to the service container. They, in fact, extract properties and methods from them, here you can find a reference of the built in facades: https://laravel.com/docs/12.x/facades#facade-class-reference;
    //more info about how facades work: https://laravel.com/docs/12.x/facades#how-facades-work
    
    //Facades usage:
      use Illuminate\Suppoer\Facades\Response;
        //As you can see, we can easily get the response service with the Response facade, we can do it even with our own Services, we are gonna delve more into further.
      Route::get('/users', function () {
        return Response::json([
          //json code 
        ]);
      });

    //Helper functions: helper functions are built in functions that we can use in place of Facades, those functions allow to do many things, such as sending a json response in this case:
      Route::get('/users', function () {
          return response()->json([
              // ...
          ]);
      });

    //Creating our own facades (Real-Time facades): We can create our own facades by just adding the Facades word in the use statement before the rest of the namespace call; 

    //we go from 
      use App\Controllers\TestController1;
    //to 
      use Facades\App\Controllers\TestController1;

    //This allows us to use a facade in place of making a direct resolving from the service container, and also to use our own services in through out the whole application with no limitations at all.