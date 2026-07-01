<?php

namespace App\Providers;

use App\Models\Categorie;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use App\Models\Vente;
use App\Policies\CategoriePolicy;
use App\Policies\ClientPolicy;
use App\Policies\FournisseurPolicy;
use App\Policies\ProductPolicy;
use App\Policies\UserPolicy;
use App\Policies\VentePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Product::class => ProductPolicy::class,
        Categorie::class => CategoriePolicy::class,
        Client::class => ClientPolicy::class,
        Fournisseur::class => FournisseurPolicy::class,
        Vente::class => VentePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
