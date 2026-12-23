
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration</title>

  <link rel="stylesheet" href="/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
  <main class="page">
    <section class="form-card">

      <div class="top">
        <div class="logo">✦</div>
        <p class="eyebrow">LET'S GET STARTED</p>
        <h1>Create your account</h1>
        <p class="subtitle">
          Fill in your details to complete your registration.
        </p>
      </div>

      <form id="registrationForm" action="/submit.php" method="POST">

        <div class="field-row">
          <div class="field">
            <label for="name">Full name</label>
            <input
              type="text"
              id="name"
              name="name"
              placeholder="e.g. Ananya Rao"
              required
            >
          </div>

          <div class="field">
            <label for="email">Email address</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="you@example.com"
              required
            >
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="phone">Phone number</label>
            <input
              type="tel"
              id="phone"
              name="phone"
              placeholder="10-digit mobile number"
              pattern="[0-9]{10}"
              maxlength="10"
              required
            >
          </div>

          <div class="field">
            <label for="dob">Date of birth</label>
            <input
              type="date"
              id="dob"
              name="dob"
              required
            >
          </div>
        </div>

        <div class="field">
          <label for="course">Select course</label>

          <select id="course" name="course" required>
            <option value="">Choose a course</option>
            <option value="Web Development">Web Development</option>
            <option value="Data Science">Data Science</option>
            <option value="Artificial Intelligence">Artificial Intelligence</option>
            <option value="Cyber Security">Cyber Security</option>
          </select>
        </div>

        <div class="field">
          <label>Gender</label>

          <div class="radio-row">
            <label class="radio-option">
              <input type="radio" name="gender" value="Female" required>
              Female
            </label>

            <label class="radio-option">
              <input type="radio" name="gender" value="Male">
              Male
            </label>

            <label class="radio-option">
              <input type="radio" name="gender" value="Other">
              Other
            </label>
          </div>
        </div>

        <div class="field">
          <label for="address">Address</label>

          <textarea
            id="address"
            name="address"
            rows="3"
            placeholder="Enter your address"
            required
          ></textarea>
        </div>

        <label class="check-option">
          <input type="checkbox" id="terms" name="terms" value="yes" required>
          <span>
            I confirm that the information provided is correct.
          </span>
        </label>

        <button type="submit">
          Submit registration <span>→</span>
        </button>

        <p class="secure-note">
          Your information is used only for registration.
        </p>

      </form>
    </section>

    <p class="footer">
      A simple, secure and easy registration experience.
    </p>
  </main>

  <script src="/script.js"></script>
</body>
</html>
