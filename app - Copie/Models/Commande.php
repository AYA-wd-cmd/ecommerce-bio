<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';
    protected $primaryKey = 'id_commande';
    protected $guarded = [];
    protected $casts = ['date_commande' => 'datetime'];

    public function client() { return $this->belongsTo(Client::class, 'id_client'); }
    public function details() { return $this->hasMany(DetailCommande::class, 'id_commande'); }
    public function livraison() { return $this->hasOne(Livraison::class, 'id_commande'); }
    public function paiement() { return $this->hasOne(Paiement::class, 'id_commande'); }
}