<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Reserva;

class ReservaController extends Controller
{
        public function ver_noticias(Request $request)
    {
        $reserva = Reserva::get()->all();
        return view('tabelanoticias')->with('reservas', $reserva);
    }

 public function salva_formulario(Request $request)
    {
        $reserva = new Reserva();
        $reserva->name = $request->input('name');
        $reserva->email = $request->input('email');
        $reserva->phone = $request->input('phone');
        $reserva->guests = $request->input('guests');
        $reserva->date = $request->input('date');
        $reserva->time = $request->input('time');
        $reserva->note = $request->input('note');
        $reserva->save();

       // dd($reserva);

        return redirect('/reservas')->with('success', 'Reserva cadastrada com sucesso!');
    }

     public function visualiza_formulario($id)
    {
        $reserva = Reserva::find($id);

        return view('formulario_visualizar')->with('reserva', $reserva);

    }



    public function formulario_alterar($id)
    {
        $reserva = Reserva::find($id);

        return view('altera_formulario')->with('reserva', $reserva);

    }


    public function muda_formulario(Request $request)
    {
      $reserva = new Reserva();
        $reserva->name = $request->input('name');
        $reserva->email = $request->input('email');
        $reserva->phone = $request->input('phone');
        $reserva->guests = $request->input('guests');
        $reserva->date = $request->input('date');
        $reserva->time = $request->input('time');
        $reserva->note = $request->input('note');
        $reserva->save();

        return redirect('/formulario');
    }



    public function formulario_deletar($id)
    {
        $reserva = Reserva::find($id);

        return view('deleta_formulario')->with('reserva', $reserva);

    }

    public function deleta(Request $request)
    {
        Reserva::where('id', $request->id)->delete();

      
        return redirect('/paris6');
    }

}





