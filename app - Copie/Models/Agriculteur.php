<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agriculteur extends Model
{
    protected $table = 'agriculteurs';
    protected $primaryKey = 'id_agriculteur';
    protected $guarded = [];

    public function fermes() { return $this->hasMany(Ferme::class, 'id_agriculteur'); }
}