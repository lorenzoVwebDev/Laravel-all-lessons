<?php

//Resolving Services

  //we can use use several ways to resolve services including Service Container instances (App $app) or Service Container facade (use Illuminate\Support\Facades\App;)

  //make:We use the make method to resolve a service by using both the service container facade, the app helper function or the service container instance.
    //service container instance

      use App\Services\Transistor;
      use Illuminate\Contracts\Foundation\Application;
    //inside a service provider class or a binding closure (as we saw in the previous lesson) 
      $transistor = $this->app->make(Transistor::class);

    //app facade 
      use Illuminate\Support\Facades\App;
      use App\Services\Transistor;

      $transistor = App::make(Transistor::class);
    
    //app helper function
      use App\Services\Transistor;

      $transistor = app(Transistor::class);

    //makeWith: allow to pass to the resolving service's constructor arguments by just putting them in an array in the second make method's argument
      use App\Services\Transistor;

      $transistor = $this->app->makeWith(Transistor::class, ['id' => 1]);
    
    //bound: returns true or false whether a service has been already bound to the container
      if ($this->app->bound(Transistor::class)) {
          // ...
      }

    //type hinting resolving: The most easy way to inject dependecies in other services is to type hint them in another service (both the service that receives the service and the injected service must be registered in the service)

      namespace App\Http\Controllers;
  
      use App\Services\AppleMusic;
      
      class PodcastController extends Controller
      {
          /**
           * Injecting the AppleMusic service by directly type hinting it
           */
          public function __construct(
              protected AppleMusic $apple,
          ) {}
      
          /**
           * Show information about the given podcast.
           */
          public function show(string $id): Podcast
          {
              return $this->apple->findPodcast($id);
          }
      }

    //calling methods with the App Facade

      use App\PodcastStats;
      use Illuminate\Supports\Facades\App;
      //This will directly call the generate method of the PodcastStats class without having to resolve the whole service instance
      $stats = App::call([new PodcastStats, 'generate']);
      //more info: https://laravel.com/docs/12.x/container#method-invocation-and-injection
    
    
    //container events: we can use the "resolving" method to listen to the resolving event (an event is fired every time a service is resolved);

      $this->app->resolving(Transistor::class, function(Transistor $transistor) {
        //the closure will be called every time the Transistor service is resolved
      })

      $this->app->resolving(function (mixed $object, Application $app) {
        // The closure will be called every time the container resolves object of any type...
      });

      //more info, rebinding event: https://laravel.com/docs/12.x/container#rebinding