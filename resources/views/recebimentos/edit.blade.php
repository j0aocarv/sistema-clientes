@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Recebimento #{{ $recebimento->id }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('recebimentos.update', $recebimento) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="venda_id" class="form-label">Venda</label>
            <select name="venda_id" id="venda_id" class="form-select" required>
                <option value="">Selecione a venda</option>
                @foreach($vendas as $venda)
                    <option value="{{ $venda->id }}" {{ (old('venda_id', $recebimento->venda_id) == $venda->id) ? 'selected' : '' }}>
                        #{{ $venda->id }} - {{ $venda->cliente->nome }} - R$ {{ number_format($venda->valor_total, 2, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="data_recebimento" class="form-label">Data do Recebimento</label>
            <input type="date" name="data_recebimento" id="data_recebimento" class="form-control" value="{{ old('data_recebimento', $recebimento->data_recebimento->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label for="valor_recebido" class="form-label">Valor Recebido</label>
            <input type="number" step="0.01" min="0" name="valor_recebido" id="valor_recebido" class="form-control" value="{{ old('valor_recebido', $recebimento->valor_recebido) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('recebimentos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
