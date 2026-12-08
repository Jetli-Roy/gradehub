@extends('layouts.app')
@section('title', 'Academic Terms')
@section('group', 'File Maintenance')
@section('desc', 'Semesters and school years; open or close grading periods.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Term</th><th>Start</th><th>End</th><th>Grading</th><th></th></tr>
<tr><td>1st Sem 2026–27</td><td>Aug 10, 2026</td><td>Dec 18, 2026</td><td>Open</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>2nd Sem 2025–26</td><td>Jan 12, 2026</td><td>May 29, 2026</td><td>Closed</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
