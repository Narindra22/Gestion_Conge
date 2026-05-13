<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeCongeModel extends Model
{
    protected $table            = 'type_conge';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['label', 'jour_max'];

    protected $validationRules = [
        'label'    => 'required|min_length[3]',
        'jour_max' => 'required|is_natural_no_zero',
    ];
}