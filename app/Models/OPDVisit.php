<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OPDVisit extends Model
{
    protected $fillable=['patient_id','doctor_id','department_id','disease_id','visit_date','symptoms','diagnosis','fee'];
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(User::class,'doctor_id'); }
}
