<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;
    protected $fillable = [
        'role_id',
        'module_id',
        'read',
        'write',
        'edit',
        'status', 
    ];
   
    public function viewModule()
    {
        return $this->belongsTo('App\Models\Module','module_id','id');
    }
    public function role()
    {
        return $this->belongsTo('App\Models\Role','role_id','id');
    }
   
}
