<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class IPDAdmission extends Model
{
    protected $fillable=['patient_id','doctor_id','bed_id','admission_date','discharge_date','status','notes'];
    public function patient(){ return $this->belongsTo(Patient::class); }
}
