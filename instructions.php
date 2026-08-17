<?php

require "helpers.php";

# from the $_SERVER global variable, check if the HTTP method used is POST, if its not POST, redirect to the index.php page
# Reference: https://www.php.net/manual/en/reserved.variables.server.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    // BUGFIX: the reference had no exit here. header() only queues the redirect, the
    // rest of the script still runs and throws undefined index notices.
    exit;
}

$complete_name  = $_POST['complete_name'] ?? '';
$email          = $_POST['email'] ?? '';
$birthdate      = $_POST['birthdate'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';

// "Juan Miguel dela Cruz" -> "Juan"
$first_name = explode(' ', trim($complete_name))[0];
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
</head>
<body>
<section class="section">
    <div class="container" style="max-width: 760px;">
        <!-- TASK: greet the examinee by first name -->
        <h1 class="title">Hello <?php echo e($first_name); ?>, please read the instructions first</h1>
        <h2 class="subtitle">
            This is the IPT10 PHP Quiz Web Application Laboratory Activity.
        </h2>

        <!-- BUGFIX: was method="POST" action="" which posted this page back to itself. -->
        <form method="POST" action="quiz.php" id="instructions-form">
            <!-- BUGFIX: none of these hidden inputs had a name attribute, so the registration
                 data was silently dropped instead of being carried to the next page. -->
            <input type="hidden" name="complete_name"  value="<?php echo e($complete_name); ?>" />
            <input type="hidden" name="email"          value="<?php echo e($email); ?>" />
            <input type="hidden" name="birthdate"      value="<?php echo e($birthdate); ?>" />
            <input type="hidden" name="contact_number" value="<?php echo e($contact_number); ?>" />

            <!-- Display the instruction -->
            <div class="content">
                <p>
                There are <?php echo MAX_QUESTION_NUMBER; ?> multiple-choice questions about Philippine
                history and geography. All of the questions are shown on a single page, and you have
                <strong>60 seconds</strong> to finish. When the timer reaches zero the quiz is submitted
                automatically, so answer the items you are sure of first.
                </p>
                <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                </p>
            </div>

            <div class="field">
                <label class="label">Terms and conditions</label>
                <div class="control">
                    <textarea class="textarea" readonly rows="6">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</textarea>
                </div>
            </div>

            <div class="field">
                <div class="control">
                    <label class="checkbox">
                    <!-- BUGFIX: the checkbox was named "disagree", so ticking it posted
                         agreement under the wrong key. quiz.php reads "agree". -->
                    <input type="checkbox" name="agree" id="agree" value="yes">
                    I agree to the <a href="#">terms and conditions</a>
                    </label>
                </div>
            </div>

            <!-- Start Quiz button: stays disabled until the checkbox is ticked -->
            <button type="submit" class="button is-link" id="start-button" disabled>Start Quiz</button>
        </form>
    </div>
</section>

<script>
// TASK: keep the Start Quiz button disabled until the terms checkbox is ticked.
const agreeCheckbox = document.getElementById('agree');
const startButton   = document.getElementById('start-button');

function toggleStartButton() {
    startButton.disabled = !agreeCheckbox.checked;
}

agreeCheckbox.addEventListener('change', toggleStartButton);
toggleStartButton();
</script>
</body>
</html>
