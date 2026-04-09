<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;



    /**
     * Seed the application's database.
     */
    public function run()
		{
			$users55 = [
				[
					'name' => 'иван иванов',
					'emeil' => 'Ivan@gmail;.com',
					'age' => 43,
					'sakaray' => 50000,
				],
				[
					'name' => 'мария петрова',
					'emeil' => 'MASHA@gmail;.com',
					'age' => 20,
					'sakaray' => 55000,
				],
				[
					'name' => 'максим филимонов',
					'emeil' => 'Max@gmail;.com',
					'age' => 19,
					'sakaray' => 60000,
				],
			];
		}
	}


