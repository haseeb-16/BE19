# BE19 – Laravel Form Request Validation

A fresh Laravel 12 employee management project demonstrating complete server-side validation.

## Requirements
- PHP 8.2+
- Composer 2+
- MySQL / XAMPP

## Installation (Windows / XAMPP)

1. Extract this project to `C:\xampp\htdocs\BE19`.
2. Start Apache and MySQL from XAMPP.
3. Create a database named `be19_employee_management` in phpMyAdmin.
4. Copy `.env.example` to `.env`.
5. Confirm database settings in `.env` (default XAMPP username is `root`, password often blank).
6. Run:

```powershell
composer install
New-Item -ItemType Directory -Force bootstrap\cache
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

7. Open `http://127.0.0.1:8000`.

## Validation implemented

- Employee code: required, unique, and custom `EMP-0000` format rule.
- Name: required, string, 2–100 characters.
- Email: valid and unique; update request ignores the current employee.
- Phone: required and format-checked.
- Department and designation: required and must exist.
- Joining date: required, valid, not in the future.
- Salary: numeric and non-negative.
- Employment status: `active`, `inactive`, or `on_leave`.

## Important files

- `app/Http/Requests/StoreEmployeeRequest.php`
- `app/Http/Requests/UpdateEmployeeRequest.php`
- `app/Rules/ValidEmployeeCode.php`
- `app/Http/Controllers/EmployeeController.php`
- `resources/views/employees/_form.blade.php`

Both controller write methods call `$request->validated()` before creating or updating a model. Laravel redirects back with errors and old input when validation fails; the Blade form displays field-level and summary errors.

## Test cases

1. Submit the form empty: required errors should appear.
2. Enter email `not-an-email`: email format error should appear.
3. Enter duplicate email `ayesha@example.com`: unique error should appear.
4. Enter employee code `EMP-ABC`: custom format error should appear.
5. Enter department/designation IDs not present in the database using a crafted request: `exists` validation rejects them.
6. Create a valid employee using a new code such as `EMP-0004` and a new email.
7. Edit that employee without changing their email: it should save successfully.
8. Try changing the email to `ayesha@example.com`: it should be rejected.
9. Try a negative salary or future joining date: it should be rejected.

## Notes
- Database unique indexes provide a second layer of protection against duplicate employee codes and emails.
- The phone rule is intentionally broad enough for common international and Pakistani phone number formats.
- The project uses Laravel's standard CSRF protection and resource routes.
