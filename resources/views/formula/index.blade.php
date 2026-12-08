@extends('layouts.app')
@section('title', 'Grade Formula')
@section('group', 'File Maintenance')
@section('desc', 'Educators set component weights used in grade computation.')
@section('content')
<form method="POST" action="{{ route('formula.update', 1) }}" class="two">@csrf @method('PUT')
<div class="card"><b>Component weights</b><p class="sub">Class: IT101-A</p><p>Quizzes <input class="w" type="number" min="0" max="100" name="quizzes" value="20"> %</p><p>Activities <input class="w" type="number" min="0" max="100" name="activities" value="20"> %</p><p>Exam <input class="w" type="number" min="0" max="100" name="exam" value="40"> %</p><p>Project <input class="w" type="number" min="0" max="100" name="project" value="20"> %</p><p>Total: <b id="ft">100%</b> <span id="fs"></span></p><button type="submit">Save Formula</button></div>
<div class="card"><b>Grade scale</b><div class="tw"><table><tr><th>Percent</th><th>Grade</th><th>Remark</th></tr><tr><td>96–100</td><td>1.00</td><td>Excellent</td></tr><tr><td>90–95</td><td>1.50</td><td>Very Good</td></tr><tr><td>80–89</td><td>2.00</td><td>Good</td></tr><tr><td>75–79</td><td>3.00</td><td>Passed</td></tr><tr><td>Below 75</td><td>5.00</td><td>Failed</td></tr></table></div></div>
</form>
@endsection
@push('scripts')
<script>
(function(){var f=document.querySelectorAll('.w'),t=document.getElementById('ft'),s=document.getElementById('fs');
function up(){var n=0;f.forEach(function(i){n+=+i.value||0});t.textContent=n+'%';s.innerHTML=n===100?'<span class="ok">✓ valid</span>':'<span class="bad">must equal 100%</span>'}
f.forEach(function(i){i.addEventListener('input',up)});up()})();
</script>
@endpush
