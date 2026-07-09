<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier utilisateur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-xl font-bold mb-4">Modifier utilisateur</h1>

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $user->name }}"
               class="w-full border p-2 rounded">

        <input type="email" name="email" value="{{ $user->email }}"
               class="w-full border p-2 rounded">

         <select name="role" class="w-full border p-2 rounded">
             <option value="caissier" {{ $user->role === 'caissier' ? 'selected' : '' }}>Caissier</option>
             <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
         </select>

         <input type="password" name="password" placeholder="Nouveau mot de passe (laisser vide pour conserver)"
             class="w-full border p-2 rounded">

         <input type="password" name="password_confirmation" placeholder="Confirmation du mot de passe"
             class="w-full border p-2 rounded">

        <button class="bg-green-600 text-white px-4 py-2 rounded w-full hover:bg-green-700">
            Mettre à jour
        </button>
    </form>

</div>

</body>
</html>
