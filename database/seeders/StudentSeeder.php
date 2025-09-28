<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $studens = [
        
            [
                "name" => "SOPHEA",
                "gender" => "female",
                "description" => "learning math",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "name" => "VANNARA",
                "gender" => "male",
                "description" => "learning physics",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "name" => "SREYLIN",
                "gender" => "female",
                "description" => "reading books",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "name" => "PECH",
                "gender" => "male",
                "description" => "doing homework",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            ];
            DB::table('_tb_studens')->insert($studens);
    }
}
