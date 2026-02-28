<?php
session_start();


$message = "";
$message_class = "";
$show_form = isset($_GET['form']) ? $_GET['form'] : "";


if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}


if (isset($_POST['register'])) {
    $id_number = trim ($_POST['id_number']);
    $last_name = trim ($_POST['last_name']);
    $first_name = trim ($_POST['first_name']);
    $middle_name = trim ($_POST['middle_name']);
    $course_level = trim ($_POST['course_level']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $email = trim($_POST['email']);
    $course=trim($_POST['course']);
    $address = trim($_POST['address']);

    if (empty($id_number)|| empty($user_name) || empty($email) || empty($password)) {
        $message = "All fields are required!";
        $message_class = "error";
    } else {

       
        foreach ($_SESSION['users'] as $user) {
            if ($user['email'] === $user_name || $user['password'] === $email) {
                $message = "Email or password already exists!";
                $message_class = "error";
                break;
            }
        }

        if (!$message) {
            $_SESSION['users'][] = [
                'email' => $email,
                'password' => $password
            ];

            header("Location: ?form=login&success=1");
            exit();
        }
    }
}


if (isset($_POST['login'])) {

    $user_name = trim($_POST['user_name']);
    $password = trim($_POST['password']);

    if (empty($user_name) || empty($password)) {
        $message = "Username and password are required!";
        $message_class = "error";
    } else {

        $found = false;

        foreach ($_SESSION['users'] as $user) {
            if ($user['user_name'] === $user_name && $user['password'] === $password) {
                $found = true;
                break;
            }
        }

        if ($found) {
            $message = "Welcome, $user_name! Login successful!";
            $message_class = "success";
        } else {
            $message = "Invalid username or password!";
            $message_class = "error";
        }
    }
}


if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Registration successful! Please login.";
    $message_class = "success";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>UC System</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar"> 
     <p class="text-white fs-4">College of Computer Studies Sit-in Monitoring System</p>
    <ul class="nav-links">
        <li><a href="?form=register" class="<?php echo ($show_form == 'register') ? 'active' : ''; ?>">Register</a></li>
        <li><a href="?form=login" class="<?php echo ($show_form == 'login') ? 'active' : ''; ?>">Login</a></li>
        <li><a href="form=about" class="<?php echo($show_form == 'about') ? 'active' : ''; ?>">About</a></li>
        <li class="w3-dropdown-hover">
        <a href="#" class="<?php echo($show_form == 'community') ? 'active' : ''; ?>">Community</a>
        <div class="w3-dropdown-content w3-bar-block w3-border">
        <a href="#" class="w3-bar-item w3-button"></a>
        <a href="#" class="w3-bar-item w3-button"></a>
  </div>
</li>
        <li><a href="form=home" class="<?php echo($show_form == 'home') ? 'active' : ''; ?>">Home</a></li>
    </ul>
</nav>

<div class="container center-wrapper d-flex justify-content-center align-items-center">
    <div class="col-md-4 col-sm-8">

        <?php if ($message): ?>
            <div class="alert <?php echo ($message_class == 'success') ? 'alert-success' : 'alert-danger'; ?> text-center">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($show_form == "register"): ?>


        <div class="card shadow-lg p-4 form-card">
            <h3 class="text-center mb-4">Create Account</h3>

            <form method="POST">
                <input type="text" name="id_number" class="form-control mb-3" placeholder="ID Number" required>
                <input type="text" name="last_name" class="form-control mb-3" placeholder="Last Name" required>
                <input type="text" name="first_name" class="form-control mb-3" placeholder="Firstname" required>
                <input type="text" name="middle_name" class="form-control mb-3" placeholder="Middlename" required>
                <input type="number" name="course_level" class="form-control mb-3" placeholder="Course Level" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <input type="password" name="repeat-password" class="form-control mb-3" placeholder="Repeat Password" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="text" name="course" class="form-control mb-3" placeholder="Course" required>
                <input type="text" name="address" class="form-control mb-3" placeholder="Address" required>
                <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
            </form>

            <p class="text-center mt-3">
                Already have an account?
                <a href="?form=login">Login</a>
            </p>
        </div>

        <?php elseif ($show_form == "login"): ?>

        <div class="card shadow-lg p-4 form-card">
            <h3 class="text-center mb-4">Welcome Back!</h3>

            <form method="POST">
                <input type="email" name="email" class="form-control mb-3" placeholder="email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" name="login" class="btn btn-primary w-100 " >Login</button>
            </form>

            <p class="text-center mt-3">
                Don't have an account?
                <a href="?form=register">Register</a>
            </p>
        </div>

        <?php else: ?>

        <div class="card shadow-lg p-5 text-center form-card">
             <img src="https://enrollment.uc.edu.ph/shs/Images/UC_logo.png" alt="Logo">
            <p class="mt-3">Please click Login or Register to continue</p>
        </div>

        <?php endif; ?>

    </div>
</div>
        
    </div>
</div>

</body>
</html>
