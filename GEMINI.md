---
description: Project architecture, Mint/Pastel Green theme, and sync rules for Nangrong Technical College web portal
---

# Nangrong Technical College Web Portal Rules

## 1. Dual Hosting Architecture (XAMPP + GitHub Pages)
- `index.php` serves XAMPP (`http://localhost/web/`) with PHP session admin features; `index.html` serves GitHub Pages (`main` branch `/`) as a static site backed by `fetch('data.json')`.
- **Keep `index.php`, `index.html`, and `data.json` synchronized**:
  - Any UI, navigation, department list, or color-theme change must be applied to both `index.php` and `index.html`.
  - Never add PHP tags (`<?php` / `<?=`) or admin login modals to `index.html`.
  - News badge classes in `data.json` must match both `$badgeMap` in `index.php` and `ALLOWED_BADGE_CLASSES` / `DEFAULT_DATA` in `index.html`.

## 2. Theme Standard: Mint / Pastel Green & White (`nrmint`)
- Maintain the Mint / Pastel Green & White palette defined in the Tailwind config:
  - `nrmint.DEFAULT`: `#10B981` (primary buttons & active indicators)
  - `nrmint.hover`: `#059669` (hover states & accent text)
  - `nrmint.dark`: `#065F46` (primary headings & text on light/pastel surfaces)
  - `nrmint.soft`: `#D1FAE5` (pastel mint surfaces: top bar, executive left panel, footer gradient)
  - `nrmint.pale`: `#ECFDF5` (lightest mint background: hero pattern, quote tint, section backdrop)
- Avoid dark-green or blue/gold legacy classes (`nrblue`, `nrgold`, `nrgreen`).
- When toggling active `.filter-btn` classes in JavaScript, always remove `hover:bg-nrmint-pale` on the active button and restore it only on inactive buttons so white text stays legible on hover.

## 3. Git & Uploads Policy
- Remote repository: `https://github.com/txnx06-cyber/nangrong.git` (branch `main`).
- Do **not** ignore `uploads/` in `.gitignore` so images uploaded via `index.php` and referenced by `data.json` deploy to GitHub Pages without broken links.
