<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPanier extends Model
{
    protected $table = 'detail_paniers';
    protected $primaryKey = 'id_detail_panier';
    protected $guarded = [];

    public function panier() { return $this->belongsTo(Panier::class, 'id_panier'); }
    public function produit() { return $this->belongsTo(Produit::class, 'id_produit'); }
}
