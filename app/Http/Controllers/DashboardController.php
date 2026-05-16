<?php
namespace App\Http\Controllers;
use App\Models\{Patient,OPDVisit,IPDAdmission,Invoice};

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalPatients' => Patient::count(),
            'todayOPD' => OPDVisit::whereDate('visit_date', today())->count(),
            'todayIPD' => IPDAdmission::whereDate('admission_date', today())->count(),
            'revenue' => Invoice::sum('paid_amount'),
            'recentActivities' => [],
        ];
        return view('dashboard.index', $data);
    }
}
