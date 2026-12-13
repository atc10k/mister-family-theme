# The Mister Family theme

The WordPress theme behind [themisterfamily.com](https://themisterfamily.com): our family yearbook.

This repository is the **design**. The **content** (photos, timeline moments, kids' answers) lives in WordPress and is edited in the normal WordPress editor. Every push to `main` deploys this theme to the site automatically through WordPress.com GitHub Deployments.

## What's in here

| File / folder | What it does |
|---|---|
| `style.css` | Theme name and description (WordPress reads the header comment). |
| `theme.json` | The design system: card pink and red, Playball (script) and Jost (sans) fonts, sizes and spacing. Change a color here and it changes everywhere. |
| `functions.php` | Loads `assets/css/site.css` and adds a "Mister Family" pattern category. |
| `templates/` | Page layouts. `front-page.html` and `page.html` = header + the page's content + footer. |
| `parts/` | The header and footer. |
| `patterns/` | The reusable sections you insert in the editor (see below). |
| `assets/css/site.css` | Styles theme.json can't do: card-style hero, timeline line, photo stacks, kid cards. |
| `assets/lettering/` | "Merriest" and "Christmas", traced from our 2026 card as SVG. |
| Fonts | Playball and Jost load from Google Fonts (see `functions.php`). |

## Patterns (insert from the editor: **+** → Patterns → Mister Family)

- **Full year page**: starts a new year with every section below.
- **Card hero**: the Merriest Christmas top, with our photo.
- **Our year (red band)**: the year's write-up.
- **Month by month (timeline)**: the timeline. Each **Timeline moment** has a date, a title, a sentence or two and a gallery; add more photos to a moment's gallery to make a stack.
- **Kids' favorites**: three **Kid's favorites cards** on a red band.
- **Family photos gallery**: the photo shoot.

## Adding a new year (e.g. 2027)

1. Pages → Add new page, title it "2027".
2. Pick the **Full year page** pattern, then fill it in.
3. When it's ready: Settings → Reading → set "2027" as the homepage, so the QR code always shows the newest year.

## Making design changes

Edit files here, commit, and push to `main`. WordPress.com deploys it within a minute or two.
Want a new look for a new year? Change the colors in `theme.json` and swap the files in `assets/lettering/`.
