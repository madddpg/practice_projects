<?php
include('database.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statements correctly
    $stmt = $conn->prepare("INSERT INTO tbl_signup (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    $success = $stmt->execute();
    $stmt->close();

    if($success) {
        header("Location: sign.php?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Signup Page</title>
</head>
<body>
    <h1 class="text-center">Signup Form</h1>
    <div class="container">
    <form method="post">
  <div class="mt-3">
    <label for="exampleInputEmail1" class="form-label">Username</label>
    <input type="text" class="form-control" name="username" id="username" required>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" name="password" id="password" required>
  </div>
 <a href="login.php" class="btn btn-primary w-100">Submit</a>
 <a href="login.php" class="btn btn-secondary w-100 mt-2">Back</a>
</form>
    </div>
</body>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</html>