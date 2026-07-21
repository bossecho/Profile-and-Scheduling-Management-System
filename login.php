<?php
session_start(); // Start the session

$email = $password = "";
$emailErr = $passwordErr = "";

// Include the DB connection
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate email
    if (empty($_POST["email"])) {
        $emailErr = "Email is Required";
    } else {
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
    }

    // Validate password
    if (empty($_POST["password"])) {
        $passwordErr = "Password is Required";
    } else {
        $password = mysqli_real_escape_string($conn, $_POST["password"]);
    }

    // If no errors
    if ($email && $password) {
        $query = "SELECT * FROM staff_teacher WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // Assuming password is NOT hashed
            if ($password == $row["password"]) {
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["role"] = $row["role"];
                $_SESSION["name"] = $row["name"]; // Save name to session

                // Log the login
                $user_id = $row["id"];
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $log_query = "INSERT INTO login_logs (user_id, action, ip_address, user_agent) 
                              VALUES ('$user_id', 'login', '$ip_address', '$user_agent')";
                mysqli_query($conn, $log_query);

                // Get session values
                $role = $row["role"];
                $name = htmlspecialchars($row["name"]);

                // Redirect and greet
                switch ($role) {
                    case "staff":
                        echo "<script>alert('Welcome $name! Successfully connected as Staff');</script>";
                        echo "<script>window.location.href='staff/profiling.php';</script>";
                        break;
                    case "teacher":
                        echo "<script>alert('Welcome $name! Successfully logged in as Teacher');</script>";
                        echo "<script>window.location.href='staff/profiling.php';</script>";
                        break;
                    case "admin":
                        echo "<script>alert('Welcome $name! Successfully logged in as Admin');</script>";
                        echo "<script>window.location.href='modules/dashboard.php';</script>";
                        break;
                }
            } else {
                $passwordErr = "Password is Incorrect";
            }
        } else {
            $emailErr = "Email is Not Registered";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="wrapper">
    

            <h1>Login</h1>
        <form method = "POST" action = "<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

             <div class="inputbox">
                <input type="text" id="email" name="email" placeholder="Email"  value="<?php echo $email; ?>"><br>
            <span class="error"><?php echo $emailErr; ?></span><br>
                <i class='bx bxs-user'></i>

             </div>

             <div class="inputbox">
                <input type="password" id="pass" name="password" placeholder="Password"  value="<?php echo $password; ?>"><br>
            <span class="error"><?php echo $passwordErr; ?></span><br>
                <i class='bx bxs-lock-alt'></i>
             </div> <br><br>

             <div class="remember-forgot">
                <label><input type="checkbox">Remember me</label>
                <a href="#">Forgot password?</a>
             </div>

             <button type="submit" class="btn">Login</button>

             <div class="registerlink">
                <p>Don't have any account? <a href="signup_form.php">Register</a></p>
             </div>
        </form>
    </div>
    

</body>
</html>