
<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "SELECT * FROM students 
              WHERE Email='$username' AND Password='$password' AND role_id='$role'";

    $result = mysqli_query($connect, $query);
    $total = mysqli_num_rows($result);

    if($total == 1){
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit(); 
    }
    else{
        echo "<script>alert('Invalid username, password, or role. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="login.css">
    <script src="jquery-4.0.0.js"></script>
    <script src="jquery.validate.js"></script>
</head>
<body>
    <div class="form-container" id="login">
    <h2 class="form-title">Login</h2>
    <form method="POST"  id="my-from"
    action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" autocomplete="off">
    <div class="input-box">
        <span class="icon" >
            <i class="fa-solid fa-envelope"></i>
    </span>
        <input type="username" placeholder="username"  name="username" required
        pattern="[a-zA-Z.]+@[a-z0-9.-]+\.[a-z]{3,}$">
  </div>
    <div class="input-box">
            <span class="icon">
        <i class="fa-solid fa-lock"></i>
    </span>
    <input type="password" placeholder="Password"  name="password" required
    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{5,10}$">
        </div>
        <div class="recover">
    <a href="#" onclick="message()">Forgot Password?</a>
        </div>
        <div class="input-box" id="role-select">
            <select name="role"  style=" width: 100%;padding: 12px;border: 1px solid #ccc;border-radius: 5px;outline: none;font-size: 14px;transition: 0.3s;"
            required>
        <option value="">----Select Role----</option>
        <option value="1">Admin</option>    
        <option value="2">Student</option>
        </select>
        </div>
    <input type="submit" class="btn" value="Login" name="login"/>
    <div class="links">
    <p>Don't have an account?</p>
    <a href="#" class="login-btn">SignUp</a>
        </div>
    </form>
    </div>

    <script>
    function message(){
        alert("Password recovery is not implemented yet.");
    }
    </script>

</body>
</html>
