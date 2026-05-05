document.addEventListener('DOMContentLoaded', () => {

    /* ===== Validación cliente del formulario CRUD =====
       Usa is-invalid (no was-validated) para que el styling sea
       consistente con la validación que devuelve el servidor. */
    document.querySelectorAll('form.course-form').forEach((form) => {
        // Limpiar is-invalid cuando el usuario edita un campo
        form.querySelectorAll('.form-control, .form-select').forEach((field) => {
            field.addEventListener('input', () => {
                if (field.classList.contains('is-invalid')) {
                    field.classList.remove('is-invalid');
                    const fb = field.parentElement.querySelector('.invalid-feedback.d-block');
                    if (fb) fb.style.display = 'none';
                }
            });
            field.addEventListener('change', () => {
                if (field.tagName === 'SELECT' && field.classList.contains('is-invalid') && field.value) {
                    field.classList.remove('is-invalid');
                }
            });
        });

        form.addEventListener('submit', (event) => {
            // Limpiar marcados anteriores
            form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));

            const failures = [];
            form.querySelectorAll('[required]').forEach((field) => {
                if (!field.value || (field.tagName === 'SELECT' && field.value === '')) {
                    field.classList.add('is-invalid');
                    failures.push(field);
                    return;
                }
                if (field.minLength > 0 && field.value.length < field.minLength) {
                    field.classList.add('is-invalid');
                    failures.push(field);
                }
                if (field.type === 'number') {
                    const v = parseInt(field.value, 10);
                    const min = parseInt(field.min, 10);
                    if (Number.isNaN(v) || (!Number.isNaN(min) && v < min)) {
                        field.classList.add('is-invalid');
                        failures.push(field);
                    }
                }
            });

            if (failures.length) {
                event.preventDefault();
                event.stopPropagation();
                if (window.Toast) {
                    window.Toast.show({
                        variant: 'danger',
                        title: 'Revisa el formulario',
                        message: 'Hay campos que necesitan tu atención.',
                    });
                }
                if (window.UI) window.UI.scrollToFirstError();
            }
        });
    });

    /* ===== Confirmación de eliminación con modal custom ===== */
    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const courseTitle = form.dataset.courseTitle || 'este curso';
            const ok = window.Modal
                ? await window.Modal.confirm({
                    title: 'Eliminar curso',
                    body: `Vas a eliminar "${courseTitle}". Esta acción no se puede deshacer.`,
                    confirmLabel: 'Sí, eliminar',
                    cancelLabel: 'Cancelar',
                    danger: true,
                })
                : window.confirm(`¿Eliminar "${courseTitle}"?`);
            if (ok) {
                form.submit();
            }
        });
    });

    /* ===== Filtros del catálogo público (cursos.php) ===== */
    const filterControls = document.querySelectorAll('.js-course-filter');
    const courseItems = document.querySelectorAll('.course-item');
    const resetButton = document.getElementById('resetFilters');
    const filterEmptyState = document.getElementById('filterEmptyState');
    const resultsCount = document.getElementById('resultsCount');
    const searchInput = document.getElementById('courseSearch');

    if (courseItems.length) {
        const state = { category: 'todos', level: 'todos', q: '' };

        function applyFilters() {
            let visible = 0;
            courseItems.forEach((item) => {
                const matchesCategory = state.category === 'todos' || item.dataset.category === state.category;
                const matchesLevel = state.level === 'todos' || item.dataset.level === state.level;
                const haystack = (item.dataset.search || '').toLowerCase();
                const matchesSearch = !state.q || haystack.includes(state.q);
                const isVisible = matchesCategory && matchesLevel && matchesSearch;

                if (!isVisible && !item.classList.contains('is-hidden')) {
                    item.classList.add('is-fading');
                    setTimeout(() => {
                        item.classList.add('is-hidden');
                        item.classList.remove('is-fading');
                    }, 200);
                } else if (isVisible && item.classList.contains('is-hidden')) {
                    item.classList.remove('is-hidden');
                    requestAnimationFrame(() => item.classList.remove('is-fading'));
                }

                if (isVisible) visible += 1;
            });

            if (filterEmptyState) {
                filterEmptyState.classList.toggle('d-none', visible > 0);
            }
            if (resultsCount) {
                resultsCount.textContent = visible === 1 ? '1 curso' : `${visible} cursos`;
            }
        }

        // Pills de filtro (data-filter, data-value)
        document.querySelectorAll('.filter-pill').forEach((pill) => {
            pill.addEventListener('click', () => {
                const filter = pill.dataset.filter;
                const value = pill.dataset.value;
                if (!filter) return;
                state[filter] = value;
                document
                    .querySelectorAll(`.filter-pill[data-filter="${filter}"]`)
                    .forEach((p) => p.classList.toggle('is-active', p === pill));
                applyFilters();
            });
        });

        // Selects legacy (compatibilidad)
        filterControls.forEach((control) => {
            control.addEventListener('change', () => {
                state[control.dataset.filter] = control.value;
                applyFilters();
            });
        });

        // Search box
        if (searchInput) {
            const box = searchInput.closest('.search-box');
            const clearBtn = box ? box.querySelector('.search-box__clear') : null;
            let timer;
            searchInput.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    state.q = searchInput.value.trim().toLowerCase();
                    if (box) box.classList.toggle('has-value', state.q.length > 0);
                    applyFilters();
                }, 180);
            });
            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    state.q = '';
                    if (box) box.classList.remove('has-value');
                    applyFilters();
                    searchInput.focus();
                });
            }
        }

        if (resetButton) {
            resetButton.addEventListener('click', () => {
                state.category = 'todos';
                state.level = 'todos';
                state.q = '';
                if (searchInput) {
                    searchInput.value = '';
                    const box = searchInput.closest('.search-box');
                    if (box) box.classList.remove('has-value');
                }
                document.querySelectorAll('.filter-pill').forEach((p) => {
                    p.classList.toggle('is-active', p.dataset.value === 'todos');
                });
                filterControls.forEach((c) => { c.value = 'todos'; });
                applyFilters();
            });
        }

        applyFilters();
    }
});
