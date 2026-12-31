<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $table = 'avis';
    protected $primaryKey = 'id_avis';
    protected $guarded = [];

    public function client() { return $this->belongsTo(Client::class, 'id_client'); }
    public function produit() { return $this->belongsTo(Produit::class, 'id_produit'); }
}