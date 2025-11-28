<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // Aquí puedes enviar correo real si configuras MAIL_ en .env
        Mail::raw(
            "Mensaje de: {$request->name}\nCorreo: {$request->email}\nMensaje: {$request->message}",
            function ($msg) {
                $msg->to('tucorreo@ejemplo.com')->subject('Nuevo mensaje desde Yoguis');
            }
        );

        return back()->with('success', '¡Mensaje enviado con éxito! Pronto te contactaremos.');
    }
}
