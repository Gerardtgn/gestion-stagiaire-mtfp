<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stagiaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'sexe',
        'ecole',
        'filiere',
        'niveau',
        'date_debut',
        'date_fin',
        'statut',
        'certificat',
        'departement_id',
        'encadreur_id',
        'archived_at',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'archived_at' => 'datetime',
        
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function encadreur()
    {
        return $this->belongsTo(Encadreur::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getDureeStageAttribute()
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }

    public function getNomCompletAttribute()
    {
        return $this->nom;
    }

    // App\Models\Stagiaire.php
    public function scopeArchived($query)
    {
        return $query->where('statut', 'archivé');
    }

    public function scopeActive($query)
    {
        //where status is 'en cours' or 'restoré'
        return $query->where('statut', 'en cours')->orWhere('statut', 'restoré');
    }
    }