@extends('admin.layout')

@section('page_title', 'Caisse (POS)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg h-[calc(100vh-120px)]">
        <!-- Produits Section -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-md flex flex-col">
            <div class="p-lg border-b border-slate-200">
                <h2 class="text-lg font-bold text-slate-900 mb-md">Ajouter des produits</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-sm">
                            Produit
                        </label>
                        <select id="produit-select" class="w-full px-md py-sm rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Choisir un produit</option>
                            @foreach ($produits as $produit)
                                <option value="{{ $produit->id }}" data-prix="{{ $produit->prix_vente }}" data-stock="{{ $produit->stock }}">
                                    {{ $produit->nom }} — {{ number_format($produit->prix_vente, 2, ',', ' ') }} € (stock: {{ $produit->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-sm">
                            Quantité
                        </label>
                        <input id="quantite" type="number" min="1" value="1" class="w-full px-md py-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
                <div class="mt-md">
                    <label class="block text-sm font-medium text-slate-700 mb-sm">
                        Remise (€)
                    </label>
                    <input id="remise" type="number" step="0.01" min="0" value="0" class="w-full px-md py-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <button type="button" id="ajouter-ligne" class="w-full mt-md px-md py-sm bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition">
                    + Ajouter au panier
                </button>
            </div>

            <!-- Panier -->
            <div class="flex-1 overflow-y-auto p-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-300 text-left">
                                <th class="pb-sm font-bold text-slate-900">Produit</th>
                                <th class="pb-sm font-bold text-slate-900 text-right">Qté</th>
                                <th class="pb-sm font-bold text-slate-900 text-right">P.U.</th>
                                <th class="pb-sm font-bold text-slate-900 text-right">Total</th>
                                <th class="pb-sm font-bold text-slate-900 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="lignes-table" class="divide-y divide-slate-200">
                            <!-- Les produits ajoutés vont ici -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Résumé & Totaux -->
        <div class="lg:col-span-1 flex flex-col gap-lg">
            <!-- Client Section -->
            <div class="bg-white rounded-xl shadow-md p-lg">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-md">Infos vente</h3>
                <div class="space-y-md">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-xs">Client</label>
                        <select id="client-select" class="w-full px-md py-sm rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm">
                            <option value="">Client particulier</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-xs">Date</label>
                        <input id="date-input" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-md py-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-xs">Paiement</label>
                        <select id="paiement-select" class="w-full px-md py-sm rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm">
                            <option value="espece">Espèces</option>
                            <option value="carte">Carte</option>
                            <option value="cheque">Chèque</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Totaux -->
            <div class="bg-white rounded-xl shadow-md p-lg space-y-md">
                <div class="space-y-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Sous-total</span>
                        <span id="sous-total" class="text-lg font-semibold text-slate-900">0,00 €</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Taxe (5,5%)</span>
                        <span id="taxe-total" class="text-lg font-semibold text-slate-900">0,00 €</span>
                    </div>
                    <div class="border-t border-slate-200 pt-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-900 font-bold">Total TTC</span>
                            <span id="total-general" class="text-2xl font-bold text-primary-600">0,00 €</span>
                        </div>
                    </div>
                </div>

                <form id="caisse-form" action="{{ $action }}" method="POST" class="space-y-sm">
                    @csrf
                    <input type="hidden" id="client_id" name="client_id">
                    <input type="hidden" id="date" name="date">
                    <input type="hidden" id="methode_paiement" name="methode_paiement">
                    <input type="hidden" id="sous_total_input" name="sous_total" value="0">
                    <input type="hidden" id="taxe_input" name="taxe" value="0">
                    <input type="hidden" id="total_input" name="total" value="0">

                    <button type="submit" class="w-full px-md py-md bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-lg rounded-lg transition shadow-md">
                        ✓ Valider la vente
                    </button>
                </form>

                <a href="{{ route('admin.ventes.index') }}" class="w-full block text-center px-md py-sm bg-slate-200 hover:bg-slate-300 text-slate-900 font-medium rounded-lg transition">
                    Annuler
                </a>
            </div>
        </div>
    </div>

    <script>
        const produitSelect = document.getElementById('produit-select');
        const quantiteInput = document.getElementById('quantite');
        const remiseInput = document.getElementById('remise');
        const ajouterBouton = document.getElementById('ajouter-ligne');
        const lignesTable = document.getElementById('lignes-table');
        const sousTotalLabel = document.getElementById('sous-total');
        const taxeLabel = document.getElementById('taxe-total');
        const totalLabel = document.getElementById('total-general');
        const sousTotalInput = document.getElementById('sous_total_input');
        const taxeInput = document.getElementById('taxe_input');
        const totalInput = document.getElementById('total_input');
        
        const clientSelect = document.getElementById('client-select');
        const dateInput = document.getElementById('date-input');
        const paiementSelect = document.getElementById('paiement-select');
        const clientIdInput = document.getElementById('client_id');
        const dateFormInput = document.getElementById('date');
        const methodePaiementInput = document.getElementById('methode_paiement');

        let lignes = [];

        function formatPrix(value) {
            return value.toFixed(2).replace('.', ',') + ' €';
        }

        function updateTotaux() {
            const sousTotal = lignes.reduce((sum, ligne) => sum + ligne.total, 0);
            const taxe = parseFloat((sousTotal * 0.055).toFixed(2));
            const total = parseFloat((sousTotal + taxe).toFixed(2));

            sousTotalLabel.textContent = formatPrix(sousTotal);
            taxeLabel.textContent = formatPrix(taxe);
            totalLabel.textContent = formatPrix(total);

            sousTotalInput.value = sousTotal;
            taxeInput.value = taxe;
            totalInput.value = total;
        }

        function renderLignes() {
            lignesTable.innerHTML = '';

            lignes.forEach((ligne, index) => {
                const row = document.createElement('tr');
                row.className = 'border-b border-slate-100 hover:bg-slate-50';
                row.innerHTML = `
                    <td class="py-sm font-medium text-slate-900">${ligne.nom}</td>
                    <td class="py-sm text-right">${ligne.quantite}</td>
                    <td class="py-sm text-right">${formatPrix(ligne.prix_unitaire)}</td>
                    <td class="py-sm text-right font-semibold">${formatPrix(ligne.total)}</td>
                    <td class="py-sm text-center">
                        <button type="button" data-index="${index}" class="supprimer-ligne px-xs py-xs text-red-600 hover:text-red-900 font-medium text-sm">✕</button>
                    </td>
                `;
                lignesTable.appendChild(row);
            });

            document.querySelectorAll('.supprimer-ligne').forEach(button => {
                button.addEventListener('click', (event) => {
                    const index = parseInt(event.currentTarget.dataset.index, 10);
                    lignes.splice(index, 1);
                    renderLignes();
                    updateTotaux();
                });
            });
        }

        function addLigne() {
            const produitId = produitSelect.value;
            const quantite = parseInt(quantiteInput.value, 10);
            const remise = parseFloat(remiseInput.value) || 0;
            const selectedOption = produitSelect.selectedOptions[0];

            if (!produitId) {
                alert('Veuillez choisir un produit.');
                return;
            }

            if (quantite < 1) {
                alert('La quantité doit être au moins 1.');
                return;
            }

            const prixUnitaire = parseFloat(selectedOption.dataset.prix);
            const stock = parseInt(selectedOption.dataset.stock, 10);

            if (quantite > stock) {
                alert('Quantité supérieure au stock disponible.');
                return;
            }

            const total = parseFloat((prixUnitaire * quantite - remise).toFixed(2));
            lignes.push({
                produit_id: produitId,
                nom: selectedOption.text,
                quantite,
                prix_unitaire: prixUnitaire,
                remise,
                total,
            });

            renderLignes();
            updateTotaux();

            // Réinitialiser les champs
            produitSelect.value = '';
            quantiteInput.value = '1';
            remiseInput.value = '0';
        }

        ajouterBouton.addEventListener('click', addLigne);

        // Mettre à jour les hidden inputs avant submission
        document.getElementById('caisse-form').addEventListener('submit', (event) => {
            clientIdInput.value = clientSelect.value || '';
            dateFormInput.value = dateInput.value;
            methodePaiementInput.value = paiementSelect.value;

            lignes.forEach((ligne, index) => {
                const form = event.target;
                ['produit_id', 'quantite', 'prix_unitaire', 'prix_total', 'remise'].forEach(field => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `lignes[${index}][${field}]`;
                    if (field === 'prix_total') {
                        input.value = ligne.total;
                    } else if (field === 'produit_id') {
                        input.value = ligne.produit_id;
                    } else {
                        input.value = ligne[field] || '';
                    }
                    form.appendChild(input);
                });
            });
        });

        // Entrer pour ajouter
        quantiteInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addLigne();
        });
    </script>
@endsection
