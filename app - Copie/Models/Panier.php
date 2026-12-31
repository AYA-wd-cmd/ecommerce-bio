<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panier extends Model
{
    protected $table = 'paniers';
    protected $primaryKey = 'id_panier';
    protected $guarded = [];

    public function client() { return $this->belongsTo(Client::class, 'id_client'); }
    public function details() { return $this->hasMany(DetailPanier::class, 'id_panier'); }
}
