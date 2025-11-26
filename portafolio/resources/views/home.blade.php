@extends('layouts.app')
@section('styles')
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endsection
@section('title', 'Inicio - Mi Portafolio')

@section('content')
<section>
    <article>
        <div class="Hero">
            <h2>Alvaro Robles Aburto</h2>
            <p>Programador Fullstack especializado en Backend. 
                Me llamo Alvaro Robles Aburto y me defino por mi pasión por la programación y
                 la construcción de sistemas. Si bien poseo competencias en el desarrollo Frontend,
                  es en el Backend donde mis habilidades técnicas brillan con mayor fuerza. Más allá del código, 
                  valoro profundamente la colaboración efectiva, soy un team player proactivo con una fuerte comprensión y 
                  capacidad de análisis grupal, siempre buscando la sinergia perfecta en cada proyecto. La programación no es solo mi trabajo, 
                  es mi vocación.</p>
        </div>

        <div class="Hero">
            <img src="{{ asset('images/hero-image.jpg') }} " 
         alt="Mi foto" >
        </div>
    </article>
    <div>

    </div>
</section>
<hr>
<section>
    <h4>aqui carruserl de proyectos destacados</h4>
</section>

@endsection