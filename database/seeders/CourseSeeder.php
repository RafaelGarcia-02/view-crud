<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('courses')->insert([
            ['name'=>'Desarrollo full stack','description'=>'aprender metodologias complejas para desarrollar una aplicacion full stack'],
            ['name'=>'Despliegue de aplicaciones','description'=>'desplegar aplicaciones con AWS EC2 y el uso de Docker']
        ]);


    }
}
