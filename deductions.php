<?php
require_once "db.php";

$sql = "SELECT * FROM deductiontb";
$result = mysqli_query($conn, $sql);

//Form Insert function
    if(isset($_POST['submit'])){
        $deductionName = $_POST['deductionName'];
        $deductionRate = $_POST['deductionRate'];

        //sql insert query
        $deductionResult = mysqli_query($conn,
            "INSERT INTO deductiontb
                (deductionName, deductionRate)
                VALUES
                ('$deductionName', '$deductionRate')"
        );
        if($deductionResult){
            echo "<script>alert('Data logged successfully')</script>";
        }
        else
        {
          echo "<script>alert('Data not submitted')</script>";  
        }
    }

    //delete form function
    if(isset($_POST['deleteDeduction'])){
        $deductionID = $_POST['deductionID'];

        $deleteDeduction = mysqli_query($conn,
            "DELETE FROM deductiontb WHERE deductionID = '$deductionID'"
    );
    header("Location: deductions.php");
    exit();
    }

?>

<html>
    <head>
        <title>Deductions Page</title>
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
            <p class="tblname">Deductions Table</p>
            <button class="addnew" type="button" data-target="deductionForm">Add New</button>
            <div class="tablecontainer">
                <table id="deductionstable">
                    <thead>
                        <tr>
                            <th>Deduction ID</th>
                            <th>Deduction Name</th>
                            <th>Deduction Rate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0){
                            while($deduction = mysqli_fetch_assoc($result)){
                                ?> 
                                <tr>
                                    <td><?= $deduction["deductionID"] ?></td>
                                    <td><?= $deduction["deductionName"] ?></td>
                                    <td><?= $deduction["deductionRate"] ?></td>
                                    <td>
                                        <form action="deductions.php" method="POST" class="delete" onsubmit="return confirm('Are you sure you want to delete')">
                                            <input type="hidden" name="deductionID" value="<?= $deduction['deductionID'] ?>">

                                            <button type="submit" name="deleteDeduction">DELETE</button>                                                     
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
 <!-- Modal -->
<section class="modal hidden" id="deductionForm">
    <div class="modal-content deduction">
        <button type="button" class="close-modal">&times;</button>

        <div class="deduction">
            <h3>DEDUCTIONS FORM</h3>

            <form id="deductionsform" method="POST" action="deductions.php">
                <div class="formgrid">
                    <div class="formgroup">
                        <label for="deductionName">Deduction Name</label>
                        <input type="text" id="deductionName"
                               name="deductionName" required>
                    </div>

                    <div class="formgroup">
                        <label for="deductionRate">Deduction Rate</label>
                        <input type="text" id="deductionRate"
                               name="deductionRate" required>
                    </div>

                    <div class="formactions">
                        <button type="submit" name="submit"
                                class="save-button">Save Deduction</button>
                        <button type="reset">Clear Form</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
        <script src="assets/script.js"></script>
    </body>
</html>