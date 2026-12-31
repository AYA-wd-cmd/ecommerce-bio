<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Client extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'clients';
    protected $primaryKey = 'id_client';
    protected $guarded = [];
    protected $hidden = ['mot_de_passe', 'remember_token'];

    public function getAuthPassword() { return $this->mot_de_passe; }

    public function paniers() { return $this->hasMany(Panier::class, 'id_client'); }
    public function commandes() { return $this->hasMany(Commande::class, 'id_client'); }
    public function avis() { return $this->hasMany(Avis::class, 'id_client'); }
}
