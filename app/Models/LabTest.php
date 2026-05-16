<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LabTest extends Model
{
    protected $fillable=['patient_id','category','test_name','result','report_path','test_date'];
}
