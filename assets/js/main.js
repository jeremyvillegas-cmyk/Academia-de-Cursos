document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    });

    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const confirmed = window.confirm('Seguro que deseas eliminar este curso?');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    const filterControls = document.querySelectorAll('.js-course-filter');
    const courseItems = document.querySelectorAll('.course-item');
    const resetButton = document.getElementById('resetFilters');
    const filterMessage = document.getElementById('filterMessage');

    function applyFilters() {
        if (!filterControls.length || !courseItems.length) {
            return;
        }

        const activeFilters = {};

        filterControls.forEach((control) => {
            activeFilters[control.dataset.filter] = control.value;
        });

        let visibleCount = 0;

        courseItems.forEach((item) => {
            const matchesCategory = activeFilters.category === 'todos' || item.dataset.category === activeFilters.category;
            const matchesLevel = activeFilters.level === 'todos' || item.dataset.level === activeFilters.level;
            const isVisible = matchesCategory && matchesLevel;

            item.classList.toggle('is-hidden', !isVisible);

            if (isVisible) {
                visibleCount += 1;
            }
        });

        if (filterMessage) {
            filterMessage.classList.toggle('d-none', visibleCount > 0);
            filterMessage.textContent = visibleCount > 0 ? '' : 'No hay cursos con los filtros seleccionados.';
        }
    }

    filterControls.forEach((control) => {
        control.addEventListener('change', applyFilters);
    });

    if (resetButton) {
        resetButton.addEventListener('click', () => {
            filterControls.forEach((control) => {
                control.value = 'todos';
            });

            applyFilters();
        });
    }
});
