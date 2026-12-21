@extends('layouts.app')
@section('title', 'Employees')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Employees</h1><p class="muted">BE19 Form Request Validation demonstration.</p></div>
        <a class="btn" href="{{ route('employees.create') }}">+ Add Employee</a>
    </div>
    @if($employees->isEmpty())
        <p>No employees found. Add your first employee.</p>
    @else
    <table>
        <thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->employee_code }}</td><td>{{ $employee->name }}</td><td>{{ $employee->email }}</td>
                <td>{{ $employee->department->name }}</td><td>{{ $employee->designation->title }}</td><td>{{ ucfirst(str_replace('_', ' ', $employee->employment_status)) }}</td>
                <td class="actions">
                    <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                    <form class="inline" method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Move this employee to trash?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:18px">{{ $employees->links() }}</div>
    @endif
</div>
@endsection
