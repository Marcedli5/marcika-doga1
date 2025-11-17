@extends('layout')

@section('content')
    <div class="container">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('zene.show', $previousId) }}">Elözö</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('zene.show', $nextId) }}">Következö</a></li>
            </ul>
        </nav>

        <h1>Zene részletek</h1>
        <p>Cim: {{ $zene['title'] }}</p>
        <p>Előadó: {{$zene['artist']}}</p>
        <p>Év: {{ $zene['year'] }}</p>
        <p><span class="badge text-bg-warning">{{ $zene['genre'] }}</span></p>
        <p>Leiírás: {{$zene['description']}}</p>
        <div class="text-center">
            <img src="{{ $zene['image'] }}" class="rounded" alt="{{ $zene['title'] }}" width=300 height=300 class="img-rounded">
        </div>
        <h2>Ehhez hasonló:</h2>
     
            @foreach ($hasonloMüfaj as $id => $z)
              <a href="{{ route('zene.show', $id) }}"><img src="{{ $z['image'] }}" class="rounded" alt="{{ $z['title'] }}" width=200 height=200 class="img-rounded"></a>
            @endforeach



    </div>
@endsection