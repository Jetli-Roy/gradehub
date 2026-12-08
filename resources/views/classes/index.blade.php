@extends('layouts.app')
@section('title', 'Class Management')
@section('group', 'File Maintenance')
@section('desc', 'Class sections, schedules and assigned educators.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Code</th><th>Subject</th><th>Section</th><th>Educator</th><th>Schedule</th><th>Enrolled</th><th></th></tr>
<tr><td>IT101-A</td><td>Intro to Programming</td><td>BSIT 1A</td><td>Ana Reyes</td><td>MWF 8:00–9:00</td><td>38</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>CS201-B</td><td>Data Structures</td><td>BSCS 2B</td><td>Mark Lee</td><td>TTh 10:00–11:30</td><td>35</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>IS310-A</td><td>Systems Analysis</td><td>BSIS 3A</td><td>Ana Reyes</td><td>MWF 1:00–2:00</td><td>30</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
