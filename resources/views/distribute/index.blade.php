@extends('layouts.app')
@section('title', 'Distribute Students')
@section('group', 'Process')
@section('desc', 'Assign students to class sections.')
@section('content')
<form method="POST" action="{{ route('distribute.store') }}" class="two">@csrf
<div class="card"><b>Unassigned students</b><p><label><input type="checkbox" name="students[]" value="1"> Kim Alonzo</label></p><p><label><input type="checkbox" name="students[]" value="2"> Leo Bautista</label></p><p><label><input type="checkbox" name="students[]" value="3"> Mia Castro</label></p><p><label><input type="checkbox" name="students[]" value="4"> Noel Dizon</label></p></div>
<div class="card"><b>Target class</b><p><select name="class_section_id"><option value="1">IT101-A · BSIT 1A</option><option value="2">CS201-B · BSCS 2B</option></select> <button type="submit">Assign selected →</button></p><p class="sub">Assigned students will appear here.</p></div>
</form>
@endsection
