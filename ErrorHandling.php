<?php
//Exceptions reporting is automatically managed by laravel. Anyway, we can set how the exceptions, based on their interface (type), are managed and reported by using the withExceptions method in the bootstrap/app.php file. 
//The withException method is provided with Illuminate\Foundation\Configuration\Exceptions interface that is responsible for managing all the exceptions througout our whole application.

//IMPORTANT: the env APP_DEBUG option must be set as true in the .env file when we are in development mode. It must be set as false when we go in production mode.

use App\Exceptions\InvalidOrderException;

  withExceptions(function (Exceptions $exceptions): void {
  //Laravel recognize the type of the exception by type hinting it the $exception instance's method and then applies the customed logic to report the. By default, Laravel use the stack channel to log exceptions: https://laravel.com/docs/12.x/logging. So, even though we assign a specific reporting logic to this kind of exceptions, Laravel still log it by its default channel as well.
    $exceptions->report(function (InvalidOrderException $e) {
            // ...
        });
  });
  

    //We can even declare to NOT log a specific exception:
      use App\Exceptions\InvalidOrderException;

      withExceptions(function (Exceptions $exceptions): void {
        //We are going to define an array of exceptions
        $exceptions->dontReport([
            InvalidOrderException::class,
        ]);
      });

      //Setting a condition when to exclude them: 
      withExceptions(function (Exceptions $exceptions): void {
          $exceptions->dontReportWhen(function (Throwable $e) {
              return $e instanceof PodcastProcessingException &&
                    $e->reason() === 'Subscription expired';
          });
      });

      //Or we can just implemet the ShouldntReport interface in our custo exceptions

        use Exception;
        use Illuminate\Contracts\Debug\ShouldntReport;
        
        class PodcastProcessingException extends Exception implements ShouldntReport
        {
            //
        }

      //By default, Laravel ignores http errors such as 404 or 419 to be logged. We can use the stopIgnoring() chained method to stop ignoring them:
      use Symfony\Component\HttpKernel\Exception\HttpException;
      withExceptions(function (Exceptions $exceptions): void {
        $exceptions->stopIgnoring(HttpException::class);
      });

  //Stop Log Propagation: We have to use the chained method stop() to stop the propagation of the exception after it has been handled by the report()'s closure. This will avoid the default Laravel reporting (logging) after our custom reporting.
  withExceptions(function (Exceptions $exceptions): void {
      $exceptions->report(function (InvalidOrderException $e) {
          // ...
      })->stop();
      
      //We can even return false to stop the propagation
      $exceptions->report(function (InvalidOrderException $e) {
          return false;
      });
  })

//Log Context: 
  //Global: We can add a global context to all the logs created by our whole application. In this situation, context refers to string data attached to the log content. For instance, we can put into all our log the user id in this way.
    withExceptions(function (Exceptions $exceptions): void {
      $exceptions->context(fn() => [
          '_user_id' => Request::input('username')
      ]);
    });
  
  //Specific Context: We can add context even only to a specific exception, this can be done by overriding the context() method within an exception class:
    class InvalidOrderException extends Exception
      {
          public string $orderId = "";
          /**
           * Get the exception's context information.
           *
           * @return array<string, mixed>
           */
          public function context(): array
          {
              return ['order_id' => $orderId];
          }
      }
//IMPORTANT: report helper function: The report()  helper function is used to report exceptions without rendering them to the user and continue the  request/response path. 
    try {
        // Validate the value...
    } catch (Throwable $e) {
        report($e);

        return false;
    }

  //By the way, this could lead to having many equal logged exceptions. We can used the chained method dontReportDuplicate() to avoid logs of the same exception: 
  ->withExceptions(function (Exceptions $exceptions): void {
      $exceptions->dontReportDuplicates();
  })

  //As of now, any call of the report function made with the same exception will be ignored after the first one:
  $exception = new TestException('Text');

  report($exception); //logged
  try {
    throw $exception;
  } catch (Throwable $error) {
    report($error); //ignored
  }

  report($exception); //ignored


//Setting Severity Level: We can set the severity level of our exceptions by using the level chained method. This will influence the log channel that logs the exception.
  //We have to use the LogLevel class
  use Psr\Log\LogLevel;

  withExceptions(function (Exception $exceptions) {
    $exceptions->level(TestException::class, LogLevel::CRITICAL);
  });

//Redering Specific Responses After Exceptions: We can overriding the default laravel error page rendered on the client browser when an exception is in place by using the render() chained method. IMPORTANT: It MUST return an instance of the Response service (the response helper function can be used too since it return an actual instance of the Response class).

withExceptions(function (Exception $exceptions) {
  $exceptions->render(function (TestException $testException) {
    return response()->view('error.invalid-order', status: 500);
  });
});

//Rendering as json: Laravel render exceptions by default as html. Using the shouldRenderJsonWhen() method allows to return the response as json by setting a specific condition. NOTE: It doesn't use typ hinting but we have to set the condition manually
  withExceptions(function (Exceptions $exceptions) {
    $exceptions->shouldRenderJsonWhen(function (Request $request) {
      if ($request->input('username') === 'test-username') {
        //We must return true in the closure's brackets in order return json instead of html
        return true;
      }
    });
  });

  //We can easily set the custom reporting and rendering directly in the exception class by using the render() and report() methods:

  class InvalidOrderException extends Exception
  {

      public function report(): void
      {
        if (/*condition*/) {
          //Returning false instructs Laravel to use the default logging system
          return false;
        }
          Log::CRITICAL('Test exception log');
      }

      public function render(Request $request): Response
      {
          if (/*condition*/) {
            //Returning false renders the DEFAULT exception render error in html
            return false;
          }
          return response(/* ... */);
      }
  }

//Throttling Exceptions loggin: We can throttle (reduce the default amout) of log exceptions by using the throttle() chained method. The throttle chained method must return an instance of the Lottery or Limit class. This is very useful with non critical logs that we want to avoid logging in bulk (that could lead to overwhelmed server memory) without an actual need.
    use Illuminate\Support\Lottery;
    
    withExceptions(function (Exceptions $exceptions): void {
        $exceptions->throttle(function (Throwable $err) {
            if ($err instanceof TestException) {
              //Lottery acts like a real lottery that has random winners. We have to specify in Lotter::odds()'s arguments how many chances out of a number the Lottery has to win. Win implies that the exception will be logged, otherwise it will not be logged. In that case one out of 1000 logs will be logged
                return Lottery::odds(1, 1000);
            } else {
              //It limit the amount of logs up to 300 per minute
              return Limit::perMinute(300);
            }
    });

//Http exceptions handling: https://laravel.com/docs/12.x/errors#http-exceptions

