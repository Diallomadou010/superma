<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Vente;

class TicketController extends Controller
{
    public function show(Vente $vente)
    {
        $this->authorize('view', $vente);

        $vente->load('details.produit', 'user', 'client');

        return view('pos.ticket', compact('vente'));
    }
}

