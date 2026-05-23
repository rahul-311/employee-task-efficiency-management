<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientCredentials extends Model
{
    protected $fillable = [
        'client_id', 'platform', 'username', 'password', 'ref_url','e_date'
    ];
}
