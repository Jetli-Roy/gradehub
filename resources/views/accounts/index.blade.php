@extends('layouts.app')
@section('title', 'Account Management')
@section('group', 'File Maintenance')
@section('desc', 'Create, edit, deactivate and reset passwords for user accounts.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr>
<tr><td>Ana Reyes</td><td>ana.reyes@@fvc.edu</td><td><span class="pill">Educator</span></td><td>Active</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Ben Cruz</td><td>ben.cruz@@fvc.edu</td><td><span class="pill">Student</span></td><td>Active</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Carla Santos</td><td>carla@@fvc.edu</td><td><span class="pill">Registrar</span></td><td>Active</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Dan Lim</td><td>dan.lim@@fvc.edu</td><td><span class="pill">Student</span></td><td>Inactive</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Eva Tan</td><td>eva.tan@@fvc.edu</td><td><span class="pill">Admin</span></td><td>Active</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
