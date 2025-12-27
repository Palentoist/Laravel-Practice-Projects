@extends('layout.app')

@section('content')
<h1>Edit Student</h1>

<form method="POST" action="/students/{{ $student->id }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ $student->name }}">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ $student->email }}">
    </div>

    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" value="{{ $student->age }}">
    </div>

    <div class="form-actions">
        <button class="btn btn-primary">Update Student</button>
    </div>
</form>
@endsection
