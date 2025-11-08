@extends('VLayout.master')

@section('title', 'Docentes')

@section('content')
    <div class="card shadow-sm p-3">
        <h2 class="mb-3">Listado de Docentes (primeros 50)</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>RUN</th>
                    <th>Nombre Completo</th>
                    <th>Género</th>
                    <th>Establecimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($docentes as $d)
                    <tr>
                        <td>{{ $d->id }}</td>
                        <td>{{ $d->DOC_RUN }}-{{ $d->DOC_DV }}</td>
                        <td>{{ $d->DOC_NOMBRE }} {{ $d->DOC_PATERNO }} {{ $d->DOC_MATERNO }}</td>
                        <td>{{ $d->DOC_GENERO }}</td>
                        <td>{{ $d->NOMBRE_ESTA }}</td>
                        <td>{{ $d->ESTADO_IDONEIDAD }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
