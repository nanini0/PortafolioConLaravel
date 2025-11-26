<!-- resources/views/contact/form.blade.php -->
@extends('layouts.app')

@section('title', 'Contacto - Mi Portafolio')

@section('content')
<div class="contact-container">
    <h1>Contáctame</h1>
    <p>¿Tienes un proyecto en mente? ¡Hablemos!</p>
    
    <!-- Mensaje de éxito -->
    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Mensaje de error general -->
    @if($errors->any())
        <div class="alert alert-error">
            ❌ Por favor corrige los errores en el formulario.
        </div>
    @endif

    <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
        @csrf
        
        <div class="form-group">
            <label for="name">Nombre completo *</label>
            <input type="text" id="name" name="name" 
                   value="{{ old('name') }}"
                   class="@error('name') error-field @enderror"
                   placeholder="Tu nombre">
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   class="@error('email') error-field @enderror"
                   placeholder="tu@email.com">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="message">Mensaje *</label>
            <textarea id="message" name="message" 
                      rows="6"
                      class="@error('message') error-field @enderror"
                      placeholder="Cuéntame sobre tu proyecto...">{{ old('message') }}</textarea>
            @error('message')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            📨 Enviar Mensaje
        </button>
    </form>
</div>
@endsection