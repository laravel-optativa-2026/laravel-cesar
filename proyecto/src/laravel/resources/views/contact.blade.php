@extends('landing.layouts.landing')
@section('title', 'Servicios')

@section('header')
    <h1>Contact</h1>
@endsection

@section('content')
    <img
        class="cover-image"
        src="{{ asset('assets/images/mapa.jpg') }}"
        alt="Imagen de portada de la empresa"
    >
    
        
        <ul class="contact-list">
            <li><strong>Telefono:</strong> 456 98 98 38 </li>
            <li><strong>Email: </strong> Charlie_sheen@hotmali.com</li>
            <li><strong>Dirección: </strong> 23422 Malibu Colony Rd, Malibu, CA 90265</li>
        </ul>

    
@endsection