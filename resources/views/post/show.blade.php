<<<<<<< HEAD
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
=======
{{-- <x-layout>
>>>>>>> lab-5
	@if (!$city)
	Москва
	@else
	{{ $city }}
	@endif
</x-layout> --}}


<x-layout>
    <x-slot:title>
     
    </x-slot>
    
    {{ $str }}
</x-layout>
<<<<<<< HEAD
>>>>>>> lab-5
=======

>>>>>>> lab-5
