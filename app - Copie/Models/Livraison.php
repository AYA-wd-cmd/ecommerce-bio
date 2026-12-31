<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    protected $table = 'livraisons';
    protected $primaryKey = 'id_livraison';
    protected $guarded = [];

    public function commande() { return $this->belongsTo(Commande::class, 'id_commande'); }
}