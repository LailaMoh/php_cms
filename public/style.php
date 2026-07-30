
<?php header("Content-type: text/css; charset: UTF-8"); ?>
/* public/style.css */

:root {
    --bg-color: #f8fafc;
    --text-color: #1e293b;
    --primary-color: #2563eb; /* Royal Blue */
    --primary-hover: #1d4ed8;
    --card-bg: #ffffff;
    --border-color: #cbd5e1;
    --success-color: #16a34a;
    --error-color: #dc2626;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background-color: var(--bg-color);
    color: var(--text-color);
    line-height: 1.6;
}

/* Admin Navigation */
.admin-nav {
    background-color: #0f172a; /* Deep Slate */
    color: #ffffff;
    padding: 1rem 0;
}

.nav-container {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 1rem;
}

.admin-nav ul {
    display: flex;
    list-style: none;
    gap: 1.5rem;
}

.admin-nav a {
    color: #cbd5e1;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.admin-nav a:hover {
    color: #ffffff;
}

/* Main Layout Containers */
.admin-container {
    max-width: 800px;
    margin: 3rem auto;
    background: var(--card-bg);
    padding: 2.5rem;
    border-radius: 8px;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
}

h2 {
    margin-bottom: 1.5rem;
    font-size: 1.75rem;
    color: #0f172a;
}

/* CMS Form Layout */
.cms-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 600;
    font-size: 0.9rem;
    color: #475569;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.75rem;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-size: 1rem;
    font-family: inherit;
    background-color: #ffffff;
}

.form