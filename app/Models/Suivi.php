<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suivi extends Model
{
    use HasFactory;

    protected $primaryKey = 'numSuivi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'dateSuivi',
        'pourcentage',
        'codeProjet'
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class, 'codeProjet', 'codeProjet');
    }
}
