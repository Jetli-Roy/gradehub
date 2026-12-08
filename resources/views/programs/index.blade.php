@extends('layouts.app')
@section('title', 'Programs & Departments')
@section('group', 'File Maintenance')
@section('desc', 'Courses offered and the department that owns them.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Code</th><th>Program</th><th>Department</th><th>Students</th><th></th></tr>
<tr><td>BSIT</td><td>BS Information Technology</td><td>College of Computing</td><td>420</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>BSCS</td><td>BS Computer Science</td><td>College of Computing</td><td>310</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>BSIS</td><td>BS Information Systems</td><td>College of Computing</td><td>180</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
