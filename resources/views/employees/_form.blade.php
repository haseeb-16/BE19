@php($editing = isset($employee))
@if ($errors->any())
    <div class="alert" style="background:#fee2e2;color:#991b1b">
        <strong>Please correct the following errors:</strong>
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<label for="employee_code">Employee Code</label>
<input id="employee_code" name="employee_code" value="{{ old('employee_code', $employee->employee_code ?? '') }}" placeholder="EMP-0001" class="@error('employee_code') input-error @enderror">
@error('employee_code')<div class="error">{{ $message }}</div>@enderror

<label for="name">Full Name</label>
<input id="name" name="name" value="{{ old('name', $employee->name ?? '') }}" class="@error('name') input-error @enderror">
@error('name')<div class="error">{{ $message }}</div>@enderror

<label for="email">Email</label>
<input id="email" type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" class="@error('email') input-error @enderror">
@error('email')<div class="error">{{ $message }}</div>@enderror

<label for="phone">Phone</label>
<input id="phone" name="phone" value="{{ old('phone', $employee->phone ?? '') }}" placeholder="03001234567" class="@error('phone') input-error @enderror">
@error('phone')<div class="error">{{ $message }}</div>@enderror

<label for="department_id">Department</label>
<select id="department_id" name="department_id" class="@error('department_id') input-error @enderror">
    <option value="">Select department</option>
    @foreach($departments as $department)
        <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id ?? '') == $department->id)>{{ $department->name }}</option>
    @endforeach
</select>
@error('department_id')<div class="error">{{ $message }}</div>@enderror

<label for="designation_id">Designation</label>
<select id="designation_id" name="designation_id" class="@error('designation_id') input-error @enderror">
    <option value="">Select designation</option>
    @foreach($designations as $designation)
        <option value="{{ $designation->id }}" @selected(old('designation_id', $employee->designation_id ?? '') == $designation->id)>{{ $designation->title }}</option>
    @endforeach
</select>
@error('designation_id')<div class="error">{{ $message }}</div>@enderror

<label for="joining_date">Joining Date</label>
<input id="joining_date" type="date" name="joining_date" value="{{ old('joining_date', isset($employee) ? $employee->joining_date->format('Y-m-d') : '') }}" max="{{ now()->toDateString() }}" class="@error('joining_date') input-error @enderror">
@error('joining_date')<div class="error">{{ $message }}</div>@enderror

<label for="salary">Monthly Salary</label>
<input id="salary" type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $employee->salary ?? '') }}" class="@error('salary') input-error @enderror">
@error('salary')<div class="error">{{ $message }}</div>@enderror

<label for="employment_status">Employment Status</label>
<select id="employment_status" name="employment_status" class="@error('employment_status') input-error @enderror">
    @foreach(['active' => 'Active', 'inactive' => 'Inactive', 'on_leave' => 'On Leave'] as $value => $label)
        <option value="{{ $value }}" @selected(old('employment_status', $employee->employment_status ?? 'active') === $value)>{{ $label }}</option>
    @endforeach
</select>
@error('employment_status')<div class="error">{{ $message }}</div>@enderror
