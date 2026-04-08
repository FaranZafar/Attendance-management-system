<?php
include_once("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            <h1>Attendance Management System</h1>
        </div>
        
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between">
                <a href="view.php" class="btn btn-info">View Records</a>
                <a href="add.php" class="btn btn-success">Add Employee</a>
            </div>

            <?php
            $date = date('m-d-y');
            $show_form = true;

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // FIX 1: PHP superglobals are uppercase ($ _POST)
                $att = $_POST['attendance']; 
                
                // Check if attendance was already taken today
                $checkQuery = "SELECT DISTINCT date FROM attendance WHERE date = '$date'";
                $checkResult = $link->query($checkQuery);
                
                if ($checkResult->num_rows > 0) {
                    echo "<div class='alert alert-danger'>Attendance already taken today!</div>";
                } else {
                    $all_saved = true;
                    foreach ($att as $key => $value) {
                        $status = mysqli_real_escape_string($link, $value);
                        $emp_id = mysqli_real_escape_string($link, $key);
                        
                        $insertQuery = "INSERT INTO attendance (value, emp_id, date) VALUES ('$status', '$emp_id', '$date')";
                        if (!$link->query($insertQuery)) {
                            $all_saved = false;
                        }
                    }

                    if ($all_saved) {
                        echo "<div class='alert alert-success'>Attendance taken Successfully!</div>";
                    }
                }
            }
            ?>

            <form method="POST">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Name</th>
                            <th>Father Name</th>
                            <th>Email</th>
                            <th>Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM employee";
                        $result = $link->query($query);
                        if ($result && $result->num_rows > 0) {
                            while ($show = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo $show['name']; ?></td>
                            <td><?php echo $show['fname']; ?></td>
                            <td><?php echo $show['email']; ?></td>
                            <td>
                                <div class="form-check form-check-inline">
                                    <input required class="form-check-input" type="radio" name="attendance[<?php echo $show['emp_id']; ?>]" value="Present">
                                    <label class="form-check-label">Present</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input required class="form-check-input" type="radio" name="attendance[<?php echo $show['emp_id']; ?>]" value="Absent">
                                    <label class="form-check-label">Absent</label>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No employees found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <input type="submit" class="btn btn-primary btn-block" value="Take Attendance">
            </form>
        </div>
    </div>
</div>

</body>
</html>