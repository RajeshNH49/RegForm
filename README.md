# Online Application & Registration Form (HTML, CSS, JS, jQuery & PHP)

A clean, responsive **Online Application / Registration Form** web application built with **HTML5, CSS3, JavaScript, jQuery (CDN), and PHP** — no heavy frameworks required.

## Project Structure

```text
.
├── index.php      # PHP registration / application form (default on PHP hosts)
├── submit.php     # POST-only PHP backend: sanitizes, validates & renders receipt
├── index.html     # Standalone HTML/JS version (default on static hosts / Live Server)
├── styles.css     # Modern slate/navy & teal/cyan dark/light theme + @media print
├── script.js      # jQuery client-side validation, UI feedback & theme toggle
├── Dockerfile     # php:8.2-apache image with DirectoryIndex index.php index.html
├── .dockerignore  # Excludes non-runtime files from Docker builds
└── README.md      # Local run & cloud deployment instructions
```

## Features

- **Pre-filled Applicant Defaults (editable):** Name, Email, DOB (`14-12-2006`), Institution, Course & Semester, City/State, and pre-selected skills (`HTML`, `Java`, `C`).
- **Dark / Light Mode Toggle:** Persisted in `localStorage` across both `index.php` and `submit.php` with no theme flash.
- **Client-Side Validation (jQuery):** Validates required fields, email format, 10-digit Indian phone number, DOB/age range, optional USN format, CGPA/Percentage, selected skills, statement length (20–500 chars), and declaration checkbox — with inline error messages, error banner, live character counter, skills badge, and completion progress bar.
- **Server-Side Processing (`submit.php`):**
  - Rejects direct `GET` requests with HTTP `405` and a styled notice linking back to `index.php`.
  - Sanitizes all output using `htmlspecialchars()` and validates email with `filter_var()`.
  - Displays an official **Application Summary / Receipt** with an auto-generated Reference ID (`APP-YYYY-XXXX`), IST submission timestamp, status badge, skill pills, **Print / Save as PDF** (`window.print()`), and **Submit Another Response** button.
- **Print-Ready Stylesheet:** `@media print` formats the receipt cleanly for A4 PDF export.

---

## Static Hosts vs. PHP Hosts

- **Static hosts (GitHub Pages, Netlify, VS Code Live Server)** do not execute PHP, so they automatically load **`index.html`** (full form, client-side validation, Dark/Light mode, formatted receipt & PDF print).
- **PHP cloud hosts (Render, Railway, Docker)** use the included `Dockerfile` with `DirectoryIndex index.php index.html` and `Options -Indexes`, so they automatically load **`index.php`** and process submissions server-side via **`submit.php`**.

---

## Option 1: Deploy Free on Render (Recommended)

1. **Push this folder to a GitHub repository** (e.g., `online-registration-form`).
2. Sign in to [Render](https://render.com) with your GitHub account.
3. Click **New +** → **Web Service**.
4. Connect and select your GitHub repository.
5. Configure the service:
   - **Language / Runtime:** `Docker` (Render automatically detects the `Dockerfile`)
   - **Region:** Choose the nearest region (e.g., Singapore for India)
   - **Instance Type:** `Free`
6. Click **Create Web Service**.
7. Render builds the `php:8.2-apache` container and assigns a public HTTPS URL (e.g., `https://your-app.onrender.com`).

> Note: Free Render web services spin down after inactivity and may take ~30–60 seconds to wake up on the first visit.

---

## Option 2: Deploy on Railway

1. Push this folder to a GitHub repository.
2. Sign in to [Railway](https://railway.app) and click **New Project**.
3. Choose **Deploy from GitHub repo** and select your repository.
4. Railway detects the `Dockerfile` automatically and builds/deploys the container.
5. Open the service → **Settings** → **Networking** → click **Generate Domain** to get your live HTTPS URL.

---

## Run Locally

### Using PHP Built-in Server
If PHP 8.x is installed locally:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000` in your browser.

### Using Docker
```bash
docker build -t regform-app .
docker run -p 8080:80 regform-app
```
Then open `http://localhost:8080` in your browser.
