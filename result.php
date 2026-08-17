<?php

require "helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    // BUGFIX: the reference had no exit here.
    exit;
}

$complete_name  = $_POST['complete_name'] ?? '';
$email          = $_POST['email'] ?? '';
$birthdate      = $_POST['birthdate'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';

// The radios in quiz.php are named answers[<index>], so this arrives as an array
// keyed by question index. Unanswered questions simply have no key.
$answers = $_POST['answers'] ?? [];

// BUGFIX: this line was commented out in the reference, so $score was undefined
// and the hero printed nothing.
$score = compute_score($answers);

$questions = retrieve_questions()['questions'];
$correct_answers = get_answers();

// TASK: is-success when the score is beyond 2 points, otherwise is-danger.
$hero_class = $score > 2 ? 'is-success' : 'is-danger';

// TASK: the confetti canvas is only rendered on a perfect score.
$is_perfect_score = $score === MAX_QUESTION_NUMBER;
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
    <?php if ($is_perfect_score): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/site/site.min.css">
    <script src="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/dist/index.min.js"></script>
    <?php endif; ?>
</head>
<body>
<section class="hero <?php echo $hero_class; ?>">
    <div class="hero-body">
        <p class="title">Your Score <?php echo $score; ?> / <?php echo MAX_QUESTION_NUMBER; ?></p>
        <p class="subtitle">
            <?php if ($is_perfect_score): ?>
                Perfect score, <?php echo e(explode(' ', trim($complete_name))[0]); ?>! Congratulations!
            <?php elseif ($score > 2): ?>
                Nice work, you passed the quiz.
            <?php else: ?>
                You scored 2 or below. Better luck next time.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="section">
    <h2 class="title is-4">Registration Details</h2>
    <div class="table-container">
        <table class="table is-bordered is-hoverable is-fullwidth">
            <tbody>
                <tr>
                    <th>Input Field</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Complete Name</td>
                    <td><?php echo e($complete_name); ?></td>
                </tr>
                <tr class="is-selected">
                    <td>Email</td>
                    <td><?php echo e($email); ?></td>
                </tr>
                <tr>
                    <td>Birthdate</td>
                    <!-- TASK: reformat 1998-08-20 into "August 20, 1998" -->
                    <td><?php echo $birthdate ? date('F d, Y', strtotime($birthdate)) : ''; ?></td>
                </tr>
                <tr>
                    <td>Contact Number</td>
                    <td><?php echo e($contact_number); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- TASK: show every question again with the correct answer and the examinee's answer -->
    <h2 class="title is-4 mt-6">Answer Review</h2>
    <div class="table-container">
        <table class="table is-bordered is-hoverable is-fullwidth">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Correct Answer</th>
                    <th>Your Answer</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $index => $question): ?>
                    <?php
                    $correct_key = $correct_answers[$index];
                    $user_key    = $answers[$index] ?? null;
                    $is_correct  = $user_key === $correct_key;
                    ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo e($question['question']); ?></td>
                        <td>
                            <?php echo e($correct_key); ?>.
                            <?php echo e(get_option_value($question, $correct_key)); ?>
                        </td>
                        <td>
                            <?php if ($user_key === null): ?>
                                <em class="has-text-grey">No answer</em>
                            <?php else: ?>
                                <?php echo e($user_key); ?>.
                                <?php echo e(get_option_value($question, $user_key)); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($is_correct): ?>
                                <span class="tag is-success">Correct</span>
                            <?php else: ?>
                                <span class="tag is-danger">Wrong</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a class="button is-link mt-4" href="index.php">Take the quiz again</a>
</section>

<?php if ($is_perfect_score): ?>
<canvas id="confetti-canvas"></canvas>
<script>
var confettiSettings = {
    target: 'confetti-canvas'
};
var confetti = new ConfettiGenerator(confettiSettings);
confetti.render();
</script>
<?php endif; ?>
</body>
</html>
