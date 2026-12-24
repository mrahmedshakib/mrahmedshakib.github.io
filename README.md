# Imtiaz Ahmed — Portfolio (Hybrid PHP + Static GitHub Pages)

Personal portfolio for **Imtiaz Ahmed** (`Full Stack Developer | Software Architect`, Dhaka, Bangladesh).

- **Local Development:** PHP 8.2+ modular templates with zero database, Composer, or Node.js dependencies.
- **Production Hosting:** Pure static HTML, CSS, JavaScript, fonts, and images generated into `dist/` and deployed to [https://mrahmedshakib.github.io/](https://mrahmedshakib.github.io/) via GitHub Actions.

## Project Structure

```
imtiaz-portfolio/
├── index.php               # Home page
├── work.php                # Projects index with category filters
├── project.php             # Individual project case study
├── about.php               # About, experience, education & skills
├── contact.php             # Contact page (mailto: workflow, copy email, FAQ)
├── 404.php                 # Error page
├── router.php              # Built-in PHP dev server router
├── build.php               # Static exporter & validator -> dist/
├── config/
│   └── portfolio.php       # Centralized portfolio content
├── includes/               # Reusable PHP layout & section templates
├── assets/
│   ├── css/                # tokens, layout, sections, pages
│   ├── js/                 # Vanilla JS interactions & animations
│   ├── images/             # Portrait & project images
│   ├── fonts/              # Self-hosted WOFF2 fonts
│   └── icons/              # favicon.svg & grain texture
├── dist/                   # Generated static output (gitignored)
├── .github/workflows/
│   └── deploy.yml          # GitHub Pages CI/CD pipeline
├── .gitignore
├── .nojekyll
└── README.md
```

## Local Development

**Option 1 — Laragon:** Open `http://imtiaz-portfolio.test/` or `http://localhost/imtiaz-portfolio/`.

**Option 2 — PHP built-in server:**
```powershell
php -S 127.0.0.1:8000 router.php
```
Then open `http://127.0.0.1:8000/`.

## Editing Content

Update [config/portfolio.php](config/portfolio.php) to change profile details, projects, skills, work experience, education, certifications, FAQs, or social links.

## Static Build for GitHub Pages

```powershell
php build.php
```

This generates `dist/` containing:
- Static HTML pages (`index.html`, `work/index.html`, `work/<slug>/index.html`, `about/index.html`, `contact/index.html`, `404.html`)
- Copied `assets/` (CSS, JS, images, fonts, icons)
- `sitemap.xml`, `robots.txt`, and `.nojekyll`

The script automatically fails if any PHP file, unrendered PHP tag, `localhost` URL, invalid canonical/OG URL, or broken local link/asset reference exists inside `dist/`.

## Contact Form

GitHub Pages does not execute server-side PHP. The contact form validates input on the client and opens the visitor's email client via a pre-filled `mailto:sakibimtiaz07@gmail.com` draft without displaying fake success notifications.

## GitHub Pages Deployment

1. Push this project to the `main` branch of `https://github.com/mrahmedshakib/mrahmedshakib.github.io.git`.
2. In GitHub: **Settings → Pages → Source** → select **GitHub Actions**.
3. Every push to `main` automatically runs `php build.php` and publishes **only** `dist/` to `https://mrahmedshakib.github.io/`.
