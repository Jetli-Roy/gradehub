@extends('layouts.app')
@section('title', 'Chat')
@section('group', 'Process')
@section('desc', 'Messaging between students, educators and staff.')
@section('content')
<div class="card chat"><div><div class="ct on"><b>Ana Reyes</b></div><div class="ct"><b>Mark Lee</b></div><div class="ct"><b>IT101-A Group</b></div></div><div class="msgs"><div class="ml" id="ml"><div class="m">Hi! Midterm grades are posted.</div><div class="m me">Thank you, ma’am!</div></div><div class="send"><input id="ci" placeholder="Type a message…"><button type="button" id="cs">Send</button></div></div></div>
@endsection
@push('scripts')
<script>
// Placeholder only: wire this to POST /api/messages and GET /api/messages/{user}.
function send(){var v=document.getElementById('ci').value.trim();if(!v)return;var d=document.createElement('div');d.className='m me';d.textContent=v;document.getElementById('ml').appendChild(d);document.getElementById('ci').value=''}
document.getElementById('cs').onclick=send;document.getElementById('ci').onkeydown=function(e){if(e.key==='Enter')send()};
</script>
@endpush
