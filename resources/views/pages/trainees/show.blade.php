@extends('layout.nav')
@section('title', 'trainee Profile')

@section('content')
    <div class="card card-primary">
        <h2>Trainees profile</h2>
        <ul>
            <li>Trainee Id: {{ $trainees['id'] }}</li>
            <li>Trainee Id: {{ $trainees['name'] }}</li>
            <li>Trainee Id: {{ $trainees['email'] }}</li>
        </ul>
    </div>

@endsection
