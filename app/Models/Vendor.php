<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'vendors';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'company_name',
        'supplier_type',
        'status',
        'address',
        'city',
        'legal_status',
        'documents_status',
        'pic_name',
        'pic_position',
        'email',
    ];
}
