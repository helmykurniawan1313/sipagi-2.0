<?php


namespace App\Models;


class UserModel extends \CodeIgniter\Model
{
    protected $table = 'admin';
    protected $primaryKey = 'kd_admin';
    protected $returnType = 'object';
    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $allowedFields = ['kd_admin', 'username', 'password', 'nama'];
}
