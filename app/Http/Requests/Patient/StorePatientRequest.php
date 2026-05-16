<?php
namespace App\Http\Requests\Patient;
use Illuminate\Foundation\Http\FormRequest;
class StorePatientRequest extends FormRequest{public function authorize():bool{return true;} public function rules():array{return ['patient_code'=>'required|unique:patients,patient_code','name'=>'required|string|max:150','phone'=>'required|string|max:20'];}}
