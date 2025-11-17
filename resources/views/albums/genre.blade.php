@extends('layout')

@section('content')

<h1>Keresett müfaj zenéi (Müfaj: {{ $slug }})</h1>

<ul>
    @foreach ($keresett as $z)
        <li>{{ $z["title"] }} ({{ $z["year"] }})</li>
        <img src="{{ $z['image'] }}" class="rounded" alt="{{ $z['title'] }}" width=200 height=200 class="img-rounded">
    @endforeach
</ul>
@endsection
