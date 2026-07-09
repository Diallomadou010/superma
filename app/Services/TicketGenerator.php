<?php

namespace App\Services;

use App\Models\Vente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TicketGenerator
{
    public function generate(Vente $vente): string
    {
        $vente->load('details.produit', 'user', 'client');

        $pdf = Pdf::loadView('pos.ticket', compact('vente'));
        $directory = 'tickets';
        $filename = 'ticket-' . $vente->id . '.pdf';
        $path = storage_path('app/' . $directory . '/' . $filename);

        if (! Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        $pdf->save($path);

        $vente->update(['ticket_path' => $directory . '/' . $filename]);

        return $path;
    }
}
