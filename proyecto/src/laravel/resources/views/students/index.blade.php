@extends('landing.layouts.landing')

@section('title', 'Estudiantes')

@section('header')
    <h1>Estudiantes</h1>
@endsection

@section('content')
    <h2>Listado de Estudiantes</h2>

    <p>Número de registros: {{ count($students) }}</p>

    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Apellidos</th>
                <th scope="col">Nombre</th>
                <th scope="col">Edad</th>
                <th scope="col">Fecha de matrícula</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->stu_id }}</td>
                    <td>{{ $student->stu_lastname }}</td>
                    <td>{{ $student->stu_firstname }}</td>
                    <td>{{ \Carbon\Carbon::parse($student->stu_birth_date)->age }}</td>
                    <td>{{ \Carbon\Carbon::parse($student->stu_enrollment_date)->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay estudiantes que cumplan el criterio</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection