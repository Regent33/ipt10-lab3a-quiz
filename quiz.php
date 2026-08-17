<?php

require "helpers.php";

# from the $_SERVER global variable, check if the HTTP method used is POST, if its not POST, redirect to the index.php page
# Reference: https://www.php.net/manual/en/reserved.variables.server.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    // BUGFIX: the reference had no exit here, so the page kept rendering after the redirect.
    exit;
}

$complete_name  = $_POST['complete_name'] ?? '';
$email          = $_POST['email'] ?? '';
$birthdate      = $_POST['birthdate'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';
$agree          = $_POST['agree'] ?? '';

// TASK: show every question at once instead of one at a time.
// The one-question-at-a-time helpers (get_current_question, get_current_question_number,
// get_options_for_question_number) are no longer needed - a single retrieve_questions()
// gives us every question with its options.
$questions = retrieve_questions()['questions'];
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
        <div class="level">
            <div class="level-left">
                <div>
                    <h1 class="title">Quiz</h1>
                    <h2 class="subtitle">Answer all <?php echo MAX_QUESTION_NUMBER; ?> questions.</h2>
                </div>
            </div>
            <div class="level-right">
                <!-- 60 second countdown -->
                <span class="tag is-large is-warning" id="timer-tag">
                    Time left:&nbsp;<strong id="timer">60</strong>&nbsp;s
                </span>
            </div>
        </div>

        <!-- Every question is on this one form, so it is submitted only once, to result.php -->
        <form method="POST" action="result.php" id="quiz-form">
            <!-- The registration data keeps travelling in hidden fields - no sessions allowed. -->
            <input type="hidden" name="complete_name"  value="<?php echo e($complete_name); ?>" />
            <input type="hidden" name="email"          value="<?php echo e($email); ?>" />
            <input type="hidden" name="birthdate"      value="<?php echo e($birthdate); ?>" />
            <input type="hidden" name="contact_number" value="<?php echo e($contact_number); ?>" />
            <input type="hidden" name="agree"          value="<?php echo e($agree); ?>" />

            <?php foreach ($questions as $index => $question): ?>
            <div class="box">
                <p class="is-size-5 mb-3">
                    <strong><?php echo $index + 1; ?>.</strong>
                    <?php echo e($question['question']); ?>
                </p>

                <!-- BUGFIX: the reference looped "foreach ($answers as $answer)" while printing
                     $option, so nothing was ever rendered. It loops over the options now.
                     The radios are named answers[<index>] so each question keeps its own slot
                     in the submitted answers array. -->
                <?php foreach ($question['options'] as $option): ?>
                <div class="field">
                    <div class="control">
                        <label class="radio">
                            <input type="radio"
                                name="answers[<?php echo $index; ?>]"
                                value="<?php echo e($option['key']); ?>" />
                            <?php echo e($option['key']); ?>. <?php echo e($option['value']); ?>
                        </label>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

            <button type="submit" class="button is-link is-medium">Submit</button>
        </form>
    </div>
</section>

<script>
// TASK: submit the form automatically after sixty (60) seconds.
let remaining = 60;
const timer     = document.getElementById('timer');
const timerTag  = document.getElementById('timer-tag');
const quizForm  = document.getElementById('quiz-form');

const countdown = setInterval(function () {
    remaining -= 1;
    timer.textContent = remaining;

    if (remaining <= 10) {
        timerTag.classList.replace('is-warning', 'is-danger');
    }

    if (remaining <= 0) {
        clearInterval(countdown);
        quizForm.submit();
    }
}, 1000);
</script>
</body>
</html>
