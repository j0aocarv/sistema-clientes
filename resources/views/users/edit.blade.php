@extends('layouts.app')

@section('content')
<div class="container mt-5 text-light">
    <h2>Editar Usuário</h2>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Nova Senha (opcional)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar Nova Senha</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Função</label>
            <select name="role" class="form-select" required>
                <option value="user" @selected($user->role === 'user')>Usuário</option>
                <option value="admin" @selected($user->role === 'admin')>Administrador</option>
            </select>
        </div>

        <button class="btn btn-primary">Atualizar</button>
    </form>
</div>
@endsection
