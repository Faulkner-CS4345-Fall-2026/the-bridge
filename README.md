# The Bridge

## Project Title
The Bridge

## Project Overview
The Bridge connects organizations that have openings with people looking for opportunities to fill them. In its first version, that means local churches near Faulkner University posting volunteer roles, internships, and part-time positions, and Faulkner students, faculty, and departments browsing and applying to those roles personally, as a course requirement, or as a formal internship. The main task a visitor should be able to complete is: a partner organization can post an opportunity, and a student can find that opportunity and submit an application to it.

The intended audience is the Faulkner University community (students, faculty, and departments) and surrounding churches.

The Bridge is a semester project for CS 4345 at Faulkner University. It is a classroom concept, not an official Faulkner University service. Listings marked "(sample)" are examples.

Live site: https://the-bridge.alwaysdata.net

## Pages and Features
- **Home** (`index.php`): Introduces The Bridge and links to Browse and Post.
- **Browse Opportunities** (`browse.php`): List of all opportunities, filterable by type (Volunteer, Internship, Paid).
- **Opportunity Detail** (`opportunity.php?id=`): Full description of one opportunity, with an Apply button.
- **Post an Opportunity** (`post-opportunity.php`): Validated form where an organization submits a listing.
- **Apply** (`apply.php?id=`): Form where a student applies to a specific opportunity.
- **My Applications** (`my-applications.php`): Lookup of the applications submitted with an email address.
- **About** (`about.php`): Purpose, audience, and approach of the project.

Shared header, navigation, and footer live in `public/includes/` and are used by every page.

## Technology
- PHP 8 with PDO and SQLite (data file stored outside the public web folder)
- HTML and CSS (shared stylesheet in `public/assets/styles.css`), small JavaScript file for form checks
- GitHub Actions deploys `public/` to alwaysdata on every merge to `main`

Security and accessibility notes: all database queries are parameterized; all output is escaped; forms use CSRF tokens and server-side validation; labels, error messages, keyboard focus, and color contrast follow WCAG AA.

## Setup and Running Locally
1. Install PHP 8 with the `pdo_sqlite` extension.
2. Clone the repository: `git clone https://github.com/Faulkner-CS4345-Fall-2026/the-bridge.git`
3. From the repository folder, run: `php -S localhost:8000 -t public`
4. Open http://localhost:8000. The database is created automatically on first visit in a `bridge-data` folder next to the repository folder.

## Team Members
- **Adetutu Adegoroye** (Repository Admin), GitHub: `adetutu-adegoroye`. Post an Opportunity form, About page, documentation.
- **Kalyb Kirby**, GitHub: `Kalyb-Kirby`. Shared PHP layout and design, deployment, Apply and sign-in work.
- **Andrew Grete**, GitHub: `Shiro-roda`. Home and Browse Opportunities.

## Collaboration Workflow
- Work is tracked as GitHub Issues on the project board (Backlog, Ready, In Progress, In Review, Done).
- Every change is made on its own branch and merged into `main` through a pull request.
- `main` is protected: a pull request needs at least one approval from a teammate, and nobody pushes directly to it.
- Pull request descriptions link their issue with `Closes #N` or `Related to #N`.
- A merge to `main` triggers the deploy workflow, which checks required files, syntax-checks the PHP, and copies `public/` to the server.
- No passwords, keys, or secrets are committed. Deployment credentials are stored as GitHub Actions secrets.

## Future Features
These are not part of the current pages, but may be added in a later milestone:
- Sign-in with Auth0 so students and organizations have accounts
- Edit and delete for listings
- Organization dashboard so churches can manage their own listings
- Admin approval step before a new listing goes live
- Confirmation emails after posting or applying
