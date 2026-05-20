<?php

namespace App\Models;

use CodeIgniter\Model;

class UserInputModel extends Model
{
    protected $table = 'user_input';
    protected $primaryKey = 'id';
    //protected $useTimestamps = true;
    protected $allowedFields = ['id', 'kd_gejala', 'id_gejala', 'nilai', 'kd_pasien'];
    protected $useAutoIncrement = true;
}
