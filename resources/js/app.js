import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/* =========================================================
   Scrollable native select
   Menampilkan panel dropdown dengan tinggi terbatas dan scrollbar.
   Nilai tetap disimpan pada <select> asli agar form & onchange tetap jalan.
========================================================= */
(function () {
    if (window.matchMedia && window.matchMedia('(hover: none) and (pointer: coarse)').matches) {
        return;
    }

    const PANEL_MAX_HEIGHT = 240;

    let activeSelect = null;
    let activePanel = null;
    let panelCounter = 0;

    function closeSelectPanel() {
        if (activeSelect) {
            activeSelect.setAttribute('aria-expanded', 'false');
        }

        if (activePanel) {
            activePanel.remove();
        }

        activeSelect = null;
        activePanel = null;
    }

    function enabledOptions() {
        return activePanel
            ? Array.from(activePanel.querySelectorAll('.scroll-select-option:not(:disabled)'))
            : [];
    }

    function setActiveOption(index) {
        const options = enabledOptions();

        if (options.length === 0) {
            return;
        }

        const nextIndex = ((index % options.length) + options.length) % options.length;

        options.forEach(function (option, optionIndex) {
            option.classList.toggle('is-active', optionIndex === nextIndex);
        });

        activePanel.dataset.activeIndex = String(nextIndex);
        options[nextIndex].scrollIntoView({ block: 'nearest' });
    }

    function chooseOption(option) {
        if (!activeSelect || !option) {
            return;
        }

        const select = activeSelect;
        const changed = select.value !== option.value;

        select.value = option.value;

        if (changed) {
            select.dispatchEvent(new Event('input', { bubbles: true }));
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        closeSelectPanel();
        select.focus({ preventScroll: true });
    }

    function openSelectPanel(select) {
        if (select.disabled) {
            return;
        }

        if (activeSelect === select) {
            closeSelectPanel();

            return;
        }

        closeSelectPanel();

        const rect = select.getBoundingClientRect();
        const panel = document.createElement('div');

        panel.id = 'scroll-select-panel-' + (++panelCounter);
        panel.className = 'scroll-select-panel';
        panel.setAttribute('role', 'listbox');
        panel.setAttribute('aria-label', select.getAttribute('aria-label') || select.name || 'Pilihan');

        panel.addEventListener('mousedown', function (event) {
            event.stopPropagation();
        });

        panel.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        const options = Array.from(select.options).filter(function (nativeOption) {
            return !nativeOption.hidden;
        });
        let selectedIndex = -1;

        options.forEach(function (nativeOption, index) {
            const option = document.createElement('button');
            const isSelected = nativeOption.index === select.selectedIndex;

            option.type = 'button';
            option.className = 'scroll-select-option';
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', String(isSelected));
            option.dataset.value = nativeOption.value;
            option.textContent = nativeOption.label || nativeOption.text;
            option.disabled = nativeOption.disabled;

            if (isSelected) {
                selectedIndex = index;
            }

            option.addEventListener('mousedown', function (event) {
                event.preventDefault();
            });

            option.addEventListener('click', function () {
                chooseOption(nativeOption);
            });

            option.addEventListener('mouseenter', function () {
                option.classList.add('is-active');
                panel.dataset.activeIndex = String(index);
            });

            option.addEventListener('mouseleave', function () {
                option.classList.remove('is-active');
            });

            panel.appendChild(option);
        });

        if (options.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'scroll-select-empty';
            empty.textContent = 'Tidak ada pilihan.';
            panel.appendChild(empty);
        }

        document.body.appendChild(panel);

        const viewportHeight = window.innerHeight;
        const viewportWidth = window.innerWidth;
        const contentWidth = panel.offsetWidth;
        const panelWidth = Math.min(Math.max(rect.width, contentWidth, 140), viewportWidth - 16);
        const left = Math.min(Math.max(8, rect.left), viewportWidth - panelWidth - 8);

        panel.style.width = panelWidth + 'px';
        panel.style.left = left + 'px';

        const spaceBelow = viewportHeight - rect.bottom - 8;
        const spaceAbove = rect.top - 8;
        const desiredHeight = Math.min(PANEL_MAX_HEIGHT, Math.max(panel.scrollHeight, 72));
        const placeAbove = spaceBelow < desiredHeight && spaceAbove > spaceBelow;
        const availableHeight = placeAbove ? spaceAbove : spaceBelow;

        panel.style.maxHeight = Math.min(PANEL_MAX_HEIGHT, Math.max(80, availableHeight)) + 'px';
        panel.dataset.placement = placeAbove ? 'top' : 'bottom';

        if (placeAbove) {
            panel.style.bottom = (viewportHeight - rect.top + 4) + 'px';
        } else {
            panel.style.top = (rect.bottom + 4) + 'px';
        }

        activeSelect = select;
        activePanel = panel;

        select.setAttribute('aria-expanded', 'true');
        select.setAttribute('aria-controls', panel.id);
        select.focus({ preventScroll: true });

        const allOptions = Array.from(panel.querySelectorAll('.scroll-select-option'));
        const selectedOption = selectedIndex >= 0 ? allOptions[selectedIndex] : null;

        if (selectedOption && !selectedOption.disabled) {
            selectedOption.classList.add('is-active');
            panel.dataset.activeIndex = String(enabledOptions().indexOf(selectedOption));
            selectedOption.scrollIntoView({ block: 'nearest' });
        } else {
            setActiveOption(0);
        }
    }

    function initializeSelect(select) {
        if (
            select.dataset.scrollSelectReady === 'true' ||
            select.multiple ||
            select.dataset.nativeSelect !== undefined ||
            select.closest('[data-search-select]')
        ) {
            return;
        }

        select.dataset.scrollSelectReady = 'true';
        select.setAttribute('aria-haspopup', 'listbox');
        select.setAttribute('aria-expanded', 'false');

        select.addEventListener('mousedown', function (event) {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();
            openSelectPanel(select);
        });

        select.addEventListener('click', function (event) {
            event.preventDefault();
        });

        select.addEventListener('keydown', function (event) {
            const open = activeSelect === select && activePanel !== null;

            if (!open) {
                if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openSelectPanel(select);
                }

                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeSelectPanel();
            } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();

                const current = Number(activePanel.dataset.activeIndex ?? 0);
                setActiveOption(current + (event.key === 'ArrowDown' ? 1 : -1));
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                const highlighted = activePanel.querySelector('.scroll-select-option.is-active');

                if (highlighted) {
                    highlighted.click();
                }
            }
        });
    }

    function initializeAllSelects(root) {
        (root || document).querySelectorAll('select').forEach(initializeSelect);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initializeAllSelects();
        });
    } else {
        initializeAllSelects();
    }

    document.addEventListener('click', function (event) {
        if (!activePanel) {
            return;
        }

        if (activePanel.contains(event.target) || activeSelect?.contains(event.target)) {
            return;
        }

        closeSelectPanel();
    });

    document.addEventListener('focusin', function (event) {
        if (!activePanel) {
            return;
        }

        if (activePanel.contains(event.target) || event.target === activeSelect) {
            return;
        }

        closeSelectPanel();
    });

    window.addEventListener('scroll', function (event) {
        if (activePanel && event.target === activePanel) {
            return;
        }

        closeSelectPanel();
    }, true);

    window.addEventListener('resize', closeSelectPanel);

    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (!(node instanceof HTMLElement)) {
                    return;
                }

                if (node.matches('select')) {
                    initializeSelect(node);
                }

                initializeAllSelects(node);
            });
        });
    });

    observer.observe(document.body, { childList: true, subtree: true });
})();
