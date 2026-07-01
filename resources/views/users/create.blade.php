<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer utilisateur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-xl font-bold mb-4">Créer un utilisateur</h1>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Nom"
               class="w-full border p-2 rounded">

        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2 rounded">

         <select name="role" class="w-full border p-2 rounded">
             <option value="caissier">Caissier</option>
             <option value="admin">Administrateur</option>
         </select>

         <input type="password" name="password" placeholder="Mot de passe"
             class="w-full border p-2 rounded">

         <input type="password" name="password_confirmation" placeholder="Confirmation du mot de passe"
             class="w-full border p-2 rounded">

        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full hover:bg-blue-700">
            Créer
        </button>
    </form>

</div>

</body>
</html>
