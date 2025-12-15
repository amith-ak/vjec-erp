<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantPreference extends Model
{
    use HasFactory;
    public function viewOption1()
    {
        return $this->belongsTo('App\Models\Branch','option1','id');
    }
    public function viewOption2()
    {
        return $this->belongsTo('App\Models\Branch','option2','id');
    }
    public function viewOption3()
    {
        return $this->belongsTo('App\Models\Branch','option3','id');
    }

    public function viewOption4()
    {
        return $this->belongsTo('App\Models\Branch','option4','id');
    }
    public function viewOption5()
    {
        return $this->belongsTo('App\Models\Branch','option5','id');
    }
    public function viewOption6()
    {
        return $this->belongsTo('App\Models\Branch','option6','id');
    }
    public function viewOption7()
    {
        return $this->belongsTo('App\Models\Branch','option7','id');
    }
    public function viewOption8()
    {
        return $this->belongsTo('App\Models\Branch','option8','id');
    }
    public function viewOption9()
    {
        return $this->belongsTo('App\Models\Branch','option9','id');
    }
    public function viewOption10()
    {
        return $this->belongsTo('App\Models\Branch','option10','id');
    }


}
