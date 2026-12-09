<?php
// Database connection (SQLite through PDO). Prints nothing.
//
// The database file is stored OUTSIDE the public web folder so visitors
// cannot download it. On the host this resolves to ~/www/bridge-data/.
// Locally it resolves to bridge-data/ at the project root (git-ignored).
// Set the BRIDGE_DATA_DIR environment variable to choose another folder.

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dir = getenv('BRIDGE_DATA_DIR') ?: dirname(__DIR__, 3) . '/bridge-data';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Data folder could not be created.');
    }

    $pdo = new PDO('sqlite:' . $dir . '/bridge.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec('CREATE TABLE IF NOT EXISTS opportunities (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        org_name TEXT NOT NULL,
        contact_email TEXT NOT NULL,
        contact_phone TEXT,
        location TEXT NOT NULL,
        title TEXT NOT NULL,
        type TEXT NOT NULL CHECK (type IN (\'Volunteer\', \'Internship\', \'Paid\')),
        time_commitment TEXT NOT NULL,
        deadline TEXT,
        description TEXT NOT NULL,
        course_credit INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS applications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        opportunity_id INTEGER NOT NULL REFERENCES opportunities(id) ON DELETE CASCADE,
        applicant_name TEXT NOT NULL,
        applicant_email TEXT NOT NULL,
        note TEXT,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE (opportunity_id, applicant_email)
    )');

    // First run only: add clearly labeled SAMPLE listings so the site is not empty.
    if ((int) $pdo->query('SELECT COUNT(*) FROM opportunities')->fetchColumn() === 0) {
        $seed = $pdo->prepare('INSERT INTO opportunities
            (org_name, contact_email, location, title, type, time_commitment, deadline, description, course_credit)
            VALUES (:org, :email, :loc, :title, :type, :time, :deadline, :desc, :credit)');
        $rows = [
            ['Grace Community Church (sample)', 'sample1@example.org', 'Montgomery, AL', "Children's Ministry Assistant", 'Volunteer', '3 hours per week', null,
             'Sample listing for demonstration. Help lead activities and keep check-in running smoothly for Sunday morning children\'s classes.', 1],
            ['New Hope Fellowship (sample)', 'sample2@example.org', 'Montgomery, AL', 'Communications Intern', 'Internship', '10 hours per week', date('Y-m-d', strtotime('+45 days')),
             'Sample listing for demonstration. Write weekly announcements, update the church newsletter, and help with social media.', 1],
            ['Riverside Church (sample)', 'sample3@example.org', 'Prattville, AL', 'Part-Time Office Assistant', 'Paid', '15 hours per week', date('Y-m-d', strtotime('+30 days')),
             'Sample listing for demonstration. Answer phones, schedule rooms, and support the church administrator during the week.', 0],
            ['Hope Street Ministry (sample)', 'sample4@example.org', 'Montgomery, AL', 'Food Pantry Volunteer', 'Volunteer', '2 hours per Saturday', null,
             'Sample listing for demonstration. Sort donations, pack boxes, and greet families at the Saturday food pantry.', 1],
        ];
        foreach ($rows as $r) {
            $seed->execute([':org' => $r[0], ':email' => $r[1], ':loc' => $r[2], ':title' => $r[3], ':type' => $r[4],
                ':time' => $r[5], ':deadline' => $r[6], ':desc' => $r[7], ':credit' => $r[8]]);
        }
    }

    return $pdo;
}

/** Friendly message shown when the database is unavailable (no technical details). */
function db_unavailable_message(): string
{
    return '<p class="notice notice-error" role="alert">Sorry, the opportunity list is not available right now. '
        . 'Please try again in a few minutes.</p>';
}
