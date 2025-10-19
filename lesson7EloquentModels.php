<?php
  //Eloquent models are models based on orm (object relational mapping); orm is the practise of mapping data base structures into data structures (such as objects). This is very useful to interact with databases (making queries) with actually no needing to inster queries by directly typing them. Eloquent models are made of:
    //migrations: scripts in which we can define table schemas to be created in our databases
    //seeder: scripts that define fake data to be inserted in databases in first population phase.: http://laravel.com/docs/12.x/seeding
    //factories: scripts to make test queries to your database. It is also very useful to test Schemas structure and data crud operations before actually creating a new model: https://laravel.com/docs/12.x/eloquent-factories
      //example:
      use App\Models\User;

      test('models can be instantiated', function () {
          $user = User::factory()->create();

          // ...
      });
    //To create a model with the respective migration, seeder and factory files we have to use the artisan command: php artisan make:model -mfs 
    //We can then find the files in the database folder

  //Migrations: Migrations are meant to interact with tables, it performs actions such as creating tables or columns, modifing columns, dropping columns,
  //the up() method is iused mainly to create schemas (creating tables)
   public function up(): void
    {
        //The Schema facade is used to create a table, we are going to define the table name in its first argument and a callable in the second. We are going to use the Blueprint interface to make operations on tables' columns.
        //Bluprint API: https://api.laravel.com/docs/12.x/Illuminate/Database/Schema/Blueprint.html

        Schema::create('test_model1s', function (Blueprint $table) {
          //You can select a lot of types by defining
            $table->id();
            $table->timestamps();
        });
    }

    //We can set column constraints and types (list of all type methods available: https://laravel.com/docs/12.x/migrations#available-column-types) by chainging methods as you can see below, those methods will set the column nullable and the default value (value used in case we not specify all the columns in INSERT statements), https://laravel.com/docs/12.x/migrations#column-modifiers (list of may modifers that not includes index modifiers: https://laravel.com/docs/12.x/migrations#creating-indexes):

      $table->text('refreshToken')->nullable(true)->default(null);

    //Then, we have to use the CLI command: php artisan migrate
    //This is going to "migrate" (in fact, creating the table) the database

    //model
    //We can then get back on the model, which are contained in the app/models folder, and make queries to the table. The model class automatically pairs the model with the table named with the plural version of the model class name.
    //This model:
    class TestModel1 extends Model {}
    //Is automatically paired with the test_model1s table
    //Anyway, we can choose the table associated with the model by defining it with the $table protected property
    protected $table = 'TestTable1';
    //We have also to specify the columns that the model is allowed to modify by defining them in an array associated with the $fillable property, this is a security features in order to avoid unexpected mass attributes change
    protected $fillable = ['name', 'skill'];
    //we can then use the model itself to make queries, 
    use App\Models\TestModel1;

    abstract class Controller {
      public function getAllData() {
        //The model class have all the methods of the laravel query builder, https://laravel.com/docs/12.x/queries, the only difference is that the table has been defined with the $table property so we don't have to select it every time
        $allRows = TestModel1::all();
      }
    }

    //Here you can find more information about models: https://laravel.com/docs/12.x/eloquent