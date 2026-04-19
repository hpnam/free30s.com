@once
    @push('styles')
        <style>
            .bg-black {
                background-color: #000000;
            }
            main[data-orders-surface="true"],
            main[data-fast-sampling="true"] {
                color: #111111;
            }

            main[data-orders-surface="true"]::before {
                content: none;
                display: none;
            }

            footer {
                background: linear-gradient(269.85deg, #54151C 0%, #121212 54.89%);
            }

            .orders-surface {
                color: #111111;
            }

            .orders-card {
                background-color: #FDFDFD;
                border: 1px solid #e5e7eb;
                box-shadow: rgba(0, 0, 0, 0.25) 0px 25px 50px -12px;
            }

            .orders-input {
                width: 100%;
                padding: 0.65rem 0.8rem;
                border: 1px solid #d1d5db;
                background-color: #ffffff;
                color: #111111;
                border-radius: 0.3rem;
                transition: border-color 150ms ease, box-shadow 150ms ease;
            }

            .orders-input:focus {
                outline: none;
                border-color: #111111;
                box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.12);
            }

            .orders-input::placeholder {
                color: #9ca3af;
            }

            select.orders-input {
                padding-right: 2.25rem;
                background-image: linear-gradient(45deg, transparent 50%, #111111 50%), linear-gradient(135deg, #111111 50%, transparent 50%);
                background-position: calc(100% - 18px) calc(1.1em), calc(100% - 13px) calc(1.1em);
                background-size: 5px 5px, 5px 5px;
                background-repeat: no-repeat;
                appearance: none;
            }

            .orders-muted-label {
                color: #111111;
                letter-spacing: 0.08em;
            }

            .orders-primary-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.35rem;
                padding: 0.65rem 1.4rem;
                border: 1px solid #111111;
                background-color: #ffffff;
                color: #111111;
                font-size: 0.72rem;
                font-weight: 600;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
            }

            .orders-primary-button:hover,
            .orders-primary-button:focus {
                background-color: #f3f4f6;
                border-color: #000000;
                color: #000000;
            }

            .orders-primary-button:disabled {
                opacity: 0.6;
            }

            .orders-secondary-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.35rem;
                padding: 0.65rem 1.4rem;
                border: 1px dashed #4b5563;
                background-color: #ffffff;
                color: #4b5563;
                font-size: 0.72rem;
                font-weight: 600;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                transition: color 150ms ease, border-color 150ms ease;
            }

            .orders-secondary-button:hover,
            .orders-secondary-button:focus {
                border-color: #111111;
                color: #111111;
            }

            .orders-status-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                border: 1px solid #111111;
                padding: 0.25rem 0.6rem;
                border-radius: 9999px;
                font-size: 0.7rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                background-color: #ffffff;
                color: #111111;
            }

            .orders-status-pill[data-status="pending"] {
                border-color: #f59e0b;
            }

            .orders-status-pill[data-status="processing"] {
                border-color: #3b82f6;
            }

            .orders-status-pill[data-status="completed"] {
                border-color: #10b981;
            }

            .orders-status-pill[data-status="cancelled"] {
                border-color: #f97316;
            }

            .orders-status-pill[data-status="failed"] {
                border-color: #ef4444;
            }

            .orders-modal-backdrop {
                background: rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(12px);
            }

            .orders-modal-surface {
                background-color: #ffffff;
                border: 1px solid #e5e7eb;
                color: #111111;
            }

            .orders-divider {
                border-color: #e5e7eb;
                border-style: dashed;
            }

            .orders-chip-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.35rem 0.75rem;
                border-radius: 9999px;
                border: 1px solid #d1d5db;
                background-color: #ffffff;
                color: #4b5563;
                font-size: 0.78rem;
                font-weight: 600;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                transition: color 150ms ease, border-color 150ms ease, background-color 150ms ease;
            }

            .orders-chip-button:hover,
            .orders-chip-button:focus {
                border-color: #111111;
                color: #111111;
                background-color: #f3f4f6;
            }

            .orders-autocomplete-panel {
                position: absolute;
                top: calc(100% + 0.25rem);
                left: 0;
                right: 0;
                z-index: 40;
                background-color: #ffffff;
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                box-shadow: rgba(15, 23, 42, 0.12) 0 8px 30px;
                max-height: 16rem;
                overflow-y: auto;
                padding: 0.35rem 0;
            }

            .orders-autocomplete-option {
                width: 100%;
                text-align: left;
                border: none;
                background: transparent;
                padding: 0.55rem 0.95rem;
                display: flex;
                flex-direction: column;
                gap: 0.2rem;
                cursor: pointer;
                transition: background-color 150ms ease;
            }

            .orders-autocomplete-option:hover,
            .orders-autocomplete-option:focus,
            .orders-autocomplete-option.active {
                background-color: #f3f4f6;
                outline: none;
            }

            .orders-autocomplete-option-primary {
                font-weight: 600;
                color: #0f172a;
            }

            .orders-autocomplete-option-meta {
                font-size: 0.78rem;
                color: #4b5563;
            }

            .orders-autocomplete-clear {
                position: absolute;
                top: 50%;
                right: 0.75rem;
                transform: translateY(-50%);
                border: none;
                background: transparent;
                font-size: 1rem;
                line-height: 1;
                color: #9ca3af;
                cursor: pointer;
            }

            .orders-autocomplete-clear:hover,
            .orders-autocomplete-clear:focus {
                color: #111111;
            }

            .orders-autocomplete-empty {
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
                color: #6b7280;
            }
        </style>
    @endpush
@endonce
