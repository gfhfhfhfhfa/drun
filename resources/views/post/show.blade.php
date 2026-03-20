<<<<<<< HEAD
@foreach($arr as $elem)
	{{$elem}}
@endforeach

@foreach($arr as $elem)
	<p>{{$elem}}</p>
@endforeach

<ul>
	@foreach($arr as $elem)
		<li>{{$elem}}</li>
	@endforeach
</ul>


=======
<x-layout>
	@if (!$city)
	Москва
	@else
	{{ $city }}
	@endif
</x-layout>
>>>>>>> lab-5
