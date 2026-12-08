@extends('layouts.app')
@section('title', 'Student Management')
@section('group', 'File Maintenance')
@section('desc', 'Student records, program and year level.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Student ID</th><th>Name</th><th>Program</th><th>Year</th><th>Status</th><th></th></tr>
<tr><td>2024-0001</td><td>Ben Cruz</td><td>BSIT</td><td>2nd</td><td>Enrolled</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>2024-0002</td><td>Dan Lim</td><td>BSCS</td><td>2nd</td><td>Enrolled</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>2023-0107</td><td>Gina Ramos</td><td>BSIT</td><td>3rd</td><td>Enrolled</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>2022-0045</td><td>Hugo Diaz</td><td>BSIS</td><td>4th</td><td>On Leave</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
