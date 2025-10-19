<?php
//Request LifeCycle Overview

  //Any request follows the same path at the beginning. They are handled by the public/index.php file. It retrieves an instance of the Laravel application from bootstrap/app.php that bootstrap the entire application.

  //The request is then sent to the HTTP kernel which is an instance of Illuminate\Foundation\Http\Kernel. This instance mananges everything, from bootstrap actions before the request handling such as error handling, configure logging or detect the application environment to handle the request process tha lead to a response (middlewares and mvc cycle).

//------

//Service Container

  //The service container is the main part of a laravael app with which the services (class instances used to handle the request/response cycle).

  //We can inject those services in all of our laravel parts (controllers, models etc.) just by type hinting the in the constructor's arguments.
  
    namespace App\Http\Controllers;
    
    use App\Services\AppleMusic;
    use Illuminate\View\View;
    
    class PodcastController extends Controller
    {
        /**
        * Create a new controller instance.
        */
        public function __construct(
            protected AppleMusic $apple,
        ) {}
    }

  //In the example above we are injecting the AppleMusic service that will provide an instance used to retrieve podcasts' data.

  //We can use type hinting dependency injection directly on our routes handler (we are gonna delve more into then further on). Basically, routes handlers handle request based on the path specified in its first argument.
   
    use Illuminate\Http\Request;

    Route::get('/', function (Request $request) {
        // ...
    });

  //The function in the second argument will handle the response directly, the Request instance that is type hinted in the function's argument will directly inject the Request service in the function. This is called "Zero Configuration Resolution".
  //Zero Configuration Resolution can be applied when the injected service doesn't depend on other services nor interfaces. 

  //Binding Services To The Service Container:

    //We must use service providers to bind services to the service container.

    //Service providers are classes placed in the in the app/Providers folder. 

    //CLI command to create a service provider:
      //php artisan make:provider TestProvider1

      //This is going to create the TestProvider1.php file which contains the respective class.

      //C:\Users\loren\webDevelopment\Laravel\lesson3\app\Providers\TestProvider1.php

    //TestProvider1 has the register method that we must register the services with, otherwise we risk to call a service that has not been registered yet.

    //We are goin to register the TestController1 service in the TestProvider1 register method:

    //First, create the TestController1;

    //php artisan make:controller TestController1

    //C:\Users\loren\webDevelopment\Laravel\lesson3\app\Http\Controllers\TestController1.php

    //Then we are going to use a namespace to get the controller in the service provider file and register it in the register method:

    //(check the file for further explanations and facades brief description)
    //C:\Users\loren\webDevelopment\Laravel\lesson3\app\Providers\TestProvider1.php

    //We can also use facades to bind services ouside a service provider

    use Illuminate\Support\Facades\App;
 
    App::bind(Transistor::class, function (Application $app) {
        // ...
    });

    //We can even bind a property by just using a closure and so make php infer that the type of the service that are binding:

    App::bind(function (Application $app): Transistor {
      return new Transistor($app->make(PodcastParser::class));
    });

    //Applying implementations (other services) to an interface that will call those implementation every time the interface itself is called:

      $this->app->bind(EventPusher::class, RedisEventPusher::class);

    //This will implement the RedisEventPusher pusher every time the EventPusher interface will called;

//-------

    //Most used Service Container Methods:

    //The App facade and the app property (the one that we can find on service providers) have the same methods, we are gonna list the most used and common ones:
    
    //bindIf; bind a new service if the service has not been bind before:

      bindIf(Transistor::class, function (Application $app) {
        return new Transistor($app->make(PodcastParser::class));
      });

    //singleton; bind a service that will return alway the same instance each time it will be called:

      $this->app->singleton(Transistor::class, function (Application $app) {
        return new Transistor($app->make(PodcastParser::class));
      });

      //You can even use php attributes to declare a singleton service, you have to import the Singleton namespace though:

      use Illuminate\Container\Attributes\Singleton;
 
      #[Singleton]
      class Transistor
      {
          // ...
      }

    //scoped; used for services that are used just one time in lifecycle request:

      $this->app->scoped(Transistor::class, function (Application $app) {
        return new Transistor($app->make(PodcastParser::class));
      });
    
      //PHP scoped attribute:

      use Illuminate\Container\Attributes\Scoped;
 
      #[Scoped]
      class Transistor
      {
          // ...
      }
    
    //instance; bind a single instance that will be returned on each call of the service instead of creating new instances as the plain "bind" method:

      $service = new Transistor(new PodcastParser);
      
      $this->app->instance(Transistor::class, $service);

    //contextual binding: you can apply different implementations to services that use the same interface with contextual binding, in this case we are specifying that "when" the services "needs" the declare interface, Laravel must "give" this implementation:

      $this->app->when(PhotoController::class)
          ->needs(Filesystem::class)
          ->give(function () {
              return Storage::disk('local');
          });
      
      $this->app->when([VideoController::class, UploadController::class])
          ->needs(Filesystem::class)
          ->give(function () {
              return Storage::disk('s3');
          });

      //attributes: (list of all the available attributes https://laravel.com/docs/12.x/container#contextual-attributes)
      
      use Illuminate\Container\Attributes\Storage;
      use Illuminate\Contracts\Filesystem\Filesystem;
      
      class PhotoController extends Controller
      {
          public function __construct(
              #[Storage('local')] protected Filesystem $filesystem
          ) {
              // ...
          }
      }

      //binding primitives: we can bind primitive value to services;

        use App\Http\Controllers\UserController;

        $this->app->when(UserController::class)
            ->needs('$variableName')
            ->give($value);

      //giveConfig: is used to inject a value from the configuration files:

        $this->app->when(ReportAggregator::class)
            ->needs('$timezone')
            ->giveConfig('app.timezone');

        //This will give the app.timezone value, that we can find in the C:\Users\loren\webDevelopment\Laravel\lesson3\config\app.php, every time the class will need the $timezone value

        class ReportAggregator {
          //this will automatically set the $timezone property as app.timezone
          $timezone;

          __construct(public $timezone) {

            $this->timezone = $timezone;
          }
        }

      //tagging: You may need to provide more than one services all togheter, you can use the practise of tagging. This means that we will assign the implementation of two services (after having registered them) to a single defined string:

        $this->app->bind(CpuReport::class, function (App $app) => {
          return new CpuReport()
        })

        $this->app->bind(MemoryReport::class, function (App $app) => {
          return new MemoryReport()
        })

        $this->app->tag([CpuReport::class, MemoryReport::class], 'reports')

      
      //You can then assign this tag of dependencies to another class (service) by binding this tag to the class;

        use App\Http\Controllers\ReportAggregator;

        $this->app->when(ReportAggregator::class)
            ->needs('$reports')
            ->giveTagged('reports');

        //In this way, the $reports property of th ReportAggregator class will be gather in a php variadic (a gatherer operator that allows a function to have as many arguments as it needs that will be gathered in one array): more information about variadics https://flatcoding.com/tutorials/php/php-variadic-functions/;

        class ReportAggregator {
          $reports;
          __construct(public ...$reports) {
            $this->reports = $reports;
          }
        }

        //more information about variadics binding in Laravel: https://laravel.com/docs/12.x/container#binding-typed-variadics

      