<!-- Email: divani4406@conestogac.on.ca -->
<!-- Name: Dhruv Jvani -->
<!-- Student_id: 9044406 -->

<?php
// Initialize variables and error messages
$name = $apt = $contact = $email = $issue = $date = $time = "";
$nameErr = $aptErr = $contactErr = $emailErr = $issueErr = $dateErr = $timeErr = "";
$hasError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Resident Name: required, letters and spaces only
    if (empty($_POST["name"])) {
        $nameErr = "Resident name is required.";
        $hasError = true;
    } else {
        $name = trim($_POST["name"]);
        if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            $nameErr = "Only letters and spaces allowed.";
            $hasError = true;
        }
    }

    // Apartment Number: required, format A-101, B202, etc.
    if (empty($_POST["apt"])) {
        $aptErr = "Apartment number is required.";
        $hasError = true;
    } else {
        $apt = trim($_POST["apt"]);
        // Regex: letter, optional dash, digits
        if (!preg_match("/^[A-Za-z]-?\d+$/", $apt)) {
            $aptErr = "Invalid format. Examples: A-101, B202.";
            $hasError = true;
        }
    }

    // Contact Number: required, format 123-456-7890
    if (empty($_POST["contact"])) {
        $contactErr = "Contact number is required.";
        $hasError = true;
    } else {
        $contact = trim($_POST["contact"]);
        if (!preg_match("/^\d{3}-\d{3}-\d{4}$/", $contact)) {
            $contactErr = "Format must be 123-456-7890.";
            $hasError = true;
        }
    }

    // Email: required, valid email format
    if (empty($_POST["email"])) {
        $emailErr = "Email address is required.";
        $hasError = true;
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
            $hasError = true;
        }
    }

    // Issue Description: required, max 500 chars
    if (empty($_POST["issue"])) {
        $issueErr = "Issue description is required.";
        $hasError = true;
    } else {
        $issue = trim($_POST["issue"]);
        if (strlen($issue) > 500) {
            $issueErr = "Issue description must be under 500 characters.";
            $hasError = true;
        }
    }

    // Date of Request: required, valid date
    if (empty($_POST["date"])) {
        $dateErr = "Date of request is required.";
        $hasError = true;
    } else {
        $date = $_POST["date"];
        if (!DateTime::createFromFormat('Y-m-d', $date)) {
            $dateErr = "Invalid date format.";
            $hasError = true;
        }
    }

    // Preferred Visit Time: required
    if (empty($_POST["time"])) {
        $timeErr = "Preferred visit time is required.";
        $hasError = true;
    } else {
        $time = trim($_POST["time"]);
        // no further validation as time input type will handle basic format
    }
}

// Sanitize output function
function sanitize($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <title>Maintenance Request Form</title>
    <style>
        .error-msg {
            color: #dc3545;
            font-size: 0.875em;
        }

        body {
            background-color: #f8f9fa;
            padding: 2rem;
        }

        .form-container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .confirmation {
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 1.5rem;
            border-radius: 8px;
            color: #0f5132;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !$hasError): ?>
            <h2 class="text-success mb-4">Request Submitted Successfully!</h2>
            <div class="confirmation">
                <p><strong>Resident Name:</strong> <?= sanitize($name) ?></p>
                <p><strong>Apartment Number:</strong> <?= sanitize($apt) ?></p>
                <p><strong>Contact Number:</strong> <?= sanitize($contact) ?></p>
                <p><strong>Email Address:</strong> <?= sanitize($email) ?></p>
                <p><strong>Issue Description:</strong> <?= nl2br(sanitize($issue)) ?></p>
                <p><strong>Date of Request:</strong> <?= sanitize($date) ?></p>
                <p><strong>Preferred Visit Time:</strong> <?= sanitize($time) ?></p>
            </div>
        <?php else: ?>
            <h2 class="mb-4">Maintenance Request Form</h2>
            <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" novalidate>
                <!-- Resident Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Resident Name *</label>
                    <input type="text" class="form-control <?= $nameErr ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= sanitize($name) ?>">
                    <div class="error-msg"><?= $nameErr ?></div>
                </div>

                <!-- Apartment Number -->
                <div class="mb-3">
                    <label for="apt" class="form-label">Apartment Number *</label>
                    <input type="text" class="form-control <?= $aptErr ? 'is-invalid' : '' ?>" id="apt" name="apt" value="<?= sanitize($apt) ?>">
                    <div class="error-msg"><?= $aptErr ?></div>
                </div>

                <!-- Contact Number -->
                <div class="mb-3">
                    <label for="contact" class="form-label">Contact Number *</label>
                    <input type="text" class="form-control <?= $contactErr ? 'is-invalid' : '' ?>" id="contact" name="contact" placeholder="123-456-7890" value="<?= sanitize($contact) ?>">
                    <div class="error-msg"><?= $contactErr ?></div>
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" class="form-control <?= $emailErr ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= sanitize($email) ?>">
                    <div class="error-msg"><?= $emailErr ?></div>
                </div>

                <!-- Issue Description -->
                <div class="mb-3">
                    <label for="issue" class="form-label">Issue Description *</label>
                    <textarea class="form-control <?= $issueErr ? 'is-invalid' : '' ?>" id="issue" name="issue" maxlength="500" rows="4"><?= sanitize($issue) ?></textarea>
                    <div class="error-msg"><?= $issueErr ?></div>
                    <div class="form-text">Max 500 characters</div>
                </div>

                <!-- Date of Request -->
                <div class="mb-3">
                    <label for="date" class="form-label">Date of Request *</label>
                    <input type="date" class="form-control <?= $dateErr ? 'is-invalid' : '' ?>" id="date" name="date" value="<?= sanitize($date) ?>">
                    <div class="error-msg"><?= $dateErr ?></div>
                </div>

                <!-- Preferred Visit Time -->
                <div class="mb-3">
                    <label for="time" class="form-label">Preferred Visit Time *</label>
                    <input type="time" class="form-control <?= $timeErr ? 'is-invalid' : '' ?>" id="time" name="time" value="<?= sanitize($time) ?>">
                    <div class="error-msg"><?= $timeErr ?></div>
                </div>

                <button type="submit" class="btn btn-primary">Submit Request</button>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>