<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    //Megjelnít egy darab filmet
    public function show($movie_id){
        $movie = Movie::find($movie_id);
        return response()->json($movie);
    }

    //összes film
    public function index(){
        $movies = Movie::all();
        return response()->json($movies);
    }

    //új film
    public function store(Request $req){
        $movie = Movie::create($req->all());
        return response()->json($movie);
    }

    //film módosítása
    public function update($movie_id, Request $req){
        $movie = Movie::find($movie_id);
        if($movie){
            $movie->original_title = $req->original_title;
            $movie->release_year = $req->release_year;
            $movie->is_oscar = $req->is_oscar;
            $movie->premier_at = $req->premier_at;
            $movie->save();
            return response()->json($movie);
        }
        $data['msg'] = "Nincs ilyen film";
        return response()->json($data,201);
    }

    //film törlése
    public function destroy($movie_id){
        $movie = Movie::find($movie_id);
        if($movie){
            $movie->delete();
            return response()->json(["msg" => "Törlés sikeres"]);
        }
        return response()->json(["msg" => "Nincs ilyen film"]);
    }

}
