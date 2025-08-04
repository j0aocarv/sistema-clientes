@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Recebimentos</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <select name="cliente_id" class="form-select">
                    <option value="">Filtrar por cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nome }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}" placeholder="Data início">
            </div>
            <div class="col-md-3">
                <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}" placeholder="Data fim">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>
    </form>

    <a href="{{ route('recebimentos.create') }}" class="btn btn-success mb-3">Novo Recebimento</a>

    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Venda</th>
                <th>Data Recebimento</th>
                <th>Valor Recebido</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recebimentos as $rec)
                <tr>
                    <td>{{ $rec->id }}</td>
                    <td>{{ $rec->venda->cliente->nome }}</td>
                    <td>{{ $rec->venda->id }}</td>
                    <td>{{ $rec->data_recebimento->format('d/m/Y') }}</td>
                    <td>R$ {{ number_format($rec->valor_recebido, 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('recebimentos.edit', $rec) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('recebimentos.destroy', $rec) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este recebimento?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Nenhum recebimento encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $recebimentos->withQueryString()->links() }}
</div>
@endsection
