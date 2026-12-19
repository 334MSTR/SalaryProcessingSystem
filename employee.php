<?php
/*BUGS IN employee.php
 2. System wide problem, you have to reload the page for the data submitted in the form to reload
 */
require_once "db.php";

$isEditing = false;
$employeeData = [];

// ADD EMPLOYEE
if (isset($_POST['submit'])) {

    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNumber = $_POST['phoneNumber'];

    if (!preg_match('/^[0-9]{10}$/', $phoneNumber)) {
    die("Invalid phone number. Enter exactly 10 digits.");
    }
    $department = $_POST['department'];
    $basicSalary = $_POST['basicSalary'];
    $dateHired = $_POST['dateHired'];

    $employeeResult = mysqli_query($conn,
        "INSERT INTO employeetb
        (firstName, lastName, phoneNumber, department, basicSalary, dateHired)
        VALUES
        ('$firstName', '$lastName', '$phoneNumber', '$department', '$basicSalary', '$dateHired')"
    );

    header("Location: employee.php");
    exit();
}

// UPDATE EMPLOYEE
if (isset($_POST['update'])) {

    $employeeID = $_POST['employeeID'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNumber = $_POST['phoneNumber'];
    if (!preg_match('/^[0-9]{10}$/', $phoneNumber)) {
    die("Invalid phone number. Enter exactly 10 digits.");
    }
    $department = $_POST['department'];
    $basicSalary = $_POST['basicSalary'];
    $dateHired = $_POST['dateHired'];

    $updateResult = mysqli_query($conn,
        "UPDATE employeetb SET
            firstName = '$firstName',
            lastName = '$lastName',
            phoneNumber = '$phoneNumber',
            department = '$department',
            basicSalary = '$basicSalary',
            dateHired = '$dateHired'
        WHERE employeeID = '$employeeID'"
    );
    if($updateResult){
        header("Location: employee.php");
        exit();
    }
}

// DELETE EMPLOYEE
if (isset($_POST['deleteEmployee'])) {

    $employeeID = $_POST['employeeID'];

    mysqli_query($conn,
        "DELETE FROM employeetb WHERE employeeID = '$employeeID'"
    );

    header("Location: employee.php");
    exit();
}

// FETCH EMPLOYEE FOR EDITING
if (isset($_POST['updateEmployee'])) {

    $employeeID = $_POST['employeeID'];

    $editQuery = mysqli_query($conn,
        "SELECT * FROM employeetb WHERE employeeID = '$employeeID'"
    );

    if (mysqli_num_rows($editQuery) > 0) {
        $employeeData = mysqli_fetch_assoc($editQuery);
        $isEditing = true;
    }
}

// FETCH EMPLOYEES FOR TABLE
$sql = "SELECT * FROM employeetb";
$result = mysqli_query($conn, $sql);

?>

 <!--access through http://localhost/salaryprocessingsystem/employee.php-->

<html>
    <head>
        <title>Employee page</title>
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
            <div class="tablecontainer">
                <p class="tblname">Employee Table</p>
                <button class="addnew" type="button" data-target="employeeForm">Add New</button>
                <table id="employeetable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Basic Salary</th>
                            <th>Date Hired</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0)
                            {
                                while($employee = mysqli_fetch_assoc($result)){
                                    ?>
                                <tr>
                                    <td><?= $employee["employeeID"]; ?></td>
                                    <td><?= $employee["firstName"]; ?></td>
                                    <td><?= $employee["lastName"]; ?></td>
                                    <td><?= $employee["phoneNumber"]; ?></td>
                                    <td><?= $employee["department"]; ?></td>
                                    <td>Ksh<?= number_format((float)$employee["basicSalary"], 2); ?></td>
                                    <td><?= $employee["dateHired"]; ?></td>
                                    <td>
                                        <!--UPDATE DATA-->
                                        <form action="employee.php" method="POST" class="edit">
                                            <input type="hidden" name="employeeID" value="<?= $employee['employeeID'] ?>">

                                            <button type="submit" name="updateEmployee">UPDATE</button>
                                        </form>
                                        
                                        <!--DELETE DATA-->
                                        <form action="employee.php" method="POST" class="delete" onsubmit="return confirm('Are you sure you want to delete')">
                                            <input type="hidden" name="employeeID" value="<?= $employee['employeeID'] ?>">

                                            <button type="submit" name="deleteEmployee">DELETE</button>                                                     
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                }
                            }
                            else
                            {
                                echo "<tr><td colspan='7'>No data found</td></tr>";
                            }
                            ?>
                    </tbody>
                </table>
            </div>
        </section>
        <!--FORM SECTION-->
        <section class="modal <?= $isEditing ? '' : 'hidden' ?>" id="employeeForm">
            <div class="modal-content employee">
                <button type="button" class="close-modal">&times;</button>
                <h3>EMPLOYEE FORM</h3>

                <form id="employeeform" method="POST" action="employee.php">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="employeeID"
                            value="<?= $employeeData['employeeID'] ?>">
                    <?php endif; ?>
                    <div class="formgrid">
                        <div class="formgroup">
                        <label for="firstName">First Name</label>
                        <input type="text" id="firstName" name="firstName"
                            value="<?= htmlspecialchars($employeeData['firstName'] ?? '') ?>" required>
                    </div>

                    <div class="formgroup">
                        <label for="lastName">Last Name</label>
                        <input type="text" id="lastName" name="lastName"
                            value="<?= htmlspecialchars($employeeData['lastName'] ?? '') ?>" required>
                    </div>

                    <div class="formgroup">
                        <label for="phoneNumber">Phone</label>
                        <input type="tel" id="phoneNumber" name="phoneNumber" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="0712345678" required>
                    </div>

                    <div class="formgroup">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department"
                            value="<?= htmlspecialchars($employeeData['department'] ?? '') ?>" required>
                    </div>

                    <div class="formgroup">
                        <label for="basicSalary">Basic Salary</label>
                        <input type="text" id="basicSalary" name="basicSalary"
                            value="<?= htmlspecialchars($employeeData['basicSalary'] ?? '') ?>" required>
                    </div>

                    <div class="formgroup">
                        <label for="dateHired">Date Hired</label>
                        <input type="date" id="dateHired" name="dateHired"
                            value="<?= htmlspecialchars($employeeData['dateHired'] ?? '') ?>" required>
                    </div>

                    <div class="formactions">
                        <button type="submit"
                            name="<?= $isEditing ? 'update' : 'submit' ?>"
                                class="save-button">
                            <?= $isEditing ? 'Update Employee' : 'Save Employee' ?>
                        </button>
                        <button type="reset">Clear Form</button>
                    </div>
                    </div>
                </form>
            </div>
    </section>
        <script src="assets/script.js"></script>
    </body>
</html>