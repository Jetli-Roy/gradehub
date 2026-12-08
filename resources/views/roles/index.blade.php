@extends('layouts.app')
@section('title', 'Role Management')
@section('group', 'File Maintenance')
@section('desc', 'Define roles and what each role can access.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Role</th><th>Users</th><th>Permissions</th><th></th></tr>
<tr><td>Admin</td><td>2</td><td>All modules</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Registrar</td><td>4</td><td>Students, Classes, Subjects, Distribute</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Educator</td><td>58</td><td>Encoding, Formula, Class Workspace, Announcements</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>Student</td><td>1,240</td><td>View Grades, Chat, Announcements</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
