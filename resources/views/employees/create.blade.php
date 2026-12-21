@extends('layouts.app')
@section('title', 'Add Employee')
@section('content')
<div class="card">
    <h1>Add Employee</h1>
    <p class="muted">All fields are validated by StoreEmployeeRequest before saving.</p>
    <form method="POST" action="{{ route('employees.store') }}">
        @csrf
        @include('employees._form')
        <p><button class="btn" type="submit">Save Employee</button> <a class="btn btn-muted" href="{{ route('employees.index') }}">Cancel</a></p>
    </form>
</div>
@endsection
