@extends('layouts.app')
@section('styles')
<link href="{{ asset('css/proyectos.css') }}" rel="stylesheet">
@endsection
@section('Proyectos', 'Inicio - Mi Portafolio')

@section('content')
<section>

   <!-- foreach ($project as $projects)-->
    <div class="project-card">
        <h3>{{ $project['title'] }}</h3>
        <p>{{ $project['descripcion'] }}</p>
    </div>
   <!-- endforeach -->

</section>
@endsection