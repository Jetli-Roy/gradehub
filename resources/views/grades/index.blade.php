@extends('layouts.app')
@section('title', 'View Grades')
@section('group', 'Output')
@section('desc', 'Students see grades per subject and term.')
@section('content')
<div class="card"><div class="bar"><select><option>1st Sem 2026–27</option><option>2nd Sem 2025–26</option></select></div><div class="tw"><table><tr><th>Subject</th><th>Units</th><th>Midterm</th><th>Final</th><th>Remarks</th></tr><tr><td>Intro to Programming</td><td>3</td><td>1.75</td><td>1.50</td><td class="ok">Passed</td></tr><tr><td>Data Structures</td><td>3</td><td>2.25</td><td>2.00</td><td class="ok">Passed</td></tr><tr><td>Understanding the Self</td><td>3</td><td>2.00</td><td>—</td><td>Pending</td></tr></table></div><p><b>GWA:</b> 1.83</p></div>
@endsection
