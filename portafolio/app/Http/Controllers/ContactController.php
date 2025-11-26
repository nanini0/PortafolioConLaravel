<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;  
use App\Mail\ContactFormMail;         

class ContactController extends Controller
{
    public function showForm(){
        return view('contacto.form');
    }
    
    public function sendForm(Request $request){
        // 1. Validar datos
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email',    
            'message' => 'required|min:10|max:1000'
        ]);
        
        
        Mail::to('ggizipizia16@gmail.com')->send(new ContactFormMail($validated));
                   
      
        
      
        return redirect()->route('contact.show')
                         ->with('success', '¡Mensaje enviado! Te contactaré pronto.');
    }
}
