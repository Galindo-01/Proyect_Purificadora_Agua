<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto?->nombre) }}">
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Categoria</label>
    <input type="text" name="categoria" class="form-control" value="{{ old('categoria', $producto?->categoria) }}">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Capacidad (litros)</label>
    <input type="number" step="0.01" name="capacidad_litros" class="form-control" value="{{ old('capacidad_litros', $producto?->capacidad_litros) }}">
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Descripcion</label>
  <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $producto?->descripcion) }}</textarea>
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Precio de venta (L)</label>
    <input type="number" step="0.01" name="precio_venta" class="form-control" value="{{ old('precio_venta', $producto?->precio_venta) }}">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Costo de produccion (L)</label>
    <input type="number" step="0.01" name="costo_produccion" class="form-control" value="{{ old('costo_produccion', $producto?->costo_produccion) }}">
  </div>
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Existencia</label>
    <input type="number" name="existencia" class="form-control" value="{{ old('existencia', $producto?->existencia ?? 0) }}">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Stock minimo</label>
    <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', $producto?->stock_minimo ?? 0) }}">
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Estado</label>
  <select name="estado" class="form-select">
    <option value="1" @selected(old('estado', $producto?->estado ?? 1) == 1)>Activo</option>
    <option value="0" @selected(old('estado', $producto?->estado ?? 1) == 0)>Inactivo</option>
  </select>
</div>
