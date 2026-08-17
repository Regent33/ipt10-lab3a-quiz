<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>
    <!-- BUGFIX: the Bulma stylesheet was never actually linked, so none of the
         Bulma classes below did anything. -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
</head>
<body>
<section class="section">
    <div class="container" style="max-width: 640px;">
        <h1 class="title">User Registration</h1>
        <h2 class="subtitle">
            This is the IPT10 PHP Quiz Web Application Laboratory Activity. Please register
        </h2>

        <!-- BUGFIX: was method="GET" action="pre-instructions.php". GET would have put the
             email and contact number in the URL, and pre-instructions.php does not exist. -->
        <form method="POST" action="instructions.php" id="registration-form">
            <div class="field">
                <label class="label">Name</label>
                <div class="control">
                    <input class="input" type="text" name="complete_name" id="complete_name"
                           placeholder="Complete Name" required>
                </div>
                <p class="help is-danger is-hidden" id="name-error">Please enter your complete name.</p>
            </div>

            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" name="email" id="email" type="email"
                           placeholder="juan.delacruz@example.com" required />
                </div>
                <p class="help is-danger is-hidden" id="email-error">Please enter a valid email address.</p>
            </div>

            <div class="field">
                <label class="label">Birthdate</label>
                <div class="control">
                    <input class="input" name="birthdate" id="birthdate" type="date" />
                </div>
            </div>

            <div class="field">
                <label class="label">Contact Number</label>
                <div class="control">
                    <input class="input" name="contact_number" id="contact_number" type="number"
                           placeholder="09171234567" />
                </div>
            </div>

            <!-- Next button: starts disabled, enabled by JavaScript once the name is filled
                 in and the email address is valid. -->
            <button type="submit" class="button is-link" id="next-button" disabled>Proceed Next</button>
        </form>
    </div>
</section>

<script>
// TASK: disable the Next button while the complete name is empty or the email is invalid,
// enable it once both are filled in correctly.
const form        = document.getElementById('registration-form');
const nameInput   = document.getElementById('complete_name');
const emailInput  = document.getElementById('email');
const nextButton  = document.getElementById('next-button');
const nameError   = document.getElementById('name-error');
const emailError  = document.getElementById('email-error');

function validate() {
    const nameFilled  = nameInput.value.trim() !== '';
    // checkValidity() uses the browser's own rules for type="email" - no regex needed.
    const emailValid  = emailInput.value.trim() !== '' && emailInput.checkValidity();

    // Only show an error once the user has actually typed something and then cleared it.
    nameError.classList.toggle('is-hidden', nameFilled || nameInput.value === '');
    emailError.classList.toggle('is-hidden', emailValid || emailInput.value === '');

    nameInput.classList.toggle('is-danger', !nameFilled && nameInput.value !== '');
    emailInput.classList.toggle('is-danger', !emailValid && emailInput.value !== '');

    nextButton.disabled = !(nameFilled && emailValid);
}

form.addEventListener('input', validate);
validate();
</script>
</body>
</html>
