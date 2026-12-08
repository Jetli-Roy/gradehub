@extends('layouts.app')
@section('title', 'Subject Management')
@section('group', 'File Maintenance')
@section('desc', 'Subject catalog with units and program.')
@section('content')
<div class="card"><div class="bar"><input placeholder="Search…"><button type="button" class="g">Filter</button><button type="button">+ Add New</button></div>
<div class="tw"><table>
<tr><th>Code</th><th>Title</th><th>Units</th><th>Program</th><th></th></tr>
<tr><td>IT101</td><td>Intro to Programming</td><td>3</td><td>BSIT</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>CS201</td><td>Data Structures</td><td>3</td><td>BSCS</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>IS310</td><td>Systems Analysis</td><td>3</td><td>BSIS</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
<tr><td>GE101</td><td>Understanding the Self</td><td>3</td><td>All</td><td><button type="button" class="g">Edit</button> <button type="button" class="d">Delete</button></td></tr>
</table></div></div>
<!-- TODO: replace the placeholder rows above with @@foreach ($items as $item) -->
@endsection
