<?php
namespace App\Http\Controllers;
use App\Http\Requests\Patient\StorePatientRequest;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Models\Patient;
use App\Services\PatientService;

class PatientController extends Controller
{
    public function __construct(private readonly PatientService $service) {}
    public function index(){ $patients=Patient::latest()->paginate(15); return view('patients.index',compact('patients')); }
    public function create(){ return view('patients.create'); }
    public function store(StorePatientRequest $request){ $this->service->create($request->validated()); return redirect()->route('patients.index'); }
    public function show(Patient $patient){ $patient->load(['opdVisits','ipdAdmissions']); return view('patients.show',compact('patient')); }
    public function edit(Patient $patient){ return view('patients.edit',compact('patient')); }
    public function update(UpdatePatientRequest $request, Patient $patient){ $this->service->update($patient,$request->validated()); return back(); }
    public function destroy(Patient $patient){ $patient->delete(); return back(); }
}
