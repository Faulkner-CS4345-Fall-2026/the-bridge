<?php
// Small helpers shared by every page. Prints nothing.

const OPPORTUNITY_TYPES = ['Volunteer', 'Internship', 'Paid'];

/** Escape text before printing it into HTML. */
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ensure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/** CSRF protection for the forms: a random token stored in the session. */
function csrf_token(): string
{
    ensure_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    ensure_session();
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

/** Read a trimmed text value from the submitted form. */
function post_value(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

/** Attributes that connect an invalid field to its error message. */
function err_attr(array $errors, string $field): string
{
    return isset($errors[$field])
        ? ' aria-invalid="true" aria-describedby="' . h($field) . '-error"'
        : '';
}

function err_msg(array $errors, string $field): string
{
    return isset($errors[$field])
        ? '<p class="field-error" id="' . h($field) . '-error">' . h($errors[$field]) . '</p>'
        : '';
}

function error_summary(array $errors): string
{
    if (!$errors) {
        return '';
    }
    $html = '<div class="error-summary" role="alert" tabindex="-1" id="error-summary">'
        . '<h2>Please fix the following</h2><ul>';
    foreach ($errors as $field => $message) {
        $html .= '<li><a href="#' . h($field) . '">' . h($message) . '</a></li>';
    }
    return $html . '</ul></div>';
}

/** Validation for the Post an Opportunity form. Returns [field => message]. */
function validate_opportunity(array $in): array
{
    $e = [];
    $len = fn(string $s): int => mb_strlen($s);

    if ($in['org_name'] === '') {
        $e['org_name'] = 'Organization name is required.';
    } elseif ($len($in['org_name']) > 100) {
        $e['org_name'] = 'Organization name must be 100 characters or fewer.';
    }

    if ($in['contact_email'] === '') {
        $e['contact_email'] = 'Contact email is required.';
    } elseif (!filter_var($in['contact_email'], FILTER_VALIDATE_EMAIL) || $len($in['contact_email']) > 120) {
        $e['contact_email'] = 'Enter a valid email address, such as name@example.org.';
    }

    if ($in['contact_phone'] !== '' && !preg_match('/^[0-9 ()+.\-]{7,30}$/', $in['contact_phone'])) {
        $e['contact_phone'] = 'Phone may only use digits, spaces, and ( ) + - . (7 to 30 characters).';
    }

    if ($in['location'] === '') {
        $e['location'] = 'Location is required.';
    } elseif ($len($in['location']) > 100) {
        $e['location'] = 'Location must be 100 characters or fewer.';
    }

    if ($in['title'] === '') {
        $e['title'] = 'Opportunity title is required.';
    } elseif ($len($in['title']) < 5 || $len($in['title']) > 100) {
        $e['title'] = 'Opportunity title must be 5 to 100 characters.';
    }

    if (!in_array($in['type'], OPPORTUNITY_TYPES, true)) {
        $e['type'] = 'Choose Volunteer, Internship, or Paid.';
    }

    if ($in['time_commitment'] === '') {
        $e['time_commitment'] = 'Time commitment is required (for example, 3 hours per week).';
    } elseif ($len($in['time_commitment']) > 60) {
        $e['time_commitment'] = 'Time commitment must be 60 characters or fewer.';
    }

    if ($in['deadline'] !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $in['deadline']);
        if (!$d || $d->format('Y-m-d') !== $in['deadline']) {
            $e['deadline'] = 'Enter the deadline as a real date.';
        } elseif ($in['deadline'] < date('Y-m-d')) {
            $e['deadline'] = 'The deadline cannot be in the past.';
        }
    }

    if ($in['description'] === '') {
        $e['description'] = 'Description is required.';
    } elseif ($len($in['description']) < 20 || $len($in['description']) > 2000) {
        $e['description'] = 'Description must be 20 to 2000 characters.';
    }

    return $e;
}

/** Validation for the Apply form. */
function validate_application(array $in): array
{
    $e = [];
    $len = fn(string $s): int => mb_strlen($s);

    if ($in['applicant_name'] === '') {
        $e['applicant_name'] = 'Your name is required.';
    } elseif ($len($in['applicant_name']) < 2 || $len($in['applicant_name']) > 100) {
        $e['applicant_name'] = 'Your name must be 2 to 100 characters.';
    }

    if ($in['applicant_email'] === '') {
        $e['applicant_email'] = 'Your email is required.';
    } elseif (!filter_var($in['applicant_email'], FILTER_VALIDATE_EMAIL) || $len($in['applicant_email']) > 120) {
        $e['applicant_email'] = 'Enter a valid email address, such as name@example.edu.';
    }

    if ($len($in['note']) > 500) {
        $e['note'] = 'The note must be 500 characters or fewer.';
    }

    return $e;
}
