@extends('layouts.app')
@section('title', 'Announcements')
@section('group', 'Output')
@section('desc', 'Classroom announcement page.')
@section('content')
<form method="POST" action="{{ route('announce.store') }}" class="card">@csrf<input name="title" placeholder="Title" style="width:100%;margin-bottom:8px"><textarea name="body" rows="3" style="width:100%" placeholder="Write an announcement…"></textarea><p><select name="class_section_id"><option value="1">IT101-A</option><option value="2">CS201-B</option></select> <button type="submit">Post</button></p></form>
<div class="card"><span class="pill">IT101-A</span><p><b>Midterm exam moved to Friday, Dec 12.</b></p><span class="sub">Ana Reyes · 2h ago</span></div><div class="card"><span class="pill">CS201-B</span><p><b>Project proposals due next Monday.</b></p><span class="sub">Mark Lee · Yesterday</span></div><div class="card"><span class="pill">All</span><p><b>Grading period closes Dec 20.</b></p><span class="sub">Registrar · 2 days ago</span></div>
@endsection
