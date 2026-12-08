@extends('layouts.app')
@section('title', 'Audit Logs')
@section('group', 'System')
@section('desc', 'Who changed which grade, and when.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Time</th><th>User</th><th>Action</th><th>Module</th></tr>
<tr><td>Dec 8, 9:12 AM</td><td>Ana Reyes</td><td>Updated Quiz score of 2024-0001</td><td>Grade Encoding</td></tr>
<tr><td>Dec 8, 8:40 AM</td><td>Carla Santos</td><td>Assigned 12 students to IT101-A</td><td>Distribute</td></tr>
<tr><td>Dec 7, 4:05 PM</td><td>Eva Tan</td><td>Created role “Dean”</td><td>Roles</td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
