<?php
$pageTitle = "Forgot Password - MyWebsite";

include "header.php";
?>

<div class="form-container">

    <h1>Forgot Password?</h1>

    <p class="form-description">
        Enter your email address to reset your password.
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

        <button type="submit" class="btn full">
            Reset Password
        </button>

    </form>

    <p class="form-link">
        Remember your password?
        <a href="login.php">Back to Login</a>
    </p>

</div>

<?php
include "footer.php";
?>
