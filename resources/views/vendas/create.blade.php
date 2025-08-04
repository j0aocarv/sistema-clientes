@extends('layouts.app')

@section('content')
<div class="container text-white">
    <h1 class="mb-4">Nova Venda</h1>

    <form action="{{ route('vendas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Data da Venda</label>
            <input type="date" name="data_venda" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Valor Total</label>
            <input type="number" name="valor_total" step="0.01" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('vendas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
