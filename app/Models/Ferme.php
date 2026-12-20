<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ferme extends Model
{
    protected $table = 'fermes';
    protected $primaryKey = 'id_ferme';
    protected $guarded = [];

    public function agriculteur() { return $this->belongsTo(Agriculteur::class, 'id_agriculteur'); }
    public function produits() { return $this->hasMany(Produit::class, 'id_ferme'); }
}
