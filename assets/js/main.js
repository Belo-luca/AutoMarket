// Interazioni UI di base. Non contiene logica PHP o database.
document.addEventListener('DOMContentLoaded', () => {
    const burgerBtn = document.getElementById('burgerBtn');
    const menuCollapse = document.getElementById('menu');

    if (burgerBtn && menuCollapse) {
        menuCollapse.addEventListener('show.bs.collapse', () => {
            burgerBtn.setAttribute('aria-expanded', 'true');
            burgerBtn.setAttribute('aria-label', 'Chiudi menu di navigazione');
        });

        menuCollapse.addEventListener('hide.bs.collapse', () => {
            burgerBtn.setAttribute('aria-expanded', 'false');
            burgerBtn.setAttribute('aria-label', 'Apri menu di navigazione');
        });

        // Chiude il menu su mobile quando si clicca su un link interno al collapse
        menuCollapse.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992 && menuCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(menuCollapse);
                    bsCollapse.hide();
                }
            });
        });
    }

    const filterButton = document.querySelector('[data-am-filter-toggle]');
    const filterPanel = document.querySelector('[data-am-filter-panel]');

    if (filterButton && filterPanel) {
        filterButton.addEventListener('click', () => {
            const isOpen = filterPanel.classList.toggle('is-open');
            filterButton.setAttribute('aria-expanded', String(isOpen));
        });
    }
});