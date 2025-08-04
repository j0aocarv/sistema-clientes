@extends('layouts.app')

@section('content')
<div class="container text-white">
    <h1 class="mb-4 text-white">Dashboard</h1>

    <div class="row gy-4">
        <div class="col-md-3">
            <div class="card bg-dark text-center p-3">
                <h5 class="text-white">Clientes</h5>
                <p class="fs-2 text-white">{{ $totalClientes }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark text-center p-3">
                <h5 class="text-white">Total Vendas</h5>
                <p class="fs-2 text-white">R$ {{ number_format($totalVendas, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark text-center p-3">
                <h5 class="text-white">Total Recebido</h5>
                <p class="fs-2 text-white">R$ {{ number_format($totalRecebido, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark text-center p-3">
                <h5 class="text-white">Valor Pendente</h5>
                <p class="fs-2 text-white">R$ {{ number_format($valorPendente, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
