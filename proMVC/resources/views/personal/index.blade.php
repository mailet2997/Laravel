@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Registro de Personal</h1>

    {{-- Botón visible solo si el rol es Administrador --}}
    @if($role == "Administrador")
        <a href="{{ route('personal.create') }}" class="btn btn-primary mb-3">+ Nuevo Personal</a>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cargo</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tablaPersonal">
            @foreach($personales as $p)
                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->apellido }}</td>
                    <td>{{ $p->cargo }}</td>
                    <td>{{ $p->email }}</td>
                    <td>
                        {{-- Acciones visibles solo si es Administrador --}}
                        @if($role == "Administrador")
                            <a href="{{ route('personal.edit', $p->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('personal.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                            </form>
                        @endif

                        {{-- Ver siempre visible (Administrador y Consultante) --}}
                        <a href="{{ route('personal.show', $p->id) }}" class="btn btn-info btn-sm">Ver</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
// Ejemplo DOM con JavaScript: resaltar filas al pasar mouse
document.querySelectorAll("#tablaPersonal tr").forEach(row => {
    row.addEventListener("mouseover", () => {
        row.style.backgroundColor = "#f2f2f2";
    });
    row.addEventListener("mouseout", () => {
        row.style.backgroundColor = "white";
    });
});
</script>
@endsection
