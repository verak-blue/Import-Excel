# Dynamic Excel Report – Laravel Starter Project

A Laravel starter module that lets users upload `.xlsx` templates and generate reports from database records.

## Requirements
- PHP 8.2+ (check your Laravel version's requirements)
- Laravel 11 or 12
- MySQL or MariaDB
- PhpSpreadsheet

## 1. Create a Laravel application

```bash
composer create-project laravel/laravel dynamic-excel-report
cd dynamic-excel-report
```

## 2. Install PhpSpreadsheet

```bash
composer require phpoffice/phpspreadsheet
```

## 3. Copy this package into your Laravel application

Copy the `app/`, `database/`, `resources/`, and `routes/` directories into your Laravel project. Merge the route definitions into your existing `routes/web.php` rather than replacing your routes file.

Copy `samples/employee-template.xlsx` to a location on your computer. Upload it through the application.

## 4. Configure your database

Create a MySQL database, then set its connection details in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Update the database name, username, and password for your MySQL setup, then run:

```bash
php artisan migrate --seed
```

This adds ten synthetic employees to an empty `employees` table for testing report generation. If the migrations have already run, seed the sample data with `php artisan db:seed --class=EmployeeSeeder`. Existing employee records are preserved; the sample data is skipped when the table already contains records.

The same command seeds a sample Chart of Accounts with asset, liability, equity, revenue, and expense accounts. Manage accounts at `/chart-of-accounts`. To seed them separately, run `php artisan db:seed --class=ChartOfAccountsSeeder`; existing accounts are preserved.

Chart of Accounts supports unique account codes, account types, optional parent accounts, descriptions, active status, and create/edit/delete actions. Account levels are calculated from the parent hierarchy, starting at Level 1 for top-level accounts. Parent accounts cannot be deleted while they still have child accounts. It does not post transactions or calculate balances.

## 5. Run the application

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000/excel-report

## 6. Use the sample

1. Open the Excel template in `samples/employee-template.xlsx`.
2. The sample detail row is row 6. Its cells contain placeholders such as `{{employee_name}}`.
3. Upload the file in the Laravel page and set the detail template row to `6`.
4. Generate the report.

The `EmployeeSeeder` provides sample employee records so you can test report generation immediately after seeding.

## Template rules

- Use an `.xlsx` workbook.
- Put one placeholder in each detail cell, for example `{{employee_name}}`, `{{position}}`, `{{salary}}`.
- The detail row is copied for every returned database record.
- You can reorder or remove placeholder columns in Excel.
- Supported sample fields: `no`, `employee_name`, `position`, `department`, `salary`, `join_date`.
- The report query is intentionally defined in the controller. Do not let uploaded templates execute arbitrary SQL.

## Important limitations

This is a starter project, not a universal Excel designer. The current generator supports one repeating detail row and copies cell styles and row height. Complex merged cells inside repeating detail sections, multiple grouped sections, formula translation, charts, and advanced print layouts need additional implementation and testing.

For production, add authentication/authorization, upload scanning, template ownership, file retention policies, report filters, queue jobs for large exports, and stricter template validation.
# Import-Excel
# Import-Excel
# Import-Excel
