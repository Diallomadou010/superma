<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Product;
use App\Models\Client;
use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class VenteController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Vente::class, 'vente');
    }

    /**
     * 📊 HISTORIQUE DES VENTES (dashboard caisse)
     */
    public function index()
{
    $ventes = Vente::with(['details.produit', 'client', 'user'])
        ->latest()
        ->paginate(15);

    return view('ventes.index', compact('ventes'));
}

    /**
     * 🧾 OUVRIR LA CAISSE POS
     */
   public function pos()
{
    $produits = Product::actif()->where('quantite_stock', '>', 0)->get();
    $lastTicket = Vente::where('user_id', auth()->id())
        ->latest('created_at')
        ->first();

    return view('pos.index', compact('produits', 'lastTicket'));
}

    /**
     * 💳 VALIDATION VENTE (PANIER POS)
     */




  public function checkout(Request $request)
{
    $request->validate([
        'cart' => 'required|string',
        'montant_paye' => 'required|numeric|min:0',
        'client_id' => 'nullable|exists:clients,id',
    ]);

    $cart = json_decode($request->cart, true);

    if (empty($cart)) {
        return back()->with('error', 'Panier vide');
    }

    try {
        DB::beginTransaction();

        // 🔐 1. LOCK UNE SEULE FOIS (optimisation importante)
        $productIds = collect($cart)->pluck('id');

        $products = Product::whereIn('id', $productIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $total = 0;

        // 🔐 2. VALIDATION + CALCUL
        foreach ($cart as $item) {

            $qty = (int) $item['qty'];

            if (!isset($products[$item['id']])) {
                throw new \Exception("Produit introuvable");
            }

            $product = $products[$item['id']];

            if ($product->quantite_stock < $qty) {
                throw new \Exception("Stock insuffisant pour {$product->nom}");
            }

            $total += $product->prix_vente * $qty;
        }

        $paid = (float) $request->montant_paye;
        $reste = $total - $paid;

        // 🔥 3. CREATION VENTE
        $vente = Vente::create([
            'client_id' => $request->client_id,
            'user_id' => auth()->id(),
            'total' => $total,
            'montant_paye' => $paid,
            'reste' => $reste,
            'statut' => $reste > 0 ? 'en_attente' : 'payee',
            'date_vente' => now(),
        ]);

        // 🔥 4. DETAILS + STOCK (utilise cache produits)
        foreach ($cart as $item) {

            $qty = (int) $item['qty'];
            $product = $products[$item['id']];

            $vente->details()->create([
                'produit_id' => $product->id,
                'quantite' => $qty,
                'prix_unitaire' => $product->prix_vente,
                'sous_total' => $product->prix_vente * $qty,
            ]);

            $product->decrement('quantite_stock', $qty);
        }

        // 👤 CLIENT CREDIT
        if ($request->client_id && $reste > 0) {
            Client::where('id', $request->client_id)
                ->increment('credit', $reste);
        }

        DB::commit();

        app(TicketGenerator::class)->generate($vente);

        return redirect()
            ->route('pos.receipt', $vente->id)
            ->with('auto_print', true);

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', $e->getMessage());
    }
}
    /**
     * ❌ SUPPRIMÉ : create (plus de CRUD vente classique)
     */

    /**
     * ❌ SUPPRIMÉ : store (remplacé par POS)
     */

    /**
     * ❌ SUPPRIMÉ : show (optionnel inutile en POS)
     */

    /**
     * ❌ SUPPRIMÉ : edit (inutile en caisse)
     */

    /**
     * ❌ SUPPRIMÉ : update (inutile en caisse)
     */

    /**
     * ❌ SUPPRIMÉ : destroy (tu peux le garder si tu veux admin)
     */

   public function destroy($id)
{
    $vente = Vente::findOrFail($id);
    $this->authorize('delete', $vente);

    $vente->delete();

    return redirect()->route('ventes.index')
        ->with('success', 'Vente supprimée avec succès.');
}
}
