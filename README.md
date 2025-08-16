# Fix My Speaker App — Local Dev

This is a PHP-wrapped static web app that plays tones/noise to help clear water and dust from speakers. A minimal `.env` and DB check are wired in for local testing.

## Env
Create `.env` in the project root (already added) with:

```
ENVIRONMENT=development
DB_HOST=localhost
DB_NAME=fixmyspeakersv1
DB_USER=root
DB_PASS=root
```

## Run locally (PHP built-in server)

- Requires PHP 8+.

```
php -S localhost:8000 -t "."
```

Then open http://localhost:8000 in your browser.

Pages included:
- `/` — main app (presets, visualizer)
- `/about.php` — about the app
- `/how-it-works.php` — how it works
- `/faq.php` — frequently asked questions
- `/contact.php` — contact info
- `/blog.php` — simple blog placeholder

The app runs fully client-side in your browser. Optional `.env` and DB config are present for future features.
