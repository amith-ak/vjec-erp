<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class COPO extends Model
{
    protected $table = 'co_pos';

    protected $fillable = [
        'cos_id',
        'pos_id',
        'peo_pso_id',
        'correlation_id',
        'outcome',
        'created_by'
    ];

    // 🔹 Relationships

    public function courseOutcome()
    {
        return $this->belongsTo(CourseOutcome::class, 'cos_id');
    }

    public function programOutcome()
    {
        return $this->belongsTo(ProgramOutcome::class, 'pos_id');
    }

    public function branchOutcome()
    {
        return $this->belongsTo(BranchOutcome::class, 'peo_pso_id');
    }

    public function correlation()
    {
        return $this->belongsTo(Correlation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
?>
