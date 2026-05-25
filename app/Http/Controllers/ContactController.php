<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact.show');
    }

    public function store(Request $request)
    {
        if (! empty($request->input('website'))) {
            return back()->with('status', 'Mensaje enviado.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'captcha' => ['required', 'captcha'],
        ], [
            'captcha.required' => 'Debes ingresar el código de verificación.',
            'captcha.captcha' => 'El código de verificación es incorrecto.',
        ]);

        Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'ip' => $request->ip(),
        ]);

        return back()->with('status', 'Tu mensaje fue enviado correctamente.');
    }
}
