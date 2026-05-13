<?php

namespace App\Models;

use CodeIgniter\Model;

class DemandeCongeModel extends Model
{
    protected $table            = 'demande_conge';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_employer', 'id_type_conge', 'date_demande', 'debut', 'fin', 'nb_de_jour', 'status'];

    protected $validationRules = [
        'id_employer'   => 'required',
        'id_type_conge' => 'required',
        'debut'         => 'required|valid_date',
        'fin'           => 'required|valid_date',
        'status'        => 'required|in_list[en cours,valider,refuser,annuler]',
    ];
}