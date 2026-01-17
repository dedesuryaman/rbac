@extends('layouts.app')

@section('content')
<h1>Profile {{ $user->name }}</h1>
<p>Email: {{ $user->email }}</p>
@endsection
