@extends('layouts.main-layout')
@extends('layouts.scripts-&-styles')

@section('content')

<form action="{{ route('sendChat') }}" method="POST">
    @method('POST')
    @csrf
    <input type="text" name="message" placeholder="Search for a term..." required>
</form>
@endsection