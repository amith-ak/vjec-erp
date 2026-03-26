<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramOutcome extends Model
{
    protected $fillable = [
        'degree_id',
        'type',        // PO / PSO / PEO
        'code',        // PO1, PSO1, PEO1
        'title',
        'description'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }

  
}
?>