# Senior Academy website

Static marketing site for Senior Academy (DevOps & Cloud training, Cairo). Arabic (Egyptian colloquial), RTL. No framework, no build step, no backend.

**Read `SENIOR-ACADEMY-PROJECT.md` first.** It is the full project doc: brand, tone of voice, every page section by section, programs and prices, development history, open issues and how to edit content.

## Structure
- 9 pages: `index.html`, `courses.html`, `about.html`, `testimonials.html`, `blog.html`, `jobs.html`, `instructor.html`, `job-seeker.html`, `login.html`.
- `assets/data.js`: all content (`window.SD`). Edit content here, not in the HTML.
- Proof content (feedback, success stories/hires, proof gallery, videos) lives in `content/*.csv`. Run `python tools/build_proof.py` to regenerate `assets/proof.js` and the WebP thumbnails; never edit `proof.js` by hand. Pages that use it load `data.js`, then `proof.js`, then `app.js`.
- `assets/app.js`: header, footer, loader, icons and shared components (`window.UI`), including `UI.schedule()` and the course story player.
- `assets/style.css`: the whole design system.
- `courses.html`, `jobs.html`, `blog.html` route detail views by URL hash.

## Run locally
`python -m http.server 5173 --bind 127.0.0.1` from this folder, then open http://localhost:5173 (also in `.claude/launch.json`).

## Rules
- Copy is Egyptian colloquial Arabic with technical terms kept in English; follow the tone-of-voice section of the doc.
- Brand colors: Senior red `#A50000`, bright red `#e3262d`, ops black `#0e0e10`. Fonts: Cairo, JetBrains Mono for code only.
- Show only real, verifiable testimonials and hires; no sample reviews or invented numbers.
- All forms are demos, not connected to any backend; keep the on-page notes that say so until they are.
- Keep `SENIOR-ACADEMY-PROJECT.md` updated when something changes.
