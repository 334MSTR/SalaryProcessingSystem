
<?php
require_once "db.php";

$isEditing = false;
$payrollData = [];
$selectedDeductions = [];

// ADD OR UPDATE PAYROLL
if (isset($_POST['submit']) || isset($_POST['update'])) {

    $isUpdating = isset($_POST['update']);

    $employeeID = (int)$_POST['employeeID'];
    $payPeriod = $_POST['payPeriod'];
    $allowances = (float)($_POST['allowances'] ?? 0);
    $deductions = $_POST['deductions'] ?? [];

    $payrollID = $isUpdating ? (int)$_POST['payrollID'] : 0;

    // Fetch employee basic salary
    $employeeStmt = $conn->prepare(
        "SELECT basicSalary FROM employeetb WHERE employeeID = ?"
    );
    $employeeStmt->bind_param("i", $employeeID);
    $employeeStmt->execute();

    $employeeResult = $employeeStmt->get_result();
    $employee = $employeeResult->fetch_assoc();

    if (!$employee) {
        die("Employee not found.");
    }

    $basicSalary = (float)$employee['basicSalary'];

    // Calculate gross salary
    $grossSalary = $basicSalary + $allowances;

    // Calculate deductions
    $totalDeductions = 0;
    $deductionDetails = [];

    $deductionStmt = $conn->prepare(
        "SELECT deductionRate FROM deductiontb WHERE deductionID = ?"
    );

    foreach ($deductions as $deductionID) {

        $deductionID = (int)$deductionID;

        $deductionStmt->bind_param("i", $deductionID);
        $deductionStmt->execute();

        $deductionResult = $deductionStmt->get_result();
        $deduction = $deductionResult->fetch_assoc();

        if ($deduction) {

            $amount = (float)$deduction['deductionRate'];

            $totalDeductions += $amount;

            $deductionDetails[] = [
                'deductionID' => $deductionID,
                'amount' => $amount
            ];
        }
    }

    $deductionStmt->close();

    // Calculate net salary
    $netSalary = $grossSalary - $totalDeductions;

    // Start transaction
    $conn->begin_transaction();

    try {

        if ($isUpdating) {

            // UPDATE PAYROLL SUMMARY
            $stmt = $conn->prepare(
                "UPDATE payrolltb SET
                    employeeID = ?,
                    payPeriod = ?,
                    basicSalary = ?,
                    allowances = ?,
                    grossSalary = ?,
                    totalDeductions = ?,
                    netSalary = ?
                 WHERE payrollID = ?"
            );

            $stmt->bind_param(
                "isdddddi",
                $employeeID,
                $payPeriod,
                $basicSalary,
                $allowances,
                $grossSalary,
                $totalDeductions,
                $netSalary,
                $payrollID
            );

            $stmt->execute();
            $stmt->close();

            // REMOVE OLD DEDUCTION RECORDS
            $deleteStmt = $conn->prepare(
                "DELETE FROM payrolldeductionstb WHERE payrollID = ?"
            );

            $deleteStmt->bind_param("i", $payrollID);
            $deleteStmt->execute();
            $deleteStmt->close();

        } else {

            // INSERT NEW PAYROLL SUMMARY
            $stmt = $conn->prepare(
                "INSERT INTO payrolltb
                (employeeID, payPeriod, basicSalary, allowances,
                 grossSalary, totalDeductions, netSalary)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isddddd",
                $employeeID,
                $payPeriod,
                $basicSalary,
                $allowances,
                $grossSalary,
                $totalDeductions,
                $netSalary
            );

            $stmt->execute();

            // Get newly generated payroll ID
            $payrollID = $conn->insert_id;

            $stmt->close();
        }

        // INSERT SELECTED DEDUCTIONS
        $insertDeduction = $conn->prepare(
            "INSERT INTO payrolldeductionstb
            (payrollID, deductionID, amount)
            VALUES (?, ?, ?)"
        );

        foreach ($deductionDetails as $detail) {

            $deductionID = $detail['deductionID'];
            $amount = $detail['amount'];

            $insertDeduction->bind_param(
                "iid",
                $payrollID,
                $deductionID,
                $amount
            );

            $insertDeduction->execute();
        }

        $insertDeduction->close();

        // Commit all database changes
        $conn->commit();

        header("Location: payroll.php");
        exit();

    } catch (mysqli_sql_exception $e) {

        $conn->rollback();

        die("Payroll operation failed: " . $e->getMessage());
    }
}


// DELETE PAYROLL
if (isset($_POST['deletePayroll'])) {

    $payrollID = (int)$_POST['payrollID'];

    $deleteStmt = $conn->prepare(
        "DELETE FROM payrolltb WHERE payrollID = ?"
    );

    $deleteStmt->bind_param("i", $payrollID);
    $deleteStmt->execute();
    $deleteStmt->close();

    header("Location: payroll.php");
    exit();
}


// FETCH PAYROLL FOR EDITING
if (isset($_POST['updatepayroll'])) {

    $payrollID = (int)$_POST['payrollID'];

    $editStmt = $conn->prepare(
        "SELECT * FROM payrolltb WHERE payrollID = ?"
    );

    $editStmt->bind_param("i", $payrollID);
    $editStmt->execute();

    $editResult = $editStmt->get_result();

    if ($editResult->num_rows > 0) {

        $payrollData = $editResult->fetch_assoc();
        $isEditing = true;

        // Fetch deductions already assigned to this payroll
        $deductionEditStmt = $conn->prepare(
            "SELECT deductionID
             FROM payrolldeductionstb
             WHERE payrollID = ?"
        );

        $deductionEditStmt->bind_param("i", $payrollID);
        $deductionEditStmt->execute();

        $deductionEditResult = $deductionEditStmt->get_result();

        while ($row = $deductionEditResult->fetch_assoc()) {
            $selectedDeductions[] = (int)$row['deductionID'];
        }

        $deductionEditStmt->close();
    }

    $editStmt->close();
}


// FETCH DATA FOR PAGE DISPLAY
$sql = "SELECT * FROM payrolltb";
$result = mysqli_query($conn, $sql);

$employeeResult = mysqli_query(
    $conn,
    "SELECT employeeID, firstName, lastName FROM employeetb"
);

$deductionResult = mysqli_query(
    $conn,
    "SELECT * FROM deductiontb"
);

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
                                                <!--UPDATE DATA-->
                                                <form action="payroll.php" method="POST" class="edit">
                                                    <input type="hidden" name="payrollID" value="<?= $payroll['payrollID'] ?>">
                                                    <button type="submit" name="updatepayroll">UPDATE</button>
                                                </form>
                                                <!--DELETE DATA-->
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
        <section class="modal <?= $isEditing ? '' : 'hidden' ?>" id="payrollForm">
            <div class="modal-content payroll">
            <button type="button" class="close-modal">&times;</button>
            <h3>PAYROLL FORM</h3>

            <form id="payrollfrom" method="POST" action="payroll.php">
            <?php if ($isEditing): ?>
                <input type="hidden" name="payrollID"
                    value="<?= $payrollData['payrollID'] ?>">
                <?php endif; ?>
            <!--PICKUP FROM HERE-->
            <div class="formgrid">
                <div class="formgroup">
                    <label for="employeeID">Employee</label>
                    <select name="employeeID" id="employeeID" required>
                        <option value="">Select Employee</option>

                        <?php while($employee = mysqli_fetch_assoc($employeeResult)): ?>

                        <option value="<?= $employee['employeeID'] ?>"
                        <?= ($isEditing && $payrollData['employeeID'] == $employee['employeeID']) ? 'selected' : '' ?>>

                        <?= $employee['employeeID'] ?> -
                        <?= htmlspecialchars($employee['firstName']) ?>
                        <?= htmlspecialchars($employee['lastName']) ?>

                        </option>

                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="formgroup">
                    <label for="payPeriod">Pay Period</label>
                    <input type="date" name="payPeriod"
                        value="<?= htmlspecialchars($payrollData['payPeriod'] ?? '') ?>"
                        required>
                </div>

                <div class="formgroup">
                    <label for="allowances">Allowances</label>
                    <input type="text" name="allowances"
                        value="<?= htmlspecialchars($payrollData['allowances'] ?? '') ?>">
                </div>

                <h3>Check all applicable deductions</h3>

                <div class="deductioncheckbox">

                    <?php while($deduction = mysqli_fetch_assoc($deductionResult)): ?>

                    <label>
                    <input
                        type="checkbox"
                        name="deductions[]"
                        value="<?= $deduction['deductionID'] ?>"
                        <?= in_array(
                        (int)$deduction['deductionID'],
                        $selectedDeductions,
                        true
                        ) ? 'checked' : '' ?>
                    >

                    <?= htmlspecialchars($deduction['deductionName']) ?>
                    </label>

                    <?php endwhile; ?>
                </div>
            </div>
            <div class="formactions">
                <button type="submit" name="<?= $isEditing ? 'update' : 'submit' ?>" class="save-button">
                    <?= $isEditing ? 'Update Payroll' : 'Generate Payroll' ?>
                </button>
                <button type="reset">Clear Form</button>
            </div>
        </form>
    </div>
</section>
        <script src="assets/script.js"></script>
    </body>
</html>