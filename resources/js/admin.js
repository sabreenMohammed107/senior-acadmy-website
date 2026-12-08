/* Admin panel behaviour: sidebar, repeaters, image previews, delete confirm, auto-submit filters. */

document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-sidebar-toggle]');
    if (t) {
        document.getElementById('sidebar').classList.toggle('translate-x-full');
        document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    const add = e.target.closest('[data-add]');
    if (add) {
        const box = add.closest('[data-repeater]');
        const html = box.querySelector('template[data-template]').innerHTML.replaceAll('__INDEX__', 'n' + Date.now());
        box.querySelector('[data-rows]').insertAdjacentHTML('beforeend', html);
        box.querySelector('[data-rows]').lastElementChild?.querySelector('input,textarea,select')?.focus();
    }

    const row = e.target.closest('[data-row]');
    if (row && e.target.closest('[data-remove]')) row.remove();
    if (row && e.target.closest('[data-up]') && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
    if (row && e.target.closest('[data-down]') && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
});

document.addEventListener('submit', (e) => {
    const msg = e.target.dataset.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
});

document.addEventListener('change', (e) => {
    const input = e.target;
    if (input.matches('[data-auto-submit]')) input.form.requestSubmit();

    if (input.matches('input[type=file][data-preview]') && input.files[0]) {
        const img = document.getElementById(input.dataset.preview);
        if (img && input.files[0].type.startsWith('image/')) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
        }
    }

    if (input.matches('[data-color-input]')) {
        input.parentElement.querySelector('[data-color-swatch]').style.background = input.value;
    }
});

/* "Copy from another course": a section's chosen fields, or one field, are replaced by the other record's, unsaved until the form is. */
document.addEventListener('change', (e) => {
    const box = e.target.closest('[data-copy-box]');
    if (!box) return;
    const fields = [...box.querySelectorAll('[data-copy-field]')];
    if (e.target.matches('[data-copy-all]')) fields.forEach((f) => (f.checked = e.target.checked));
    if (e.target.matches('[data-copy-field]')) box.querySelector('[data-copy-all]').checked = fields.every((f) => f.checked);
});

const undone = new WeakMap();

/** Fetches the other record's fields and puts them in place of the form's; returns the source's title and how many were replaced. */
async function copyFields(urlBase, from, names, form) {
    const url = new URL(urlBase, location.href);
    url.searchParams.set('from', from);
    if (form.dataset.copyExcept) url.searchParams.set('except', form.dataset.copyExcept);
    names.forEach((n) => url.searchParams.append('fields[]', n));

    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(res.status);
    const data = await res.json();

    let count = 0;
    for (const [name, html] of Object.entries(data.fields)) {
        const old = form.querySelector(`[data-field="${CSS.escape(name)}"]`);
        if (!old) continue;
        const tpl = document.createElement('template');
        tpl.innerHTML = html.trim();
        const fresh = tpl.content.firstElementChild;

        const note = document.createElement('p');
        note.dataset.copyNote = '';
        note.className = 'mt-1 flex items-center gap-2 text-xs font-semibold text-emerald-700';
        note.textContent = `اتنسخ من «${data.title}»`;
        const undo = document.createElement('button');
        undo.type = 'button';
        undo.dataset.copyUndo = '';
        undo.className = 'text-zinc-500 underline hover:text-zinc-800';
        undo.textContent = 'تراجع';
        note.append(undo);
        fresh.append(note);
        // Undo brings back the field as it was before this copy (and before any earlier one).
        undone.set(fresh, undone.get(old) ?? old);

        fresh.classList.add('rounded-lg', 'ring-2', 'ring-emerald-400', 'ring-offset-4');
        old.replaceWith(fresh);
        setTimeout(() => fresh.classList.remove('ring-2', 'ring-emerald-400', 'ring-offset-4'), 2500);
        count++;
    }

    return { title: data.title, count };
}

document.addEventListener('click', async (e) => {
    const undo = e.target.closest('[data-copy-undo]');
    if (undo) {
        const field = undo.closest('[data-field]');
        if (undone.has(field)) field.replaceWith(undone.get(field));
        return;
    }

    // One field, from the course picked in its menu.
    const pick = e.target.closest('[data-copy-pick]');
    if (pick) {
        const field = pick.closest('[data-field]');
        pick.closest('details').open = false;
        try {
            await copyFields(pick.dataset.url, pick.dataset.copyPick, [field.dataset.field], field.closest('form'));
        } catch {
            alert('النسخ ماتمش، جرّب تاني.');
        }
        return;
    }

    // A section's checked fields.
    const button = e.target.closest('[data-copy-apply]');
    if (!button) return;
    const box = button.closest('[data-copy-box]');
    const error = box.querySelector('[data-copy-error]');
    const names = [...box.querySelectorAll('[data-copy-field]:checked')].map((f) => f.value);
    error.classList.add('hidden');
    if (!names.length) {
        error.textContent = 'اختار حقل واحد على الأقل.';
        error.classList.remove('hidden');
        return;
    }

    button.disabled = true;
    try {
        const section = box.closest('section');
        const { title, count } = await copyFields(button.dataset.url, box.querySelector('[data-copy-from]').value, names, section.closest('form'));
        box.open = false;
        section.querySelector('[data-copy-status]').textContent = `اتنسخ ${count} حقل من «${title}» — راجعهم واضغط حفظ.`;
    } catch {
        error.textContent = 'النسخ ماتمش، جرّب تاني.';
        error.classList.remove('hidden');
    } finally {
        button.disabled = false;
    }
});

/* Only one "copy from" menu open at a time; a click outside closes it. */
document.addEventListener('click', (e) => {
    document.querySelectorAll('details[data-copy-one][open], details[data-copy-box][open]').forEach((d) => {
        if (!d.contains(e.target)) d.open = false;
    });
});
