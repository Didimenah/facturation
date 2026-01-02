<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'email', 'adresse'];

    // Un client peut avoir plusieurs factures
    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

}
