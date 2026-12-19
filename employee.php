<?php
    require_once "db.php";
    $sql = "SELECT * FROM employeetb";
    $result = mysqli_query($conn, $sql);
 /*BUGS IN employee.php
 1. when you reload the page twice the record gets duplicated in the next row
 2. System wide problem, you have to reload the page for the data submitted in the form to reload
 */

    //Form Insert function
    if(isset($_POST['submit'])){
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $phoneNumber = $_POST['phoneNumber'];
        $department = $_POST['department'];
        $basicSalary = $_POST['basicSalary'];
        $dateHired = $_POST['dateHired'];

        //sql insert query
        $employeeResult = mysqli_query($conn,
            "INSERT INTO employeetb
                (firstName, lastName, phoneNumber, Department, basicSalary, dateHired)
                VALUES
                ('$firstName', '$lastName', '$phoneNumber', '$department', '$basicSalary', '$dateHired')"
        );
        if($employeeResult){
            echo "<script>alert('Data logged successfully')</script>";
        }
        else
        {
          echo "<script>alert('Data not submitted')</script>";  
        }
        header("Location: employee.php");
        exit();
    }

    //delete form function
    if(isset($_POST['deleteEmployee'])){
        $employeeID = $_POST['employeeID'];

        $deleteEmployee = mysqli_query($conn,
            "DELETE FROM employeetb WHERE employeeID = '$employeeID'"
    );
    header("Location: employee.php");
    exit();
    }
?>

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
                                        <!--edit form-->
                                        <form action="employee.php" method="POST" class="edit">
                                            <input type="hidden" name="employeeID" value="<?= $employee['employeeID'] ?>">

                                            <button type="submit" name="updateEmployee">UPDATE</button>
                                        </form>
                                        
                                        <!--delete form-->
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
        <sectioin class="form hidden" id="employeeForm">
            <div class="employee">
                <h3>EMPLOYEE FORM</h3>

                <form id="employeeform" method="POST" action="employee.php">
                    <div class="formgrid">
                        <div class="formgroup">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" name="firstName" required>
                        </div>

                        <div class="formgroup">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" name="lastName" required>
                        </div>

                        <div class="formgroup">
                            <label for="phoneNumber">Phone</label>
                            <input type="tel" id="phoneNumber" name="phoneNumber">
                        </div>

                        <div class="formgroup">
                            <label for="department">Department</label>
                            <input type="text" id="department" name="department" required>
                        </div>

                        <div class="formgroup">
                            <label for="basicSalary">Basic Salary</label>
                            <input type="text" id="basicSalary" name="basicSalary" min="0" step="0.01" required>
                        </div>

                        <div class="formgroup">
                            <label for="dateHired">Date Hired</label>
                            <input type="date" id="dateHired" name="dateHired" required>
                        </div>

                        <div class="formactions">
                            <button type="submit" name="submit" class="save-button">Save Employee</button>
                            <button type="reset">Clear Form</button>
                        </div>
                    </div>
                </form>
            </div>

        </sectioin>
        <script src="assets/script.js"></script>
    </body>
</html>