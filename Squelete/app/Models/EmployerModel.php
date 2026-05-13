<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployerModel extends Model
{
    protected $table            = 'employer';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nom', 'prenom', 'email', 'mdp', 'id_departement', 'role', 'actif', 'date_embauche'];

    protected $validationRules = [
        'nom'            => 'required|min_length[2]',
        'email'          => 'required|valid_email|is_unique[employer.email,id,{id}]',
        'mdp'            => 'required|min_length[6]',
        'id_departement' => 'permit_empty|is_not_unique[department.id]',
        'role'           => 'required|in_list[1,2,3]',
        'actif'          => 'required|in_list[0,1]',
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['mdp'])) {
            $data['data']['mdp'] = password_hash($data['data']['mdp'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}