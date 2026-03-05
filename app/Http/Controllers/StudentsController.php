<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AnimeController extends Controller {
    
    // Cargar lista de animes
    public function index() {
        $user = (Auth::check()) ? Auth::user()->user : "";

        return Inertia::render("Index", [
            "api" => 0,
            "query" => "",
            "type" => "anime",
            "userName" => $user,
        ]);
    }

}