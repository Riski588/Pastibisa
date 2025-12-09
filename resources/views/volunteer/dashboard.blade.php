@extends('templates.app')
@section('content')
@csrf
<h4>Dasboard Volunteer</h4>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}
        <b>Selamat Datang, {{ Auth::user()->name }}</b>
    </div>
    @endif
@endsection