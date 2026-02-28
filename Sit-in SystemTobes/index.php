<?php
session_start();


$message = "";
$message_class = "";
$show_form = isset($_GET['form']) ? $_GET['form'] : "";


if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}


if (isset($_POST['register'])) {

    $user_name = trim($_POST['user_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($user_name) || empty($email) || empty($password)) {
        $message = "All fields are required!";
        $message_class = "error";
    } else {

       
        foreach ($_SESSION['users'] as $user) {
            if ($user['user_name'] === $user_name || $user['email'] === $email) {
                $message = "Username or email already exists!";
                $message_class = "error";
                break;
            }
        }

        if (!$message) {
            $_SESSION['users'][] = [
                'user_name' => $user_name,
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
    <img src="https://enrollment.uc.edu.ph/shs/Images/UC_logo.png" alt="Logo">
    <ul class="nav-links">
        <li><a href="?form=login" class="<?php echo ($show_form == 'login') ? 'active' : ''; ?>">Login</a></li>
        <li><a href="?form=register" class="<?php echo ($show_form == 'register') ? 'active' : ''; ?>">Register</a></li>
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
                <input type="text" name="user_name" class="form-control mb-3" placeholder="Username" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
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
                <input type="text" name="user_name" class="form-control mb-3" placeholder="Username" required>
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
            <h2>Welcome to University Of Cebu</h2>
            <p class="mt-3">Please click Login or Register to continue</p>
        </div>

        <?php endif; ?>

    </div>
</div>
        
    </div>
</div>

</body>
</html>