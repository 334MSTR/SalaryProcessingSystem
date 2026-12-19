<?php
/**
 * home needs a bit of polishing on the style but everything else I think works propperly
 */
?>

<!--access through http://localhost/salaryprocessingsystem/home.php-->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            margin: 0;
            display: grid;
            grid-template-columns: 220px 1fr;
            grid-template-rows: 52px 1fr;
            min-height: 100vh;
        }
        .header {
            grid-column: 1/3;
            background-color: #B7CADD;
            color: #493636;
            font-size: 14px;
        }
        .sidebar {
            grid-column: 1;
            background-color: #565449;
        }
        .main {
            grid-column: 2;
            background-color: #d2d2d2;
        }
        .sysname {
            margin-left: 15px;
            font-weight: bold;
        }
        .infogrid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 20px;
        }
    </style>
</head>
<body>
    <header class="header">
        <h2 class="sysname">SALARY PROCESSING SYSTEM</h2>
    </header>
    <aside class="sidebar">
        <div class="tables">
            <h3>TABLES</h3>
            <ul>
                <li><a href="employee.php">Employee</a></li>
                <li><a href="payroll.php">Payroll</a></li>
                <li><a href="deductions.php">Deductions</a></li>
            </ul>
        </div>
        <div class="forms">
            <h3>FORMS</h3>
            <ul>
                <li><a href="#" onclick=" showForm('employeeform')">Employee</a></li>
                <li><a href="#" onclick=" showForm('payrollform')">Payroll</a></li>
                <li><a href="#" onclick=" showForm('deductionsform')">Deductions</a></li>
            </ul>
        </div>
    </aside>
    <main class="main">
        <h2 class="sysname">DASHBOAD</h2>
        <div class="infogrid">
            <div class="topcards">
                <p>holder</p>
            </div>
            <div class="topcards">
                <p>holder</p>
            </div>
        </div>
        <div class="clickgrid">
            <a href="employee.php">
            <div class="bottomcards">
                <p>EMPLOYEES</p>
            </div>
            </a>
            <a href="payroll.php">
            <div class="bottomcards">
                <p>PAYROLL</p>
            </div>
            </a>

            <a href="deductions.php">
            <div class="bottomcards">
                <p>DEDUCTIONS</p>
            </div>
            </a>
        </div>
    </main>

    <script src="/assets/script.js"></script>
</body>
</html>