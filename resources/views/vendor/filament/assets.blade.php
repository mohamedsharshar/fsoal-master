<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    window.addEventListener('record-saved-successfully', () => {
        Swal.fire({
            title: 'تم الحفظ بنجاح 🎉',
            text: 'تم إضافة البيانات بنجاح إلى سجلك.',
            imageUrl: "{{ asset('uploads/images/success.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 250000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('record-updated-successfully', () => {
        Swal.fire({
            title: 'تم التحديث بنجاح 🎉',
            text: 'تم تحديث البيانات بنجاح.',
            imageUrl: "{{ asset('uploads/images/confetti.gif') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 2500000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('record-archived-successfully', () => {
        Swal.fire({
            title: 'تم الأرشفة بنجاح 📁',
            text: 'تمت أرشفة الخطة الدراسية بنجاح.',
            imageUrl: "{{ asset('uploads/images/success.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 2500000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('record-unarchived-successfully', () => {
        Swal.fire({
            title: 'تم إلغاء الأرشفة بنجاح 📂',
            text: 'تم إعادة الخطة الدراسية إلى الحالة المنشورة.',
            imageUrl: "{{ asset('uploads/images/success.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 2500000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('record-deleted-successfully', () => {
        Swal.fire({
            title: 'تم الحذف بنجاح 🗑️',
            text: 'تم حذف الخطة الدراسية بنجاح.',
            imageUrl: "{{ asset('uploads/images/success.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 2500000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('validation-error', (event) => {
        Swal.fire({
            text: event.detail.message || 'حدث خطأ في التحقق من البيانات',
            imageUrl: "{{ asset('uploads/images/validation.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Error',
            showConfirmButton: false,
            timer: 2500000,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.3)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('confirm-save-changes', () => {
        Swal.fire({
            title: 'هل تريد حفظ التغييرات قبل المتابعة؟',
            text: 'يمكنك حفظ التغييرات أو تجاهلها أو إلغاء العملية.',
            imageUrl: "{{ asset('uploads/images/question.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Question',
            showCancelButton: true,
            showDenyButton: true,
            cancelButtonText: 'إلغاء',
            denyButtonText: 'تجاهل التغييرات',
            confirmButtonText: 'حفظ ومتابعة',
            cancelButtonColor: '#6B7280',
            denyButtonColor: '#EF4444',
            confirmButtonColor: '#7C3AED',
            reverseButtons: true,
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.2)
                url("{{ asset('assets/images/confetti.gif') }}")
                center top
                no-repeat
            `,
            customClass: {
                confirmButton: 'custom-confirm-btn',
                denyButton: 'custom-deny-btn',
                cancelButton: 'custom-cancel-btn',
                actions: 'custom-actions-row'
            },
            buttonsStyling: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('saveChanges');
            } else if (result.isDenied) {
                Livewire.dispatch('discardChanges');
                Swal.fire({
                    title: 'تم تجاهل التغييرات',
                    icon: 'info',
                    showConfirmButton: false,
                    timer: 1500,
                    background: '#fff',
                    showClass: {
                        popup: 'animate__animated animate__fadeIn'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOut'
                    }
                });
            }
        });
    });

    window.addEventListener('need_at_least_one_question_selected', () => {
        Swal.fire({
            text: "@lang('ms_lang.you_need_at_least_one_question')",
            // text: 'يمكنك حفظ التغييرات أو تجاهلها أو إلغاء العملية.',
            imageUrl: "{{ asset('uploads/images/man-question-mark.png') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Success',
            showConfirmButton: false,
            timer: 250000,
            background: '#fff',
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });

    window.addEventListener('transaction_success', () => {
        Swal.fire({
            title: '@lang('ms_lang.transaction_done_successfully')',
            // text: 'اختر الوجهة التي تريد الانتقال إليها.',
            imageUrl: "{{ asset('uploads/images/receipt.gif') }}",
            imageWidth: 150,
            imageHeight: 150,
            imageAlt: 'Question',
            // showCancelButton: true,
            showDenyButton: true,
            showConfirmButton: true,
            // cancelButtonText: 'إلغاء',
            confirmButtonText: '@lang('ms_lang.back_to_wallet')',
            denyButtonText: '@lang('ms_lang.home')',
            cancelButtonColor: '#6B7280',
            denyButtonColor: '#EF4444',
            confirmButtonColor: '#7C3AED',
            reverseButtons: true,
            background: '#fff',
            customClass: {
                confirmButton: 'custom-confirm-btn',
                denyButton: 'custom-deny-btn',
                cancelButton: 'custom-cancel-btn',
                actions: 'custom-actions-row'
            },
            buttonsStyling: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // redirect to first URL
                window.location.href = "{{ url('/teacher/my-wallet') }}";
            } else if (result.isDenied) {
                // redirect to second URL
                window.location.href = "{{ url('/teacher') }}";
            }
        });
    });
    window.addEventListener('transaction_success_dynamic', (event) => {
        const data = event.detail[0];
        console.log(event, event.detail[0]);

        Swal.fire({
            title: data.title || 'Notification',
            text: data.text || '',
            imageUrl: data.image || '{{ asset('uploads/images/default.png') }}',
            imageWidth: data.imageWidth || 150,
            imageHeight: data.imageHeight || 150,
            imageAlt: data.imageAlt || 'Alert',
            showDenyButton: !!data.denyButtonText,
            showConfirmButton: !!data.confirmButtonText,
            confirmButtonText: data.confirmButtonText || 'OK',
            denyButtonText: data.denyButtonText || 'Cancel',
            confirmButtonColor: data.confirmButtonColor || '#7C3AED',
            denyButtonColor: data.denyButtonColor || '#EF4444',
            reverseButtons: true,
            background: '#fff',
            customClass: {
                confirmButton: 'custom-confirm-btn',
                denyButton: 'custom-deny-btn',
                cancelButton: 'custom-cancel-btn',
                actions: 'custom-actions-row',
            },
            buttonsStyling: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            },
        }).then((result) => {
            if (result.isConfirmed && data.confirmUrl) {
                window.location.href = data.confirmUrl;
            } else if (result.isDenied && data.denyUrl) {
                window.location.href = data.denyUrl;
            }
        });

    });

    window.addEventListener('no-actions-modal-dynamic', () => {
        const data = event.detail[0];
        console.log(event, event.detail[0]);

        Swal.fire({
            title: data.title || 'Notification',
            text: data.text || '',
            imageUrl: data.image || '{{ asset('uploads/images/default.png') }}',
            imageWidth: data.imageWidth || 150,
            imageHeight: data.imageHeight || 150,
            imageAlt: data.imageAlt || 'Alert',
            showConfirmButton: false,
            timer: 250000,
            background: '#fff',
            customClass: {
                popup: 'swal2-animate-success-custom',
            },
        });
    });
</script>



@if (isset($data))
    <script>
        window.filamentData = @js($data)
    </script>
@endif

@foreach ($assets as $asset)
    @if (!$asset->isLoadedOnRequest())
        {{ $asset->getHtml() }}
    @endif
@endforeach
<link rel="preload" href="{{ asset('uploads/images/delete.png') }}" as="image">
<link rel="preload" href="{{ asset('uploads/images/success.png') }}" as="image">
<style>
    :root {
        @foreach ($cssVariables ?? [] as $cssVariableName => $cssVariableValue)
            --{{ $cssVariableName }}: {{ $cssVariableValue }};
        @endforeach
    }

    .custom-confirm-btn {
        background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%) !important;
        color: white !important;
        border: none !important;
        padding: 12px !important;
        border-radius: 12px !important;
        font-weight: 600 !important;
    }

    .custom-deny-btn {
        background-color: white !important;
        color: #7C3AED !important;
        border: 2px solid #7C3AED !important;
        padding: 12px !important;
        border-radius: 12px !important;
    }

    .custom-cancel-btn {
        background-color: #F9FAFB !important;
        color: #7C3AED !important;
        border: 1px solid #E5E7EB !important;
        padding: 12px !important;
        border-radius: 12px !important;
    }

    .custom-actions-row {
        gap: 12px !important;
        flex-direction: row-reverse !important;
        justify-content: center !important;
    }
</style>
