<?php
$pageTitle = "Home - MyWebsite";

include "header.php";
?>

<section class="hero">

    <div class="hero-content">

        <h1>Welcome to MyWebsite</h1>

        <p>
            A simple PHP website with registration,
            login, and password recovery pages.
        </p>

        <div class="buttons">

            <a href="register.php" class="btn">
                Register
            </a>

            <a href="login.php" class="btn btn-secondary">
                Login
            </a>

        </div>

    </div>

</section>

<section class="content">

    <h2>About Our Website</h2>

    <p>
        This website was created using PHP, HTML, and CSS.
        The header and footer are placed in separate files
        and included using PHP's include statement.
    </p>

</section>

<?php
include "footer.php";
?>
