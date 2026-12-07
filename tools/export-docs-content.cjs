/* Exports the static site's content (docs/assets/data.js, docs/assets/proof.js,
   docs/content/*.csv and small lookup maps in the page scripts) into PHP array
   files used by the Laravel seeders. Usage: node export.cjs <docsDir> <outDir> */
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const [docs, out] = process.argv.slice(2);
fs.mkdirSync(out, { recursive: true });

const ctx = { window: {}, encodeURIComponent, Object, Array, JSON };
vm.createContext(ctx);
vm.runInContext(fs.readFileSync(path.join(docs, 'assets/data.js'), 'utf8'), ctx);
vm.runInContext(fs.readFileSync(path.join(docs, 'assets/proof.js'), 'utf8'), ctx);
const SD = JSON.parse(JSON.stringify(ctx.window.SD));
const PROOF = JSON.parse(JSON.stringify(ctx.window.PROOF));

/* pull a `const NAME = {...};` object literal out of a page script */
function pageConst(file, name) {
  const src = fs.readFileSync(path.join(docs, file), 'utf8');
  const start = src.indexOf(`const ${name} = {`);
  if (start < 0) throw new Error(`${name} not found in ${file}`);
  let i = src.indexOf('{', start), depth = 0, end = i;
  for (; end < src.length; end++) {
    if (src[end] === '{') depth++;
    else if (src[end] === '}' && --depth === 0) break;
  }
  return vm.runInNewContext('(' + src.slice(i, end + 1) + ')');
}
const P = JSON.parse(JSON.stringify(pageConst('courses.html', 'P')));
const FIT = pageConst('jobs.html', 'FIT');
const ALBUMS = pageConst('testimonials.html', 'ALBUMS');
const TAGS = pageConst('testimonials.html', 'TAGS');
const TYPES = pageConst('testimonials.html', 'TYPES');

/* minimal CSV reader (quoted fields, BOM) */
function csv(file) {
  const t = fs.readFileSync(path.join(docs, 'content', file), 'utf8').replace(/^﻿/, '');
  const rows = []; let row = [], f = '', q = false;
  for (let i = 0; i < t.length; i++) {
    const c = t[i];
    if (q) { if (c === '"') { if (t[i + 1] === '"') { f += '"'; i++; } else q = false; } else f += c; }
    else if (c === '"') q = true;
    else if (c === ',') { row.push(f); f = ''; }
    else if (c === '\n' || c === '\r') { if (c === '\r' && t[i + 1] === '\n') i++; row.push(f); rows.push(row); row = []; f = ''; }
    else f += c;
  }
  if (f !== '' || row.length) { row.push(f); rows.push(row); }
  const [head, ...body] = rows.filter(r => r.some(x => x.trim() !== ''));
  return body.map(r => Object.fromEntries(head.map((h, i) => [h.trim(), (r[i] ?? '').trim()])));
}

/* PHP short-array emitter */
const esc = s => "'" + String(s).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
function php(v, ind = '') {
  const n = ind + '    ';
  if (v === null || v === undefined) return 'null';
  if (typeof v === 'boolean') return v ? 'true' : 'false';
  if (typeof v === 'number') return String(v);
  if (typeof v === 'string') return esc(v);
  if (Array.isArray(v)) {
    if (!v.length) return '[]';
    if (v.every(x => x === null || typeof x !== 'object') && JSON.stringify(v).length < 110)
      return '[' + v.map(x => php(x)).join(', ') + ']';
    return '[\n' + v.map(x => n + php(x, n)).join(',\n') + ',\n' + ind + ']';
  }
  const ks = Object.keys(v);
  if (!ks.length) return '[]';
  return '[\n' + ks.map(k => n + esc(k) + ' => ' + php(v[k], n)).join(',\n') + ',\n' + ind + ']';
}
function write(name, data, note) {
  const body = `<?php\n\n/*\n * ${note}\n * Generated from the static site in docs/. Edit content in the admin panel, not here.\n */\n\nreturn ${php(data)};\n`;
  fs.writeFileSync(path.join(out, name + '.php'), body);
  console.log(name, Array.isArray(data) ? data.length : Object.keys(data).length);
}
const nn = v => (v === undefined || v === '' ? null : v);
const triple = (group) => ([icon, title, body], i) => ({ group, icon, title, body, sort_order: i + 1 });

/* ---------- contact & social posts ---------- */
const C = SD.contact;
write('contact', {
  mobile: C.mobile, mobile_intl: C.mobileIntl, office: C.office, office_intl: C.officeIntl,
  whatsapp_url: C.wa, facebook_url: C.fb, website_url: C.web, website_label: C.webLabel,
  branch: C.branch, address: C.address, map_url: C.map,
  promo_video: SD.promoVideo, categories_all_label: SD.cats.all,
}, 'Contact details (SD.contact) and loose site values');
write('social_posts', C.fbPosts.map((p, i) => ({ platform: 'facebook', url: p.url, title: p.title, subtitle: p.sub, sort_order: i + 1 })), 'Official Facebook posts (SD.contact.fbPosts)');

/* ---------- clients ---------- */
write('clients', SD.clients.map((c, i) => ({ name: c.name, logo: c.src, sort_order: i + 1 })), 'Client logos (SD.clients, full names from the diploma brochure)');

/* ---------- categories ---------- */
write('course_categories', Object.entries(SD.cats).filter(([k]) => k !== 'all').map(([key, name], i) => ({ key, name, sort_order: i + 1 })), 'Course categories (SD.cats)');

/* ---------- courses ---------- */
const PK = Object.fromEntries(Object.entries(P).map(([k, v]) => [v.id, { ...v, key: k }]));
const courses = SD.courses.map((c, i) => {
  const pg = c.page || {}, p = PK[c.id];
  return {
    slug: c.id, category: c.cat, icon: c.icon, title: c.title, title_en: nn(c.en), level: nn(c.level),
    weeks: nn(c.weeks), lectures: nn(c.lectures), hours: nn(c.hours), mode: nn(c.mode), days: nn(c.days), time: nn(c.time),
    starts: c.starts || [], seats: nn(c.seats),
    featured_rank: c.flagship ? 1 : c.flagship2 ? 2 : c.flagship3 ? 3 : null,
    is_listed: !!p, description: c.desc, project: nn(c.project), certificate: nn(c.cert), requirement: nn(c.req), note: nn(c.note),
    tools: c.tools || [], prereq: nn(c.prereq), audience: nn(c.audience), outcomes: nn(c.outcomes), positions: nn(c.positions),
    roadmap: nn(c.roadmap), bonuses: nn(c.bonuses), included: nn(c.included),
    syllabus_pdf: nn(pg.pdf), syllabus_pdf_size: nn(pg.pdfSize), salary: nn(pg.salary), gift_text: nn(pg.gift), company_text: nn(pg.company),
    page_outcomes: nn(pg.outcomes), page_positions: nn(pg.positions), recorded_info: nn(pg.recorded), next_steps: nn(pg.next),
    grad_projects: nn(pg.gradProjects), verify_id: nn(pg.verifyId),
    program_key: p ? p.key : null, card_number: p ? p.n : null, card_tag: p ? p.tag : null, card_title: p ? p.t : null,
    short_name: p ? p.s : null, card_description: p ? p.d : null, card_fit: p ? p.f : null, card_stats: p ? p.k : null,
    card_color: p ? p.pc : null, path_step: p ? p.step : null,
    sort_order: i + 1,
    modules: (c.modules || []).map(([title, body, lab], j) => ({ title, body, lab: nn(lab), sort_order: j + 1 })),
    stages: (c.stages || []).map((s, j) => ({ title: s.t, week_label: s.w, icon: s.ic, lectures: s.lec || [], hands_on: nn(s.hands), lab: nn(s.lab), case_study: nn(s.cs), is_exam: !!s.exam, is_self_paced: !!s.self, sort_order: j + 1 })),
    phases: (c.phases || []).map((s, j) => ({ title: s.t, subtitle: s.sub, goal: s.goal, from_index: s.from, sort_order: j + 1 })),
    levels: (c.levels || []).map((s, j) => ({ code: s.code, title: s.t, description: s.d, sort_order: j + 1 })),
    projects: (c.projects || []).map((s, j) => ({ title: s.t, type: s.type, icon: s.ic, description: s.d, tools: s.tools, sort_order: j + 1 })),
    videos: (pg.videos || []).map((s, j) => ({ title: s.t, description: s.d, image: nn(s.img), url: nn(s.url), sort_order: j + 1 })),
    highlights: ['mentorship', 'week', 'after', 'laptop'].flatMap(sec => (pg[sec] || []).map(([icon, title, body], j) => ({ section: sec, icon, title, body, sort_order: j + 1 }))),
    faqs: (pg.faq || []).map(([question, answer], j) => ({ question, answer, sort_order: j + 1 })),
  };
});
write('courses', courses, 'Courses with modules, stages, phases, levels, projects, videos, highlights and FAQs (SD.courses + program cards from courses.html)');

/* ---------- schedule ---------- */
const S = SD.schedule;
const cohort = st => (c, i) => ({
  course: c.id, theme: c.t, name: c.name, name_ar: nn(c.ar), cycle: c.cyc, start_date: nn(c.d), day: nn(c.day), time: nn(c.time),
  mode: nn(c.mode), instructor: nn(c.by), requirements: nn(c.req), price: nn(c.price), payment_plan: nn(c.pay), perks: c.perks || [],
  seats_label: nn(c.seats), returning_discount: !!c.off, status: st || c.st,
});
write('schedule', {
  updated: S.updated, season: S.season, form: S.form, running: S.running,
  cohorts: [...S.cohorts.map(cohort()), ...S.soon.map(cohort('soon'))].map((c, i) => ({ ...c, sort_order: i + 1 })),
  recorded: S.recorded.map((r, i) => ({ course: r.id, theme: r.t, name: r.name, subtitle: r.ar, price: r.price, sort_order: i + 1 })),
}, 'Cohort schedule, running cohorts and recorded courses (SD.schedule)');

/* ---------- features ---------- */
write('features', [
  ...SD.why13.map(triple('why13')),
  ...SD.why.map(triple('why')),
  ...SD.verify.map(triple('verify')),
  ...SD.gamal.creds.map(triple('instructor_creds')),
], 'Feature lists: 13 reasons, legacy reasons, verified certificate points, lead instructor credentials');

/* ---------- trainers ---------- */
write('trainers', SD.trainers.map((t, i) => ({ name: t.name, role: t.role, tags: t.tags, image: nn(t.img), is_lead: i === 0, sort_order: i + 1 })), 'Trainers (SD.trainers)');
write('lead_instructor', { title: SD.gamal.title, years: SD.gamal.years }, 'Lead instructor extras (SD.gamal)');

/* ---------- articles ---------- */
write('articles', SD.articles.map(a => ({ slug: a.slug, tag: a.tag, icon: a.icon, title: a.title, excerpt: a.excerpt, body: a.body, code_snippet: nn(a.code), read_minutes: a.mins, published_at: a.date })), 'Blog articles (SD.articles)');

/* ---------- videos ---------- */
const vcsv = csv('videos.csv');
write('videos', [
  ...SD.videos.map((v, i) => ({ section: 'home', kind: v.kind, title: v.title, duration: v.dur, icon: v.icon, sort_order: i + 1 })),
  ...SD.techVideos.map((v, i) => ({ section: 'library', topic: v.topic, level: v.level, title: v.title, description: v.desc, duration: v.dur, icon: v.icon, url: nn(v.url), sort_order: i + 1 })),
  ...vcsv.map((v, i) => ({ section: 'student', title: v.title, student_name: nn(v.name), course: nn(v.course), url: nn(v.url), poster: nn(v.poster), duration: nn(v.duration), sort_order: i + 1 })),
], 'Videos: home reel list, tech library, student videos (SD.videos, SD.techVideos, content/videos.csv)');

/* ---------- gallery ---------- */
const gcsv = csv('gallery.csv');
write('gallery', {
  albums: [
    ...Object.entries(SD.galCats).map(([key, name], i) => ({ collection: 'home', key, name, sort_order: i + 1 })),
    ...Object.entries(ALBUMS).map(([key, name], i) => ({ collection: 'proof', key, name, sort_order: i + 1 })),
  ],
  items: [
    ...SD.gallery.map((g, i) => ({ collection: 'home', album: g.cat, image: nn(g.img), title: g.title, subtitle: nn(g.sub), icon: nn(g.icon), sort_order: i + 1 })),
    ...PROOF.gallery.map((g, i) => ({ collection: 'proof', album: g.album, image: gcsv[i].image, thumb: g.img.t, full: g.img.f, width: g.img.w, height: g.img.h, title: g.caption, date: nn(gcsv[i].date), cohort: nn(gcsv[i].cohort), sort_order: i + 1 })),
  ],
}, 'Gallery albums and photos: home gallery (SD.gallery) and proof gallery (content/gallery.csv + generated WebP thumbs)');

/* ---------- testimonials & success stories ---------- */
write('testimonials', csv('feedback.csv').map((f, i) => ({
  name: f.name, role: nn(f.role), course: nn(f.course), type: nn(f.type), date: nn(f.date), cohort: nn(f.cohort), stars: f.stars ? +f.stars : null,
  text: f.text, screenshot: nn(f.screenshot), proof_url: nn(f.proof), source: nn(f.source), photo: nn(f.photo), instructor: nn(f.instructor),
  tags: f.tags ? f.tags.split(';').map(s => s.trim()).filter(Boolean) : [], sort_order: i + 1,
})), 'Student feedback (content/feedback.csv)');
write('testimonial_labels', { tags: TAGS, types: TYPES }, 'Feedback tag and type labels (testimonials.html)');
write('success_stories', csv('hires.csv').map((h, i) => ({
  name: nn(h.name), title: h.title, company: h.company, course: nn(h.course), date: nn(h.date), cohort: nn(h.cohort), linkedin: nn(h.linkedin),
  photo: nn(h.photo), logo: nn(h.logo), before: nn(h.before), months: nn(h.months), is_featured: ['1', 'yes', 'true', 'y'].includes((h.featured || '').toLowerCase()),
  why: nn(h.why), journey: nn(h.journey), project: nn(h.project), interview: nn(h.interview), quote: nn(h.quote), sort_order: i + 1,
})), 'Graduates hired (content/hires.csv)');

/* ---------- jobs ---------- */
write('job_roles', SD.jobRoles.map((r, i) => ({ name: r.name, icon: r.icon, course: FIT[r.name] || null, sort_order: i + 1 })), 'Job roles and the course that prepares for each (SD.jobRoles + FIT in jobs.html)');
write('jobs', SD.jobs.map(j => ({
  slug: j.id, role: j.role, title: j.title, company: j.co, city: j.city, mode: j.mode, level: j.level, type: j.type, published_at: j.date,
  excerpt: j.excerpt, body: j.body, requirements: j.reqs, tags: j.tags, image: nn(j.img), apply_url: j.url, is_sample: true,
})), 'Job posts (SD.jobs). All 12 are illustrative samples per the project doc');
