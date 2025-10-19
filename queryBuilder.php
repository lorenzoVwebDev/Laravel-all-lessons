<?php

//The query builder is an interface that allows to make query to the database associated with your laravel application. This is included in the model class, so that we can use all of the query builder's methods even with classes that extend the model class.
//It's normal usage is by resolvinge the use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
 
class UserController extends Controller
{

    public function index(): View
    { 
        //The table static method is used to select the table that we will query to make CRUD operations on data.
        $users = DB::table('users')->get();
 
        return view('user.index', ['users' => $users]);
    }
}

//Query Builder Docs: https://laravel.com/docs/12.x/queries

//Query Builder Methods
//get(): Get is a the method used to retrieve data from a database. Used alone it retrieves all the rows and columns of a database (in case we are dealing with relational databases. Unrelational databases like MongoDB have another dedicated interface, exclusevly for MongoDB). 

use Illuminate\Support\Facades\DB;
 
$users = DB::table('users')->get();
//The get() is an instance of lluminate\Support\Collection containing all the result of the query, the results are also an instance of the PHP stdClass. As you can see, rows are parsed in objects and we can get values just calling the columns' names.

foreach ($users as $user) {
    echo $user->name;
}

//CHAINING METHODS: The get() method, as well as the other CRUD operations methods (insert, update, delete) allows to chain other methods after or before it. This practise is essential in order to properly manage queries by adding clause like WHERE (where() method) or ORDER BY clause (orderBy method). 

//where(): The where() method is used to add WHERE clauses to queries. Its simplest usage is to specify the column in the first argument and the value. 
  $users = DB::table('users')
  //this below creates this clause: WHERE votes = 100 
      ->where('votes', '=', 100)
  // WHERE age > 35
      ->where('age', '>', 35)
      ->get();

  //We can also use associative arrays in the where's argument to easily manage more WHERE conditions at once:
  //query: WHERE first_name = 'Jane' AND last_name = 'Doe'
  $users = DB::table('users')->where([
    'first_name' => 'Jane',
    'last_name' => 'Doe',
  ])->get();