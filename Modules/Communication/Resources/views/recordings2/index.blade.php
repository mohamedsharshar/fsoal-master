@extends('communication::layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Recordings List</h2>
        @if(!empty($recordings))
            <div class="badge bg-primary rounded-pill">
                {{ count($recordings) }} recording(s) found
            </div>
        @endif
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <h5 class="alert-heading">Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <h5 class="alert-heading">Success!</h5>
            {{ session('success') }}
        </div>
    @endif

    @if (empty($recordings))
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-video-slash fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No recordings found</h4>
                <p class="text-muted">There are no recordings available for this meeting.</p>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 30%">Recording Name</th>
                            <th style="width: 40%">Details</th>
                            <th style="width: 30%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recordings as $rec)
                        <tr>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-video me-2 text-primary"></i>
                                    <span>{{ $rec['name'] ?? 'Untitled Recording' }}</span>
                                </div>
                            </td>
                            <td class="align-middle">
                                @if (!empty($rec['url']))
                                    <div class="d-flex align-items-center">
                                        <a href="{{ $rec['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                            <i class="fas fa-play me-1"></i> Play
                                        </a>
                                        @if(!empty($rec['duration']))
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $rec['duration'] }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-danger">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        Recording URL not available
                                    </span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if (!empty($rec['recordID']))
                                    <form action="{{ route('recordings.delete') }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="recordID" value="{{ $rec['recordID'] }}">
                                        <button type="button" 
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete(this.form)">
                                            <i class="fas fa-trash-alt me-1"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">No actions available</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    .badge.bg-light {
        border: 1px solid #dee2e6;
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmDelete(form) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Enable Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush