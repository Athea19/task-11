<?php
$pageTitle = "Login - MyWebsite";

include "header.php";
?>

<div class="form-container">

    <h1>Login</h1>

    <p class="form-description">
        Enter your account details below.
    </p>

    <form method="POST" action="#">

        <div class="form-group">
            <label for="email">
                Email Address
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <div class="forgot-link">
            <a href="forgot-password.php">
                Forgot your password?
            </a>
        </div>

        <button type="submit" class="btn full">
            Login
        </button>

    </form>

    <p class="form-link">
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

<?php
include "footer.php";
?>
