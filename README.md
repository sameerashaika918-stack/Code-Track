# CodeTrack

CodeTrack is a PHP and MySQL coding practice and progress-tracking project. It can be installed from supported browsers as a web app.

## Learning tracks

The learning catalog includes C Programming, Python, Java, Data Structures and Algorithms, SQL and Database Systems, HTML and CSS, Computer Networks, and Artificial Intelligence and Machine Learning. Every track has Beginner, Intermediate, and Advanced levels with topic outlines and four project ideas.

Each level has four topic lessons and one 15-question session: five multiple-choice questions, five predict-the-result questions, and five find-the-error questions. A score of 12/15 passes the session. Learners can retry; the next level unlocks after the current level is passed.

## Coding practice

The practice page includes three coding problems with a browser-based JavaScript test runner. Draft code stays in browser storage; the runner does not compile C, Java, or other languages.

## Rewards

Passing a level earns 100 points. Completing all three levels in a track earns a completion badge and a 300-point bonus. Completing a project earns a project badge and 25 points. A printable certificate is available after all three levels in a track are passed.

## Run locally

1. Keep your existing MySQL database and `config/db.php` settings.
2. From the project folder, start PHP with `php -S 127.0.0.1:8000`.
3. Open `http://127.0.0.1:8000` in a browser.
4. Register or sign in, then open **Learning Tracks** from the dashboard.

The app uses the existing `users`, `problems`, and `user_progress` tables. It creates three additional tables with `CREATE TABLE IF NOT EXISTS` for lesson progress, quiz attempts, and project completions. It does not alter the existing tables.

## Installable web app

The project includes a web app manifest, an icon, and an offline fallback screen. On supported browsers, the landing page shows an **Install App** button when the browser offers installation. Account pages and learner progress are not cached for offline use.

## Technologies

- HTML, CSS, and JavaScript
- PHP
- MySQL

## Database secret

`config/db.php` contains local database credentials and is ignored by Git. Keep it on your computer; do not add it to a commit or upload it to GitHub.