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
                <a href="#" class="btn btn-info">Back</a>
                <a href="add.php" class="btn btn-success">Add Employee</a>
            </div>
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Employee id</th>
                            <th>Date</th>
                            <th>Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM attendance";
                        $result = $link->query($query);
                        if ($result && $result->num_rows > 0) {
                            while ($show = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo $show['emp_id']; ?></td>
                            <td><?php echo $show['date']; ?></td>
                            <td><?php echo $show['value']; ?></td>
                            <!-- <td>
                                <div class="form-check form-check-inline">
                                    <input required class="form-check-input" type="radio" name="attendance[<?php echo $show['emp_id']; ?>]" value="Present">
                                    <label class="form-check-label">Present</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input required class="form-check-input" type="radio" name="attendance[<?php echo $show['emp_id']; ?>]" value="Absent">
                                    <label class="form-check-label">Absent</label>
                                </div>
                            </td> -->
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No employees found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
         
        </div>
    </div>
</div>

</body>
</html>