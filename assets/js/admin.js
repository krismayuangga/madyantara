/* Dashboard admin: pratinjau foto, konfirmasi hapus, status unggah. */
(() => {
    'use strict';

    // Konfirmasi sebelum menghapus.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // Pratinjau foto yang dipilih.
    const preview = (input, box) => {
        if (!input || !box) return;
        input.addEventListener('change', () => {
            box.innerHTML = '';
            [...input.files].forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                const img = document.createElement('img');
                img.alt = file.name;
                img.src = URL.createObjectURL(file);
                img.onload = () => URL.revokeObjectURL(img.src);
                box.appendChild(img);
            });
        });
    };
    preview(document.getElementById('cover'), document.getElementById('coverPreview'));
    preview(document.getElementById('gallery'), document.getElementById('galleryPreview'));

    // Seret & lepas ke area unggah.
    document.querySelectorAll('.dropzone').forEach((zone) => {
        const input = zone.querySelector('input[type=file]');
        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.add('drag'); }));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, (e) => { e.preventDefault(); zone.classList.remove('drag'); }));
        zone.addEventListener('drop', (e) => {
            if (!e.dataTransfer.files.length) return;
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });
    });

    // Cegah klik ganda & beri tahu saat mengunggah.
    const form = document.getElementById('postForm');
    if (form) {
        form.addEventListener('submit', () => {
            const btn = document.getElementById('saveBtn');
            const hasFiles = [...form.querySelectorAll('input[type=file]')].some((i) => i.files.length);
            if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan…'; }
            if (hasFiles) document.getElementById('uploadNote').hidden = false;
        });
    }
})();
