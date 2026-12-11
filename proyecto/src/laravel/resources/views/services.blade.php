@extends('landing.layouts.landing')
@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Toledo" image="toledo.jpg">
    <p><b>Precio:</b> 239€<br>
    <b>Dias: </b> 3 Dias
<br><i> <a href="https://es.wikipedia.org/wiki/Toledo"> Mas informacion</a></i></p>
</x-card>

<x-card title="Leon" image="leon.jpg">
    <p><b>Precio:</b> 312€<br>
    <b>Dias: </b> 5 Dias
<br><i> <a href="https://es.wikipedia.org/wiki/Leon"> Mas informacion</a></i></p>
</x-card>

<x-card title="Soria" image="soria.jpg">
    <p><b>Precio:</b> 456€<br>
    <b>Dias: </b> 6 Dias
<br><i> <a href="https://es.wikipedia.org/wiki/Soria"> Mas informacion</a></i></p>
</x-card>
@endsection