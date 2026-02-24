<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feature ;

class FeaturesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Feature::create([
            'name' => 'Model', 
            'description' => 'The model is responsible for managing and interacting with the Database. It is what the controller calls if the controller wants to do CRUD functions to the database.'
        ]);
        
        Feature::create([
            'name' => 'View', 
            'description' => 'The view is responsible for everything that the users see. It outputs user interface elements in the form of HTML code. The view uses blade templates to integrate php and html syntax seamlessly.'
        ]);
        
        Feature::create([
            'name' => 'Controller', 
            'description' => 'The controller is responsible for linking the model and the view. It gets the database data by calling the model, and returns the view with the populated data. The controller can handle the business logic and perform operations.'
        ]);
        
        Feature::create([
            'name' => 'Routes', 
            'description' => 'Routes are responsible for redirecting the user request to its specifc controllers. It handles all the destinations for you application. It recognizes which controller to call and view to return.'
        ]);
        
        Feature::create([
            'name' => 'Middleware', 
            'description' => 'The middleware acts as the gatekeeper of your application. It is responsible for filtering the user request, checking it for parameters like authentication level.'
        ]);
        
        Feature::create([
            'name' => 'Blade Templates', 
            'description' => 'Blade Templates provide a  more convenient way of developing the frontend of your application. It integrates php syntax with html code to output dynamic data to your UIs. It can run loops and sections, as well as extending and inheriting layout behaviors from different blade files.'
        ]);
        
        Feature::create([
            'name' => 'Migrations', 
            'description' => 'Migrations act as version control for your database structures. They are the ones that can create and modify database tables, fields, and columns without manually importing new sql code in phpmyadmin. You can just run migrations and all will execute at once.'
        ]);
        
        Feature::create([
            'name' => 'Seeders', 
            'description' => 'Seeders are used to populate your tables with rows of data. It makes database population more convenient with the db:seed command instead of importing different sql files.'
        ]);
        
        Feature::create([
            'name' => 'Database', 
            'description' => 'The database contains all the tables and data your program needs. It is structured in the form of tables with rows and columns. It can also have relationships between tables.'
        ]);
        
        Feature::create([
            'name' => 'Eloquent ORM', 
            'description' => 'Eloquent ORM is what the model and controllers use to shorten raw sql commands like SELECT from ... WHERE ... into short and dynamic commands like ::all or ::find.'
        ]);
    }
}
