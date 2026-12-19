# Salary Processing System

A web-based Salary Processing System developed using PHP and MySQL. The application helps manage employee records, configure salary deductions, and generate payroll records.

## Features

- **Employee Management** – Add, view, edit, and delete employee records.
- **Payroll Management** – Generate and update payroll records.
- **Deduction Management** – Configure and manage fixed-value salary deductions.
- **Automatic Salary Calculations** – Calculate gross salary, total deductions, and net salary.
- **Payroll Records** – Store payroll information and associated deductions in the database.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP

## Requirements

Before running the application, ensure you have:

- XAMPP installed.
- Apache and MySQL services running.
- A web browser.
- A code editor (e.g. Visual Studio Code).

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/334MSTR/SalaryProcessingSystem.git
```
### 2. Move the Project

Place the project folder inside XAMPP's `htdocs` directory.

Example:

```text
C:\xampp\htdocs\salaryprocessingsystem
```

### 3. Create the Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create a database named:

```sql
salarysystemdb
```

3. Import the project's SQL database file if one is included in the repository.

### 4. Configure the Database Connection

Open `db.php` and configure the database credentials to match your local environment.

**Note:** Change the project port in db.php to "port=3306" If your MySQL server uses a different port, update the connection configuration accordingly.

### 5. Run the Application

Ensure Apache and MySQL are running in XAMPP.

Open your browser and navigate to:

```text
http://localhost/salaryprocessingsystem/
```

## Database Structure

The application uses four main tables:

| Table | Purpose |
|---|---|
| `employeetb` | Stores employee information. |
| `payrolltb` | Stores payroll and salary calculation records. |
| `deductiontb` | Stores available salary deductions. |
| `payrolldeductionstb` | Links payroll records to their associated deductions. |

## Salary Calculation

The system uses the following calculations:

**Gross Salary**

```text
Gross Salary = Basic Salary + Allowances
```

**Total Deductions**

```text
Total Deductions = Sum of Selected Deductions
```

**Net Salary**

```text
Net Salary = Gross Salary - Total Deductions
```



