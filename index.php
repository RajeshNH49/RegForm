<?php
declare(strict_types=1);

// Default / pre-filled applicant details (editable by the user)
$defaults = [
    'full_name' => 'Rajesh N H',
    'email' => 'rajesh.nh49@gmail.com',
    'phone' => '',
    'dob' => '2006-12-14', // 14-12-2006 in HTML5 date input format (YYYY-MM-DD)
    'gender' => '',
    'address' => 'Shivamogga, Karnataka',
    'institution' => 'PES Institute of Technology and Management, Shivamogga',
    'degree' => 'B.E. Computer Science & Engineering',
    'semester' => '5th Semester',
    'usn' => '',
    'cgpa' => '',
    'track' => '',
    'skills' => ['HTML', 'Java', 'C'],
    'statement' => '',
];

$semesters = [
    '1st Semester',
    '2nd Semester',
    '3rd Semester',
    '4th Semester',
    '5th Semester',
    '6th Semester',
    '7th Semester',
    '8th Semester',
];

$genders = ['Male', 'Female', 'Non-binary', 'Prefer not to say'];

$tracks = [
    'Full-Stack Web Workshop',
    'Hackathon',
    'Internship',
    'Technical Club',
    'AI & Cloud Bootcamp',
];

$allSkills = ['HTML', 'CSS', 'JavaScript', 'Java', 'C', 'PHP', 'SQL'];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application &amp; Registration Form</title>
    <meta name="description" content="Responsive online application and registration form built with HTML5, CSS3, JavaScript, jQuery, and PHP.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var savedTheme = localStorage.getItem('regform-theme');
                if (savedTheme === 'light' || savedTheme === 'dark') {
                    document.documentElement.setAttribute('data-theme', savedTheme);
                }
            } catch (err) {
                // Ignore storage errors (e.g. private mode restrictions)
            }
        })();
    </script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="bg-decoration" aria-hidden="true"></div>

    <header class="site-header no-print">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="9" y1="13" x2="15" y2="13"></line>
                        <line x1="9" y1="17" x2="13" y2="17"></line>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>Applicant Portal</strong>
                    <small>Online Registration System</small>
                </span>
            </a>

            <button type="button" id="themeToggle" class="theme-toggle" aria-label="Toggle dark or light theme" title="Switch Theme">
                <span class="icon-sun" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                </span>
                <span class="icon-moon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </span>
                <span class="theme-label">Light Mode</span>
            </button>
        </div>
    </header>

    <main class="container page-main">
        <section class="hero">
            <span class="eyebrow">Academic Session 2026</span>
            <h1>Online Application &amp; Registration Form</h1>
            <p class="hero-subtitle">
                Complete the form below to apply for your preferred program. Pre-filled applicant information is editable.
                Fields marked with <span class="req">*</span> are required.
            </p>

            <div class="progress-card" aria-live="polite">
                <div class="progress-meta">
                    <span class="progress-title">Form Completion</span>
                    <span id="progressText" class="progress-value">0%</span>
                </div>
                <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progressBarTrack">
                    <div id="progressBarFill" class="progress-fill"></div>
                </div>
            </div>
        </section>

        <div id="formAlert" class="alert-banner alert-error" role="alert" hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span id="formAlertText">Please review and fix the highlighted fields before submitting.</span>
        </div>

        <form id="applicationForm" action="submit.php" method="POST" novalidate>
            <!-- Section 1: Personal Details -->
            <fieldset class="form-card">
                <legend class="sr-only">Personal Details</legend>
                <div class="section-header">
                    <span class="section-step">01</span>
                    <div>
                        <h2>Personal Details</h2>
                        <p>Your identity and primary contact information.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= e($defaults['full_name']) ?>"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            maxlength="100"
                            required
                        >
                        <p class="error-msg" id="err-full_name" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($defaults['email']) ?>"
                            placeholder="you@example.com"
                            autocomplete="email"
                            maxlength="120"
                            required
                        >
                        <p class="error-msg" id="err-email" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number (10 digits) <span class="req">*</span></label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix" aria-hidden="true">+91</span>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="<?= e($defaults['phone']) ?>"
                                placeholder="9876543210"
                                inputmode="numeric"
                                autocomplete="tel-national"
                                maxlength="10"
                                required
                            >
                        </div>
                        <small class="field-hint">Enter a valid 10-digit Indian mobile number (starts with 6–9).</small>
                        <p class="error-msg" id="err-phone" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?= e($defaults['dob']) ?>"
                            required
                        >
                        <small class="field-hint">Default shown: 14-12-2006 (DD-MM-YYYY).</small>
                        <p class="error-msg" id="err-dob" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender <span class="req">*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="">-- Select Gender --</option>
                            <?php foreach ($genders as $g): ?>
                                <option value="<?= e($g) ?>" <?= $defaults['gender'] === $g ? 'selected' : '' ?>>
                                    <?= e($g) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-msg" id="err-gender" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="address">Address / City <span class="req">*</span></label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            value="<?= e($defaults['address']) ?>"
                            placeholder="City, State"
                            autocomplete="address-level2"
                            maxlength="200"
                            required
                        >
                        <p class="error-msg" id="err-address" aria-live="polite"></p>
                    </div>
                </div>
            </fieldset>

            <!-- Section 2: Academic Details -->
            <fieldset class="form-card">
                <legend class="sr-only">Academic Details</legend>
                <div class="section-header">
                    <span class="section-step">02</span>
                    <div>
                        <h2>Academic Details</h2>
                        <p>Information about your current college and academic standing.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="institution">College / Institution <span class="req">*</span></label>
                        <input
                            type="text"
                            id="institution"
                            name="institution"
                            value="<?= e($defaults['institution']) ?>"
                            placeholder="Enter your college or university name"
                            maxlength="180"
                            required
                        >
                        <p class="error-msg" id="err-institution" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="degree">Degree / Branch <span class="req">*</span></label>
                        <input
                            type="text"
                            id="degree"
                            name="degree"
                            value="<?= e($defaults['degree']) ?>"
                            placeholder="e.g., B.E. Computer Science &amp; Engineering"
                            maxlength="120"
                            required
                        >
                        <p class="error-msg" id="err-degree" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester <span class="req">*</span></label>
                        <select id="semester" name="semester" required>
                            <option value="">-- Select Semester --</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?= e($sem) ?>" <?= $defaults['semester'] === $sem ? 'selected' : '' ?>>
                                    <?= e($sem) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-msg" id="err-semester" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="usn">USN <span class="optional-tag">(Optional)</span></label>
                        <input
                            type="text"
                            id="usn"
                            name="usn"
                            value="<?= e($defaults['usn']) ?>"
                            placeholder="e.g., 4PM24CS001"
                            maxlength="20"
                        >
                        <small class="field-hint">University Seat Number, if assigned.</small>
                        <p class="error-msg" id="err-usn" aria-live="polite"></p>
                    </div>

                    <div class="form-group">
                        <label for="cgpa">CGPA / Percentage <span class="req">*</span></label>
                        <input
                            type="text"
                            id="cgpa"
                            name="cgpa"
                            value="<?= e($defaults['cgpa']) ?>"
                            placeholder="e.g., 8.75 or 84%"
                            maxlength="12"
                            required
                        >
                        <small class="field-hint">Enter CGPA (0.0–10.0) or Percentage (0–100%).</small>
                        <p class="error-msg" id="err-cgpa" aria-live="polite"></p>
                    </div>
                </div>
            </fieldset>

            <!-- Section 3: Application Details -->
            <fieldset class="form-card">
                <legend class="sr-only">Application Details</legend>
                <div class="section-header">
                    <span class="section-step">03</span>
                    <div>
                        <h2>Application Details</h2>
                        <p>Choose your track, highlight your technical skills, and share your motivation.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="track">Track / Program <span class="req">*</span></label>
                        <select id="track" name="track" required>
                            <option value="">-- Select a Track / Program --</option>
                            <?php foreach ($tracks as $track): ?>
                                <option value="<?= e($track) ?>" <?= $defaults['track'] === $track ? 'selected' : '' ?>>
                                    <?= e($track) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-msg" id="err-track" aria-live="polite"></p>
                    </div>

                    <div class="form-group span-2">
                        <div class="label-row">
                            <span class="field-label">Technical Skills <span class="req">*</span></span>
                            <span id="skillsCountBadge" class="count-badge">3 selected</span>
                        </div>
                        <div class="skills-grid" role="group" aria-label="Technical Skills">
                            <?php foreach ($allSkills as $skill): ?>
                                <?php $checked = in_array($skill, $defaults['skills'], true); ?>
                                <label class="skill-chip">
                                    <input
                                        type="checkbox"
                                        name="skills[]"
                                        value="<?= e($skill) ?>"
                                        <?= $checked ? 'checked' : '' ?>
                                    >
                                    <span class="skill-check" aria-hidden="true"></span>
                                    <span class="skill-name"><?= e($skill) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="field-hint">Select at least one technical skill you are comfortable with.</small>
                        <p class="error-msg" id="err-skills" aria-live="polite"></p>
                    </div>

                    <div class="form-group span-2">
                        <div class="label-row">
                            <label for="statement">Short Statement of Interest <span class="req">*</span></label>
                            <span id="charCounter" class="count-badge">0 / 500</span>
                        </div>
                        <textarea
                            id="statement"
                            name="statement"
                            rows="4"
                            maxlength="500"
                            placeholder="Briefly describe why you want to join this program, your goals, or a project you're excited to build (minimum 20 characters)..."
                            required
                        ><?= e($defaults['statement']) ?></textarea>
                        <p class="error-msg" id="err-statement" aria-live="polite"></p>
                    </div>
                </div>
            </fieldset>

            <!-- Section 4: Declaration & Actions -->
            <section class="form-card declaration-card">
                <div class="section-header">
                    <span class="section-step">04</span>
                    <div>
                        <h2>Declaration &amp; Submission</h2>
                        <p>Confirm that the information entered above is accurate.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="checkbox-row" for="declaration">
                        <input type="checkbox" id="declaration" name="declaration" value="1" required>
                        <span class="custom-checkbox" aria-hidden="true"></span>
                        <span class="declaration-text">
                            I hereby declare that all the details furnished in this application are true, complete, and correct to the best of my knowledge.
                            <span class="req">*</span>
                        </span>
                    </label>
                    <p class="error-msg" id="err-declaration" aria-live="polite"></p>
                </div>

                <div class="form-actions">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <span>Submit Application</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                    <button type="reset" id="resetBtn" class="btn btn-secondary">
                        Reset Form
                    </button>
                </div>
            </section>
        </form>
    </main>

    <footer class="site-footer no-print">
        <div class="container">
            <p>Online Application &amp; Registration Portal &middot; Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>
