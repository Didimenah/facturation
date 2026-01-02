<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;
        protected $fillable = ['client_id', 'date_facture'];

    // Une facture appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Une facture contient plusieurs produits (relation many-to-many)
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'facture_produit')
                    ->withPivot('quantite')
                    ->withTimestamps();
    }

}
