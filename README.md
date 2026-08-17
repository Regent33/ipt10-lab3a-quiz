# IPT10 Laboratory Activity #3A — PHP Quiz Web App (Hidden Input Fields)

Ralph Rainer E. Lacanlale — 3rd Year BSIT

A five-item PHP quiz that carries the examinee's registration data from page to page using
**hidden input fields only**. No `$_SESSION` is used anywhere in this project.

## Flow

```
index.php  ──POST──►  instructions.php  ──POST──►  quiz.php  ──POST──►  result.php
(register)            (greeting + T&C)            (all 5 items)        (score + review)
```

Every page after `index.php` re-prints `complete_name`, `email`, `birthdate` and
`contact_number` as `<input type="hidden">`, so the data survives each request without
server-side state.

## How to run

Drop the folder into your web root (e.g. `C:\xampp\htdocs\ipt10-lab3a-quiz`), start Apache,
then open <http://localhost/ipt10-lab3a-quiz/index.php>.

Or, with PHP's built-in server:

```bash
php -S localhost:8000
```

## What each file does

| File | Role |
| --- | --- |
| `index.php` | Step 1 — registration form. Bulma UI. JS keeps **Proceed Next** disabled until the complete name is filled in and the email is valid. |
| `instructions.php` | Step 2 — greets the examinee by first name, shows the terms and conditions. JS keeps **Start Quiz** disabled until the checkbox is ticked. |
| `quiz.php` | Step 3 — renders **all five questions at once** on a single form, submitted once to `result.php`. A JS countdown auto-submits the form after 60 seconds. |
| `result.php` | Step 4 — score, `is-success`/`is-danger` hero, confetti on a perfect score, formatted birthdate, and a full answer-review table. |
| `helpers.php` | Loads `questions/triviaquiz.json`, computes the score, and holds the shared escaping/formatting helpers. |

## Bugs found in the reference code and how I fixed them

| # | File | Bug | Fix |
| --- | --- | --- | --- |
| 1 | `index.php` | The Bulma stylesheet was never linked, so every Bulma class was inert. | Added the Bulma CDN `<link>`. |
| 2 | `index.php` | `method="GET"` — the email and contact number would show up in the URL. | Changed to `method="POST"`. |
| 3 | `index.php` | `action="pre-instructions.php"` pointed at a file that does not exist. | Changed to `action="instructions.php"`. |
| 4 | `instructions.php` | The four hidden inputs had **no `name` attribute**, so the registration data was silently dropped. | Added `name="complete_name"`, `name="email"`, `name="birthdate"`, `name="contact_number"`. |
| 5 | `instructions.php` | `action=""` posted the page back to itself instead of starting the quiz. | Changed to `action="quiz.php"`. |
| 6 | `instructions.php` | The agreement checkbox was named `disagree`, but `quiz.php` reads `agree`. | Renamed it to `agree` and gave it `value="yes"`. |
| 7 | all pages | `header('Location: index.php')` with no `exit` — PHP queues the redirect but keeps executing the rest of the script. | Added `exit;` (now centralised in `require_post_registration()`). |
| 8 | `quiz.php` | `foreach ($answers as $answer)` looped over the answer string while the body printed `$option`, so no options ever rendered. | Loops over each question's `options` array. |
| 9 | `quiz.php` | The `answers` hidden input was commented out, so answers were never carried forward. | Replaced by `answers[<index>]` radio names now that all items are on one form. |
| 10 | `helpers.php` | `MAX_QUESTION_NUMBER` was `50` but `triviaquiz.json` only holds 5 questions, so `compute_score()` read past the end of the array. | Derived from `count(retrieve_questions()['questions'])`. |
| 11 | `helpers.php` | Each correct item awarded 100 points, making a perfect score 500 — but the activity grades against 2 and 5. | Each correct item is worth 1 point. |
| 12 | `helpers.php` | `file_get_contents("./questions/triviaquiz.json")` resolves against the current working directory. | Changed to `__DIR__ . "/questions/triviaquiz.json"`. |
| 13 | `result.php` | `$score = compute_score($answers);` was commented out, so the hero printed an undefined variable. | Uncommented and wired up. |

On top of the required fixes I escape every value that came from the user with
`htmlspecialchars()` before printing it back into the page — without it, a name like
`<script>alert(1)</script>` would execute on the result page.

## Tasks completed

- **Step 1** — Bulma UI; JS disables **Proceed Next** while the name is empty or the email is invalid.
- **Step 2** — `Hello [FIRST NAME], please read the instructions first`; T&C checkbox gates the **Start Quiz** button.
- **Step 3** — all questions rendered at once, single submission to `result.php`, 60-second auto-submit.
- **Step 4** — `is-success` when the score is beyond 2 points, otherwise `is-danger`; confetti only at 5/5; birthdate reformatted to `Month dd, YYYY`; answer-review table showing the correct answer and the examinee's answer per item.

## What I learned

The big idea in this activity is that HTTP is stateless. Without `$_SESSION` the only way to
remember who the examinee is between two requests is to hand the data back to the browser and
have the browser return it — which is exactly what a hidden input does. Building it this way
made me appreciate what a session actually saves you from.

The hardest part was debugging the hidden inputs in `instructions.php`. The page looked
completely fine — the values were rendered, the form submitted, no PHP error appeared — but
every field arrived empty on the next page. The inputs were missing their `name` attribute,
and a form control without a `name` is simply not included in the submission. That taught me
that "it renders correctly" is not the same as "it submits correctly", and to check the actual
request payload in the browser's Network tab instead of trusting the page.

The second tricky part was converting the quiz from one-question-at-a-time to all-at-once. The
original design leans on the *length* of the answer string to decide which question comes next,
so all three pagination helpers became dead code the moment every question is on one page. I
also had to change the radio names from a single `answer` to `answers[<index>]`, because five
questions on one form need five separate slots — otherwise every question would overwrite the
same value. Handling the case where the 60-second timer fires while some items are still blank
also mattered: unanswered items have no key at all in `$_POST['answers']`, so the score
computation and the review table both had to tolerate a missing index.
