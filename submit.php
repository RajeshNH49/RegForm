<?php
declare(strict_types=1);

// Helper for safe HTML escaping
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Helper for reading & trimming POST string fields
function postString(string $key): string
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }
    return trim($_POST[$key]);
}

// Configure IST timezone for timestamps & reference ID
$istTimezone = new DateTimeZone('Asia/Kolkata');
$nowIst = new DateTimeImmutable('now', $istTimezone);

// Handle non-POST (e.g. direct GET) access gracefully
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if (!$isPost) {
    http_response_code(405);
    header('Allow: POST');
}

$errors = [];
$data = [];
$referenceId = '';
$formattedDob = '';
$submittedAt = $nowIst->format('d M Y, h:i:s A') . ' IST';

if ($isPost) {
    $allowedGenders = ['Male', 'Female', 'Non-binary', 'Prefer not to say'];
    $allowedSemesters = [
        '1st Semester',
        '2nd Semester',
        '3rd Semester',
        '4th Semester',
        '5th Semester',
        '6th Semester',
        '7th Semester',
        '8th Semester',
    ];
    $allowedTracks = [
        'Full-Stack Web Workshop',
        'Hackathon',
        'Internship',
        'Technical Club',
        'AI & Cloud Bootcamp',
    ];
    $allowedSkills = ['HTML', 'CSS', 'JavaScript', 'Java', 'C', 'PHP', 'SQL'];

    // Collect & sanitize raw inputs
    $fullName = postString('full_name');
    $email = postString('email');
    $phone = preg_replace('/\D+/', '', postString('phone')) ?? '';
    $dobRaw = postString('dob');
    $gender = postString('gender');
    $address = postString('address');
    $institution = postString('institution');
    $degree = postString('degree');
    $semester = postString('semester');
    $usn = strtoupper(postString('usn'));
    $cgpaRaw = postString('cgpa');
    $track = postString('track');
    $statement = postString('statement');
    $declaration = postString('declaration');

    $rawSkills = isset($_POST['skills']) && is_array($_POST['skills']) ? $_POST['skills'] : [];
    $skills = [];
    foreach ($rawSkills as $skill) {
        if (is_string($skill)) {
            $trimmed = trim($skill);
            if (in_array($trimmed, $allowedSkills, true) && !in_array($trimmed, $skills, true)) {
                $skills[] = $trimmed;
            }
        }
    }

    // Server-side validation
    if ($fullName === '' || mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
        $errors[] = 'Please enter a valid full name (2–100 characters).';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $fullName)) {
        $errors[] = 'Full name should only contain letters, spaces, dots, hyphens, or apostrophes.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }

    if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        $errors[] = 'Please provide a valid 10-digit Indian phone number (starting with 6–9).';
    }

    $dobDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dobRaw, $istTimezone);
    $dobErrors = DateTimeImmutable::getLastErrors();
    $dobValid = $dobDate !== false
        && ($dobErrors === false || ($dobErrors['warning_count'] === 0 && $dobErrors['error_count'] === 0))
        && $dobDate->format('Y-m-d') === $dobRaw;

    if (!$dobValid) {
        $errors[] = 'Please enter a valid date of birth.';
    } else {
        if ($dobDate > $nowIst) {
            $errors[] = 'Date of birth cannot be in the future.';
        } else {
            $age = $dobDate->diff($nowIst)->y;
            if ($age < 15 || $age > 100) {
                $errors[] = 'Applicant age must be between 15 and 100 years.';
            } else {
                $formattedDob = $dobDate->format('d-m-Y') . ' (' . $dobDate->format('d M Y') . ')';
            }
        }
    }

    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid gender option.';
    }

    if ($address === '' || mb_strlen($address) < 3 || mb_strlen($address) > 200) {
        $errors[] = 'Please enter a valid address or city (3–200 characters).';
    }

    if ($institution === '' || mb_strlen($institution) < 3 || mb_strlen($institution) > 180) {
        $errors[] = 'Please enter a valid college / institution name.';
    }

    if ($degree === '' || mb_strlen($degree) < 2 || mb_strlen($degree) > 120) {
        $errors[] = 'Please enter a valid degree / branch.';
    }

    if (!in_array($semester, $allowedSemesters, true)) {
        $errors[] = 'Please select a valid current semester.';
    }

    if ($usn !== '' && !preg_match('/^[A-Z0-9]{6,20}$/', $usn)) {
        $errors[] = 'USN must be 6–20 alphanumeric characters if provided.';
    }

    // Accept either CGPA (0-10) or Percentage (0-100 with optional %)
    $cgpaNormalized = str_replace(' ', '', $cgpaRaw);
    $cgpaDisplay = $cgpaRaw;
    if ($cgpaNormalized === '') {
        $errors[] = 'Please enter your CGPA or percentage.';
    } elseif (preg_match('/^(\d{1,3}(?:\.\d{1,2})?)%$/', $cgpaNormalized, $m)) {
        $pctVal = (float) $m[1];
        if ($pctVal < 0 || $pctVal > 100) {
            $errors[] = 'Percentage must be between 0% and 100%.';
        } else {
            $cgpaDisplay = $m[1] . '%';
        }
    } elseif (preg_match('/^(\d{1,3}(?:\.\d{1,2})?)$/', $cgpaNormalized, $m)) {
        $numVal = (float) $m[1];
        if ($numVal < 0 || $numVal > 100) {
            $errors[] = 'CGPA (0–10) or Percentage (0–100) is out of valid range.';
        } else {
            $cgpaDisplay = $numVal <= 10 ? $m[1] . ' CGPA' : $m[1] . '%';
        }
    } else {
        $errors[] = 'Enter a valid CGPA (e.g., 8.75) or Percentage (e.g., 84%).';
    }

    if (!in_array($track, $allowedTracks, true)) {
        $errors[] = 'Please select a valid track / program.';
    }

    if (count($skills) === 0) {
        $errors[] = 'Please select at least one technical skill.';
    }

    if (mb_strlen($statement) < 20 || mb_strlen($statement) > 500) {
        $errors[] = 'Statement of Interest must be between 20 and 500 characters.';
    }

    if ($declaration !== '1') {
        $errors[] = 'Please accept the declaration confirming your details are accurate.';
    }

    if (count($errors) > 0) {
        http_response_code(422);
    } else {
        // Generate reference ID e.g. APP-2026-4821
        $referenceId = 'APP-' . $nowIst->format('Y') . '-' . random_int(1000, 9999);

        $data = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => '+91 ' . substr($phone, 0, 5) . ' ' . substr($phone, 5, 5),
            'dob' => $formattedDob,
            'gender' => $gender,
            'address' => $address,
            'institution' => $institution,
            'degree' => $degree,
            'semester' => $semester,
            'usn' => $usn !== '' ? $usn : 'Not Provided',
            'cgpa' => $cgpaDisplay,
            'track' => $track,
            'skills' => $skills,
            'statement' => $statement,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isPost && count($errors) === 0 ? 'Application Receipt — ' . e($referenceId) : 'Application Submission Status' ?></title>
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
                // Ignore storage errors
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
        <?php if (!$isPost): ?>
            <!-- Direct GET Notice -->
            <section class="status-card">
                <div class="status-icon status-icon-warn" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <span class="eyebrow eyebrow-warn">Direct Access Notice</span>
                <h1>No Application Data Received</h1>
                <p class="status-desc">
                    This page only processes form submissions sent via HTTP <code>POST</code>.
                    Please complete and submit the registration form to view your official application receipt.
                </p>
                <div class="form-actions center-actions">
                    <a href="index.php" class="btn btn-primary">
                        <span>Go to Registration Form</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </section>

        <?php elseif (count($errors) > 0): ?>
            <!-- Server-Side Validation Failure Notice -->
            <section class="status-card">
                <div class="status-icon status-icon-error" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>
                <span class="eyebrow eyebrow-error">Validation Failed</span>
                <h1>Please Review Your Submission</h1>
                <p class="status-desc">
                    The server found the following issue(s) with your submitted application:
                </p>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="form-actions center-actions">
                    <a href="index.php" class="btn btn-primary">
                        <span>Return to Application Form</span>
                    </a>
                </div>
            </section>

        <?php else: ?>
            <!-- Official Application Summary / Receipt -->
            <article class="receipt-wrapper">
                <div class="receipt-header">
                    <div class="receipt-brand-row">
                        <div>
                            <span class="receipt-kicker">Official Application Receipt</span>
                            <h1>Application Summary</h1>
                        </div>
                        <span class="status-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Submitted Successfully
                        </span>
                    </div>

                    <div class="receipt-meta-grid">
                        <div class="meta-tile">
                            <span class="meta-label">Reference ID</span>
                            <strong class="meta-value mono"><?= e($referenceId) ?></strong>
                        </div>
                        <div class="meta-tile">
                            <span class="meta-label">Submitted On (IST)</span>
                            <strong class="meta-value"><?= e($submittedAt) ?></strong>
                        </div>
                        <div class="meta-tile">
                            <span class="meta-label">Selected Track</span>
                            <strong class="meta-value accent"><?= e($data['track']) ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Personal Details Table -->
                <section class="receipt-section">
                    <div class="receipt-section-title">
                        <span class="section-step">01</span>
                        <h2>Personal Details</h2>
                    </div>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Full Name</th>
                                <td><?= e($data['full_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?= e($data['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td><?= e($data['phone']) ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?= e($data['dob']) ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?= e($data['gender']) ?></td>
                            </tr>
                            <tr>
                                <th>Address / City</th>
                                <td><?= e($data['address']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <!-- Academic Details Table -->
                <section class="receipt-section">
                    <div class="receipt-section-title">
                        <span class="section-step">02</span>
                        <h2>Academic Details</h2>
                    </div>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>College / Institution</th>
                                <td><?= e($data['institution']) ?></td>
                            </tr>
                            <tr>
                                <th>Degree / Branch</th>
                                <td><?= e($data['degree']) ?></td>
                            </tr>
                            <tr>
                                <th>Current Semester</th>
                                <td><?= e($data['semester']) ?></td>
                            </tr>
                            <tr>
                                <th>USN</th>
                                <td class="mono"><?= e($data['usn']) ?></td>
                            </tr>
                            <tr>
                                <th>CGPA / Percentage</th>
                                <td><?= e($data['cgpa']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <!-- Application Details -->
                <section class="receipt-section">
                    <div class="receipt-section-title">
                        <span class="section-step">03</span>
                        <h2>Application Details</h2>
                    </div>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Track / Program</th>
                                <td><strong><?= e($data['track']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Technical Skills</th>
                                <td>
                                    <div class="pill-list">
                                        <?php foreach ($data['skills'] as $skill): ?>
                                            <span class="summary-pill"><?= e($skill) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Statement of Interest</th>
                                <td class="statement-cell"><?= nl2br(e($data['statement'])) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <div class="receipt-footer-note">
                    <p>
                        <strong>Declaration Confirmed:</strong> The applicant confirmed that all details provided above are accurate and complete.
                        Keep your Reference ID (<span class="mono"><?= e($referenceId) ?></span>) for future correspondence.
                    </p>
                </div>

                <div class="receipt-actions no-print">
                    <button type="button" id="printReceiptBtn" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        <span>Print / Save as PDF</span>
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <span>Submit Another Response</span>
                    </a>
                </div>
            </article>
        <?php endif; ?>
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
