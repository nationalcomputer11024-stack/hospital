@extends('layouts.app')
@section('content')
<div class="row g-3"><div class="col">Total Patients: {{ $totalPatients }}</div><div class="col">Today OPD: {{ $todayOPD }}</div><div class="col">Today IPD: {{ $todayIPD }}</div><div class="col">Revenue: {{ $revenue }}</div></div>
@endsection
