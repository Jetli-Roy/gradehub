@extends('layouts.app')
@section('title', 'Dashboard')
@section('group', 'Overview')
@section('desc', 'Welcome back! Here’s what’s happening at your school today.')
@section('content')
<div class="grid"><div class="card stat"><div class="sr"><span class="si">@include('partials.icon', ['n' => 'user'])</span><span class="bg">↑ +4.2%</span></div><span>Students</span><b>1,240</b></div><div class="card stat"><div class="sr"><span class="si">@include('partials.icon', ['n' => 'cap'])</span><span class="bg">↑ +1.1%</span></div><span>Educators</span><b>58</b></div><div class="card stat"><div class="sr"><span class="si">@include('partials.icon', ['n' => 'folder'])</span><span class="bg">↑ +8%</span></div><span>Active classes</span><b>96</b></div><div class="card stat"><div class="sr"><span class="si">@include('partials.icon', ['n' => 'file'])</span><span class="bg">↑ +12%</span></div><span>Grades encoded</span><b>72%</b></div></div>
<div class="two">
<div class="card"><b>Recent activity</b><p>Ana encoded Midterm grades for IT101-A</p><p>Registrar distributed 12 students</p><p>New announcement in CS201-B</p></div>
<div class="card"><b>Encoding progress</b><p>IT101-A</p><div class="prog"><i style="width:90%"></i></div><p>CS201-B</p><div class="prog"><i style="width:55%"></i></div><p>IS310-A</p><div class="prog"><i style="width:20%"></i></div></div>
<div class="card" style="grid-column:1/-1"><b>Quick actions</b><div class="qa"><a href="{{ route('students.index') }}"><span class="si">@include('partials.icon', ['n' => 'user'])</span><div><b>Register Student</b><small>Add a new student</small></div></a><a href="{{ route('classes.index') }}"><span class="si">@include('partials.icon', ['n' => 'folder'])</span><div><b>Create Class</b><small>Set up a new class</small></div></a><a href="{{ route('encode.index') }}"><span class="si">@include('partials.icon', ['n' => 'file'])</span><div><b>Encode Grades</b><small>Enter component scores</small></div></a><a href="{{ route('announce.index') }}"><span class="si">@include('partials.icon', ['n' => 'bell'])</span><div><b>Post Announcement</b><small>Notify a class</small></div></a></div></div>
</div>
@endsection
