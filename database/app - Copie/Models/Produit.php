<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';
    protected $primaryKey = 'id_produit';
    protected $guarded = [];

    public function ferme() { return $this->belongsTo(Ferme::class, 'id_ferme'); }
    public function categorie() { return $this->belongsTo(Categorie::class, 'id_categorie'); }
    public function avis() { return $this->hasMany(Avis::class, 'id_produit'); }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                if (file_exists(public_path("images/produits/{$this->image}.{$ext}"))) {
                    return asset("images/produits/{$this->image}.{$ext}");
                }
            }
        }
        return 'https://placehold.co/400x300/2e7d32/ffffff?text=' . urlencode($this->nom_produit);
    }

    public function getSectionsAttribute(): array
    {
        $sections = [];
        foreach (explode("\n", (string) $this->description) as $ligne) {
            if (str_contains($ligne, '::')) {
                [$titre, $texte] = explode('::', $ligne, 2);
                $sections[] = ['titre' => trim($titre), 'texte' => trim($texte)];
            }
        }
        return $sections;
    }
}