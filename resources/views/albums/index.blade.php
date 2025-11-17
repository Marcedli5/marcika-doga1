@extends('layout')

@section('content')

<h1>Zene müfajok</h1>
<ul>
@foreach ($mufaj as $m)
    <li><a href="{{ route('zene.genre', $m) }}">{{ $m }}</a></li>
@endforeach
</ul>
<h1>Ajánlott zene</h1>



        <a class="list-group-item" href="{{ route('zene.show', $random) }}">{{ $zene["title"] }} ({{ $zene["year"] }})
            <br/>
        <img src="{{ $zene['image'] }}" class="rounded" alt="{{ $zene['title'] }}" width=350 height=350 class="img-rounded"></a>
    




@endsection
