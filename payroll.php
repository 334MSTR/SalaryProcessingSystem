<?php
//BUGS IN PAYROLL.PHP
/*deduction logic. payroll.
1. php needs to fetch deduction rate, and calclation type and calculate the deduction amount based on the calculation type(fixed amount or percentage)
    REMEDY: remove calculation type to reduce complexity in the calculation
2. you have to reload the page twice for the data to be logged into the database. this is a system wide problem on all pages

*/
    require_once "db.php";

    $sql = "SELECT * FROM payrolltb";
    $result = mysqli_query($conn, $sql);

    $employeeResult = mysqli_query($conn, "SELECT employeeID, firstName, lastName FROM employeetb");

    $deductionQuery = "SELECT * FROM deductiontb";
    $deductionResult = mysqli_query($conn, $deductionQuery);

    // Form Insert function
    if (isset($_POST['submit'])) {

    $employeeID = (int)$_POST['employeeID'];
    $payPeriod = $_POST['payPeriod'];
    $allowances = (float)($_POST['allowances'] ?? 0);

    // Get selected deduction IDs
    $deductions = $_POST['deductions'] ?? [];

    // Fetch employee's basic salary
    $employeeQuery = mysqli_query($conn,
        "SELECT basicSalary FROM employeetb
         WHERE employeeID = '$employeeID'"
    );

    $employee = mysqli_fetch_assoc($employeeQuery);
    $basicSalary = (float)$employee['basicSalary'];

    // Calculate gross salary
    $grossSalary = $basicSalary + $allowances;

    // Calculate total deductions
    $totalDeductions = 0;
    $deductionDetails = [];

    foreach ($deductions as $deductionID) {

        $deductionID = (int)$deductionID;

        // Fetch the selected deduction's rate
        $deductionQuery = mysqli_query($conn,
            "SELECT deductionRate FROM deductiontb
             WHERE deductionID = '$deductionID'"
        );

        if ($deductionQuery && mysqli_num_rows($deductionQuery) > 0) {

            $deduction = mysqli_fetch_assoc($deductionQuery);

            $amount = (float)$deduction['deductionRate'];

            // Add this amount to the running total
            $totalDeductions += $amount;

            // Store individual deduction details
            $deductionDetails[] = [
                'deductionID' => $deductionID,
                'amount' => $amount
            ];
        }
    }

    // Calculate net salary
    $netSalary = $grossSalary - $totalDeductions;

    // Insert payroll summary
    $payrollResult = mysqli_query($conn,
        "INSERT INTO payrolltb
        (employeeID, payPeriod, basicSalary, allowances,
         grossSalary, totalDeductions, netSalary)
        VALUES
        ('$employeeID', '$payPeriod', '$basicSalary', '$allowances',
         '$grossSalary', '$totalDeductions', '$netSalary')"
    );

    if ($payrollResult) {

        // Get the ID of the newly created payroll record
        $payrollID = mysqli_insert_id($conn);

        // Insert each selected deduction into the bridge table
        foreach ($deductionDetails as $detail) {

            $deductionID = $detail['deductionID'];
            $amount = $detail['amount'];

            mysqli_query($conn,
                "INSERT INTO payrolldeductionstb
                (payrollID, deductionID, amount)
                VALUES
                ('$payrollID', '$deductionID', '$amount')"
            );
        }

        header("Location: payroll.php");
        exit();
    }
    else {
        echo "Payroll could not be generated: " . mysqli_error($conn);
    }
}
    //delete form function
    if(isset($_POST['deletePayroll'])){
        $payrollID = $_POST['payrollID'];

        $payrollDelete = mysqli_query($conn,
            "DELETE FROM payrolltb WHERE payrollID = '$payrollID'"
    );
    header("Location: payroll.php");
    exit();
    }

?>

<html>
    <head>
        <title>Payroll Page</title>
        <link rel = "stylesheet" href="assets/style.css">
    </head>
    <body>
        <!--NAV LINKS-->
        <nav class="navbar">

        <a href="#" class="logo">SALARY PROCESSING SYSTEM</a>
        
            <ul class="navlinks">
                <li><a href="home.php">HOME</a></li>
                <li><a href="employee.php">EMPLOYEE</a></li>
                <li><a href="payroll.php">PAYROLL</a></li>
                <li><a href="deductions.php">DEDUCTIONS</a></li>
            </ul>
        </nav>
        <!--TABLE SECTION-->
        <section class="tablesect">
            <p class="tblname">Payroll Table</p>
            <button class="addnew" type="button" data-target="payrollForm">Add New</button>
            <div class="tablecontainer">
                <table class="payrolltable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee ID</th>
                            <th>Period</th>
                            <th>Basic Salary</th>
                            <th>Allowances</th>
                            <th>Gross Salary</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if(mysqli_num_rows($result) > 0){
                                while($payroll = mysqli_fetch_assoc($result)){
                                    ?>
                                        <tr>
                                            <td><?= $payroll["payrollID"] ?></td>
                                            <td><?= $payroll["employeeID"] ?></td>
                                            <td><?= $payroll["payPeriod"] ?></td>
                                            <td>Ksh<?= number_format((float)$payroll["basicSalary"], 2) ?></td>
                                            <td>Ksh<?= number_format((float)$payroll["allowances"], 2) ?></td>
                                            <td>Ksh<?= number_format((float)$payroll["grossSalary"], 2) ?></td>
                                            <td>Ksh<?= number_format((float)$payroll["totalDeductions"], 2) ?></td>
                                            <td>Ksh<?= number_format((float)$payroll["netSalary"], 2) ?></td>                                            
                                            <td>
                                                <form action="payroll.php" method="POST" class="delete" onsubmit="return confirm('Are you sure you want to delete')">
                                                    <input type="hidden" name="payrollID" value="<?= $payroll['payrollID'] ?>">

                                                    <button type="submit" name="deletePayroll">DELETE</button>                                                     
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                }
                            }
                            else
                            {
                                echo "<tr><td colspan = '7'>No data found</td></tr>";
                            }


                        ?>
                    </tbody>
                </table>
            </div>
        </section>
        <!--FORM SECTION-->
        <sectioin class="form hidden" id="payrollForm" >
            <div class="payroll">
                <h3>PAYROLL FORM</h3>

                <form id="payrollfrom" method="POST" action="payroll.php">

                <!--PICKUP FROM HERE-->
                    <div class="formgrid">
                        <div class="formgroup">
                            <label for="employeeID">Employee</label>
                            <select name="employeeID" id="employeeID" required>
                                <option value="">Select Employee</option>
                                
                                <?php while($employee = mysqli_fetch_assoc($employeeResult)): ?>
                                    <option value="<?= $employee['employeeID'] ?>">
                                        <?= $employee['employeeID'] ?> - 
                                        <?= htmlspecialchars($employee['firstName']) ?>
                                        <?= htmlspecialchars($employee['lastName']) ?>
                                    </option>
                                <?php endwhile;?>
                            </select>
                        </div>

                        <div class="formgroup">
                            <label for="payPeriod">Pay Period</label>
                            <input type="date" name="payPeriod" required>
                        </div>

                        <div class="formgroup">
                            <label for="allowances">Allowances</label>
                            <input type="text" name="allowances">
                        </div>

                            <h3>Check all applicable deductions</h3>

                        <div class="deductioncheckbox">
                            <?php 
                                while($deduction = mysqli_fetch_assoc($deductionResult)):
                             ?>
                                <label>
                                    <input type="checkbox" name="deductions[]" value="<?= $deduction['deductionID'] ?>">
                                    <?= htmlspecialchars($deduction['deductionName']) ?>
                                </label>
                            <?php endwhile?>
                        </div>

                        <div class="formactions">
                            <button type="submit" name="submit" class="save-button">Generate Payroll</button>
                            <button type="reset">Clear Form</button>
                        </div>
                    </div>
                </form>  
            </div>

        </sectioin>
        <script src="assets/script.js"></script>
    </body>
</html>