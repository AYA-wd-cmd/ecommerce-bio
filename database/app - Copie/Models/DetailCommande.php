<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailCommande extends Model
{
    protected $table = 'detail_commandes';
    protected $primaryKey = 'id_detail_commande';
    protected $guarded = [];

    public function commande() { return $this->belongsTo(Commande::class, 'id_commande'); }
    public function produit() { return $this->belongsTo(Produit::class, 'id_produit'); }
}
