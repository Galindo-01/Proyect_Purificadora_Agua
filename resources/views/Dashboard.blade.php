<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

<div class="row">
  @foreach ($card as $card)
    <div class="col-sm-6 mb-3 mb-sm-0">
      <div class="card">
        <div class="card-body">
          <p class="card-text">$card [titulo]</p>
          <a href="$card ['color']" class="btn btn-primary">$card ['valor']</a>
        </div>
        @if ($card['nota'])
          <p class="card-text">$card['nota']</p>
        @endif
      </div>
    </div>
  @endforeach

 <div class="row">
 <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Total de clientes</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $clientes }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Total de pedidos</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $pedidos }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Pedidos pendientes</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $pendientes }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Pedidos en distribución</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $distribucion }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Ingresos recibidos</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ number_format($ingresos, 2) }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Saldo pendiente</h5>
        <div class="card-body">
          <p class="fs-3 fw-bold mb-0">{{ number_format($saldo, 2) }}</p>
        </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Productos activos</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $productos_activos }}</p>
      </div>
    </div>
  </div>

  <div class="col-md-3 mb-3">
    <div class="card">
      <h5 class="card-header">Productos con stock disponible</h5>
      <div class="card-body">
        <p class="fs-3 fw-bold mb-0">{{ $productos }}</p> 
      </div>
    </div>
  </div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="card">
  <div class="card-header">ingresos</div>
  <div class="card-body">
    <canvas id="ingresos"></canvas> 
  </div>
</div>

<div class="card">
  <div class="card-header">Pedido_Estado</div>
  <div class="card-body">
    <canvas id="Pedido_Estado"></canvas> 
  </div>
</div>

div class="card">
  <div class="card-header">pedido_mes</div>
  <div class="card-body">
    <canvas id="mes"></canvas> 
  </div>
</div>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const ctx = document.getElementById('pedido_mes');
      new Chart(ctx, {
          type:'bar',
          data:{
            labels:['labels'],
            datasets: [{
              Label: 'Pedido',
              data: ['valores'],
              backgroundColor:'rgba(86, 100, 7, 0.9)'
            }]
          },
          options: {
            responsive:true
          }
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const ctx = document.getElementById('ingresos');
      new Chart(ctx, {
          type:'line',
          data:{
            labels:['labels'],
            datasets: [{
              label: 'Valores',
              data: [12, 19, 8, 15],
              backgroundColor:'rgba(14, 216, 74, 0.9)'
            }]
          },
          options: {
            responsive:true
          }
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const ctx = document.getElementById('Pedido_Estado');
      new Chart(ctx, {
          type:'doughnut',
          data:{
            labels:['labels'],
            datasets: [{
              label: 'Valores',
              data: [12, 19, 8, 15],
              backgroundColor:'rgba(47, 11, 146, 0.9)'
            }]
          },
          options: {
            responsive:true
          }
      });
    });
  </script>

  

  <div class="col-md-6 mb-3">
    <div class="card">
      <div class="card-header">Cinco clientes con más pedidos</div>
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Cliente</th>
                <th>Pedidos</th>
              </tr>
            </thead>
              <tbody>
                  @foreach ($top_clientes as $cliente)
                    <tr>
                      <td>{{ $cliente->nombre_empresa ?: $cliente->nombre }}</td>
                      <td>{{ $cliente->pedidos_count }}</td>
                    </tr>
                  @endforeach
              </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<div class="row">
  <div class="col-sm-6 mb-3 mb-sm-0">
    <div class="table-reponsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-primary">
          <tr>
            <th>cliente</th>
            <th>fecha</th>
            <th>total</th>
            <th>estado</th>
          </tr>
        </thead>
        </tbody>
          @foreach ($pedidos as $pedido)
            <tr>
              <td>
                <tr>{{$pedido->cliente->nombre_empresa}}</tr>
                <tr>{{$pedido->fecha}}</tr>
                <tr>{{$pedido->total}}</tr> 
                <tr>{{$pedido->estado}}</tr>
              </td>
            </tr>
          @endforeach
      </tab>
    </div>
  </div>
  

</x-app-layout>