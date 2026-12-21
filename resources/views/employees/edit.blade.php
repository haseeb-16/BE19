@extends('layouts.app')
@section('title', 'Edit Employee')
@section('content')
<div class="card">
    <h1>Edit Employee: {{ $employee->name }}</h1>
    <p class="muted">The unique email rule ignores this employee's own ID.</p>
    <form method="POST" action="{{ route('employees.update', $employee) }}">
        @csrf
        @method('PUT')
        @include('employees._form')
        <p><button class="btn" type="submit">Update Employee</button> <a class="btn btn-muted" href="{{ route('employees.index') }}">Cancel</a></p>
    </form>
</div>
@endsection
