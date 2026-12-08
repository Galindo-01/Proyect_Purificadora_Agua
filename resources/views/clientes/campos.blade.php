<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $cliente?->nombre) }}">
</div>
<div class="mb-3">
  <label class="form-label">Tipo de cliente</label>
  <select name="tipo_cliente" class="form-select">
    @foreach(['Persona', 'Empresa'] as $t)
      <option value="{{ $t }}" @selected(old('tipo_cliente', $cliente?->tipo_cliente) == $t)>{{ $t }}</option>
    @endforeach
  </select>
</div>
<div class="mb-3">
  <label class="form-label">Identidad</label>
  <input type="text" name="identidad" class="form-control" value="{{ old('identidad', $cliente?->identidad) }}">
</div>
<div class="mb-3">
  <label class="form-label">Telefono</label>
  <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente?->telefono) }}">
</div>
<div class="mb-3">
  <label class="form-label">Correo electronico</label>
  <input type="email" name="correo_electronico" class="form-control" value="{{ old('correo_electronico', $cliente?->correo_electronico) }}">
</div>
<div class="mb-3">
  <label class="form-label">Direccion</label>
  <textarea name="direccion" class="form-control" rows="2">{{ old('direccion', $cliente?->direccion) }}</textarea>
</div>
<div class="mb-3">
  <label class="form-label">Nombre de la empresa (solo si es Empresa)</label>
  <input type="text" name="nombre_empresa" class="form-control" value="{{ old('nombre_empresa', $cliente?->nombre_empresa) }}">
</div>
<div class="mb-3">
  <label class="form-label">Estado</label>
  <select name="estado" class="form-select">
    <option value="1" @selected(old('estado', $cliente?->estado ?? 1) == 1)>Activo</option>
    <option value="0" @selected(old('estado', $cliente?->estado ?? 1) == 0)>Inactivo</option>
  </select>
</div>
