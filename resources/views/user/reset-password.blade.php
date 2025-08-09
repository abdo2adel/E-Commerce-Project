@extends('layouts.main-layout')
@extends('layouts.scripts-&-styles')

@section('content')
    <form method="POST" action="{{ route('resetPassword') }}" class="container">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>البريد الإلكتروني:</label>
        <input type="email" name="email" required>
        @error('email') <p>{{ $message }}</p> @enderror
        <label>كلمة المرور الجديدة:</label>
        <input type="password" name="password" required>
        @error('password') <p>{{ $message }}</p> @enderror
        <button type="submit">تحديث كلمة المرور</button>
    </form>
    @if (session('message'))
        <div class="container">
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        </div>
    @endif

    @if (session('message failed'))
        <div class="container">
            <div class="alert alert-danger">
                {{ session('message failed') }}
            </div>
        </div>
    @endif
@endsection