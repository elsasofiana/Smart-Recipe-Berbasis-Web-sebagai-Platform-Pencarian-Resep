document.addEventListener('DOMContentLoaded', function () {
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            const isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
        });
    }

    // Form pencarian sederhana di halaman beranda.
    document.querySelectorAll('.ingredient-search:not([data-chip-form])').forEach(function (form) {
        form.addEventListener('submit', function () {
            const input = form.querySelector('input[name="bahan"]');
            if (input) {
                input.value = input.value.split(/[,;\n]+/).map(function (item) {
                    return item.trim();
                }).filter(Boolean).join(', ');
            }
        });
    });

    // Form bahan berbentuk chip di halaman Cari Resep.
    document.querySelectorAll('[data-chip-form]').forEach(function (form) {
        const list = form.querySelector('[data-chip-list]');
        const input = form.querySelector('[data-chip-input]');
        const hidden = form.querySelector('[data-chip-hidden]');
        if (!list || !input || !hidden) return;

        function getChipValues() {
            return Array.from(list.querySelectorAll('.ingredient-chip > span')).map(function (item) {
                return item.textContent.trim();
            }).filter(Boolean);
        }

        function updateHidden() {
            hidden.value = getChipValues().join(', ');
        }

        function addChip(value) {
            const cleanValue = value.trim().replace(/[,;]+$/g, '').trim();
            if (!cleanValue) return;
            const exists = getChipValues().some(function (item) {
                return item.toLocaleLowerCase('id') === cleanValue.toLocaleLowerCase('id');
            });
            if (exists) {
                input.value = '';
                return;
            }

            const chip = document.createElement('span');
            chip.className = 'ingredient-chip';
            const label = document.createElement('span');
            label.textContent = cleanValue;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Hapus ' + cleanValue);
            remove.setAttribute('data-remove-chip', '');
            chip.appendChild(label);
            chip.appendChild(remove);
            list.insertBefore(chip, input);
            input.value = '';
            updateHidden();
        }

        list.addEventListener('click', function (event) {
            const button = event.target.closest('[data-remove-chip]');
            if (button) {
                const chip = button.closest('.ingredient-chip');
                if (chip) chip.remove();
                updateHidden();
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ',') {
                event.preventDefault();
                addChip(input.value);
            } else if (event.key === 'Backspace' && input.value === '') {
                const chips = list.querySelectorAll('.ingredient-chip');
                if (chips.length) {
                    chips[chips.length - 1].remove();
                    updateHidden();
                }
            }
        });

        input.addEventListener('change', function () {
            if (input.value.trim()) addChip(input.value);
        });

        form.addEventListener('submit', function () {
            if (input.value.trim()) addChip(input.value);
            updateHidden();
        });

        updateHidden();
    });
});
