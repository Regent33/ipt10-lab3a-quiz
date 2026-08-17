<?php

function retrieve_questions() {
    // 1. Open the questions/triviaquiz.json file
    // BUGFIX: "./questions/..." resolves against the current working directory. __DIR__
    // always points at this file's folder.
    $json_string = file_get_contents(__DIR__ . "/questions/triviaquiz.json");

    // 2. Convert it to an array
    $json_data = json_decode($json_string, true);

    // 3. Return the trivia questions array data
    return $json_data;
}

// BUGFIX: this was hardcoded to 50, but triviaquiz.json only has 5 questions, so
// compute_score() looped past the end of the array. Count the questions instead.
define('MAX_QUESTION_NUMBER', count(retrieve_questions()['questions']));

function get_answers() {
    $questions = retrieve_questions();
    return $questions['answers'];
}

function compute_score($answers = []) {
    $correct_answers = get_answers();

    $score = 0;
    for ($i = 0; $i < MAX_QUESTION_NUMBER; $i++) {
        // BUGFIX: 100 points per item made a perfect score 500, but the activity checks
        // the score against 2 and 5. Each correct item is worth 1 point.
        // A question the examinee skipped has no key at all, hence the ?? null.
        if (($answers[$i] ?? null) === $correct_answers[$i]) {
            $score += 1;
        }
    }
    return $score;
}

// Find the option text ("June 12") that goes with an answer key ("D").
function get_option_value($question, $key) {
    foreach ($question['options'] as $option) {
        if ($option['key'] === $key) {
            return $option['value'];
        }
    }
    return null;
}

// Escape whatever the user typed before printing it back into the page.
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
