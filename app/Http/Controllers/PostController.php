<?php
namespace App\Http\Controllers;


class PostController extends Controller
{
	 public function show()
	 {
		$city = ' ';
		return view('post.show', ['city' => $city]);
			
	 }	

		

}

