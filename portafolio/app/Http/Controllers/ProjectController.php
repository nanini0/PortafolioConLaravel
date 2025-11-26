<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(){
        $project = [
            'id'=>1,
            'title'=>'Primer Proyecto',
            'descripcion'=>'Tienda',
            'image'=>'ecommerce.jpg'
        ];

        return view('proyectos.index',compact('project'));
    }
    public function show($id){
        

        $project = [
            'id'=>$id,
            'title'=>'Primer Proyecto',
            'descripcion'=>'Tienda',
            'image'=>'ecommerce.jpg'
        ];

        return view('proyectos.show',compact('project'));
    }
}
