<div align="center">

# LinguEdu Front End

### Web interface for an online language course: learn by level, pass quizzes, earn a certificate

The member site and admin panel of **LinguEdu**, built with Laravel Blade. Members register for a language package,
study lesson by lesson (video, theory, quiz), unlock the next level and take a certification exam. Admins manage
users, packages, languages, lessons, quizzes and certificates. Every page works on desktop and on phones. All data
comes from the **[LinguEdu Server API](https://github.com/claraanjelitakd/linguedu-api)**.

[![Laravel](https://img.shields.io/badge/Laravel-12_Blade-B4235C?style=for-the-badge&logo=laravel&logoColor=white)](#tech-stack)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-C2457E?style=for-the-badge&logo=tailwindcss&logoColor=white)](#tech-stack)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-A0407E?style=for-the-badge&logo=bootstrap&logoColor=white)](#tech-stack)
[![Chart.js](https://img.shields.io/badge/Chart.js-Dashboard-8E4FB8?style=for-the-badge&logo=chartdotjs&logoColor=white)](#admin-panel)

<img src="docs/screenshots/05-member-materi.png" alt="Member lesson page: Level 1 lessons Greetings and Introductions and Simple Present Tense at 100 percent, with the Level 2 tab unlocked." width="100%">

</div>

## Contents

1. [Demo](#demo)
2. [The problem](#the-problem)
3. [Member site](#member-site)
4. [Admin panel](#admin-panel)
5. [Use cases](#use-cases)
6. [Screenshots](#screenshots)
7. [Landing page wireframe](#landing-page-wireframe)
8. [Tech stack](#tech-stack)
9. [Architecture (C4)](#architecture-c4)
10. [Pages and the API calls behind them](#pages-and-the-api-calls-behind-them)
11. [Getting started](#getting-started)
12. [Demo accounts](#demo-accounts)
13. [Testing and verification](#testing-and-verification)
14. [Known issues](#known-issues)
15. [Development process (Agile)](#development-process-agile)
16. [Project structure](#project-structure)
17. [Team and my role](#team-and-my-role)

## Demo

Three short walkthroughs recorded from a local run of this front end against the API.

### Member flow (46 s)

A guest registers with a payment proof, the admin activates the account, the member studies a lesson, passes the
quiz and sees the progress saved, and a member who finished Level 3 sees the exam result and the certificate.

<img src="docs/demo/linguedu-demo.gif" alt="Animated walkthrough: landing page, four-step registration, admin dashboard and user activation, member dashboard, lessons by level, theory, quiz graded 100, updated progress, progress report, certification exam result and certificate." width="100%">

Full-quality video: [docs/demo/linguedu-demo.mp4](docs/demo/linguedu-demo.mp4)

### Kiko and phone practice (36 s)

Kiko, the LinguEdu mascot, appears while a slow page loads, then calls the member for a short conversation. A wrong
reply gets a hint and another try. The video has no sound, and one page was slowed down on purpose to show the loading screen.

<img src="docs/demo/linguedu-kiko-demo.gif" alt="Animated walkthrough: dashboard with the Kiko card, loading screen with a language fact, incoming call, a four-turn English conversation with one wrong reply, and the result." width="100%">

Full-quality video: [docs/demo/linguedu-kiko-demo.mp4](docs/demo/linguedu-kiko-demo.mp4)

### Admin panel (47 s)

The admin checks the dashboard, activates a member, adds a package, adds a Level 3 lesson with a video link, writes
its theory, adds a quiz question with the answer key, reviews the certification questions and edits the certificate
template with its live preview.

<img src="docs/demo/linguedu-admin-demo.gif" alt="Animated walkthrough of the admin panel: dashboard charts, user activation, adding a package, adding a lesson, writing theory, adding a quiz question, certification questions and the certificate template preview." width="100%">

Full-quality video: [docs/demo/linguedu-admin-demo.mp4](docs/demo/linguedu-admin-demo.mp4)

## The problem

Small language courses often run on chat groups and spreadsheets: payment proofs come in by message, lessons are
shared as loose links, and nobody can see who has finished what. LinguEdu gives students one place to register, pay,
study in order and get certified, and gives the admin one panel to approve students, publish lessons and quizzes, and
follow the numbers. The rules (activation, grading, level unlocking, one exam attempt) live in the
[server API](https://github.com/claraanjelitakd/linguedu-api#what-the-api-does); this repository is
everything the student and the admin see.

## Member site

- **Landing page** with Kiko, the learning steps and the packages pulled live from the API; choosing a language or a package there carries over to registration, and the page still opens when the API is down
- **Four-step registration**: choose package, choose language, fill in the account, pay by bank transfer or QRIS and upload the payment proof
- **Login** that routes admins to the admin panel and members to their dashboard, plus a separate admin login page; members see a clear message while waiting for activation
- **Dashboard** with the active course (language and package), a progress ring, current level, shortcuts and the learning path
- **Navigation** as a sidebar on desktop and a bottom bar on phones
- **Lessons by level** (Level 1 to 3): a progress bar per lesson, and locked tabs until every lesson in the previous level is complete
- **Lesson flow** for each lesson: video (YouTube link or uploaded file), then structured theory (overview, why it matters, core concept, example, summary), then a multiple-choice quiz graded on submit with a pass mark of 60
- **Phone practice with Kiko**: scripted calls in the language of the member's course, answered by tapping or speaking; voice and speech recognition come from the browser
- **Loading screen** with Kiko and a language fact when a page takes longer than 0.4 seconds
- **Progress report**: current level, quizzes completed, average score and the full quiz history
- **Certification exam** that opens after Level 3, one attempt, pass mark 70, with the score shown right away
- **Certificate page** with the member's name, course, score and certificate number, ready to print or download as PDF
- **Profile** page with edit

## Admin panel

- **Protected**: every admin page needs a signed-in admin; guests go to `/admin/login`, members to their own dashboard
- **Dashboard**: members waiting for activation, total and new members, and Chart.js charts per package, per language and per course
- **Users**: data table of every account with role, activation status and payment proof; activate or deactivate in one click, add, edit, delete
- **Packages** and **Languages**: CRUD in modal forms
- **Lessons**: filter by package, language and level; add a lesson with a YouTube link or a video upload; type badge (video, teori, campuran)
- **Theory**: structured theory per lesson in a searchable table
- **Quizzes**: choose package, language, level and lesson, then add, edit or delete A to D questions with the right answer
- **Certification**: one exam per course with its own question bank
- **Certificate template**: title, description and signer per course, with a live preview

## Use cases

<img src="docs/diagrams/use-case.svg" alt="Use case diagram. Guest: view packages and languages, register and upload payment proof. Member: log in, study lesson, take quiz, unlock next level, view progress report, take certification exam, download certificate. Admin: log in, activate member and check payment proof, manage packages and languages, manage lessons, theory and quizzes, manage certification and certificate template, view dashboard." width="100%">

## Screenshots

All screenshots come from a local run of this front end against the
[server API](https://github.com/claraanjelitakd/linguedu-api), with demo data created through the app's own API
(one English Basic course, five lessons, quizzes and a certification exam). This run used MySQL 8.4, with
two PostgreSQL-only migrations adapted and MySQL set to join text with `||` like PostgreSQL.

### Member

| Landing page | Registration (step 1 of 4) |
|---|---|
| <img src="docs/screenshots/01-home.png" alt="Landing page with Kiko, three languages, four learning steps, the phone call, a sample certificate, packages and questions." width="100%"> | <img src="docs/screenshots/02-register.png" alt="Registration step 1: choose the Basic, Intermediate or Advanced package with prices." width="100%"> |

| Member dashboard | Lessons by level |
|---|---|
| <img src="docs/screenshots/04-member-dashboard.png" alt="Member dashboard greeting Nadia Putri with the active course English Basic, 60 percent progress, shortcuts and the learning path." width="100%"> | <img src="docs/screenshots/05-member-materi.png" alt="Level 1 lessons at 100 percent progress, Level 2 tab unlocked, Level 3 locked." width="100%"> |

| Theory | Quiz |
|---|---|
| <img src="docs/screenshots/06-member-teori.png" alt="Theory page for Greetings and Introductions with overview, why it matters, core concept, example and summary." width="100%"> | <img src="docs/screenshots/07-member-kuis.png" alt="Multiple-choice quiz with two questions, one answered, a progress card and a submit button." width="100%"> |

| Progress report | Login |
|---|---|
| <img src="docs/screenshots/08-member-laporan.png" alt="Progress report: Level 2 Intermediate, 2 of 3 quizzes passed, average score and quiz history table." width="100%"> | <img src="docs/screenshots/03-login.png" alt="Split-screen login with a brand panel and the login form." width="100%"> |

| Certification exam (after submitting) | Certificate |
|---|---|
| <img src="docs/screenshots/09-member-ujian-sertifikasi.png" alt="Certification exam page showing the exam was already taken with score 100 and status Lulus." width="100%"> | <img src="docs/screenshots/10-member-sertifikat.png" alt="Certificate of achievement for Bima Ardiansyah, English Basic, score 100 out of 100." width="100%"> |

### On a phone

| Dashboard | Lessons |
|---|---|
| <img src="docs/screenshots/17-mobile-dashboard.png" alt="Member dashboard on a phone with the course card, progress and bottom navigation." width="100%"> | <img src="docs/screenshots/18-mobile-materi.png" alt="Lesson list on a phone with level tabs, lesson cards and bottom navigation." width="100%"> |

| Landing page | Loading screen | Phone call with Kiko |
|---|---|---|
| <img src="docs/screenshots/21-mobile-home.png" alt="Landing page on a phone with Kiko, greetings in three languages and the start button." width="100%"> | <img src="docs/screenshots/19-mobile-loading.png" alt="Loading screen on a phone with Kiko, a purple and pink monkey, and a fact about Japanese letters." width="100%"> | <img src="docs/screenshots/20-mobile-call.png" alt="Phone call with Kiko asking for the member's name, with three replies to choose from." width="100%"> |

### Admin

| Dashboard | Users |
|---|---|
| <img src="docs/screenshots/11-admin-dashboard.png" alt="Admin dashboard with pending activations, member counts and charts per package, language and course." width="100%"> | <img src="docs/screenshots/12-admin-users.png" alt="User table with role, activation status, payment proof, edit, delete and activate actions." width="100%"> |

| Lessons | Quizzes |
|---|---|
| <img src="docs/screenshots/13-admin-materi.png" alt="Lesson table with course, level, type badge and video link." width="100%"> | <img src="docs/screenshots/14-admin-kuis.png" alt="Quiz management filtered to English Basic Level 1 with two questions and their answers." width="100%"> |

| Certificate template | Theory |
|---|---|
| <img src="docs/screenshots/15-admin-template-sertifikat.png" alt="Certificate template form with a live preview." width="100%"> | <img src="docs/screenshots/16-admin-teori.png" alt="Theory table with the lesson, course, level and overview." width="100%"> |

## Landing page wireframe

The layout behind the current landing page, on desktop and phone. XP, streaks and badges in the dashed box are planned
and do not appear on the page.

<img src="docs/wireframes/landing.png" alt="Wireframe of the landing page for desktop and phone: menu, hero with Kiko, language choice, four learning steps, phone practice, progress and certificate, packages, questions, final call to action and footer, with notes." width="100%">

## Tech stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (PHP 8.2), Blade templates, route closures in `routes/web.php` |
| Styling | One design system in `public/css/linguedu.css`, Tailwind CSS from its CDN with the brand theme, Bootstrap 5.3 on admin pages, Bootstrap Icons |
| Scripts | axios, Fetch API, SweetAlert2, DataTables, Chart.js |
| Certificate export | html2canvas + jsPDF |
| Build | None needed to run the app; the Vite setup from the Laravel template is still in the repository but no live page uses it |
| Data | [LinguEdu Server API](https://github.com/claraanjelitakd/linguedu-api) on `http://127.0.0.1:8000/api`, PostgreSQL shared with the server |

## Architecture (C4)

The front end runs as its own Laravel app on port 8001. Pages get their data in two ways: server-side with
Laravel's `Http` client inside route closures, or in the browser with axios/fetch from the page scripts (most admin
pages). Login is done through the API; the front end then signs the same user in to its own `web` guard, which is why
it points at the same database as the server.

<img src="docs/diagrams/c4-1-context.svg" alt="C4 level 1, system context: Member and Admin use LinguEdu; LinguEdu embeds YouTube videos; the browser loads UI libraries from public CDNs." width="100%">

<img src="docs/diagrams/c4-2-containers.svg" alt="C4 level 2, containers: front end on port 8001 delivers page scripts; both call the Server API on port 8000 over HTTP JSON; the API reads and writes PostgreSQL; the front end also reads progress and certificate data from the same database." width="100%">

The component view of the API (level 3) is in the
[server README](https://github.com/claraanjelitakd/linguedu-api#architecture-c4).

A member's path through the site:

```mermaid
flowchart LR
    A["/"] --> B["/register<br/>4 steps"]
    B --> C["Wait for admin<br/>activation"]
    C --> D["/login"]
    D --> E["/member/dashboard"]
    E --> F["/member/materi"]
    F --> G["/member/video/{slug}"] --> H["/member/teori/{slug}"] --> I["/member/kuis/{slug}"]
    I --> F
    F -- "Level 3 done" --> J["/member/sertifikasi/ujian"]
    J --> K["/member/sertifikasi/sertifikat"]
```

## Pages and the API calls behind them

| Page | Route | Data source |
|---|---|---|
| Landing | `GET /` | `GET /api/paket` |
| Registration | `GET /register` | `GET /api/paket`, `GET /api/bahasa`, then `POST /api/registrasi` from the browser |
| Login | `POST /login` | `POST /api/login`, then local `web` guard |
| Member dashboard | `GET /member/dashboard` | database: latest `registrasi_kursus` with course, language, package |
| Lessons | `GET /member/materi` | `GET /api/member/materi-list` (member token) + `registrasi_kursus.last_unlocked_level` |
| Video | `GET /member/video/{slug}` | `GET /api/materi/{slug}` |
| Theory | `GET /member/teori/{slug}` | `GET /api/teori/{slug}` |
| Quiz | `GET /member/kuis/{slug}` | browser, member token: `GET /api/kuis/{slug}`, `POST /api/kuis/{id}/submit` |
| Phone practice | `GET /member/telepon` | `config/percakapan.php`; database: language of the member's course |
| Progress report | `GET /member/laporan` | `GET /api/member/hasil-tes` (member token) |
| Certification | `GET /member/sertifikasi`, `/member/sertifikasi/ujian` | browser, member token: `GET /api/sertifikasi/soal`, `POST /api/sertifikasi/{kode}/submit` |
| Certificate | `GET /member/sertifikasi/sertifikat` | database: latest passed `hasil_sertifikasi` |
| Profile | `GET /profile`, `PUT /profile/update` | local `users` table |
| Admin login | `GET /admin/login` | same `POST /login` as members |
| Admin pages | `/admin/dashboard`, `/admin/users`, `/admin/paket`, `/admin/bahasa`, `/admin/materi`, `/admin/teori`, `/admin/kuis`, `/admin/sertifikasi`, `/admin/sertifikat` | browser, admin token: the matching `/api/admin/...` endpoints |

The full endpoint list with raw JSON examples is in the
[server README](https://github.com/claraanjelitakd/linguedu-api#api-reference).

## Getting started

### Requirements

- PHP 8.2+ with `pdo_pgsql`, Composer 2
- The [LinguEdu Server API](https://github.com/claraanjelitakd/linguedu-api#getting-started) running on `http://127.0.0.1:8000` with its PostgreSQL database migrated and seeded

### Setup

```bash
git clone https://github.com/claraanjelitakd/linguedu-frontend.git
cd linguedu-frontend

composer install
cp .env.example .env          # use the same DB_* values as the server
php artisan key:generate

php artisan serve --port=8001
```

Open `http://127.0.0.1:8001`. The API address `http://127.0.0.1:8000` is written directly in `routes/web.php` and
in the page scripts, so the server must run on that port.

No Node.js build is needed. Fonts, icons, Tailwind, Bootstrap and the scripts load from public CDNs, so the browser needs
internet access.

## Demo accounts

Seeded by the server:

| Role | Email | Password | Note |
|---|---|---|---|
| Admin | `admin@gmail.com` | `password123` | Opens the admin panel, from `/login` or `/admin/login` |
| Member | `member@gmail.com` | `password123` | Must be activated first in **Admin > Users** |

New members created through `/register` also need activation by the admin before they can log in.

## Testing and verification

- **Automated tests**: `php artisan test tests/Feature/AuthPagesTest.php tests/Feature/PhoneCallTest.php tests/Feature/LandingPageTest.php`, 29 passed. They cover profile editing, the admin
  login, access to all nine admin pages as guest, member and admin, the phone practice and the landing page.
- **Black box**: 60 scenarios in Chrome against the running API, all passing: registration, login, admin management,
  lessons, quizzes, level unlocking, the exam, the certificate, access rules, and 17 pages at phone width (390 px).
- The run used MySQL 8.4 with two PostgreSQL-only migrations adapted.

The API behind these pages has its own Postman run (30 requests, 48 assertions, all passing); see the
[server README](https://github.com/claraanjelitakd/linguedu-api#testing).

## Known issues

Found while running the app for this documentation. These are still open.

| Area | Issue |
|---|---|
| Configuration | The API base URL `http://127.0.0.1:8000` is hard-coded in `routes/web.php` and the page scripts instead of coming from `.env`. |
| Shared database | Some pages query the server's tables directly (`registrasi_kursus`, `hasil_sertifikasi`), so the front end only works when it shares the server's database. |
| Certificate | The certificate page uses fixed text ("PT Linguedu", "Direktur Program") and does not read the template the admin saves in **Certificate template**. |
| Styling | Tailwind loads from its CDN, which Tailwind does not recommend for production. Compile it before a real deployment. |
| Admin menu | The **Certificate template** page has no menu item; open it at `/admin/sertifikat`. |
| Phone practice | Conversations are scripted, scores are not saved, and the Japanese and Korean lines have not been reviewed by a native speaker. |
| Display | The exam result shows a raw timestamp instead of a formatted date. |
| Repository | Stray files are committed: `er` and `er --allow-unrelated-histories` (terminal output from a git command), the `.vite/` cache, and `my-react-app/node_modules/` with a Windows `.node` binary. |

## Development process (Agile)

The project was run with Agile in short sprints, from mid November to mid December 2025. Each sprint shipped the
API endpoints and the matching screens together, tested by hand in the browser and with Postman.

The table is **reconstructed from the commit history** of the original repositories
([FE_LinguEdu](https://github.com/Adhioffc/FE_LinguEdu), [Server_LinguEdu](https://github.com/Adhioffc/Server_LinguEdu)):
the dates are commit dates and the items are what those commits delivered, grouped into one-week sprints.

| Sprint | Dates | Sprint goal | Delivered | By |
|---|---|---|---|---|
| 1 | 17 to 23 Nov 2025 | Foundation | Laravel front-end and API projects, database schema (users, packages, languages, courses, lessons, quizzes, results, certification), repositories | Clara |
| 2 | 24 to 30 Nov 2025 | Accounts and master data | Course registration with payment proof, login by role, user management with activation status and transaction total, payment-proof review, package and language CRUD | Clara |
| 3 | 1 to 7 Dec 2025 | Learning content | Lesson CRUD per package, language and level with video links; quizzes with A to D questions and grading; admin dashboard with charts and pending-activation notice; certification questions and certificate template; theory and quiz page styling | Clara, with styling by Dex |
| 4 | 8 to 15 Dec 2025 | Learning flow and certification | Level lock and unlock with lesson progress (Dex); structured theory CRUD, video upload (MP4), certification exam and results, certificate page with PDF download, progress report, final UI polish (Clara) | Clara, Dex |

```mermaid
gantt
    title LinguEdu sprints (reconstructed from commits)
    dateFormat YYYY-MM-DD
    axisFormat %d %b
    section Sprints
    Sprint 1 Foundation                 :s1, 2025-11-17, 7d
    Sprint 2 Accounts and master data   :s2, 2025-11-24, 7d
    Sprint 3 Learning content           :s3, 2025-12-01, 7d
    Sprint 4 Learning flow and certification :s4, 2025-12-08, 8d
```

## Project structure

```text
routes/
  web.php                         every page, as route closures that call the API
resources/
  views/
    home.blade.php                landing page
    auth/                         login, four-step register, admin login
    layouts/                      auth, member (main) and admin layouts
    member/dashboard/             dashboard, lessons, video, theory, quiz,
                                  progress report, certification, exam, certificate
    profile/                      profile and edit
    Admin/
      dashboard.blade.php         admin dashboard with charts
      Pages/                      users, packages, languages, lessons, theory,
                                  quizzes, certification, certificate template
    partials/head.blade.php       shared fonts, icons and Tailwind theme
public/css/linguedu.css           design system for every page
public/css/landing.css            landing page and phone menu
public/css/mascot.css             Kiko, loading screen and call screen
public/js/kiko.js, call.js        loading screen and phone practice
config/percakapan.php             conversation scripts
tests/Feature/                    profile, admin access and phone practice tests
public/images/                    static images
docs/screenshots/                 screens used in this README
docs/demo/                        member, Kiko and admin walkthroughs (GIF and MP4)
docs/wireframes/                  landing page wireframe
docs/diagrams/                    C4 and use case diagrams (SVG)
```

## Team and my role

LinguEdu was a three-person software engineering (Rekayasa Perangkat Lunak) course project, November to December 2025.
The original repositories are [Adhioffc/FE_LinguEdu](https://github.com/Adhioffc/FE_LinguEdu) and
[Adhioffc/Server_LinguEdu](https://github.com/Adhioffc/Server_LinguEdu); this repository is my copy of the front end.
A later merged, deploy-ready version is kept at [Stylenecy/SI_LinguEdu](https://github.com/Stylenecy/SI_LinguEdu).

**I was the lead developer and built most of the system, front end and back end.** I set up both projects on
18 Nov 2025 and wrote 29 of the 36 front-end commits and 19 of the 22 server commits (merge commits excluded):

- registration with payment proof, login by role and the member activation rule
- user management with activation status, payment proof and transaction total
- package, language and lesson management, including YouTube links and MP4 upload
- structured theory per lesson
- quizzes and server-side grading
- certification tests, the exam, results, certificate templates and the certificate page with PDF download
- the admin dashboard with charts and notifications, and the member progress report
- every admin page in the front end, and the member video, theory, exam and certificate pages

| Member | GitHub | Contribution (from the commit history) |
|---|---|---|
| Clara Angelita | [@claraanjelitakd](https://github.com/claraanjelitakd) | Lead developer, full stack: everything listed above |
| Dex | [@Stylenecy](https://github.com/Stylenecy) | Joined in the last sprint: level lock and unlock, lesson progress tracking, and styling of the member lesson, theory and quiz pages (7 commits, 2 to 8 Dec); later made the merged deploy version |
| Adhi | [@adhioffc](https://github.com/adhioffc) | Hosted the original repositories; profile pages and member layout in one commit (8 Dec) |
