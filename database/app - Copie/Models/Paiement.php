<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $primaryKey = 'id_paiement';
    protected $guarded = [];

    public function commande() { return $this->belongsTo(Commande::class, 'id_commande'); }
}
