# BCSL504 Web Technology Lab — Assignment 2
## Online Application / Registration Form (HTML, CSS, JS, jQuery & PHP)

**Student:** B L Kashyapananda  
**USN:** 4PM24CS021  
**College:** PES Institute of Technology and Management (PESITM), Shivamogga

---

### Files Included
- **`index.html`** — Multi-section online student workshop registration form with a **Fill Sample Data** helper button for fast demoing.
- **`css/style.css`** — Responsive styling for both the form and the formatted confirmation slip, plus A4 print styles.
- **`js/script.js`** — Client-side validation using jQuery & JavaScript (USN format, 10-digit mobile, email, 6-digit PIN, required checkboxes, live character counter).
- **`submit.php`** — Server-side PHP handler that sanitizes (`htmlspecialchars`), validates all inputs, generates a unique Reference ID & IST timestamp, and renders a formatted confirmation slip.
- **`Dockerfile`** — Ready-to-use `php:8.2-apache` container config for hosting on **Render**.

---

### How to Host (PHP-Supported Cloud Platform)

#### Option 1 — Render (Recommended since you already use Render)
1. Upload the **contents inside** `BCSL504_Assignment2` (so `index.html`, `submit.php`, `Dockerfile`, `css/`, and `js/` are at the repo root) to a new **GitHub** repo (e.g., `bcsl504-registration-form`).
2. Sign in to [dashboard.render.com](https://dashboard.render.com) → **New +** → **Web Service**.
3. Connect that GitHub repository.
4. Render automatically detects **`Dockerfile`** → select the **Free** plan → click **Create Web Service**.
5. Once live (~2 minutes), copy your `https://...onrender.com` URL.

#### Option 2 — InfinityFree (Free Shared PHP Host, no Docker)
1. Sign up at [infinityfree.com](https://www.infinityfree.com) and create a free hosting account.
2. Open **File Manager** → go to the `htdocs/` folder.
3. Upload `index.html`, `submit.php`, `css/`, and `js/` directly inside `htdocs/`.
4. Visit your free subdomain URL to test both the form and PHP submission page.

---

### Test Locally (Optional)
If you have PHP installed on your laptop:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000` in your browser.
