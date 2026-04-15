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
            <h2 class="mb-0">Attendance Management System</h2>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-between mb-4">
                <a href="#" class="btn btn-info">View Records</a>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            </div>

            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Sanitize input to prevent SQL Injection
                $name = mysqli_real_escape_string($link, $_POST['name']);
                $fname = mysqli_real_escape_string($link, $_POST['fname']);
                $email = mysqli_real_escape_string($link, $_POST['email']);

                // 1. Check for empty fields (Use == for comparison)
                if (empty($name) || empty($fname) || empty($email)) {
                    echo "<div class='alert alert-danger'>Error: All fields must be filled out!</div>";
                } 
                // 2. Validate email format (Use ! to check if validation fails)
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    (echo "<div class='alert alert-danger'>Error: Invalid email format!</div>";)
                } 
                // 3. If all checks pass, proceed to database
                else {
                    $query = "INSERT INTO employee (name, fname, email) VALUES ('$name', '$fname', '$email')";
                    $result = $link->query($query);

                    if ($result) {
                        echo "<div class='alert alert-success'>Data inserted successfully!</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Database Error: " . $link->error . "</div>";
                    }
                }
            }
            ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="font-weight-bold">Name:</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Name">
                </div>
                
                <div class="form-group">
                    <label class="font-weight-bold">Father Name:</label>
                    <input type="text" name="fname" class="form-control" placeholder="Enter Father's Name">
                </div>
                
                <div class="form-group">
                    <label class="font-weight-bold">Email:</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter Email">
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-4">Add Employee</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>