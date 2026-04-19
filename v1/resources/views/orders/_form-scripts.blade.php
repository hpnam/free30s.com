@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainElement = document.querySelector('main');

            if (mainElement) {
                mainElement.setAttribute('data-orders-surface', 'true');
            }

            const serviceSelect = document.getElementById('service_code');
            const quantityShortcuts = document.querySelectorAll('.quantity-shortcut');
            const quantityInput = document.getElementById('quantity');
            const totalPriceText = document.getElementById('total_price_text');
            const totalPriceInput = document.getElementById('total_price_input');
            const serviceDetailsTrigger = document.querySelector('[data-role="service-details-trigger"]');
            const serviceDetailsModal = document.querySelector('[data-role="service-details-modal"]');
            const modalTitle = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-title"]') : null;
            const modalDescription = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-description"]') : null;
            const modalPrice = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-modal-price"]') : null;
            const modalBackdrop = serviceDetailsModal ? serviceDetailsModal.querySelector('[data-role="service-details-backdrop"]') : null;
            const modalCloseButtons = serviceDetailsModal ? serviceDetailsModal.querySelectorAll('[data-role="service-modal-close"]') : [];
            const currencyLabel = @json(__('currency.xu'));
            const noDescriptionFallback = @json(__('orders.no_description'));
            const orderFormControllers = [];

            function sanitizeCodes(codes) {
                if (!Array.isArray(codes)) {
                    return [];
                }

                const unique = new Set();
                codes.forEach((code) => {
                    if (typeof code === 'string' || typeof code === 'number') {
                        const normalized = String(code).trim();
                        if (normalized.length > 0) {
                            unique.add(normalized);
                        }
                    }
                });

                return Array.from(unique.values());
            }

            function initServiceAutocomplete(root = document, currencyLabelText = '') {
                const containers = root.querySelectorAll('[data-role="service-field"]');

                containers.forEach((container, containerIndex) => {
                    if (container.dataset.autocompleteInitialized === 'true') {
                        return;
                    }

                    const select = container.querySelector('[data-role="service-select"]');
                    const searchInput = container.querySelector('[data-role="service-search"]');
                    const resultsPanel = container.querySelector('[data-role="service-results"]');
                    const clearButton = container.querySelector('[data-role="service-clear"]');

                    if (!select || !searchInput || !resultsPanel) {
                        return;
                    }

                    container.dataset.autocompleteInitialized = 'true';

                    if (!resultsPanel.id) {
                        resultsPanel.id = `service-autocomplete-panel-${containerIndex}`;
                    }

                    searchInput.setAttribute('role', 'combobox');
                    searchInput.setAttribute('aria-expanded', 'false');
                    searchInput.setAttribute('aria-autocomplete', 'list');
                    searchInput.setAttribute('aria-controls', resultsPanel.id);

                    const services = Array.from(select.options)
                        .filter(option => option.value)
                        .map(option => ({
                            code: option.value,
                            name: option.dataset.name || option.textContent.trim(),
                            description: option.dataset.description || '',
                            unitPrice: Number.parseFloat(option.dataset.price) || 0,
                        }));

                    const noResultsText = searchInput.dataset.noResults || 'No services found.';
                    const maxResults = Number.parseInt(searchInput.dataset.maxResults || '8', 10) || 8;
                    let currentResults = [];
                    let highlightedIndex = -1;
                    let activeFilterCodes = [];

                    const getFilteredServices = () => {
                        if (activeFilterCodes.length === 0) {
                            return services;
                        }
                        const lookup = new Set(activeFilterCodes);
                        return services.filter(service => lookup.has(service.code));
                    };

                    const hidePanel = () => {
                        resultsPanel.classList.add('hidden');
                        searchInput.setAttribute('aria-expanded', 'false');
                    };

                    const showPanel = () => {
                        resultsPanel.classList.remove('hidden');
                        searchInput.setAttribute('aria-expanded', 'true');
                    };

                    const highlightOption = (index) => {
                        const options = resultsPanel.querySelectorAll('[data-role="service-option"]');
                        options.forEach((option, optionIndex) => {
                            if (optionIndex === index) {
                                option.classList.add('active');
                                option.setAttribute('aria-selected', 'true');
                                option.scrollIntoView({ block: 'nearest' });
                            } else {
                                option.classList.remove('active');
                                option.setAttribute('aria-selected', 'false');
                            }
                        });
                        highlightedIndex = index;
                    };

                    const formatDisplayValue = (service) => `${service.name} (${service.code})`;

                    const applySelection = (service) => {
                        select.value = service.code;
                        searchInput.value = formatDisplayValue(service);
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        hidePanel();
                    };

                    const renderResults = (items) => {
                        currentResults = items;
                        highlightedIndex = -1;
                        resultsPanel.innerHTML = '';

                        if (items.length === 0) {
                            const emptyState = document.createElement('div');
                            emptyState.className = 'orders-autocomplete-empty';
                            emptyState.textContent = noResultsText;
                            resultsPanel.appendChild(emptyState);
                            showPanel();
                            return;
                        }

                        items.forEach((service) => {
                            const button = document.createElement('button');
                            button.type = 'button';
                            button.className = 'orders-autocomplete-option';
                            button.setAttribute('data-role', 'service-option');
                            button.setAttribute('role', 'option');
                            button.innerHTML = `
                                <span class="orders-autocomplete-option-primary">${service.name}</span>
                                <span class="orders-autocomplete-option-meta">${service.code} • ${service.unitPrice.toFixed(2)} ${currencyLabelText}</span>
                            `;
                            button.addEventListener('mousedown', (event) => event.preventDefault());
                            button.addEventListener('click', () => applySelection(service));
                            resultsPanel.appendChild(button);
                        });

                        showPanel();
                    };

                    const syncSelectOptionsWithFilter = () => {
                        const lookup = new Set(activeFilterCodes);
                        Array.from(select.options).forEach((option) => {
                            if (!option.value) {
                                return;
                            }

                            const shouldDisplay = lookup.size === 0 || lookup.has(option.value);
                            option.hidden = !shouldDisplay;
                            option.disabled = !shouldDisplay;
                        });

                        const selectedOption = select.options[select.selectedIndex];
                        if (selectedOption && selectedOption.value && selectedOption.disabled) {
                            select.value = '';
                            searchInput.value = '';
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    };

                    const filterResults = (query) => {
                        const normalized = query.trim().toLowerCase();
                        const availableServices = getFilteredServices();

                        if (normalized.length === 0) {
                            renderResults(availableServices.slice(0, maxResults));
                            return;
                        }

                        const matches = availableServices
                            .filter(service =>
                                service.name.toLowerCase().includes(normalized) ||
                                service.code.toLowerCase().includes(normalized)
                            )
                            .slice(0, maxResults);

                        renderResults(matches);
                    };

                    const resetSelection = () => {
                        select.value = '';
                        searchInput.value = '';
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    };

                    const applyFilterCodes = (codes = []) => {
                        activeFilterCodes = sanitizeCodes(codes);
                        syncSelectOptionsWithFilter();
                        filterResults(searchInput.value);
                    };

                    const clearFilterCodes = () => {
                        activeFilterCodes = [];
                        syncSelectOptionsWithFilter();
                        filterResults(searchInput.value);
                    };

                    searchInput.addEventListener('focus', () => {
                        filterResults(searchInput.value);
                    });

                    searchInput.addEventListener('input', () => {
                        if (searchInput.value.trim() === '') {
                            resetSelection();
                        } else {
                            select.value = '';
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }

                        filterResults(searchInput.value);
                    });

                    searchInput.addEventListener('keydown', (event) => {
                        if (resultsPanel.classList.contains('hidden')) {
                            return;
                        }

                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            if (currentResults.length === 0) {
                                return;
                            }
                            const nextIndex = highlightedIndex + 1 >= currentResults.length ? 0 : highlightedIndex + 1;
                            highlightOption(nextIndex);
                        } else if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            if (currentResults.length === 0) {
                                return;
                            }
                            const prevIndex = highlightedIndex - 1 < 0 ? currentResults.length - 1 : highlightedIndex - 1;
                            highlightOption(prevIndex);
                        } else if (event.key === 'Enter') {
                            if (highlightedIndex >= 0 && currentResults[highlightedIndex]) {
                                event.preventDefault();
                                applySelection(currentResults[highlightedIndex]);
                            }
                        } else if (event.key === 'Escape') {
                            hidePanel();
                        }
                    });

                    document.addEventListener('click', (event) => {
                        if (!container.contains(event.target)) {
                            hidePanel();
                        }
                    });

                    if (clearButton) {
                        clearButton.addEventListener('click', (event) => {
                            event.preventDefault();
                            resetSelection();
                            filterResults('');
                            hidePanel();
                            searchInput.focus();
                        });
                    }

                    select.addEventListener('change', () => {
                        const selectedOption = select.options[select.selectedIndex];
                        if (!selectedOption || !selectedOption.value) {
                            searchInput.value = '';
                            return;
                        }

                        const matchedService = services.find(service => service.code === selectedOption.value);
                        if (matchedService) {
                            searchInput.value = formatDisplayValue(matchedService);
                        }
                    });

                    const initialOption = select.options[select.selectedIndex];
                    if (initialOption && initialOption.value) {
                        const selectedService = services.find(service => service.code === initialOption.value);
                        if (selectedService) {
                            searchInput.value = formatDisplayValue(selectedService);
                        }
                    }

                    hidePanel();
                    syncSelectOptionsWithFilter();

                    orderFormControllers.push({
                        applyFilter: applyFilterCodes,
                        clearFilter: clearFilterCodes,
                    });
                });
            }

            initServiceAutocomplete(document, currencyLabel);

            if (!window.free30sOrderForm) {
                window.free30sOrderForm = {};
            }

            window.free30sOrderForm.filterServicesByCodes = function (codes = []) {
                orderFormControllers.forEach(controller => controller.applyFilter(codes));
            };

            window.free30sOrderForm.clearServiceFilters = function () {
                orderFormControllers.forEach(controller => controller.clearFilter());
            };

            function calculateTotalPrice() {
                const selectedOption = serviceSelect?.options?.[serviceSelect.selectedIndex];
                if (!selectedOption) {
                    totalPriceText.textContent = '0.00';
                    totalPriceInput.value = '0';
                    return;
                }

                const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                const quantity = parseInt(quantityInput?.value) || 0;
                const total = price * quantity;
                const formattedTotal = total.toFixed(2);

                if (totalPriceText) {
                    totalPriceText.textContent = formattedTotal;
                }
                if (totalPriceInput) {
                    totalPriceInput.value = formattedTotal;
                }
            }

            function getSelectedServiceDetails() {
                if (!serviceSelect) {
                    return null;
                }

                const selectedOption = serviceSelect.selectedOptions[0];

                if (!selectedOption || !selectedOption.value) {
                    return null;
                }

                const optionName = selectedOption.dataset.name ? selectedOption.dataset.name.trim() : selectedOption.textContent.trim();

                return {
                    name: optionName,
                    description: selectedOption.dataset.description || '',
                    unitPrice: parseFloat(selectedOption.dataset.price) || 0
                };
            }

            function updateDetailsTrigger() {
                if (!serviceDetailsTrigger) {
                    return;
                }

                const details = getSelectedServiceDetails();

                if (!details) {
                    serviceDetailsTrigger.classList.add('hidden');
                    serviceDetailsTrigger.setAttribute('aria-hidden', 'true');
                    serviceDetailsTrigger.disabled = true;
                    return;
                }

                serviceDetailsTrigger.classList.remove('hidden');
                serviceDetailsTrigger.removeAttribute('aria-hidden');
                serviceDetailsTrigger.disabled = false;
            }

            function closeServiceModal() {
                if (!serviceDetailsModal) {
                    return;
                }

                serviceDetailsModal.classList.add('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'true');
                document.removeEventListener('keydown', handleEscapeKey);
            }

            function openServiceModal(details) {
                if (!serviceDetailsModal) {
                    return;
                }

                if (modalTitle) {
                    modalTitle.textContent = details.name;
                }

                if (modalDescription) {
                    modalDescription.textContent = details.description || noDescriptionFallback;
                }

                if (modalPrice) {
                    modalPrice.textContent = `${details.unitPrice.toFixed(2)} ${currencyLabel}`;
                }

                serviceDetailsModal.classList.remove('hidden');
                serviceDetailsModal.setAttribute('aria-hidden', 'false');
                document.addEventListener('keydown', handleEscapeKey);
            }

            function handleEscapeKey(event) {
                if (event.key === 'Escape') {
                    closeServiceModal();
                }
            }

            if (serviceSelect) {
                serviceSelect.addEventListener('change', () => {
                    calculateTotalPrice();
                    updateDetailsTrigger();
                });
            }

            if (serviceDetailsTrigger) {
                serviceDetailsTrigger.addEventListener('click', () => {
                    const details = getSelectedServiceDetails();

                    if (details) {
                        openServiceModal(details);
                    }
                });
            }

            modalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeServiceModal);
            });

            if (modalBackdrop) {
                modalBackdrop.addEventListener('click', closeServiceModal);
            }

            if (quantityInput) {
                quantityInput.addEventListener('input', calculateTotalPrice);
            }

            quantityShortcuts.forEach(button => {
                button.addEventListener('click', function () {
                    if (!quantityInput) {
                        return;
                    }
                    quantityInput.value = this.getAttribute('data-amount');
                    quantityInput.dispatchEvent(new Event('input'));
                });
            });

            calculateTotalPrice();
            updateDetailsTrigger();
        });
    </script>
@endpush
