<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;
    protected $fillable = ['patient_code','name','gender','dob','phone','email','address','blood_group'];
    public function opdVisits(){ return $this->hasMany(OPDVisit::class); }
    public function ipdAdmissions(){ return $this->hasMany(IPDAdmission::class); }
}
