<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Recordings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Meeting Recordings</h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                        @forelse ($recordings as $rec)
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
                                    {{-- <form action="{{ route('recordings.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this recording? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="recordID" value="{{ $rec['recordID'] }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash-alt me-1"></i> Delete
                                        </button>
                                    </form> --}}
                                    <!-- #region -->
@if($lesson && $lesson->teacher_id === auth()->user()->id)
<form action="{{ route('deleteRecord') }}" method="POST">
    @csrf
    <input type="hidden" name="recordID" value="{{ $rec['recordID'] }}">
    <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-trash-alt me-1"></i> Delete
    </button>
</form>
@endif



                                    {{-- <a href="{{ route('deleteRecord', ['recordID' => $rec['recordID']]) }}" class="btn btn-sm btn-outline-success">
                                          <i class="fas fa-trash-alt me-1"></i> Delete
                                      </a> --}}
                                @else
                                    <span class="text-muted small">No actions available</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">No recordings found for this meeting.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eJq03XlQ3Z6G8" crossorigin="anonymous"></script>
</body>
</html>
