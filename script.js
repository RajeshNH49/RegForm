/* ==========================================================================
   Online Application & Registration Form — Client-Side Logic (jQuery)
   Handles Theme Toggle (localStorage), Validation & Dynamic UI Feedback
   ========================================================================== */

(function (window, document, $) {
    'use strict';

    var THEME_KEY = 'regform-theme';

    /* ----------------------------------------------------------------------
       Dark / Light Mode Toggle (persisted in localStorage)
       Works on both index.php and submit.php
       ---------------------------------------------------------------------- */
    function applyTheme(theme) {
        var resolved = theme === 'light' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', resolved);

        var label = document.querySelector('#themeToggle .theme-label');
        if (label) {
            label.textContent = resolved === 'dark' ? 'Light Mode' : 'Dark Mode';
        }

        var toggleBtn = document.getElementById('themeToggle');
        if (toggleBtn) {
            toggleBtn.setAttribute(
                'aria-label',
                resolved === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
            );
        }
    }

    function initThemeToggle() {
        var current = document.documentElement.getAttribute('data-theme') || 'dark';
        applyTheme(current);

        var toggleBtn = document.getElementById('themeToggle');
        if (!toggleBtn) {
            return;
        }

        toggleBtn.addEventListener('click', function () {
            var active = document.documentElement.getAttribute('data-theme') || 'dark';
            var next = active === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            try {
                window.localStorage.setItem(THEME_KEY, next);
            } catch (err) {
                // Ignore storage errors
            }
        });
    }

    function initPrintButton() {
        var printBtn = document.getElementById('printReceiptBtn');
        if (printBtn) {
            printBtn.addEventListener('click', function () {
                window.print();
            });
        }
    }

    // Initialize shared UI even if jQuery CDN were temporarily unavailable
    initThemeToggle();
    initPrintButton();

    if (!$) {
        return;
    }

    /* ----------------------------------------------------------------------
       Form Validation & Dynamic UI Feedback (index.php)
       ---------------------------------------------------------------------- */
    $(function () {
        var $form = $('#applicationForm');
        if (!$form.length) {
            return;
        }

        var $alertBanner = $('#formAlert');
        var $alertText = $('#formAlertText');
        var $charCounter = $('#charCounter');
        var $skillsBadge = $('#skillsCountBadge');
        var $progressFill = $('#progressBarFill');
        var $progressText = $('#progressText');
        var $progressTrack = $('#progressBarTrack');

        var validators = {
            full_name: function () {
                var val = $.trim($('#full_name').val());
                if (!val) {
                    return 'Full name is required.';
                }
                if (val.length < 2) {
                    return 'Please enter at least 2 characters.';
                }
                if (!/^[A-Za-z\u00C0-\u024F\s.'-]+$/.test(val)) {
                    return 'Use only letters, spaces, dots, hyphens, or apostrophes.';
                }
                return '';
            },

            email: function () {
                var val = $.trim($('#email').val());
                if (!val) {
                    return 'Email address is required.';
                }
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
                if (!emailRegex.test(val)) {
                    return 'Please enter a valid email address (e.g., name@example.com).';
                }
                return '';
            },

            phone: function () {
                var val = $.trim($('#phone').val()).replace(/\D+/g, '');
                if (!val) {
                    return 'Phone number is required.';
                }
                if (!/^[6-9]\d{9}$/.test(val)) {
                    return 'Enter a valid 10-digit Indian mobile number starting with 6–9.';
                }
                return '';
            },

            dob: function () {
                var val = $.trim($('#dob').val());
                if (!val) {
                    return 'Date of birth is required.';
                }
                var parts = val.split('-');
                if (parts.length !== 3) {
                    return 'Please choose a valid date.';
                }
                var y = parseInt(parts[0], 10);
                var m = parseInt(parts[1], 10);
                var d = parseInt(parts[2], 10);
                var dobDate = new Date(y, m - 1, d);
                if (
                    dobDate.getFullYear() !== y ||
                    dobDate.getMonth() !== m - 1 ||
                    dobDate.getDate() !== d
                ) {
                    return 'Please enter a valid calendar date.';
                }
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                if (dobDate > today) {
                    return 'Date of birth cannot be in the future.';
                }
                var age = today.getFullYear() - y;
                var beforeBirthday =
                    today.getMonth() < m - 1 ||
                    (today.getMonth() === m - 1 && today.getDate() < d);
                if (beforeBirthday) {
                    age -= 1;
                }
                if (age < 15 || age > 100) {
                    return 'Applicant age must be between 15 and 100 years.';
                }
                return '';
            },

            gender: function () {
                return $.trim($('#gender').val()) ? '' : 'Please select your gender.';
            },

            address: function () {
                var val = $.trim($('#address').val());
                if (!val) {
                    return 'Address / City is required.';
                }
                if (val.length < 3) {
                    return 'Please enter at least 3 characters.';
                }
                return '';
            },

            institution: function () {
                var val = $.trim($('#institution').val());
                if (!val) {
                    return 'College / Institution name is required.';
                }
                if (val.length < 3) {
                    return 'Please enter a valid institution name.';
                }
                return '';
            },

            degree: function () {
                var val = $.trim($('#degree').val());
                if (!val) {
                    return 'Degree / Branch is required.';
                }
                if (val.length < 2) {
                    return 'Please enter a valid degree or branch.';
                }
                return '';
            },

            semester: function () {
                return $.trim($('#semester').val()) ? '' : 'Please select your current semester.';
            },

            usn: function () {
                var val = $.trim($('#usn').val());
                if (!val) {
                    return ''; // Optional field
                }
                if (!/^[A-Za-z0-9]{6,20}$/.test(val)) {
                    return 'USN should be 6–20 alphanumeric characters (no spaces).';
                }
                return '';
            },

            cgpa: function () {
                var val = $.trim($('#cgpa').val()).replace(/\s+/g, '');
                if (!val) {
                    return 'CGPA / Percentage is required.';
                }
                var match = val.match(/^(\d{1,3}(?:\.\d{1,2})?)(%)?$/);
                if (!match) {
                    return 'Enter a valid number (e.g., 8.75 or 84%).';
                }
                var num = parseFloat(match[1]);
                if (isNaN(num) || num < 0 || num > 100) {
                    return 'Value must be between 0–10 (CGPA) or 0–100 (%).';
                }
                return '';
            },

            track: function () {
                return $.trim($('#track').val()) ? '' : 'Please choose a track or program.';
            },

            skills: function () {
                var checkedCount = $('input[name="skills[]"]:checked').length;
                return checkedCount > 0 ? '' : 'Please select at least one technical skill.';
            },

            statement: function () {
                var val = $.trim($('#statement').val());
                if (!val) {
                    return 'Statement of interest is required.';
                }
                if (val.length < 20) {
                    return 'Please write at least 20 characters (' + (20 - val.length) + ' more needed).';
                }
                if (val.length > 500) {
                    return 'Statement must not exceed 500 characters.';
                }
                return '';
            },

            declaration: function () {
                return $('#declaration').is(':checked')
                    ? ''
                    : 'You must accept the declaration before submitting.';
            }
        };

        var requiredFields = [
            'full_name',
            'email',
            'phone',
            'dob',
            'gender',
            'address',
            'institution',
            'degree',
            'semester',
            'cgpa',
            'track',
            'skills',
            'statement',
            'declaration'
        ];

        var fieldOrder = [
            'full_name',
            'email',
            'phone',
            'dob',
            'gender',
            'address',
            'institution',
            'degree',
            'semester',
            'usn',
            'cgpa',
            'track',
            'skills',
            'statement',
            'declaration'
        ];

        function getFieldGroup(fieldName) {
            if (fieldName === 'skills') {
                return $('#err-skills').closest('.form-group');
            }
            return $('#' + fieldName).closest('.form-group');
        }

        function setFieldState(fieldName, errorMessage) {
            var $group = getFieldGroup(fieldName);
            var $err = $('#err-' + fieldName);

            if (errorMessage) {
                $group.removeClass('is-valid').addClass('is-invalid');
                $err.text(errorMessage).addClass('visible');
                return false;
            }

            $group.removeClass('is-invalid');
            // Highlight valid state only if optional field has content or field is required
            var hasContent = fieldName !== 'usn' || $.trim($('#usn').val()).length > 0;
            if (hasContent) {
                $group.addClass('is-valid');
            } else {
                $group.removeClass('is-valid');
            }
            $err.text('').removeClass('visible');
            return true;
        }

        function clearAllValidationStates() {
            $('.form-group').removeClass('is-invalid is-valid');
            $('.error-msg').text('').removeClass('visible');
            $alertBanner.attr('hidden', true);
        }

        function updateSkillVisuals() {
            var $checkboxes = $('input[name="skills[]"]');
            var count = 0;

            $checkboxes.each(function () {
                var checked = $(this).is(':checked');
                $(this).closest('.skill-chip').toggleClass('is-checked', checked);
                if (checked) {
                    count += 1;
                }
            });

            $skillsBadge
                .text(count + ' selected')
                .toggleClass('is-good', count > 0)
                .toggleClass('is-warn', count === 0);
        }

        function updateCharCounter() {
            var len = $('#statement').val().length;
            $charCounter
                .text(len + ' / 500')
                .toggleClass('is-good', len >= 20 && len <= 500)
                .toggleClass('is-warn', len > 0 && len < 20);
        }

        function updateProgress() {
            var validCount = 0;
            $.each(requiredFields, function (_, name) {
                if (validators[name]() === '') {
                    validCount += 1;
                }
            });
            var pct = Math.round((validCount / requiredFields.length) * 100);
            $progressFill.css('width', pct + '%');
            $progressText.text(pct + '%');
            $progressTrack.attr('aria-valuenow', String(pct));
        }

        // Keep phone input strictly numeric & max 10 digits
        $('#phone').on('input', function () {
            var digits = $(this).val().replace(/\D+/g, '').slice(0, 10);
            if ($(this).val() !== digits) {
                $(this).val(digits);
            }
        });

        // Uppercase USN neatly on blur
        $('#usn').on('blur', function () {
            $(this).val($.trim($(this).val()).toUpperCase());
        });

        // Dynamic feedback for Statement & Skills
        $('#statement').on('input', function () {
            updateCharCounter();
            updateProgress();
            if ($(this).closest('.form-group').hasClass('is-invalid')) {
                setFieldState('statement', validators.statement());
            }
        });

        $('input[name="skills[]"]').on('change', function () {
            updateSkillVisuals();
            updateProgress();
            setFieldState('skills', validators.skills());
        });

        // Validate individual field on blur / change
        $.each(fieldOrder, function (_, name) {
            if (name === 'skills') {
                return;
            }
            var $el = $('#' + name);
            $el.on('blur', function () {
                if ($el.val() !== '' || $el.closest('.form-group').hasClass('is-invalid')) {
                    setFieldState(name, validators[name]());
                }
            });
            $el.on('change input', function () {
                updateProgress();
                if ($el.closest('.form-group').hasClass('is-invalid')) {
                    setFieldState(name, validators[name]());
                }
            });
        });

        // Form submit validation
        $form.on('submit', function (event) {
            var firstInvalidName = null;
            var errorCount = 0;

            $.each(fieldOrder, function (_, name) {
                var errorMessage = validators[name]();
                var isValid = setFieldState(name, errorMessage);
                if (!isValid) {
                    errorCount += 1;
                    if (!firstInvalidName) {
                        firstInvalidName = name;
                    }
                }
            });

            if (errorCount > 0) {
                event.preventDefault();
                var msg =
                    errorCount === 1
                        ? 'Please fix the 1 highlighted field below before submitting.'
                        : 'Please fix the ' + errorCount + ' highlighted fields below before submitting.';
                $alertText.text(msg);
                $alertBanner.removeAttr('hidden');

                var $target =
                    firstInvalidName === 'skills'
                        ? $('input[name="skills[]"]').first()
                        : $('#' + firstInvalidName);

                var $scrollEl = getFieldGroup(firstInvalidName);
                if ($scrollEl.length) {
                    $('html, body').animate(
                        { scrollTop: Math.max($scrollEl.offset().top - 96, 0) },
                        280,
                        function () {
                            $target.trigger('focus');
                        }
                    );
                }
                return false;
            }

            $alertBanner.attr('hidden', true);
            $('#submitBtn').prop('disabled', true).find('span').text('Submitting...');
            return true;
        });

        // Reset button — wait a tick for native form reset, then sync UI
        $form.on('reset', function () {
            window.setTimeout(function () {
                clearAllValidationStates();
                updateSkillVisuals();
                updateCharCounter();
                updateProgress();
                $('#submitBtn').prop('disabled', false).find('span').text('Submit Application');
            }, 0);
        });

        // Initial UI sync for pre-filled defaults
        updateSkillVisuals();
        updateCharCounter();
        updateProgress();
    });
})(window, document, window.jQuery);
