<?php 

namespace App\Models;

use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // menuju ke UserFactory.php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model{
    // public static function all(){
    //     return [
    //     [
    //         'id' => 1,
    //         'title' => 'Article 1',
    //         'author' => 'Sanditiya Kristian S',
    //         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Sint dolore nihil labore dolorum est voluptates enim facilis laboriosam unde quae. Laborum obcaecati dicta, facilis cum vel esse nemo necessitatibus ducimus? Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur autem, delectus dolorem sint in voluptate laboriosam rem minus ea incidunt iusto totam iure dolor assumenda ut. Minima ipsam error corporis?'
    //     ],
    //     [
    //         'id' => 2,
    //         'title' => 'Article 2',
    //         'author' => 'Sanditiya Kristian S',
    //         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora cumque deleniti magni vero ipsam recusandae quo repudiandae doloremque aliquam? Quasi voluptatum, expedita minus in hic dolorum excepturi molestiae eos quia?Neque ut, quis cum odit similique vero libero magni? Tenetur molestias nemo, repellendus dolor nobis nostrum? Tenetur perspiciatis tempore in ad tempora, accusamus exercitationem esse quam voluptatem laudantium minima unde.'
    //     ]
    //     ];
    // }

    // public static function find($id): array{ // tambahan array ini untuk memastikan data yang dikirim itu array dan juga menunjukkan lebih spesifik bugsnya
        
        // tanpa : array
        // $found = Arr::first(static::all(), function($post) use ($id){
        //     return $post['id'] == $id;
        // if (! $found){
        //     abort(404);
        // }
        // return $found;
        
        // pakai arrow function
    //     $found = Arr::first(static::all(), fn($post) => $post['id'] == $id);

    //     if (! $found){
    //         abort(404);
    //     }

    //     return $found;
    // }


    // kalau misalkan nama tabelnya itu bukan default alias posts (nama class Post) maka bisa ditambahkan ini
    // protected $table = 'namaTabel';
    use HasFactory; // menuju ke UserFactory.php

    // untuk bisa input data pakai terminal
    protected $fillable = ['title', 'author', 'description'];

    // untuk melakukan track post ke user. lihat eloquent relationship laravel
    public function author(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
?>