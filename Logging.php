<?php
//In laravel the logging system is managed by "CHANNELS". Channels are indeed actual channels that manage logs, they pratically determine how a they must be logged (sysLog, single file stored on the local machine, etc). Channels are then powered by DRIVERS, those are what determine how and where the logs are stored. We can obviusly create custom channels that manage logs that are powered by one or more drivers:
//Logging drivers available in every Laravel application:
  /*
  custom:	A driver that calls a specified factory to create a channel.
  daily:	A RotatingFileHandler based Monolog driver which rotates daily.
  errorlog:	An ErrorLogHandler based Monolog driver.
  monolog:	A Monolog factory driver that may use any supported Monolog handler.
  papertrail:	A SyslogUdpHandler based Monolog driver.
  single:	A single file or path based logger channel (StreamHandler).
  slack:	A SlackWebhookHandler based Monolog driver.
  stack:	A wrapper to facilitate creating "multi-channel" channels.
  syslog:	A SyslogHandler based Monolog driver. */

//NOTE: The library that manages logging is called MONOLOG, read the monolog core concept to have a good grasp on how monolog works with handlers, read this before you start this tutorial below: https://github.com/Seldaek/monolog/blob/main/doc/01-usage.md

//IMPORTANT: channels are defined in config/logging.php, by default laravel uses the stack channel to log files

//Channel names: Channel names are useful because they will be attached in the log, so that we know which channel logged the log. 
//NOTE: By default, channels are name based on the current environment (production or development)
['stack' => [
    'driver' => 'stack',
    'name' => 'lorenzo-channel',
    'channels' => ['single', 'slack'],
]];
//log string:
[2025-10-19 19:43:07] lorenzo-channel.INFO: test custom channel  

//Channels are defined in the config/logging.php, and are provided with key/values array with which we can set channels behaviors: https://laravel.com/docs/12.x/logging#channel-prerequisites

//Logging dependencies deprecation: Laravel doesn't log by default dependecies that have deprecated or near to deprecation. We can set this by both changing the env variable LOG_DEPRECATIONS_CHANNEL to a channel name or directly inside the configuration file:

'deprecations' => [
  //Specify a channel name to 
    'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
    'trace' => env('LOG_DEPRECATIONS_TRACE', false),
],

'channels' => [
    // ...
]

//Stack channel: The stack driver allows you to combine multiple channels to log things, we can define the drivers in the channel key as an array of values:
    'stack' => [
        'driver' => 'stack',
        //This will both use the syslog and the slack channel, so, based on the level of severity of the exception, this can be logged on either one or the other or even on both.
        'channels' => ['syslog', 'slack'], 
        'ignore_exceptions' => false,
    ],

//Level Of Severity: Channels (except for stack that is a combination of other channels) have all the level key inside their arrays, this determine if an event must be logged or not throughout that channel. Once that the event has surpassed or is equal to the level of severity specified in the "level" key, the event is logged over that channel:
//Levels Of Severity:
/*
emergency
alert
critical
error
warning
notify
info 
debug
*/ 

//NOTE: debug is the lower level of severity whereas emergecy is the higher

//Logging Messages In The Application:
//We are going to use the use Illuminate\Support\Facades\Log; to log messages in our application
//As you can see below, we are going to use static methods named as the severity levels to log messages. Channels will then log the message based on their own severity level of activation.
Log::emergency('Is An Emergency!!!');
//All the level methods: https://laravel.com/docs/12.x/logging#writing-log-messages

//Adding contextual data: We can add contextual data such as an id by specifing an associative array in the method's second parameter:
  Log::emergency($this->getMessage(), ['id' => 46]);

  //We can use the withContext() method to give contextual data to all the subsequent logs, this is very useful especially in middlewares that are at the beginning of the request/response cycle:
  //NOTE: useful in middlewares
  Log::withContext([
    'request-id' => $requestId
  ]);

  //shareContext() expand this further by adding contextual data to any channel and any channel that will be created (channels can even be created at runtime) after the method's calling:
  Log::shareContext([
      'request-id' => $requestId
  ]);
  //NOTE: useful in middlewares

//Specifing Channels: We can directly log something through a specific channel by using the channel() method:
  //We have to put either the channel name or the channel key specified in the channels array within the channel() argument, then we can set the log message with the info() chained method;

  Log::channel('single')->info('Test Log');
  //Selecting more than one channel 
  Log::stack(['single', 'slack'])->info('Something happened!');

//Building Channels At Runtime: As we anticipated before, we can build channels at runtime. This is very used in middleware to allow that new channel's usage since that part of the application.
//NOTE: useful in middlewares
  Log::build([
    'driver' => 'single',
    'name' => 'built-channel',
    'path' => storage_path('logs/built-logger.log'),
  ]);
//We can both use the channel to as we specified before or directly logging the variable:
  $logger =   Log::build([
    'driver' => 'single',
    'name' => 'built-channel',
    'path' => storage_path('logs/built-logger.log'),
  ]);

  Log::channel($logger)->info('super-blogger');

//Using The Monolog Library To Have Complete Control Over Logs' Configuratio: AS we specified before, the monolog library controls the log process. We can fully customize our logs configuration by using classes that utilize the Logger interface in the __invoke() method (this is essential in order to define logic that customize channels).
//Define a class wherever you want and add both the __invoke() method and the Logger facade

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\Formatter\LineFormatter;

class CustomizeFormatter {
    public function __invoke(Logger $logger): void
    {
        $monolog = $logger->getLogger(); // ✅ Access Monolog instance

        foreach ($monolog->getHandlers() as $handler) {
            //Handlers are a sort of built in monolog sub-drivers (in fact drivers, but we call them like that because the actual driver is monolog itself), and here we are formatting how any of the handlers must format logs
            $handler->setFormatter(new LineFormatter(
                "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
                "Y-m-d H:i:s"
            ));
        }
    }
}



//Then we must define the "tap" key in the channel's array, its values must be an array that contains the classes that configure monolog (as the one that we made above):
'single' => [
    'driver' => 'single',
    'tap' => [App\Logging\CustomizeFormatter::class],
    'path' => storage_path('logs/laravel.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'replace_placeholders' => true,
],


//Creating Monolog Channels: We can create channels that uses only specific monolog handlers (read the monolog core concepts to propery figure out how it works https://github.com/Seldaek/monolog/blob/main/doc/01-usage.md)

'logentries' => [
  //Remember to set the driver as monolog
    'driver'  => 'monolog',
    //We can even add the logs formatter class directly as the formatter key value
    'formatter' => Monolog\Formatter\HtmlFormatter::class,
    //formatter_with is used to set the formatter options
    'formatter_with' => [
        'dateFormat' => 'Y-m-d',
    ],
    'handler' => Monolog\Handler\SyslogUdpHandler::class,
    //Some handlers need configuration parameters as this syslog handler that obviusly need a host to connect to and a port as well.
    'handler_with' => [
        'host' => 'my.logentries.internal.datahubhost.company.com',
        'port' => '10000',
    ],
],

//NOTE: you can find all the monolog handlers here: https://github.com/Seldaek/monolog/tree/main/src/Monolog/Handler

//Processor are callables that modify log records before they are sent to handlers: https://laravel.com/docs/12.x/logging#monolog-processors

//Monolog Factories: We can create our own custom channel by using the custom driver. This implies setting a logger by ouselves. We have to use the 'via' key in the channel's array
'channels' => [
    'example-custom-channel' => [
        'driver' => 'custom',
        'via' => App\Logging\CreateCustomLogger::class,
    ],
  ];

//Then, we have to define the used class. The class only needs one single __invoke() method that must return an instance of the logger. As you can see, we can fully create our own logger in that way.

namespace App\Logging;

use Monolog\Logger;

class CreateCustomLogger
{
    /**
     * Create a custom Monolog instance.
     */
    public function __invoke(array $config): Logger
    {
      $logger = new Logger('my_logger');
      // Now add some handlers
      $logger->pushHandler(new StreamHandler(__DIR__.'/my_app.log', Level::Debug));
      $logger->pushHandler(new FirePHPHandler());

      // You can now use your logger
      $logger->info('My logger is now ready');
      return $logger;
    }
}