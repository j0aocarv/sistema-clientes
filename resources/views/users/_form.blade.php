<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Nome</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
    </div>

    @if (!isset($user) || !$user)
    <div>
        <label class="block text-sm font-medium text-gray-700">Senha</label>
        <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
    </div>
    @else
    <div>
        <label class="block text-sm font-medium text-gray-700">Senha (deixe em branco para não alterar)</label>
        <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    </div>
    @endif

    <div>
        <label class="block text-sm font-medium text-gray-700">Perfil</label>
        <select name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="user" {{ old('role', $user->role ?? '') === 'user' ? 'selected' : '' }}>Usuário</option>
            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Administrador</option>
        </select>
    </div>
</div>
