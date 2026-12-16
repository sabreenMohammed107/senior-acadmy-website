{
const D = window.SD;
document.documentElement.lang = 'ar';
document.documentElement.dir = 'rtl';
try { localStorage.removeItem('senior-mode'); } catch (e) {} // old key: every visit used to save "dark" here

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const P = {
  terminal: '<rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M7 9l3 3-3 3M12 15h5"/>',
  container: '<path d="M3 8l9-4 9 4v8l-9 4-9-4z"/><path d="M3 8l9 4 9-4M12 12v8"/>',
  wheel: '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="2.5"/><path d="M12 3.5v6M12 14.5v6M3.5 12h6M14.5 12h6M6 6l4.2 4.2M13.8 13.8L18 18M18 6l-4.2 4.2M10.2 13.8L6 18"/>',
  cloud: '<path d="M7 18h10a4 4 0 0 0 .6-7.96A6 6 0 0 0 6.1 9.5 4.3 4.3 0 0 0 7 18z"/>',
  pipeline: '<circle cx="5" cy="12" r="2.5"/><circle cx="12" cy="12" r="2.5"/><circle cx="19" cy="12" r="2.5"/><path d="M7.5 12h2M14.5 12h2"/>',
  layers: '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',
  shield: '<path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
  chart: '<path d="M4 20V4M4 20h16"/><path d="M7 15l4-5 3 3 5-7"/>',
  infinity: '<path d="M12 12c-2-2.7-4-4-6-4a4 4 0 0 0 0 8c2 0 4-1.3 6-4zm0 0c2 2.7 4 4 6 4a4 4 0 0 0 0-8c-2 0-4 1.3-6 4z"/>',
  flask: '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4A2 2 0 0 0 19 18l-5-9V3"/><path d="M7.5 14h9"/>',
  users: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.3-5.5 6.5-5.5s5.7 2 6.5 5.5"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.8c1.9.7 3.1 2.4 3.5 5.2"/>',
  group: '<circle cx="12" cy="7" r="3"/><circle cx="5" cy="10" r="2.3"/><circle cx="19" cy="10" r="2.3"/><path d="M6.5 20c.5-3.3 2.6-5.5 5.5-5.5s5 2.2 5.5 5.5M1.5 18.5c.3-2 1.5-3.3 3.2-3.6M22.5 18.5c-.3-2-1.5-3.3-3.2-3.6"/>',
  rocket: '<path d="M12 15l-3-3c1.5-5 5-8.5 11-9-.5 6-4 9.5-9 11z"/><path d="M9 12l-4 .5L3 15l4 .5M12 15l-.5 4L9 21l-.5-4"/><circle cx="15" cy="9" r="1.6"/>',
  award: '<circle cx="12" cy="9" r="6"/><path d="M8.5 14l-1.5 7 5-2.5 5 2.5-1.5-7"/>',
  briefcase: '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8.5 7V5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v2M3 12.5h18"/>',
  map: '<path d="M9 4L3 6.5v13.5l6-2.5 6 2.5 6-2.5V4l-6 2.5z"/><path d="M9 4v13.5M15 6.5V20"/>',
  refresh: '<path d="M20 11a8 8 0 0 0-14.3-4.3L4 9M4 13a8 8 0 0 0 14.3 4.3L20 15"/><path d="M4 4v5h5M20 20v-5h-5"/>',
  play: '<circle cx="12" cy="12" r="9"/><path d="M10 8.5v7l6-3.5z"/>',
  building: '<path d="M4 21V5l8-2v18M12 8l8 2.5V21M2 21h20"/><path d="M7.5 8h1M7.5 12h1M7.5 16h1M15.5 13h1M15.5 17h1"/>',
  card: '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
  globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.8 3.8 5.8 3.8 9s-1.2 6.2-3.8 9c-2.6-2.8-3.8-5.8-3.8-9S9.4 5.8 12 3z"/>',
  calendar: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
  clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  check: '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
  arrow: '<path d="M19 12H5M11 6l-6 6 6 6"/>',
  up: '<path d="M12 19V5M6 11l6-6 6 6"/>',
  pin: '<path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
  star: '<path d="M12 3.5l2.6 5.4 5.9.8-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.8z"/>',
  menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
  x: '<path d="M6 6l12 12M18 6L6 18"/>',
  pause: '<path d="M9 6v12M15 6v12"/>',
  search: '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
  mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5L12 13l8.5-6.5"/>',
  phone: '<path d="M5 3.5h3.5l1.5 5-2.2 1.4a11 11 0 0 0 6.3 6.3l1.4-2.2 5 1.5V19a2 2 0 0 1-2 2A17 17 0 0 1 3 5.5a2 2 0 0 1 2-2z"/>',
  upload: '<path d="M12 16V4M7 9l5-5 5 5M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
  file: '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
  download: '<path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>',
  book: '<path d="M4 4.5A1.5 1.5 0 0 1 5.5 3H20v15H5.5A1.5 1.5 0 0 0 4 19.5zM4 19.5A1.5 1.5 0 0 0 5.5 21H20"/>',
  branch: '<circle cx="6" cy="5" r="2.2"/><circle cx="6" cy="19" r="2.2"/><circle cx="18" cy="7" r="2.2"/><path d="M6 7.2v9.6M18 9.2c0 4-4 4.3-10.2 8.4"/>',
  sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/>',
  moon: '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>',
  lock: '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
  wa: '<path d="M4 20l1.2-3.8A8.5 8.5 0 1 1 8 19z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2.3-2.3l.8-1-1-2z"/>',
  fb: '<path d="M14 21v-8h3l.5-3.5H14V7.6c0-1 .3-1.7 1.8-1.7h1.8V2.8A24 24 0 0 0 15 2.6c-2.6 0-4.4 1.6-4.4 4.5v2.4H7.6V13h3v8"/>',
  ig: '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/>',
  li: '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V16M8 7.6v.1M11.5 16v-5.5M11.5 13c0-1.6 1-2.6 2.4-2.6s2.1.9 2.1 2.6V16"/>',
  yt: '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.2v5.6l4.8-2.8z" fill="currentColor"/>',
  tt: '<path d="M14 3.5v11.2a3.8 3.8 0 1 1-3.8-3.8"/><path d="M14 3.5c.4 2.6 2.2 4.4 5 4.6"/>',
  link: '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1.2 1.2M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1.2-1.2"/>',
  verified: '<path d="M12 2.5l2.4 1.8 3-.2.9 2.9 2.4 1.8-1 2.8 1 2.8-2.4 1.8-.9 2.9-3-.2L12 21.5l-2.4-1.8-3 .2-.9-2.9-2.4-1.8 1-2.8-1-2.8 2.4-1.8.9-2.9 3 .2z"/><path d="M8.5 12l2.4 2.4 4.6-4.8"/>'
};
const ic = (n, cls = '') => `<svg class="ic ${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${P[n] || P.infinity}</svg>`;

let uid = 0;
const LEM = 'M100,50 C125,16 178,16 178,50 C178,84 125,84 100,50 C75,16 22,16 22,50 C22,84 75,84 100,50 Z';
const infinity = (cls = '') => {
  const g = 'ig' + (++uid);
  return `<svg class="inf ${cls}" viewBox="0 0 200 100" aria-hidden="true">
  <defs><linearGradient id="${g}" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="200" y2="0" spreadMethod="repeat">
   <stop offset="0" stop-color="#A50000"/><stop offset=".3" stop-color="#ff3d3d"/><stop offset=".5" stop-color="#ffffff"/><stop offset=".7" stop-color="#ff3d3d"/><stop offset="1" stop-color="#A50000"/>
   <animateTransform attributeName="gradientTransform" type="translate" from="0 0" to="200 0" dur="1.6s" repeatCount="indefinite"/></linearGradient></defs>
  <path d="${LEM}" fill="none" stroke="currentColor" stroke-opacity=".14" stroke-width="9" stroke-linecap="round"/>
  <path class="run1" d="${LEM}" pathLength="100" fill="none" stroke="url(#${g})" stroke-width="9" stroke-linecap="round"/>
  <path class="run2" d="${LEM}" pathLength="100" fill="none" stroke="url(#${g})" stroke-width="9" stroke-linecap="round" stroke-opacity=".55"/>
 </svg>`;
};

const fmtDate = (iso, o) => new Intl.DateTimeFormat('ar-EG', Object.assign({ timeZone: 'UTC' }, o)).format(new Date(iso + 'T00:00:00Z'));
const initials = n => n.replace(/^م\.\s*/, '').split(/\s+/).slice(0, 2).map(w => w[0]).join(' ');
const stars = n => `<span class="stars" aria-label="${n} من 5">${'★'.repeat(n)}<i>${'★'.repeat(5 - n)}</i></span>`;
const avatar = (p, cls = '') => p.img ? `<img class="av ${cls}" src="${esc(p.img)}" alt="${esc(p.name)}">` : `<span class="av ${cls}" aria-hidden="true">${esc(initials(p.name))}</span>`;

/* ---------- shell ---------- */
/* header, footer and shared labels come from the admin settings (window.SITE, set by the Blade layout) */
const SITE = window.SITE, F = SITE.footer;
const NAV = SITE.nav.map(n => [n.url, n.label, n.key]);
const SOCIAL = SITE.social;
const NL_TOPICS = F.nlTopics.map(t => [t.value, t.icon, t.label]);
const LOGOS = `<img class="lg-d" src="${esc(SITE.logoWhite)}" alt="${esc(SITE.name)}"><img class="lg-l" src="${esc(SITE.logoDark)}" alt="${esc(SITE.name)}">`;
function shell() {
  const page = document.body.dataset.page;
  // The loader comes with the page (site/partials/loader). It goes as soon as the header and widgets below are built:
  // the branded one stays at least ~0.8s on the first page of a visit, later pages do not wait (no waiting for images either).
  let loader = document.getElementById('loader');
  if (!loader) {
    loader = document.createElement('div');
    loader.className = 'loader';
    loader.innerHTML = `<div class="loader-in">${infinity('big')}${LOGOS}<span>${esc(SITE.tagline)}</span></div>`;
    document.body.prepend(loader);
  }
  const fast = document.documentElement.classList.contains('boot-fast');
  try { sessionStorage.setItem('senior-seen', '1'); } catch (e) {}
  const hide = () => setTimeout(() => {
    loader.classList.add('gone');
    setTimeout(() => loader.remove(), 600);
  }, fast ? 0 : Math.max(0, 800 - performance.now()));
  // after the page's own scripts (they come after app.js) have drawn their sections
  if (document.readyState === 'loading') addEventListener('DOMContentLoaded', hide, { once: true }); else hide();

  const h = document.createElement('header');
  h.className = 'top';
  h.innerHTML = `<div class="top-in">
   <a class="brand" href="${esc(SITE.home)}">${LOGOS}</a>
   <nav class="nav" id="nav">${NAV.map(([u, t, k]) => `<a href="${esc(u)}"${k === page ? ' aria-current="page"' : ''}>${esc(t)}</a>`).join('')}
    <span class="nav-more">${SITE.more.map(n => `<a href="${esc(n.url)}"${n.key === page ? ' aria-current="page"' : ''}>${esc(n.label)}</a>`).join('')}</span></nav>
   <button class="mode" id="mode" type="button"></button>
   <a class="btn btn-red sm login" href="${esc(SITE.login.url)}">${ic('lock')}${esc(SITE.login.label)}</a>
   <button class="burger" id="burger" aria-label="القائمة" aria-expanded="false">${ic('menu')}</button></div>`;
  document.body.insertBefore(h, loader.nextSibling);
  const mb = h.querySelector('#mode');
  // The mode is set in the layout's <head> (light unless the visitor picked dark); only a click here saves a choice.
  const setMode = (m, save) => {
    document.documentElement.dataset.mode = m;
    mb.innerHTML = ic(m === 'light' ? 'moon' : 'sun') + `<span>${m === 'light' ? 'Dark' : 'Light'}</span>`;
    mb.setAttribute('aria-label', m === 'light' ? 'الوضع الداكن' : 'الوضع الفاتح');
    if (save) try { localStorage.setItem('senior-theme', m); } catch (e) {}
  };
  setMode(document.documentElement.dataset.mode || 'light');
  mb.onclick = () => setMode(document.documentElement.dataset.mode === 'light' ? 'dark' : 'light', true);
  const b = h.querySelector('#burger');
  b.onclick = () => { const o = h.classList.toggle('open'); b.setAttribute('aria-expanded', o); b.innerHTML = ic(o ? 'x' : 'menu'); };

  const f = document.createElement('footer');
  f.className = 'foot band';
  f.innerHTML = `<div class="wrap foot-grid">
   <div><span class="foot-logo">${LOGOS}</span><p>${esc(F.description)}</p>
    <div class="inf-row">${infinity('sm')}<b>${esc(SITE.tagline)}</b></div>
    <div class="soc-row">${SOCIAL.filter(s => s.url).map(s => `<a class="soc" href="${esc(s.url)}" target="_blank" rel="noopener" aria-label="${s.name}" title="${s.name}">${ic(s.icon)}</a>`).join('')}</div></div>
   <div><h4>الأكاديمية</h4>${F.academy.map(l => `<a href="${esc(l.url)}">${esc(l.label)}</a>`).join('')}</div>
   <div><h4>المسارات</h4>${F.tracks.map(l => `<a href="${esc(l.url)}">${l.icon ? ic(l.icon) : ''}${esc(l.label)}</a>`).join('')}</div>
   <div><h4>تواصل معنا</h4><a href="${esc(D.contact.map)}" target="_blank" rel="noopener">${ic('pin')}<span style="display:block;padding:0"><b style="display:block;color:inherit">${esc(D.contact.branch)}:</b>${esc(F.addressShort)}</span></a>
    <a href="${esc(D.contact.wa)}" target="_blank" rel="noopener">${ic('phone')}مكالمات + واتساب <span dir="ltr" style="display:inline;padding:0">${esc(D.contact.mobile)}</span></a>
    ${SITE.more[0] ? `<a href="${esc(SITE.more[0].url)}">انضم كمحاضر</a>` : ''}<a href="/jobs">وظائف في المجال</a></div></div>
   <div class="wrap foot-social"><form class="nl" novalidate><div class="nl-tx">${ic('mail')}<span><b>${esc(F.nlTitle)}</b><small>${esc(F.nlSubtitle)}</small></span></div>
     <div class="nl-row"><label class="sr" for="nl-mail">الإيميل</label><input id="nl-mail" name="email" type="email" dir="ltr" required placeholder="you@example.com" autocomplete="email"><button class="btn btn-red" type="submit">اشترك</button></div>
     <div class="nl-pick" role="group" aria-labelledby="nl-q"><span class="nl-q" id="nl-q">${esc(F.nlQuestion)} <em>(اختار واحدة على الأقل)</em></span>${NL_TOPICS.map(([v, i, t]) => `<label class="nl-op"><input type="checkbox" name="topics[]" value="${esc(v)}">${ic(i)}${esc(t)}</label>`).join('')}</div></form>
    <a class="fsoc wa" href="${D.contact.wa}" target="_blank" rel="noopener">${ic('wa')}<span><b dir="ltr">${esc(D.contact.mobileIntl)}</b><small>${esc(F.waCta)}</small></span></a></div>
   <div class="wrap foot-bot"><span>${esc(F.copyright)}</span>${F.copyrightNote ? `<span>${esc(F.copyrightNote)}</span>` : ''}<span class="foot-legal"><a href="/privacy-policy">سياسة الخصوصية</a><a href="/terms">الشروط والأحكام</a></span></div>`;
  document.body.appendChild(f);
  const nf = f.querySelector('.nl');
  nf.noValidate = false;
  /* at least one topic is required: the first checkbox carries the validity message */
  const boxes = [...nf.querySelectorAll('input[name="topics[]"]')];
  const need = () => boxes[0].setCustomValidity(boxes.some(b => b.checked) ? '' : 'اختار نوع واحد على الأقل من النشرة');
  boxes.forEach(b => b.addEventListener('change', need)); need();
  sendForm(nf, 'newsletter', () => {
    const picked = boxes.filter(b => b.checked).map(b => b.parentNode.textContent.trim());
    nf.reset(); need();
    toast('تم الاشتراك — هيوصلك على إيميلك: ' + picked.join(' · '));
  }, { source: 'footer' });
  const w = document.createElement('a');
  w.className = 'wa-float'; w.href = D.contact.wa; w.target = '_blank'; w.rel = 'noopener';
  w.setAttribute('aria-label', 'تواصل معنا على واتساب');
  w.innerHTML = `${ic('wa')}<span>واتساب</span>`;
  document.body.appendChild(w);
  /* back to top: shows after scrolling down, opposite corner from WhatsApp */
  const up = document.createElement('button');
  up.type = 'button'; up.className = 'to-top';
  up.setAttribute('aria-label', 'الرجوع لأول الصفحة'); up.title = 'الرجوع لأول الصفحة';
  up.innerHTML = ic('up');
  up.onclick = () => scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
  document.body.appendChild(up);
  const showUp = () => up.classList.toggle('on', scrollY > 600);
  addEventListener('scroll', showUp, { passive: true }); showUp();
}

/* ---------- components ---------- */
const clientLogos = (list = D.clients) => list.map(c => `<figure class="logo-tile"><img src="${c.src}" alt="${esc(c.name)}" loading="lazy"></figure>`).join('');

const courseLen = c => [c.weeks ? `${c.weeks} أسبوع` : '', c.lectures ? `${c.lectures} محاضرة` : '', c.hours ? `${c.hours} ساعة` : ''].filter(Boolean).join(' · ');
const courseRow = c => {
  const d = c.starts[0];
  const filled = Math.round((1 - c.seats / 25) * 100);
  return `<a class="crow" href="/courses/${c.id}" data-cat="${c.cat}">
   <span class="crow-date"><b>${fmtDate(d, { day: 'numeric' })}</b><span>${fmtDate(d, { month: 'long' })}</span><small>${fmtDate(d, { weekday: 'long' })}</small></span>
   <span class="crow-ic">${ic(c.icon)}</span>
   <span class="crow-main"><b>${esc(c.title)}</b><span class="en">${esc(c.en)}</span>
    <span class="meta"><span>${ic('calendar')}${esc(c.days)}</span><span>${ic('clock')}<span dir="ltr">${esc(c.time)}</span></span><span>${ic('book')}${courseLen(c)}</span></span></span>
   <span class="crow-side"><span class="chip">${esc(c.mode)}</span><span class="seats"><i style="width:${filled}%"></i></span><small>${c.seats <= 6 ? `باقي ${c.seats} أماكن بس` : `باقي ${c.seats} مكان`}</small></span>
   <span class="crow-go">${ic('arrow')}</span></a>`;
};

const storyCard = s => `<article class="story">
  ${avatar(s)}<div class="story-tx"><b>${esc(s.name)}</b>
  ${s.co ? `<span class="path"><em>${esc(s.to)}</em></span>
  <small><span class="co">${esc(s.co)}</span>${esc(s.track)}</small>` : `<span class="path"><s>${esc(s.from)}</s>${ic('arrow')}<em>${esc(s.to)}</em></span>
  <small>${esc(s.track)} · اتوظف بعد ${s.months} شهور</small>`}
  ${s.url ? `<a class="tverify" href="${esc(s.url)}" target="_blank" rel="noopener">${ic('li')}موثق على LinkedIn</a>` : ''}</div></article>`;

/* where a proof link points: label + icon for the "verified" line */
const proofLabel = (url, source = '') => {
  const s = (source || url || '').toLowerCase();
  if (s.includes('facebook') || s.includes('fb.')) return [ic('fb'), 'موثق من صفحتنا على فيسبوك'];
  if (s.includes('linkedin')) return [ic('li'), 'موثق على LinkedIn'];
  if (s.includes('google')) return [ic('globe'), 'موثق على Google'];
  return [ic('verified'), 'شوف المصدر الأصلي'];
};
const tCard = t => `<article class="tcard${t.verified ? ' real' : ''}" data-track="${esc(t.track)}">
  <div class="tcard-q">”</div>${t.stars ? stars(t.stars) : ''}<p>${esc(t.text)}</p>
  <footer>${avatar(t)}<div><b>${esc(t.name)}</b><small>${[t.role, t.track].filter(Boolean).map(esc).join(' · ')}</small></div></footer>
  ${t.url ? `<a class="tverify" href="${esc(t.url)}" target="_blank" rel="noopener">${proofLabel(t.url, t.source).join('')}</a>` : ''}</article>`;

/* scroll-snap rail with buttons */
function rail(root, auto = 0) {
  const track = root.querySelector('.rail-track');
  const step = dir => {
    const card = track.firstElementChild; if (!card) return;
    const w = card.getBoundingClientRect().width + 16;
    track.scrollBy({ left: dir * w, behavior: 'smooth' });
  };
  root.querySelector('.rail-prev')?.addEventListener('click', () => step(1));
  root.querySelector('.rail-next')?.addEventListener('click', () => step(-1));
  root.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') step(-1); if (e.key === 'ArrowRight') step(1); });
  if (auto && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    let hold = false;
    root.addEventListener('pointerenter', () => hold = true);
    root.addEventListener('pointerleave', () => hold = false);
    setInterval(() => {
      if (hold || document.hidden) return;
      const max = track.scrollWidth - track.clientWidth;
      if (Math.abs(track.scrollLeft) >= max - 8) track.scrollTo({ left: 0, behavior: 'smooth' }); else step(-1);
    }, auto);
  }
}

/* modal + toast */
function modal(html) {
  const m = document.createElement('div');
  m.className = 'modal';
  m.innerHTML = `<div class="modal-box" role="dialog" aria-modal="true"><button class="modal-x" aria-label="إغلاق">${ic('x')}</button>${html}</div>`;
  const close = () => m.remove();
  m.addEventListener('click', e => { if (e.target === m || e.target.closest('.modal-x')) close(); });
  addEventListener('keydown', function k(e) { if (e.key === 'Escape') { close(); removeEventListener('keydown', k); } });
  document.body.appendChild(m);
  return m;
}
function toast(msg) {
  const t = document.createElement('div');
  t.className = 'toast';
  t.innerHTML = `${ic('check')}<span>${esc(msg)}</span>`;
  document.body.appendChild(t);
  setTimeout(() => t.classList.add('out'), 3200);
  setTimeout(() => t.remove(), 3800);
}
/* demo forms: validate, show infinity spinner, then a confirmation panel */
/* Send a site form to the server (FormController). type: newsletter, enrollment, syllabus, call, instructor,
   job_seeker or testimonial. extra: fields that are not inputs of the form, or a function returning them.
   done(data) runs after the server saved it. */
function sendForm(form, type, done, extra = {}) {
  /* a newsletter signup is a GA4 key event; label = where they subscribed (footer, jobs, jobs-feed) */
  if (type === 'newsletter') { const then = done; done = data => { track('newsletter_signup', { label: (typeof extra === 'function' ? extra() : extra).source || '' }); if (then) then(data); else toast('تم تسجيل بياناتك'); }; }
  form.insertAdjacentHTML('beforeend', '<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;inset-inline-start:-9999px;width:1px;height:1px">');
  wireDrops(form);
  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (!form.reportValidity()) return;
    const btn = form.querySelector('[type=submit]');
    const old = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = infinity('btn') + 'جاري الإرسال';
    const body = new FormData(form);
    const data = Object.fromEntries(body);
    Object.entries(typeof extra === 'function' ? extra() : extra).forEach(([k, v]) => v != null && body.set(k, v));
    body.set('page', location.pathname + location.hash);
    /* a visitor who was offered an intro video: their visits in the admin get this form's name */
    const who = keep('localStorage', 'sa-visitor'); if (who) body.set('visitor', who);
    /* where they came from (an ad, a site), shown with the request in the admin */
    const from = leadSource(); if (from) body.set('source', from);
    /* a course lead is a Meta "Lead": the server sends it too (Conversions API) with this same event_id */
    const lead = LEAD_FORMS.includes(type) ? eventId() : null;
    if (lead) body.set('event_id', lead);
    let msg = '', errors = null;
    try {
      const res = await fetch('/forms/' + type, {
        method: 'POST', body, credentials: 'same-origin',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' }
      });
      if (res.ok) {
        if (lead) { const c = body.get('course'); meta('Lead', { content_category: type, content_ids: c && c !== 'other' ? [c] : undefined }, lead); }
        btn.disabled = false; btn.innerHTML = old; if (done) done(data); else toast('تم تسجيل بياناتك'); return;
      }
      const json = await res.json().catch(() => ({}));
      if (res.status === 422) errors = json.errors;
      msg = res.status === 422 ? (Object.values(json.errors || {})[0] || [])[0] || 'راجع البيانات وجرّب تاني'
        : res.status === 429 ? 'بعت كتير ورا بعض، استنى دقيقة وجرّب تاني'
        : res.status === 419 ? 'الصفحة فاتحة من بدري، اعمل refresh وجرّب تاني'
        : 'حصلت مشكلة في الإرسال، جرّب تاني أو كلمنا على واتساب';
    } catch { msg = 'مفيش اتصال بالنت، اتأكد وجرّب تاني'; }
    btn.disabled = false; btn.innerHTML = old;
    toast(msg);
    /* a form in steps opens the step of the refused field */
    if (errors) form.dispatchEvent(new CustomEvent('refused', { detail: Object.keys(errors) }));
  });
}

/* file inputs inside a .drop box show the chosen file's name */
function wireDrops(form) {
  form.querySelectorAll('.drop input[type=file]').forEach(inp => inp.addEventListener('change', () => {
    const lab = inp.closest('.drop').querySelector('.drop-name');
    lab.textContent = inp.files[0] ? inp.files[0].name : 'اسحب الملف هنا أو اضغط للاختيار';
  }));
}

/* Demo form with no server behind it (the student login). */
function demoForm(form, done) {
  form.addEventListener('submit', e => {
    e.preventDefault();
    if (!form.reportValidity()) return;
    const btn = form.querySelector('[type=submit]');
    const old = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = infinity('btn') + 'جاري الإرسال';
    setTimeout(() => {
      btn.disabled = false; btn.innerHTML = old;
      const data = Object.fromEntries(new FormData(form));
      if (done) done(data); else toast('تم تسجيل بياناتك');
    }, 1300);
  });
  wireDrops(form);
}

/* ---------- cohort schedule (mirrors the Facebook schedule post) ---------- */
const MONTHS = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
const today = () => { const d = new Date(); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`; };
/* a cohort counts as started once it is marked so or its start date has passed */
const cohortLive = c => c.st === 'started' || c.d < today();
const egp = n => Math.round(n).toLocaleString('en-US') + ' ج.م';
/* WhatsApp link with a ready message (same number as the mobile); with no text, the general site message (D.contact.wa, built on the server) */
const wa = text => text
  ? `https://wa.me/${D.contact.mobileIntl.replace(/\D/g, '')}?text=${encodeURIComponent(text)}`
  : D.contact.wa;
/* click tracking: sends to Google Analytics (gtag), Meta Pixel (fbq) or GTM (dataLayer) when one is added to the site */
function track(name, params = {}) {
  const p = Object.assign({ page: location.pathname.split('/').pop() + location.hash }, params);
  (window.dataLayer = window.dataLayer || []).push(Object.assign({ event: name }, p));
  if (typeof window.gtag === 'function') window.gtag('event', name, p);
  if (typeof window.fbq === 'function') window.fbq('trackCustom', name, p);
}
/* Meta standard events (the pixel is on the page only when the admin set its ID). id = the event_id the server sends too. */
const LEAD_FORMS = ['enrollment', 'syllabus', 'call', 'waitlist', 'scholarship'];
const eventId = () => (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2, 12));
function meta(name, params = {}, id) {
  if (typeof window.fbq !== 'function') return;
  const p = Object.fromEntries(Object.entries(params).filter(([, v]) => v != null && v !== ''));
  if (id) window.fbq('track', name, p, { eventID: id }); else window.fbq('track', name, p);
}
/* The WhatsApp message ends with a short, natural line that tells the team where the visitor came from (no platform names).
   Groups as in app/Support/LeadSource.php: Google Ads, Meta ads, search, social, other sites; direct or unknown gets no line. */
const SOURCE_LINES = (D && D.contact && D.contact.sourceLines) || {
  google_ads: 'شفت إعلانكم وأنا بدوّر على الكورس',
  meta_ads: 'شفت إعلانكم على السوشيال',
  search: 'لقيت موقعكم في البحث',
  social: 'شفت بوست ليكم',
  other: 'وصلت لكم من لينك',
};
function sourceGroup(src) {
  const parts = String(src || '').toLowerCase().trim().split('/').map(x => x.trim());
  const origin = parts[0].replace(/^(www|l|lm|m|mobile)\./, ''), medium = parts[1] || '';
  const paid = /^(cpc|ppc|paid|ads?\b|display)/.test(medium);
  if (!origin || /^\((direct|not set|data not available)\)$/.test(origin)) return 'direct';
  if (paid && origin.includes('google')) return 'google_ads';
  if (paid && /meta|facebook|\bfb\b|instagram|\big\b/.test(origin)) return 'meta_ads';
  if (/^(google|bing|yahoo|duckduckgo|yandex|ecosia)\b/.test(origin)) return 'search';
  if (/facebook|\bfb\b|instagram|\big\b|linkedin|lnkd|youtube|youtu\.be|tiktok|t\.co|twitter|x\.com|whatsapp|wa\.me|telegram|t\.me|reddit/.test(origin)) return 'social';
  return 'other';
}
/* adds the source line to a wa.me link's ready text just before it opens; the link's first href is kept, so a second click adds it once */
function tagWhatsapp(a) {
  if (!/(^|\.)wa\.me$/.test(a.hostname || '')) return; // wa.link links cannot carry text
  const base = a.dataset.waBase || (a.dataset.waBase = a.href);
  const line = SOURCE_LINES[sourceGroup(leadSource())];
  if (!line) { a.href = base; return; }
  const [path, query = ''] = base.split('?');
  const q = new URLSearchParams(query), text = q.get('text') || '';
  q.delete('text');
  const rest = q.toString();
  a.href = `${path}?${rest ? rest + '&' : ''}text=${encodeURIComponent(text ? `${text}\n${line}` : line)}`;
}
/* the course of the page: /courses/<slug> */
const pageCourse = () => (location.pathname.match(/^\/courses\/([a-z0-9-]+)\/?$/) || [])[1] || '';
document.addEventListener('click', e => {
  const a = e.target.closest('[data-track], a[href*="wa.me"], a[href*="wa.link"], a[href^="tel:"]');
  if (!a) return;
  const wa = /wa\.me|wa\.link/.test(a.href || '');
  const name = a.dataset.track || (a.href.startsWith('tel:') ? 'call_click' : 'whatsapp_click');
  const label = (a.dataset.label || a.textContent).trim().slice(0, 60);
  track(name, { label });
  if (wa) { try { tagWhatsapp(a); } catch { /* the link still opens as it is */ } watchWhatsapp(); }
  /* a WhatsApp link is a Meta "Contact": from the pixel and, through the server, from the Conversions API */
  if (wa && typeof window.fbq === 'function') {
    const id = eventId(), course = pageCourse();
    meta('Contact', { content_category: 'whatsapp', content_ids: course ? [course] : undefined, content_name: label }, id);
    const b = new FormData();
    b.set('_token', document.querySelector('meta[name=csrf-token]')?.content || '');
    b.set('event_id', id); b.set('page', location.pathname + location.hash); if (course) b.set('course', course);
    navigator.sendBeacon && navigator.sendBeacon('/forms/contact', b);
  }
});
/* fills the #schedule section (same markup on index.html and courses.html) */
function schedule() {
  const S = D.schedule, $ = s => document.querySelector(s);
  if (!S || !$('#sched')) return;
  $('#skdUpd').textContent = `آخر تحديث: ${S.updated} · ${S.season}`;
  /* running now: the list from the settings + cohorts marked "بدأت" (once, if the list already names that cycle) */
  const listed = c => (S.running || []).some(r => r.endsWith(`Cycle ${c.cyc}`) && c.name.startsWith(r.split(' · ')[0]));
  const run = [...(S.running || []), ...(S.run || []).filter(c => !listed(c)).map(c => `${c.name.split(' · ')[0]} · Cycle ${c.cyc}`)];
  $('#skdRun').innerHTML = run.map(r => `<li dir="ltr">${esc(r)}</li>`).join('');
  const list = (S.cohorts || []).map(c => Object.assign({}, c, { live: cohortLive(c) })).sort((a, b) => (b.live - a.live) || (a.d < b.d ? -1 : 1));
  $('#sched').innerHTML = list.map(c => { const [y, m, d] = (c.d || '').split('-');
    return `<article class="skd-c skd-${c.t}">
     <div class="skd-date"><small>${esc((c.day || '').split(' ')[0])}</small><b>${c.d ? +d : '—'}</b><span>${c.d ? `${MONTHS[m - 1]} ${y}` : 'قريبًا'}</span></div>
     <div class="skd-main">
      <div class="skd-tt"><span class="skd-st ${c.live ? 'started' : 'open'}">${c.live ? 'بدأت · الاشتراك متاح' : 'متاح للحجز'}</span><span class="skd-cy" dir="ltr">Cycle ${esc(c.cyc)}</span>${c.off ? `<span class="skd-dis">خصم ${SITE.discount.returning}% لطلاب سينيور السابقين</span>` : ''}</div>
      <h3 dir="ltr">${esc(c.name)}</h3><p class="skd-ar">${esc(c.ar)}</p>
      <ul class="skd-meta"><li>${ic('clock')}${esc(c.day)} · ${esc(c.time)}</li><li>${ic('pin')}${esc(c.mode)}</li><li>${ic('users')}${esc(c.by)}</li>${c.seats ? `<li>${ic('group')}العدد محدود: ${esc(c.seats)}</li>` : ''}</ul>
      ${c.req ? `<p class="skd-req"><b>المتطلبات:</b> ${esc(c.req)}</p>` : ''}
      ${c.perks && c.perks.length ? `<div class="skd-perks">${c.perks.map(p => `<span>${ic('check')}${esc(p)}</span>`).join('')}</div>` : ''}
     </div>
     <div class="skd-pay"><small>التكلفة</small><b>${egp(c.price)}</b><span>${esc(c.pay)}</span><a class="btn btn-red" href="${wa(`السلام عليكم، عايز أحجز ${c.name} · Cycle ${c.cyc}`)}" target="_blank" rel="noopener">${ic('wa')}احجز مكانك</a><a class="skd-more" href="/courses/${esc(c.id)}">تفاصيل الكورس</a></div>
    </article>`; }).join('');
  $('#skdSoon').innerHTML = `<h3>جاري تجهيز مواعيدها</h3><div>${(S.soon || []).map(c => `<div class="skd-s skd-${c.t}"><span class="skd-cy" dir="ltr">Cycle ${esc(c.cyc)}</span><b dir="ltr">${esc(c.name)}</b><p>${esc(c.req)} · ${esc(c.mode)}${c.seats ? ' · ' + esc(c.seats) : ''}</p><div><em>${egp(c.price)}</em><a href="${wa(`السلام عليكم، عايز أحجز ${c.name} · Cycle ${c.cyc} (أول ما الحجز يفتح)`)}" target="_blank" rel="noopener">احجز مكانك في الدفعة ←</a><a href="#skdRecA">أو اشتري التسجيلات</a></div></div>`).join('')}</div>`;
  $('#skdRec').innerHTML = (S.recorded || []).map(c => `<a class="skd-r skd-${c.t}" href="${wa(`السلام عليكم، عايز أشتري تسجيلات ${c.name}`)}" target="_blank" rel="noopener"><span class="skd-rp">${ic('play')}</span><b dir="ltr">${esc(c.name)}</b><small>${esc(c.ar)}</small><div class="skd-pr"><s>${egp(c.price)}</s><strong>${egp(c.price * (100 - SITE.discount.recorded) / 100)}</strong></div><em>اطلب التسجيلات ${ic('arrow')}</em></a>`).join('');
  $('.skd-rec').id = 'skdRecA';
  $('#skdForm').onclick = waitlistForm; $('#skdWa').href = wa('السلام عليكم، عايز أعرف مواعيد الدفعات الجاية');
}

/* "مش لاقي الميعاد المناسب؟ سجل بياناتك": saved as a "waitlist" request in the admin inbox */
function waitlistForm() {
  const cta = document.querySelector('.skd-cta');
  const title = cta.querySelector('b').textContent, text = cta.querySelector('p').textContent;
  const courses = [...new Set(D.courses.map(c => c.en || c.title).filter(Boolean))];
  const m = modal(`<form class="form wl-form">
   <div><h3 style="padding-inline-end:40px">${esc(title)}</h3><p class="formnote" style="font-size:15px">${esc(text)}</p></div>
   <div class="row2"><div class="field"><label for="wl-n">الاسم <i>*</i></label><input id="wl-n" name="name" required autocomplete="name"></div>
    <div class="field"><label for="wl-p">رقم الموبايل / واتساب <i>*</i></label><input id="wl-p" name="phone" type="tel" dir="ltr" required autocomplete="tel"></div></div>
   <div class="field"><label for="wl-s">الدراسة الحالية <i>*</i></label><input id="wl-s" name="study" required placeholder="كلية / جامعة / مدرسة"></div>
   <div class="row2"><div class="field"><label for="wl-j">الوظيفة الحالية <i>*</i></label><input id="wl-j" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div>
    <div class="field"><label for="wl-e">المعرفة السابقة بالمجال</label><input id="wl-e" name="experience" placeholder="مثلًا: Linux أساسيات"></div></div>
   <fieldset class="field"><legend>مهتم بأنهي كورسات؟ <small>(اختار واحد أو أكتر)</small></legend><div class="pick">${courses.map(c => `<label><input type="checkbox" name="interests[]" value="${esc(c)}"><span dir="ltr">${esc(c)}</span></label>`).join('')}</div></fieldset>
   <div class="field"><label for="wl-m">ملاحظات</label><textarea id="wl-m" name="message" rows="3"></textarea></div>
   <button class="btn btn-red" type="submit" style="justify-content:center">سجل بياناتي</button>
  </form>`);
  m.querySelector('.modal-box').classList.add('wl-box');
  const f = m.querySelector('form');
  sendForm(f, 'waitlist', d => {
    track('waitlist_submit');
    f.innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>تم تسجيل بياناتك يا ${esc(d.name.split(' ')[0])}</h3><p>هنكلمك على <b dir="ltr">${esc(d.phone)}</b> أول ما دفعة جديدة تنزل.</p></div>`;
  });
  m.querySelector('#wl-n').focus();
}

/* ---------- Senior courses "story" player (side box on blog.html and jobs.html) ----------
   plays photo slides of the courses; becomes a real video when data.js → promoVideo has a YouTube link or an .mp4 */
const ytId = u => (u.match(/(?:youtu\.be\/|v=|embed\/|shorts\/)([\w-]{11})/) || [])[1];
const isFb = u => /^https?:\/\/(?:www\.|m\.|web\.)?(?:facebook\.com|fb\.watch)\//i.test(u || '');
/* one player for every video link: YouTube, a Facebook video/reel or an .mp4 file, all in a landscape 16:9 frame.
   auto = false waits for the viewer to press play (never muted, so it plays with sound); api = true lets watchIntro measure a YouTube video */
function videoPlayer(url, title = '', poster = '', auto = true, api = false) {
  const u = String(url || '').trim(), yt = u && ytId(u);
  if (yt) return `<div class="vplayer"><iframe src="https://www.youtube-nocookie.com/embed/${esc(yt)}?rel=0${auto ? '&autoplay=1' : '&playsinline=1'}${api ? '&enablejsapi=1&origin=' + encodeURIComponent(location.origin) : ''}" title="${esc(title)}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div>`;
  if (isFb(u)) return `<div class="vplayer"><iframe src="https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(u)}&show_text=false&autoplay=${auto}&width=1280&height=720" title="${esc(title)}" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share; fullscreen" allowfullscreen scrolling="no"></iframe></div>
    <p class="vsrc"><a href="${esc(u)}" target="_blank" rel="noopener">شوفه على فيسبوك ↗</a></p>`;
  if (u) return `<div class="vplayer"><video src="${esc(u)}"${poster ? ` poster="${esc(poster)}"` : ''} controls ${auto ? 'autoplay' : 'preload="metadata"'} playsinline></video></div>`;
  return '';
}
/* ---------- how long a visit watches a course's intro video ----------
   Totals per visit and course go to the server (VideoWatchController) for the admin page "الفيديوهات التعريفية".
   A visit ends after 30 idle minutes. The visitor is a random ID in this browser, never a name. */
const keep = (area, key, val) => { try { const s = window[area]; if (val === undefined) return JSON.parse(s.getItem(key)); s.setItem(key, JSON.stringify(val)); } catch { /* storage blocked */ } return null; };
let visitNow = null;
/* where this page was opened from: the ad's utm tags, else the ad click ID, else the site that linked here.
   ad = it was a paid click. An fbclid alone is on every Facebook link, so it is not one. */
function landing() {
  const q = new URLSearchParams(location.search), here = location.hostname.replace(/^www\./, '');
  let ref = ''; try { ref = new URL(document.referrer).hostname.replace(/^(www|l|lm|m)\./, ''); } catch { /* direct */ }
  const utm = ['utm_source', 'utm_medium', 'utm_campaign'].map(k => q.get(k)).filter(Boolean).join(' / ');
  const google = ['gclid', 'gbraid', 'wbraid'].some(k => q.get(k));
  return { src: (utm || (google ? 'google / ads' : q.get('fbclid') ? 'facebook' : ref === here ? '' : ref)).slice(0, 120),
    ad: google || /^(cpc|ppc|paid)/i.test(q.get('utm_medium') || '') };
}
function visit() {
  const now = Date.now();
  let v = visitNow || keep('sessionStorage', 'sa-visit');
  if (!v || now - v.at > 18e5) {
    v = { id: eventId(), src: landing().src, watches: {} };
  }
  v.at = now; visitNow = v; keep('sessionStorage', 'sa-visit', v);
  return v;
}
visit();
/* the last ad they clicked is remembered for 30 days: many people see the ad, leave, and book another day */
const AD_DAYS = 30;
{ const l = landing(); if (l.ad) keep('localStorage', 'sa-ad', { src: l.src, at: Date.now() }); }
function leadSource() {
  const ad = keep('localStorage', 'sa-ad');
  return ad && ad.src && Date.now() - ad.at < AD_DAYS * 864e5 ? ad.src : visit().src;
}
const visitorId = () => { let id = keep('localStorage', 'sa-visitor'); if (!id) { id = eventId(); keep('localStorage', 'sa-visitor', id); } return id; };
let visitor = null;
function sendWatch(w) {
  const b = new FormData();
  visit(); // still here: keeps the visit alive and stores its totals
  visitor = visitor || visitorId();
  Object.entries({ _token: document.querySelector('meta[name=csrf-token]')?.content || '', visit: w.visit, visitor, source: w.src, course: w.course, video: w.video,
    seconds: Math.round(w.seconds), seen: w.seen.length, position: Math.round(w.pos), duration: Math.round(w.duration), played: w.played ? 1 : 0, whatsapp: w.wa ? 1 : 0 }).forEach(([k, x]) => b.set(k, x));
  if (navigator.sendBeacon) navigator.sendBeacon('/forms/video', b);
}
/* a WhatsApp click anywhere on the site, in a visit that was offered an intro video */
function watchWhatsapp() { Object.values(visit().watches).forEach(w => { if (!w.wa) { w.wa = 1; sendWatch(w); } }); }
let ytApi;
const loadYt = () => ytApi = ytApi || new Promise(done => {
  if (window.YT && window.YT.Player) { done(window.YT); return; }
  const prev = window.onYouTubeIframeAPIReady;
  window.onYouTubeIframeAPIReady = () => { if (prev) prev(); done(window.YT); };
  const s = document.createElement('script'); s.src = 'https://www.youtube.com/iframe_api'; document.head.appendChild(s);
});
/* m: the modal holding the player, made by videoPlayer(..., api = true) */
function watchIntro(m, course, url) {
  const video = ytId(url || ''), frame = m.querySelector('iframe');
  if (!video || !frame) return;
  const v = visit(), key = course + ':' + video;
  const w = v.watches[key] = v.watches[key] || { visit: v.id, src: v.src, course, video, seconds: 0, seen: [], pos: 0, duration: 0, played: 0, wa: 0 };
  const seen = new Set(w.seen);
  let player = null, playing = false, last = 0, at = 0, sent = 0, timer = 0;
  const save = () => { w.seen = [...seen]; sent = performance.now(); sendWatch(w); };
  /* called every second while playing, and on each change of state: adds what really played since the last call */
  const measure = () => {
    const pos = player.getCurrentTime() || 0, now = performance.now(), rate = player.getPlaybackRate() || 1, step = pos - last;
    /* a jump forward (or back) is a seek, not watching */
    if (playing && step > 0 && step <= (now - at) / 1000 * rate + 1.5) {
      w.seconds += step / rate; w.pos = pos;
      for (let s = Math.floor(last); s < Math.floor(pos); s++) seen.add(s);
    }
    w.duration = player.getDuration() || w.duration; last = pos; at = now;
  };
  const stop = () => { clearInterval(timer); removeEventListener('pagehide', leave); document.removeEventListener('visibilitychange', leave); if (playing) { playing = false; save(); } };
  const leave = e => { if (playing && (e.type === 'pagehide' || document.visibilityState === 'hidden')) { measure(); save(); } };
  const tick = () => {
    if (!m.isConnected) { stop(); return; }
    if (!playing) return;
    measure();
    if (performance.now() - sent > 15000) save();
  };
  addEventListener('pagehide', leave); document.addEventListener('visibilitychange', leave);
  timer = setInterval(tick, 1000);
  save();
  loadYt().then(YT => {
    if (!m.isConnected) return;
    player = new YT.Player(frame, { events: { onStateChange: e => {
      if (!m.isConnected) return;
      const on = e.data === YT.PlayerState.PLAYING;
      if (on === playing) return;
      measure(); playing = on;
      if (on) w.played = 1;
      if (on || e.data !== YT.PlayerState.BUFFERING) save();
    } } });
  });
}
function coursePlayer() {
  const VIDEO = (D.promoVideo || '').trim(), yt = VIDEO && ytId(VIDEO);
  const slides = [['grad-1', 'devops-diploma'], ['efe-6', 'kubernetes'], ['efe-8', 'aws-pro'], ['grad-5', 'rhcsa'], ['mentor-1', 'linux']]
    .map(([p, id]) => ({ img: `/assets/photos/${p}.jpg`, c: D.courses.find(c => c.id === id) })).filter(x => x.c);
  if (yt) return `<div class="cv real"><iframe src="https://www.youtube-nocookie.com/embed/${esc(yt)}?rel=0" title="فيديو كورسات Senior" allow="encrypted-media; picture-in-picture; fullscreen" loading="lazy"></iframe></div>`;
  if (VIDEO) return `<div class="cv real"><video src="${esc(VIDEO)}" poster="${esc(slides[0] ? slides[0].img : '')}" controls playsinline preload="metadata"></video></div>`;
  return `<div class="cv" role="region" aria-roledescription="فيديو" aria-label="فيديو كورسات Senior">
   ${slides.map((x, i) => `<figure class="cs${i ? '' : ' on'}"><img src="${x.img}" alt="" loading="${i ? 'lazy' : 'eager'}"><figcaption><small>كورس من Senior</small><b>${esc(x.c.title)}</b><span>${esc(x.c.en)}</span></figcaption></figure>`).join('')}
   <div class="segs">${slides.map(x => `<button type="button" aria-label="${esc(x.c.title)}"><i><b></b></i></button>`).join('')}</div>
   <div class="ctl"><button class="pp" type="button"></button><span>Senior Academy</span></div></div>`;
}
function wirePlayer(root) {
  root.querySelectorAll('.cv:not(.real)').forEach(v => {
    const cs = [...v.querySelectorAll('.cs')], sg = [...v.querySelectorAll('.segs button')], pp = v.querySelector('.pp');
    if (!cs.length) return;
    let i = 0, playing = !matchMedia('(prefers-reduced-motion: reduce)').matches;
    const show = k => {
      i = (k + cs.length) % cs.length;
      cs.forEach((c, n) => c.classList.toggle('on', n === i));
      sg.forEach((b, n) => { b.className = n < i ? 'done' : ''; });
      void v.offsetWidth; sg[i].className = 'now';
    };
    const setPP = () => { v.classList.toggle('paused', !playing); pp.innerHTML = ic(playing ? 'pause' : 'play'); pp.setAttribute('aria-label', playing ? 'إيقاف مؤقت' : 'تشغيل'); };
    sg.forEach((b, n) => { b.onclick = () => show(n); b.querySelector('b').addEventListener('animationend', () => { if (n === i) show(i + 1); }); });
    pp.onclick = () => { playing = !playing; setPP(); };
    document.addEventListener('visibilitychange', () => v.isConnected && v.classList.toggle('paused', document.hidden || !playing));
    setPP(); show(0);
  });
}

/* ---------- showreel (the opening "video") ---------- */
function showreel(root) {
  const scenes = [...root.querySelectorAll('.scene')];
  const chips = [...root.querySelectorAll('.chap')];
  const durs = scenes.map(s => +s.dataset.d);
  const total = durs.reduce((a, b) => a + b, 0);
  const bar = root.querySelector('.reel-bar i');
  const tc = root.querySelector('.reel-tc');
  const pp = root.querySelector('.reel-pp');
  const term = root.querySelector('.term-lines');
  const lines = [
    ['$', 'git commit -m "feat: autoscaling for checkout-api"'],
    ['$', 'git push origin main'],
    ['›', 'Enumerating objects: 42, done.'],
    ['›', 'remote: Triggering pipeline #1287 …'],
    ['✓', 'pipeline started → build · test · scan · deploy']
  ];
  let idx = -1, t = 0, last = performance.now(), playing = !matchMedia('(prefers-reduced-motion: reduce)').matches, typer;
  const startOf = i => durs.slice(0, i).reduce((a, b) => a + b, 0);
  const type = () => {
    clearInterval(typer); term.innerHTML = '';
    let li = 0, ci = 0, cur;
    typer = setInterval(() => {
      if (li >= lines.length) return clearInterval(typer);
      if (ci === 0) { cur = document.createElement('div'); cur.className = 'tl k' + (lines[li][0] === '$' ? 'c' : lines[li][0] === '✓' ? 'ok' : 'o'); cur.innerHTML = `<span>${esc(lines[li][0])}</span><code></code>`; term.appendChild(cur); }
      const full = lines[li][1];
      const code = cur.querySelector('code');
      const fast = lines[li][0] !== '$';
      ci = fast ? full.length : ci + 2;
      code.textContent = full.slice(0, ci);
      if (ci >= full.length) { li++; ci = 0; }
    }, 34);
  };
  const go = i => {
    if (i === idx) return;
    idx = i;
    scenes.forEach((s, k) => { s.classList.remove('on'); if (k === i) { void s.offsetWidth; s.classList.add('on'); } });
    chips.forEach((c, k) => c.classList.toggle('on', k === i));
    if (i === 0) type();
  };
  const sceneAt = ms => { let a = 0; for (let i = 0; i < durs.length; i++) { a += durs[i]; if (ms < a) return i; } return durs.length - 1; };
  const fmt = ms => `00:${String(Math.floor(ms / 1000)).padStart(2, '0')}`;
  const tick = now => {
    const dt = now - last; last = now;
    if (playing && !document.hidden) { t = (t + dt) % total; go(sceneAt(t)); }
    bar.style.width = (t / total * 100) + '%';
    tc.textContent = `${fmt(t)} / ${fmt(total)}`;
    requestAnimationFrame(tick);
  };
  const setPP = () => { pp.innerHTML = ic(playing ? 'pause' : 'play'); pp.setAttribute('aria-label', playing ? 'إيقاف مؤقت' : 'تشغيل'); root.classList.toggle('paused', !playing); };
  pp.onclick = () => { playing = !playing; setPP(); };
  chips.forEach((c, k) => c.onclick = () => { t = startOf(k) + 1; idx = -1; go(k); });
  root.querySelector('.reel-bar').onclick = e => { const r = e.currentTarget.getBoundingClientRect(); t = (r.right - e.clientX) / r.width * total; idx = -1; go(sceneAt(t)); };
  if (!playing) { t = startOf(1) + 200; }
  setPP(); go(sceneAt(t)); requestAnimationFrame(tick);
}

/* the side box of the blog and of an article: the courses video and where to go next */
const coursesBox = () => `<div class="cbox"><div class="cb-h"><img src="${esc(SITE.mark)}" alt=""><div><b>اتعلم ده عملي مع Senior</b><small>كورسات DevOps و Cloud أونلاين وحضوري</small></div></div>
  ${coursePlayer()}<a class="btn btn-red" href="/courses">شوف كل الكورسات</a><a class="cb-lib" href="/blog#library">${ic('play')}مكتبة الفيديوهات التقنية</a></div>`;
window.UI = { coursesBox, courseLen, esc, ic, infinity, fmtDate, stars, avatar, initials, proofLabel, clientLogos, courseRow, storyCard, tCard, rail, modal, toast, demoForm, sendForm, showreel, schedule, today, cohortLive, egp, wa, track, meta, MONTHS, ytId, isFb, videoPlayer, watchIntro, coursePlayer, wirePlayer };
shell();
}
