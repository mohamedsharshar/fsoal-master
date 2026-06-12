<x-filament-panels::page>
    <div class="lesson-plan-modal-wrapper" x-data="{ open: true }">
        <div
            class="lesson-plan-modal-overlay"
            x-show="open"
            x-transition.opacity
            x-cloak
        >
            <div
                class="lesson-plan-modal-container"
                x-transition
                @click.away="$wire.call('cancel')"
            >
                <!-- Modal Header -->
                <div class="lesson-plan-modal-header">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="lesson-plan-modal-title">
                                {{ $this->getTitle() }}
                            </h2>
                            <p class="lesson-plan-modal-subtitle">
                                {{ $this->getSubheading() }}
                            </p>
                        </div>
                        <button
                            type="button"
                            wire:click="cancel"
                            class="lesson-plan-modal-close">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body with Scrollable Content -->
                <div class="lesson-plan-modal-body">
                    <form wire:submit="create" class="space-y-6">
                        {{ $this->form }}
                    </form>
                </div>

                <!-- Modal Footer with Actions -->
                <div class="lesson-plan-modal-footer">
                    <div class="flex items-center justify-between w-full gap-4">
                        {{ $this->getFormActions()[1] }}
                        {{ $this->getFormActions()[0] }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Modal Wrapper */
        .lesson-plan-modal-wrapper {
            position: fixed;
            inset: 0;
            z-index: 50;
        }

        .lesson-plan-modal-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            overflow-y: auto;
        }

        .lesson-plan-modal-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 900px;
            width: 100%;
            margin: 2rem auto;
            max-height: calc(100vh - 4rem);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Modal Header */
        .lesson-plan-modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 2px solid #e5e7eb;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            flex-shrink: 0;
        }

        .lesson-plan-modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .lesson-plan-modal-subtitle {
            font-size: 0.875rem;
            margin-top: 0.25rem;
            opacity: 0.9;
        }

        .lesson-plan-modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 8px;
            padding: 0.5rem;
            cursor: pointer;
            color: white;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lesson-plan-modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        /* Modal Body */
        .lesson-plan-modal-body {
            padding: 2rem;
            overflow-y: auto;
            flex: 1;
            background: #f9fafb;
        }

        /* Custom scrollbar */
        .lesson-plan-modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .lesson-plan-modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .lesson-plan-modal-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .lesson-plan-modal-body::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }

        /* Modal Footer */
        .lesson-plan-modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #e5e7eb;
            background: white;
            border-radius: 0 0 12px 12px;
            flex-shrink: 0;
        }

        /* Buttons */
        .lesson-plan-modal-footer button,
        .lesson-plan-modal-footer a {
            padding: 0.75rem 2rem !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            cursor: pointer;
            transition: all 0.2s;
            flex: 1;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .lesson-plan-btn-cancel,
        .lesson-plan-modal-footer button[wire\:click="cancel"],
        .lesson-plan-modal-footer a[href*="index"] {
            background: white !important;
            color: #6b7280 !important;
            border: 2px solid #e5e7eb !important;
        }

        .lesson-plan-btn-cancel:hover,
        .lesson-plan-modal-footer button[wire\:click="cancel"]:hover,
        .lesson-plan-modal-footer a[href*="index"]:hover {
            background: #f9fafb !important;
            border-color: #d1d5db !important;
        }

        .lesson-plan-btn-save,
        .lesson-plan-modal-footer button[type="submit"],
        .lesson-plan-modal-footer button[wire\:click*="create"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            border: none !important;
        }

        .lesson-plan-btn-save:hover,
        .lesson-plan-modal-footer button[type="submit"]:hover,
        .lesson-plan-modal-footer button[wire\:click*="create"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(102, 126, 234, 0.4) !important;
        }

        /* Form Sections Styling */
        .lesson-plan-modal-body .fi-section {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .lesson-plan-modal-body .fi-section-header {
            border-bottom: 2px solid #667eea;
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .lesson-plan-modal-body .fi-section-header-heading {
            color: #667eea;
            font-weight: 600;
        }

        /* Required field asterisks */
        .fi-fo-field-wrp-label .text-danger-600 {
            color: #ef4444;
        }

        /* Hide default Filament page header */
        .fi-page-header {
            display: none !important;
        }

        /* Hide default form actions container */
        .fi-form-actions {
            display: none !important;
        }

        /* RTL Support */
        [dir="rtl"] .lesson-plan-modal-header,
        [dir="rtl"] .lesson-plan-modal-body,
        [dir="rtl"] .lesson-plan-modal-footer {
            text-align: right;
        }

        [dir="rtl"] .lesson-plan-modal-close {
            margin-left: 0;
            margin-right: auto;
        }

        [dir="rtl"] .lesson-plan-modal-footer .flex {
            flex-direction: row-reverse;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .lesson-plan-modal-container {
                max-width: 95%;
                margin: 1rem auto;
                max-height: calc(100vh - 2rem);
            }

            .lesson-plan-modal-header,
            .lesson-plan-modal-body,
            .lesson-plan-modal-footer {
                padding: 1rem;
            }

            .lesson-plan-modal-footer button,
            .lesson-plan-modal-footer a {
                padding: 0.625rem 1rem !important;
                font-size: 0.875rem !important;
            }

            .lesson-plan-modal-title {
                font-size: 1.25rem;
            }

            .lesson-plan-modal-footer .flex {
                flex-direction: column;
            }

            .lesson-plan-modal-footer button,
            .lesson-plan-modal-footer a {
                width: 100%;
            }
        }

        /* Ensure modal appears above everything */
        .lesson-plan-modal-wrapper {
            z-index: 999999 !important;
        }

        /* Smooth transitions */
        [x-cloak] {
            display: none !important;
        }
    </style>

    @push('scripts')
    <script>
        // Prevent body scroll when modal is open
        document.body.style.overflow = 'hidden';

        // Restore body scroll on navigation away
        window.addEventListener('beforeunload', function() {
            document.body.style.overflow = '';
        });

        // Handle escape key to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                @this.call('cancel');
            }
        });
    </script>
    @endpush
</x-filament-panels::page>
