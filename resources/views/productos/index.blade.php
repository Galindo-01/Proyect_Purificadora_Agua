@extends('layouts.app')

@section('content')
<h2 class="mb-3">Productos</h2>

{{-- Buscador y filtros --}}
<div class="card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre" value="{{ request('buscar') }}">
      </div>
      <div class="col-md-2">
        <select name="categoria" class="form-select">
          <option value="">Categoria: todas</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat }}" @selected(request('categoria') == $cat)>{{ $cat }}</option>
          @endforeach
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
        <select name="orden" class="form-select">
          <option value="">Orden: nombre</option>
          <option value="precio" @selected(request('orden') == 'precio')>Orden: precio</option>
        </select>
      </div>
      <div class="col-md-1">
        <div class="form-check">
          <input type="checkbox" class="form-check-input" name="stock_bajo" value="1" id="sb" @checked(request('stock_bajo'))>
          <label for="sb" class="form-check-label small">Stock bajo</label>
        </div>
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary">Filtrar</button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearProducto">Agregar producto</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal: crear --}}
<form action="{{ route('productos.store') }}" method="POST">
  @csrf
  <div class="modal fade" id="crearProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5">Formulario productos</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        @include('productos.campos', ['producto' => null])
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
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Id</th><th>Nombre</th><th>Categoria</th><th>Capacidad</th>
        <th>Precio</th><th>Existencia</th><th>Stock min.</th><th>Estado</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
    @forelse($productos as $producto)
      <tr class="{{ $producto->existencia <= $producto->stock_minimo ? 'table-warning' : '' }}">
        <th>{{ $producto->id }}</th>
        <td>{{ $producto->nombre }}</td>
        <td>{{ $producto->categoria }}</td>
        <td>{{ $producto->capacidad_litros }} L</td>
        <td>L {{ number_format($producto->precio_venta, 2) }}</td>
        <td>
          {{ $producto->existencia }}
          @if($producto->existencia <= $producto->stock_minimo)
            <span class="badge text-bg-danger">Bajo</span>
          @endif
        </td>
        <td>{{ $producto->stock_minimo }}</td>
        <td>{{ $producto->estado ? 'Activo' : 'Inactivo' }}</td>
        <td>
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                  data-bs-target="#update{{ $producto->id }}">Actualizar</button>

          {{-- Modal: editar --}}
          <form action="{{ route('productos.update', $producto->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal fade" id="update{{ $producto->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg"><div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5">Editar producto</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  @include('productos.campos', ['producto' => $producto])
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                  <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
              </div></div>
            </div>
          </form>

          <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Eliminar este producto?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="9" class="text-center">No hay productos</td></tr>
    @endforelse
    </tbody>
  </table>
  {{ $productos->links() }}
</div></div>
@endsection
