<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateurs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Liste des utilisateurs</h1>

        <a href="{{ route('users.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Ajouter
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Rôle</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach ($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">
                        <form action="{{ route('users.update.role', $user) }}" method="POST" class="flex gap-2 items-center">
                            @csrf
                            <select name="role" class="border p-1 rounded text-sm">
                                <option value="caissier" {{ $user->role === 'caissier' ? 'selected' : '' }}>Caissier</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <button class="bg-gray-600 text-white px-2 py-1 rounded text-sm">OK</button>
                        </form>
                    </td>

                    <td class="p-3 flex gap-2">
                        <a href="{{ route('users.edit', $user) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Modifier
                        </a>

                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
