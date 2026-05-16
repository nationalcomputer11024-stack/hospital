<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model
{
    protected $fillable=['invoice_no','patient_id','billable_type','billable_id','amount','paid_amount','status'];
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function billable(){ return $this->morphTo(); }
}
