@extends('layouts.app')

@section('content')
<h2 class="mb-3">Clientes</h2>

{{-- Buscador y filtros --}}
<div class="card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-4">
        <input type="text" name="buscar" class="form-control"
               placeholder="Buscar por nombre, identidad o empresa" value="{{ request('buscar') }}">
      </div>
      <div class="col-md-2">
        <select name="tipo_cliente" class="form-select">
          <option value="">Tipo: todos</option>
          <option value="Persona" @selected(request('tipo_cliente') == 'Persona')>Persona</option>
          <option value="Empresa" @selected(request('tipo_cliente') == 'Empresa')>Empresa</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="estado" class="form-select">
          <option value="">Estado: todos</option>
          <option value="1" @selected(request('estado') === '1')>Activo</option>
          <option value="0" @selected(request('estado') === '0')>Inactivo</option>
        </select>
      </div>
      <div class="col-md-2">
        <div class="form-check">
          <input type="checkbox" class="form-check-input" name="con_pedidos" value="1" id="cp" @checked(request('con_pedidos'))>
          <label for="cp" class="form-check-label">Solo con pedidos</label>
        </div>
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary">Filtrar</button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearCliente">Agregar cliente</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal: crear cliente --}}
<form action="{{ route('clientes.store') }}" method="POST">
  @csrf
  <div class="modal fade" id="crearCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5">Formulario clientes</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        @include('clientes.campos', ['cliente' => null])
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </div></div>
  </div>
</form>

{{-- Tabla --}}
<div class="card"><div class="card-body">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Id</th><th>Nombre</th><th>Tipo</th><th>Telefono</th>
        <th>Empresa</th><th>Pedidos</th><th>Estado</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
    @forelse($clientes as $cliente)
      <tr>
        <th>{{ $cliente->id }}</th>
        <td>{{ $cliente->nombre }}</td>
        <td>{{ $cliente->tipo_cliente }}</td>
        <td>{{ $cliente->telefono }}</td>
        <td>{{ $cliente->nombre_empresa }}</td>
        <td>{{ $cliente->pedidos_count }}</td>
        <td>{{ $cliente->estado ? 'Activo' : 'Inactivo' }}</td>
        <td>
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                  data-bs-target="#update{{ $cliente->id }}">Actualizar</button>

          {{-- Modal: editar (uno por cada fila) --}}
          <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal fade" id="update{{ $cliente->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5">Editar cliente</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  @include('clientes.campos', ['cliente' => $cliente])
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                  <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
              </div></div>
            </div>
          </form>

          <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Eliminar este cliente?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center">No hay clientes</td></tr>
    @endforelse
    </tbody>
  </table>
  {{ $clientes->links() }}
</div></div>
@endsection
