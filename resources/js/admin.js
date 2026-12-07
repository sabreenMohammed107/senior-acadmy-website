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
