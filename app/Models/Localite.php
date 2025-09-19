<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localite extends Model
{
    use HasFactory;

    protected $primaryKey = 'codLocalite';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nomLocalite'
    ];

    public function projets()
    {
        return $this->hasMany(Projet::class, 'codLocalite', 'codLocalite');
    }

}
