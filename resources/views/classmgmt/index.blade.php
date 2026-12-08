@extends('layouts.app')
@section('title', 'Class Workspace')
@section('group', 'Process')
@section('desc', 'Educator’s view of one class: roster, schedule, quick actions.')
@section('content')
<div class="card"><b>IT101-A · Intro to Programming</b><p class="sub">BSIT 1A · MWF 8:00–9:00 · Room 204</p><div class="bar"><button type="button">Post Announcement</button><button type="button" class="g">Open Encoding</button><button type="button" class="g">Export Roster</button></div></div>
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Student ID</th><th>Name</th><th>Attendance</th><th>Current Grade</th></tr>
<tr><td>2024-0001</td><td>Ben Cruz</td><td>95%</td><td>1.75</td></tr>
<tr><td>2024-0003</td><td>Ivy Gomez</td><td>88%</td><td>2.00</td></tr>
<tr><td>2024-0009</td><td>Jon Pascual</td><td>76%</td><td>2.75</td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
