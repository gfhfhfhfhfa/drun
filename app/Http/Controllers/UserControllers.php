<?php
namespace App\Http\Controllers;


	class UserController extends Controller
	{
		public function show()
		{
			return view('show', [
				'arr'=>[[1,2,3],[4,5,6],[7,8,9]]
			]);
		}
	}
