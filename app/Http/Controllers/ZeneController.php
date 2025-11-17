<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zene;


class ZeneController extends Controller
{
    public function index() {
        $zenék = Zene::getZene();

        // return view('movies.index',
        // [
        //     'movies' => $movies
        // ]);
          
        $random = rand(1,count($zenék));

        $zene = $zenék[$random];

        $mufaj = collect($zenék)->pluck('genre')->unique()->values();
        return view('albums.index', compact('zenék', 'mufaj','zene', 'random'));
    }

    public function genre(string $slug,int $year = 0) {
        $zenék = Zene::getZene();

         // $filteredMovies = collect($movies)->filter(function ($movie) use ($slug) {
    //     //     return $movie['category'] === $slug;
    //     // });

    //     // vagy rövidebben:
        if($year === 0){
            $keresett = collect($zenék)->filter(fn($zene) => $zene['genre'] === $slug);
            }
        else{
            $keresett = collect($zenék)->filter(fn($zene) => $zene['genre'] === $slug and $zene['year'] === $year );
        }
    //     // ellenőrzés:
        if ($keresett->isEmpty()) {
             abort(404, "Invalid category: $slug");
        }

         return view("albums.genre", compact('keresett', 'slug', 'year'));
    }

    public function show(int $id) {
        $zenék = Zene::getZene();

        if (!array_key_exists($id, $zenék)) {
            abort(404, "Movie not found with ID: $id");
        }

        $zene = $zenék[$id];

        $previousId = ($id > 1) ? $id - 1 : count($zenék);

        $nextId = ($id < count($zenék) - 1) ? $id + 1 : 1;

        // filmajánló: azonos kategóriájú filmek közül maximum 3 ajánlás
        $hasonloMüfaj = collect($zenék)
       ->filter(fn($m, $key) => $m['genre'] === $zene['genre'] && $key != $id)->take(3);

        return view("albums.show", compact('zene', 'id', 'previousId', 'nextId', 'hasonloMüfaj'));
    }
}
