<?php
<<<<<<< HEAD
	namespace App\Http\Controllers;
	

	class PostController extends Controller
	{
		public function show()
		{
			return view('post.show',[
				'arr'=>[1, 2, 3, 4, 5]
				]);
		}
	}







=======
namespace App\Http\Controllers;
>>>>>>> lab-5


class PostController extends Controller
{
	 public function show()
	 {
		$city = ' ';
		return view('post.show', ['city' => $city]);
			
	 }	

	 public function year($year = null, $month = null, $day = null)
    {
        return view('post.show', compact('year', 'month', 'day'));
    }

	public function zad12()
    {

        $str = '<b>text</b>';
        return view('post.show', [
		'str'=>$str
		]);
        
    }

}






