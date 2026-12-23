
<?php
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = clean($_POST["name"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$course = clean($_POST["course"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$address = clean($_POST["address"] ?? "");

$errors = [];

// Check empty fields
if (
    $name === "" || $email === "" || $phone === "" ||
    $dob === "" || $course === "" || $gender === "" ||
    $address === ""
) {
    $errors[] = "Please complete all the fields.";
}

// Validate email
if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Validate phone number
if (!preg_match("/^[0-9]{10}$/", $_POST["phone"] ?? "")) {
    $errors[] = "Phone number must contain exactly 10 digits.";
}

// Validate date of birth
$date = DateTime::createFromFormat('Y-m-d', $_POST["dob"] ?? "");

if (!$date || $date->format('Y-m-d') !== ($_POST["dob"] ?? "")) {
    $errors[] = "Please enter a valid date of birth.";
} elseif ($date > new DateTime("today")) {
    $errors[] = "Date of birth cannot be in the future.";
}

// Validate course
$allowedCourses = [
    "Web Development",
    "Data Science",
    "Artificial Intelligence",
    "Cyber Security"
];

if (!in_array($_POST["course"] ?? "", $allowedCourses, true)) {
    $errors[] = "Please select a valid course.";
}

// Validate gender
$allowedGenders = ["Female", "Male", "Other"];

if (!in_array($_POST["gender"] ?? "", $allowedGenders, true)) {
    $errors[] = "Please select a valid gender.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php if (!empty($errors)): ?>

    <section class="result-card">

        <div class="success-icon"
             style="color:#c33;background:#fff0f2;">!</div>

        <h1>Something needs fixing</h1>

        <p class="subtitle">
            Please go back and correct the following:
        </p>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo clean($error); ?></li>
            <?php endforeach; ?>
        </ul>

        <br>

        <a class="back-link" href="index.php">
            Back to form
        </a>

    </section>

<?php else: ?>

    <section class="result-card">

        <div class="success-icon">✓</div>

        <p class="eyebrow">REGISTRATION COMPLETE</p>

        <h1>You're all set, <?php echo $name; ?>!</h1>

        <p class="subtitle">
            Your information has been submitted successfully.
            Here's your application summary.
        </p>

        <div class="details">

            <div class="detail">
                <strong>Full name</strong>
                <span><?php echo $name; ?></span>
            </div>

            <div class="detail">
                <strong>Email address</strong>
                <span><?php echo $email; ?></span>
            </div>

            <div class="detail">
                <strong>Phone number</strong>
                <span><?php echo $phone; ?></span>
            </div>

            <div class="detail">
                <strong>Date of birth</strong>
                <span><?php echo $dob; ?></span>
            </div>

            <div class="detail">
                <strong>Course</strong>
                <span><?php echo $course; ?></span>
            </div>

            <div class="detail">
                <strong>Gender</strong>
                <span><?php echo $gender; ?></span>
            </div>

            <div class="detail">
                <strong>Address</strong>
                <span><?php echo nl2br($address); ?></span>
            </div>

        </div>

        <a class="back-link" href="index.php">
            ← Back to home
        </a>

    </section>

<?php endif; ?>

</body>
</html>
