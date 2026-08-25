<?php 

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
            // table name in database

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'phone',
        'gender',
        'profile',
        'status',
        'entry_dt'
    ];
}


// class UserModel extends Model
// {
//     protected $table      = 'users'; 
//                         // table name in database
//     protected $primaryKey = 'id';

//     protected $useAutoIncrement = true;

//     protected $returnType     = 'array';
//     // protected $useSoftDeletes = true;

//     protected $allowedFields = ['name', 'email', 'phone', 'gender', 'profile', 'password', 'status'];

//     protected bool $allowEmptyInserts = false;
//     protected bool $updateOnlyChanged = true;

//     // Dates
//     protected $useTimestamps = false;
//     protected $dateFormat    = 'datetime';
//     protected $createdField  = 'created_at';
//     protected $updatedField  = 'updated_at';
//     protected $deletedField  = 'deleted_at';

//     // Validation
//     protected $validationRules      = [];
//     protected $validationMessages   = [];
//     protected $skipValidation       = false;
//     protected $cleanValidationRules = true;

//     // Callbacks
//     protected $allowCallbacks = true;
//     protected $beforeInsert   = [];
//     protected $afterInsert    = [];
//     protected $beforeUpdate   = [];
//     protected $afterUpdate    = [];
//     protected $beforeFind     = [];
//     protected $afterFind      = [];
//     protected $beforeDelete   = [];
//     protected $afterDelete    = [];
// }