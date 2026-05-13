<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoriqueTransfertModel extends Model
{
    protected $table            = 'historique_transfert';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_employer', 'id_dep_ancien', 'id_dep_nouveau', 'date_transfert', 'motif'];

    protected $validationMessages = [];
    protected $skipValidation     = false;
}