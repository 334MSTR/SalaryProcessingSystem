
<?php
require_once "db.php";

$isEditing = false;
$deductionData = [];

// ADD OR UPDATE DEDUCTION
if (isset($_POST['submit']) || isset($_POST['update'])) {

    $deductionName = $_POST['deductionName'];
    $deductionRate = (float)$_POST['deductionRate'];

    if (isset($_POST['update'])) {

        $deductionID = (int)$_POST['deductionID'];

        $stmt = $conn->prepare(
            "UPDATE deductiontb
             SET deductionName = ?, deductionRate = ?
             WHERE deductionID = ?"
        );

        $stmt->bind_param(
            "sdi",
            $deductionName,
            $deductionRate,
            $deductionID
        );

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO deductiontb (deductionName, deductionRate)
             VALUES (?, ?)"
        );

        $stmt->bind_param("sd", $deductionName, $deductionRate);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: deductions.php");
        exit();
    } else {
        die("Deduction operation failed: " . $stmt->error);
    }
}


// DELETE DEDUCTION
if (isset($_POST['deleteDeduction'])) {

    $deductionID = (int)$_POST['deductionID'];

    $stmt = $conn->prepare(
        "DELETE FROM deductiontb WHERE deductionID = ?"
    );

    $stmt->bind_param("i", $deductionID);
    $stmt->execute();
    $stmt->close();

    header("Location: deductions.php");
    exit();
}


// FETCH DEDUCTION FOR EDITING
if (isset($_POST['updatededuction'])) {

    $deductionID = (int)$_POST['deductionID'];

    $stmt = $conn->prepare(
        "SELECT * FROM deductiontb WHERE deductionID = ?"
    );

    $stmt->bind_param("i", $deductionID);
    $stmt->execute();

    $editResult = $stmt->get_result();

    if ($editResult->num_rows > 0) {
        $deductionData = $editResult->fetch_assoc();
        $isEditing = true;
    }

    $stmt->close();
}


// FETCH DEDUCTIONS FOR TABLE
$sql = "SELECT * FROM deductiontb";
$result = mysqli_query($conn, $sql);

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
                                        <!--UPDATE DATA-->
                                        <form action="deductions.php" method="POST" class="edit">
                                            <input type="hidden" name="deductionID" value="<?= $deduction['deductionID'] ?>">
                                            <button type="submit" name="updatededuction">UPDATE</button>
                                        </form>
                                        <!--DELETE DATA-->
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
<section class="modal <?= $isEditing ? '' : 'hidden' ?>" id="deductionForm">
    <div class="modal-content deduction">
        <button type="button" class="close-modal">&times;</button>

        <div class="deduction">
            <h3>DEDUCTIONS FORM</h3>

            <form id="deductionsform" method="POST" action="deductions.php">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="deductionID" value="<?= $deductionData['deductionID'] ?>">
                <?php endif; ?>
                <div class="formgrid">
                    <div class="formgroup">
                        <label for="deductionName">Deduction Name</label>
                        <input type="text" id="deductionName" name="deductionName"
                        value="<?= htmlspecialchars($deductionData['deductionName'] ?? '') ?>"required>
                    </div>

                    <div class="formgroup">
                        <label for="deductionRate">Deduction Rate</label>
                        <input type="text" id="deductionRate" name="deductionRate"
                            value="<?= htmlspecialchars($deductionData['deductionRate'] ?? '') ?>"required>
                    </div>

                    <div class="formactions">
                        <button type="submit" name="<?= $isEditing ? 'update' : 'submit' ?>" class="save-button">
                            <?= $isEditing ? 'Update Deduction' : 'Save Deduction' ?>
                        </button>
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