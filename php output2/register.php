<?php
$pageTitle = "Register - MyWebsite";

include "header.php";
?>

<div class="form-container">

    <h1>Create an Account</h1>

    <p class="form-description">
        Fill out the form below to register.
    </p>

    <form method="POST" action="#">

        <div class="form-group">
            <label for="fullname">
                Full Name
            </label>

            <input
                type="text"
                id="fullname"
                name="fullname"
                placeholder="Enter your full name"
                required
            >
        </div>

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
                minlength="8"
                required
            >
        </div>

        <div class="form-group">
            <label for="confirm_password">
                Confirm Password
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirm your password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn full">
            Register
        </button>

    </form>

    <p class="form-link">
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

<?php
include "footer.php";
?>
