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

  <div class="card">
  <div class="card-header">Pedido_Mes</div>
  <div class="card-body">
    <canvas id="Pedido_Mes"></canvas> 
  </div>
</div>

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

<div class="card">
  <div class="card-header">Productos_Mas_Vendidos</div>
  <div class="card-body">
    <canvas id="Productos_Mas_vendidos"></canvas> 
  </div>
</div>
</x-app-layout>