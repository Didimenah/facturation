<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
     protected $fillable = ['libelle', 'prix_unitaire'];

    // Un produit peut apparaître dans plusieurs factures (relation many-to-many)
    public function factures()
    {
        return $this->belongsToMany(Facture::class, 'facture_produit')
                    ->withPivot('quantite')
                    ->withTimestamps();
    }

}
