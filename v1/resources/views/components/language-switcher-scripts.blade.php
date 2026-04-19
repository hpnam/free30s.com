<script>
(function () {
    if (window.__languageDropdownInitialized) {
        return;
    }

    window.__languageDropdownInitialized = true;

    const menus = new Map();

    const closeAll = () => {
        menus.forEach((menu, toggle) => {
            toggle.setAttribute('aria-expanded', 'false');
            menu.classList.add('hidden');
        });
    };

    const setup = () => {
        document.querySelectorAll('[data-language-toggle]').forEach((toggle) => {
            if (menus.has(toggle)) {
                return;
            }

            const menuId = toggle.getAttribute('aria-controls');
            if (!menuId) {
                return;
            }

            const menu = document.getElementById(menuId);
            if (!menu) {
                return;
            }

            menus.set(toggle, menu);

            toggle.addEventListener('click', (event) => {
                event.preventDefault();
                const expanded = toggle.getAttribute('aria-expanded') === 'true';
                closeAll();

                if (!expanded) {
                    toggle.setAttribute('aria-expanded', 'true');
                    menu.classList.remove('hidden');
                }
            });

            menu.querySelectorAll('[data-language-option]').forEach((link) => {
                link.addEventListener('click', () => {
                    closeAll();
                });
            });
        });
    };

    const handleDocumentClick = (event) => {
        const clickedToggle = Array.from(menus.keys()).some((toggle) => toggle.contains(event.target));
        const clickedMenu = Array.from(menus.values()).some((menu) => menu.contains(event.target));

        if (!clickedToggle && !clickedMenu) {
            closeAll();
        }
    };

    const handleEscape = (event) => {
        if (event.key === 'Escape') {
            const activeToggle = Array.from(menus.keys()).find((toggle) => toggle.getAttribute('aria-expanded') === 'true');
            closeAll();
            if (activeToggle) {
                activeToggle.focus();
            }
        }
    };

    const init = () => {
        setup();
        document.addEventListener('click', handleDocumentClick);
        document.addEventListener('keydown', handleEscape);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }

    document.addEventListener('livewire:load', setup);
})();
</script>
