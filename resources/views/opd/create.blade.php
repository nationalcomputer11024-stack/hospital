@extends('layouts.app')
@section('content')
<form id="opd-form">@csrf
<select id="department_id" name="department_id"></select>
<select id="disease_id" name="disease_id"></select>
<div id="prescriptions"></div><button type="button" id="addRow">Add More</button>
</form>
<script>
document.getElementById('department_id').addEventListener('change', async function(){
 const r = await fetch(`/departments/${this.value}/diseases`); const diseases = await r.json();
 document.getElementById('disease_id').innerHTML = diseases.map(d => `<option value="${d.id}">${d.name}</option>`).join('');
});
document.getElementById('addRow').addEventListener('click', function(){
 document.getElementById('prescriptions').insertAdjacentHTML('beforeend', `<div><input name="medicines[]"><input name="dosage[]"></div>`);
});
</script>
@endsection
