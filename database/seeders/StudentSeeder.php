<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('students')->insert([
            ['name'=>'Rafael Garcia','email'=>'rgs@email.com','course_id'=>1],
            ['name'=>'Agustin Rubi','email'=>'agr@email.com','course_id'=>2]
        ]);
    }
}
