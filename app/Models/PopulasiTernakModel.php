<?php

namespace App\Models;

use CodeIgniter\Model;

class PopulasiTernakModel extends Model
{
    protected $table = 'populasi_ternak';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kecamatan_id',
        'tahun',
        'kuda',
        'sapi',
        'kerbau',
        'kambing',
        'domba',
        'ayam_petelur',
        'ayam_pedaging',
        'ayam_kampung',
        'itik',
        'puyuh',
        'total'
    ];
}