<?php

namespace App\Models;

use CodeIgniter\Model;

class SoldeCongeModel extends Model
{
    protected $table            = 'solde_conge';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_employer', 'id_type_conge', 'annee', 'jours_restants'];

    protected $validationRules = [
        'id_employer'    => 'required|is_not_unique[employer.id]',
        'id_type_conge'  => 'required|is_not_unique[type_conge.id]',
        'annee'          => 'required|exact_length[4]',
        'jours_restants' => 'required|decimal',
    ];
}