@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
<div class="contact-container">
    <h1>Contáctame</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <form action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div>
            <label>Nombre:</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>
        <div>
            <label>Mensaje:</label>
            <textarea name="message">{{ old('message') }}</textarea>
        </div>
        <button type="submit">Enviar</button>
    </form>
</div>
@endsection