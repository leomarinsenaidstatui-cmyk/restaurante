<?php

namespace App\Http\Controllers;

use App\Models\noticias;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\noticia;
use Illuminate\Support\Facades\View;


class JornalController extends Controller
{

    public function ver_noticias(Request $request)
    {
        $noticia = noticias::get()->all();
        return view('tabelanoticias')->with('noticias', $noticia);
    }
}

