<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zene extends Model
{
    public static function getZene() {
        return [
            1 => [
        'title' => 'Memento',
        'artist' => 'Azahriah',
        'year' => 2023,
        'genre' => 'pop',
        'description' => 'Azahriah első igazán nagy szóló albuma rengeteg jó zenével.',
        'image' => 'https://i.ytimg.com/vi/cgpVf_oEDkg/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLBT_6H93izfphslZN8PTlplf_2QTQ'
    ],
    2 => [
        'title' => 'Thriller',
        'artist' => 'Michael Jackson',
        'year' => 1982,
        'genre' => 'pop',
        'description' => 'Mindenki ismeri a pop királyát, ez a legnébszerübb albuma.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/5/55/Michael_Jackson_-_Thriller.png'
    ],
    3 => [
        'title' => 'The Turnaround',
        'artist' => 'Hank Mobley',
        'year' => 1965,
        'genre' => 'jazz',
        'description' => 'Hallgasd meg Hank Mobley nagyságának teljes skáláját: gyönyörűen lágy tenorszaxofon hangjától földszínű, bluesos jajveszékeléséig, kifejezőképességeinek teljes skálája megtalálható ezen a gyönyörű albumon.',
        'image' => 'http://www.copertinedvd.org/copertine-cd-file/H/hank_mobley_-_the_turnaround_-_front.jpg'
    ],


    4 => [
        'title' => 'The Joshua Tree',
        'artist' => 'U2',
        'year' => 1987,
        'genre' => 'rock',
        'description' => 'A U2 ikonikus albuma, amely megváltoztatta a modern rock hangzását.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/6/6b/The_Joshua_Tree.png'
    ],
    5 => [
        'title' => 'Appetite for Destruction',
        'artist' => 'Guns N’ Roses',
        'year' => 1987,
        'genre' => 'rock',
        'description' => 'A Guns N’ Roses debütáló albuma, tele energiával és klasszikusokkal.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/8/8b/Appetitefordestruction.jpg'
    ],
    6 => [
        'title' => 'Born in the U.S.A.',
        'artist' => 'Bruce Springsteen',
        'year' => 1984,
        'genre' => 'rock',
        'description' => 'Springsteen legismertebb albuma, a munkásosztály himnusza.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/3/31/BruceBorn1984.JPG'
    ],


    7 => [
        'title' => 'Arcon Köplek',
        'artist' => 'Béla & Pista',
        'year' => 2014,
        'genre' => 'pop',
        'description' => 'Magyarország második himnusza, ikonikus és egyszerre kort meghatározó dal',
        'image' => 'https://i.ytimg.com/vi/iHLKKfifx1k/maxresdefault.jpg'
    ],
    8 => [
        'title' => 'Graceland',
        'artist' => 'Paul Simon',
        'year' => 1986,
        'genre' => 'pop',
        'description' => 'Paul Simon világzenei hatásokkal teli albuma, amely új korszakot nyitott a popban.',
        'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/Graceland_cover_-_Paul_Simon.jpg'
    ],
    9 => [
        'title' => 'Rio',
        'artist' => 'Duran Duran',
        'year' => 1982,
        'genre' => 'pop',
        'description' => 'Az újhullám és szintipop egyik csúcsa, amely a ’80-as évek stílusát határozta meg.',
        'image' => 'https://muzikercdn.com/uploads/products/17836/1783637/thumb_large_d_gallery_bb4a6000.jpg'
    ],

    10 => [
        'title' => 'A Love Supreme',
        'artist' => 'John Coltrane',
        'year' => 1965,
        'genre' => 'jazz',
        'description' => 'Coltrane spirituális mesterműve, amely a modern jazz egyik csúcspontja.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/9/9a/John_Coltrane_-_A_Love_Supreme.jpg'
    ],
    11 => [
        'title' => 'Time Out',
        'artist' => 'The Dave Brubeck Quartet',
        'year' => 1959,
        'genre' => 'jazz',
        'description' => 'A jazz egyik leginnovatívabb albuma, rajta a híres “Take Five”-val.',
        'image' => 'https://upload.wikimedia.org/wikipedia/en/e/e5/Time_out_album_cover.jpg'
    ],
    12 => [
        'title' => 'The Sidewinder',
        'artist' => 'Lee Morgan',
        'year' => 1963,
        'genre' => 'jazz',
        'description' => 'A virágzó soul jazz színtér egyik zászlóvivőjére Lee Morgan személyében talált.',
        'image' => 'http://ecx.images-amazon.com/images/I/71l1gURK%2BOL._SL1300_.jpg'
    ]
    ];
}
}



