# Psychwire Assessment — WordPress block theme

A one-page website for Dr Alex Rivera, a fictional clinical psychologist and trainer, built as a custom Gutenberg block theme for the Psychwire Lead Web Developer assessment.

- **Live site:** _link to be added after deploy_
- **No plugins.** Everything the page needs (course data, SEO tags, structured data, starter content) is in the theme.
- **No JavaScript.** The theme loads no script files; all content is rendered on the server and works with JavaScript switched off.
- **No build step.** Copy the folder, activate the theme, done.

---

## Install

**Requirements:** WordPress 6.5 or later (Block Bindings API), PHP 8.1 or later.

**From the zip**

1. In WordPress, go to Appearance → Themes → Add New Theme → Upload Theme.
2. Upload `psychwire-assessment.zip`, then Activate.

**From Git**

```bash
cd wp-content/themes
git clone https://github.com/<user>/psychwire-assessment.git psychwire-assessment
```

Then activate **Psychwire Assessment** in Appearance → Themes.

**What activation does**

- Sets the site title to "Dr Alex Rivera" and the tagline to "Clinical Psychologist and Trainer" (these form the page title).
- Creates the three courses from the brief as Course posts, in the brief's order.

This runs once per theme version and is safe to repeat: it never creates duplicates and never overwrites a course an editor has changed. The home page uses the theme's front-page template, so no page setup is needed.

---

## How it is built

```
psychwire-assessment/
├── style.css            Theme header + the CSS theme.json cannot express
├── theme.json           Design system: palette, fonts, type scale, spacing, layout
├── functions.php        Loads the files in inc/, nothing else
├── inc/
│   ├── config.php       Single source of truth: her details, course fields, starter courses
│   ├── setup.php        Theme supports, styles, font preload, language, HTML skip link
│   ├── post-types.php   The Course post type and its fields
│   ├── blocks.php       Section labels, hero image hints, Block Bindings source
│   ├── seo.php          Meta description, canonical, Open Graph, JSON-LD
│   └── seed.php         Starter content on activation
├── templates/           front-page.html (the page), index.html (fallback)
├── parts/               header.html, footer.html
├── patterns/            hero, about, courses, contact, footer, menu-contact
└── assets/              Photo (WebP) and self-hosted fonts (WOFF2 + licences)
```

### Key decisions

- **Courses are posts, not hard-coded text.** A `course` custom post type with fields for hours, delivery mode and link, so staff can add or reorder courses in the admin without a developer. The page lists them with a core Query Loop.
- **Block Bindings for course fields.** The hours and the "Online" badge are ordinary Paragraph blocks bound to the course fields, so there is no custom block and no JavaScript. A small custom binding source (`psychwire-assessment/course`) is used because core's post-meta source only works for publicly viewable posts.
- **No single course pages.** The post type is not public: a one-page site doesn't need thin `/course/…` pages. Two filters handle the side effects (the Query Loop can still list courses; title links use the course's own link, `#` as supplied).
- **One source of truth.** The visible page, the JSON-LD and the seeder all read from `inc/config.php` and the Course posts, so the page and the structured data cannot drift apart.
- **SEO in the theme.** The brief rules out plugins that clutter the admin, and the structured data has to come from the Course posts anyway.
- **Content used exactly as supplied.** No copy was written. Added words are interface labels only: section headings, "Skip to content", "Sections" in the footer, the photo's alt text and the hidden "Menu" label. The brief's course length (e.g. "6 hours, online") is shown as the hours plus an "Online" badge with the same words; screen readers still hear "6 hours, online".
- **Phone menu without JavaScript.** Built on `<details>`/`<summary>`: a side drawer with the links and email, closed by the X or by tapping the dimmed area. Trade-offs: Escape doesn't close it, and it stays open after a link is tapped.
- **Editors can't break the design.** Custom colours, gradients and font sizes are turned off in `theme.json`, so the palette and contrast stay intact.
- **Layout.** Flexbox via block layout settings for rows and columns; CSS Grid for the course cards, which wrap from three columns to one without media queries.

---

## Accessibility

- Semantic landmarks: `header`, `nav`, `main`, four `section`s (each labelled by its heading), an `article` per course, `footer`.
- One `h1`, then `h2` per section and `h3` per course, with no skipped levels.
- Plain HTML skip link as the first keyboard stop.
- Visible 3px focus ring on every interactive element (around the whole card for courses).
- Tap targets at least 44×44px.
- Colour contrast checked against WCAG AA in light and dark mode.
- Motion removed for visitors who prefer reduced motion.
- Descriptive alt text on the photo; `lang="en-AU"` on the page.

## SEO and AEO

- Page title, meta description, canonical link, Open Graph tags, `lang`.
- Clear heading outline that matches the content.
- JSON-LD graph: a `WebSite`, Dr Rivera as a `Person` (name, job title, bio, email, image, Sydney address, expertise) and her three courses as `Course` items, each with a `CourseInstance` (online, workload or monthly schedule) and linked to her by `@id`. Every value matches the visible page.

## Design

Visual design isn't graded, but most design rules are really accessibility and readability rules, so the theme follows my personal design checklist (rule IDs in brackets):

- **Typography:** kerning on (T1); tracking by size (T2); unitless line heights (T3); about 60 characters per line (T4); matched x-heights via Source Serif 4 + Source Sans 3 (T5); balanced headings (T6); fluid type with `clamp()` (T8); underline offset (T9); hyphenation with `lang` (T13); text-box trim on buttons (T14).
- **Colour:** a 60-30-10 palette, "Sage and clay" (C1); OKLCH tokens (C2, C3); perceptual gradient (C4); alpha borders (C5); dark mode with lighter surfaces, no pure black or white (C6).
- **Layout:** grouping by proximity, with equal gaps between sections and tighter gaps inside them (L1); consistent styles (L2); cards as common regions (L3); nested radius (L7); reserved image space, so no layout shift (L10); safe-area padding (L11) and dynamic viewport height (L12) in the phone drawer.
- **UX:** 44px targets (U1); hover, focus and active states (U2); one primary action per view (U5); visible labels (U7); whole-card links (U21); familiar patterns (U25).
- **Motion:** short ease-out transitions on transform and colour only, hover effects only on devices with a mouse, nothing moves under reduced motion (M6, M11, M14, M17, M18).

---

## Checks done before sending

| Check | Result |
|---|---|
| WordPress Coding Standards (WordPress-Extra, WordPress-Docs, PHPCompatibilityWP for PHP 8.1+ / WP 6.5+) | 0 errors, 0 warnings |
| Playwright end-to-end tests (desktop and Pixel 7) | 27 passed, 3 skipped by design (keyboard tests run on desktop, the phone-menu test on mobile) |
| axe accessibility (WCAG 2.2 AA + best practice, light and dark) | 0 violations |
| Lighthouse (local) | Accessibility 100, SEO 100 |
| W3C HTML validator | No errors from the theme (one false positive on a CSS property in WordPress core's inline styles) |
| Block validation in the Site Editor (every template, part and pattern) | All blocks valid |
| Starter content re-run with and without its flag, and theme switched away and back | Always exactly three courses |
| `WP_DEBUG` on: home, search, admin, feed, 404 | No notices or warnings |

The tests check structure and heading order, every piece of supplied content word for word, rendering with JavaScript off, SEO tags, the JSON-LD graph, keyboard use, the phone menu with JavaScript off, phone layout and tap sizes, and axe in both colour schemes.

_Live checks (schema.org validator, Google Rich Results Test, Lighthouse over HTTPS, test suite against the live install): to be added after deploy._

### Fixed along the way

- The editor flagged two blocks as "invalid content" (HTML comments inside block markup; hand-added image attributes). Fixed by matching each block's saved output exactly and adding the image hints on output with a `render_block` filter.
- Section gaps were uneven because of leaking default margins from the Columns block and headings. Removed, so the section padding is the only gap.
- Two phone tap targets were just under 44px. Enlarged.

---

## How I used AI

I built this with Claude Code (Anthropic) as a pair programmer. I set the direction and made the platform, structure, design and content decisions. Claude wrote most of the code and tests under my review, and every change was checked with the tools above before it was kept. I can walk through any part of the code on the call.

## Credits

- Photo: Christina @ wocintechchat.com on [Unsplash](https://unsplash.com/photos/0Zx1bDv5BNY), background removed. Free to use under the Unsplash License.
- Fonts: Source Serif 4 and Source Sans 3 by Adobe, under the SIL Open Font License (licence files in `assets/fonts/`).

## License

GPL-2.0-or-later.
