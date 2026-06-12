

<div>
  <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 0.75rem;
        }
        .card-header {
            background-color: #007bff;
            color: white;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .form-control {
            border-radius: 0.5rem;
        }
        .btn-primary {
            border-radius: 0.5rem;
        }
        .text-danger {
            font-size: 0.875em;
        }
    </style>


    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8">
                @if (session()->has('success'))
                    <div class="alert alert-success text-center" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger text-center" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-sm-9">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="mb-0">اعادة تعيين كلمة مرور جديدة</h3>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="send">
                            <div class="form-floating mb-3">
                                <input
                                    wire:model.live="emailOrPhone"
                                    type="text"
                                    class="form-control @error('emailOrPhone') is-invalid @enderror"
                                    id="emailOrPhone"
                                    placeholder="البريد الإلكتروني أو رقم الهاتف"
                                    required
                                    autocomplete="username"
                                >
                                <label for="emailOrPhone">البريد الإلكتروني أو رقم الهاتف</label>
                                @error('emailOrPhone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Display remaining attempts --}}
                            @if ($count > 0)
                                <div class="text-muted text-center mb-3">
                                    عدد المحاولات المتبقية: {{ $count }}
                                </div>
                            @endif

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    ارسال
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    {{-- @livewireScripts --}}
    {{-- <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('show-success-modal', () => {
                var myModal = new bootstrap.Modal(document.getElementById('myModal_1'));
                myModal.show();
            });
        });
    </script> --}}
  </div>
