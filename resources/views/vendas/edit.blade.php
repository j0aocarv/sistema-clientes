@extends('layouts.app')

@section('content')
<div class="container text-white">
    <h1 class="mb-4">Editar Venda</h1>

    <form action="{{ route('vendas.update', $venda) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ $cliente->id == $venda->cliente_id ? 'selected' : '' }}>
                        {{ $cliente->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Data da Venda</label>
            <input type="date" name="data_venda" value="{{ $venda->data_venda }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Valor Total</label>
            <input type="number" name="valor_total" step="0.01" value="{{ $venda->valor_total }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('vendas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
