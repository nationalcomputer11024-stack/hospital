@extends('layouts.app')
@section('content')
<h3>Patients</h3><a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">Add</a>
<table class="table"><tr><th>Code</th><th>Name</th><th>Phone</th></tr>@foreach($patients as $p)<tr><td>{{ $p->patient_code }}</td><td>{{ $p->name }}</td><td>{{ $p->phone }}</td></tr>@endforeach</table>{{ $patients->links() }}
@endsection
