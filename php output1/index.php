<?php
$errors = [];
$success = "";

$age = "";
$gender = "";
$email = "";
$address = "";
$contact = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $age = trim($_POST["age"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $contact = trim($_POST["contact"] ?? "");

    if ($age === "") {
        $errors[] = "Age is required.";
    } elseif (!filter_var($age, FILTER_VALIDATE_INT)) {
        $errors[] = "Age must be a whole number.";
    } elseif ($age < 1 || $age > 120) {
        $errors[] = "Age must be between 1 and 120.";
    }

    $validGenders = ["Male", "Female", "Other"];

    if ($gender === "") {
        $errors[] = "Please select your gender.";
    } elseif (!in_array($gender, $validGenders, true)) {
        $errors[] = "Invalid gender selected.";
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }


    if ($address === "") {
        $errors[] = "Address is required.";
    } elseif (strlen($address) < 5) {
        $errors[] = "Address must contain at least 5 characters.";
    }

    if ($contact === "") {
        $errors[] = "Contact number is required.";
    } elseif (!preg_match("/^[0-9+\-\s()]{7,20}$/", $contact)) {
        $errors[] = "Please enter a valid contact number.";
    }

    if (empty($errors)) {
        $success = "Form submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Output #1</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 550px;
            margin: 50px auto;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .errors ul {
            margin-left: 20px;
        }

        .errors li {
            margin-bottom: 5px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #16a34a;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="form-card">

        <h1>User Information</h1>

        <p class="description">
            Please complete the form below.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <strong>Please fix the following errors:</strong>

                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li>
                            <?= htmlspecialchars($error) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label for="age">Age</label>

                <input
                    type="number"
                    id="age"
                    name="age"
                    min="1"
                    max="120"
                    value="<?= htmlspecialchars($age) ?>"
                    placeholder="Enter your age"
                    required
                >
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>

                <select id="gender" name="gender" required>
                    <option value="">-- Select Gender --</option>

                    <option value="Male"
                        <?= $gender === "Male" ? "selected" : "" ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?= $gender === "Female" ? "selected" : "" ?>>
                        Female
                    </option>

                    <option value="Other"
                        <?= $gender === "Other" ? "selected" : "" ?>>
                        Other
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="example@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="address">Address</label>

                <textarea
                    id="address"
                    name="address"
                    placeholder="Enter your complete address"
                    required
                ><?= htmlspecialchars($address) ?></textarea>
            </div>

            <div class="form-group">
                <label for="contact">Contact Number</label>

                <input
                    type="tel"
                    id="contact"
                    name="contact"
                    value="<?= htmlspecialchars($contact) ?>"
                    placeholder="e.g. 09123456789"
                    pattern="[0-9+\-\s()]{7,20}"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Submit
            </button>

        </form>

    </div>

</div>

</body>
</html>
