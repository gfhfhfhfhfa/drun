<?php

namespace App\Http\Controllers;
	
	class UserController extends Controller
    {
        public function show($name){
            $users = [
		        'user1' => 'Omsk',
		        'user2' => 'Moscow',
		        'user3' => 'Piter',
		        'user4' => 'Dubai',
		        'user5' => 'Abu-Dhabi',
	        ];
            
            if(isset($users[$name])){
                return $users[$name];
            }else{
                return 'Город'.' ' .$name . ' '.'не найден';
            }
            

        }
    }
        