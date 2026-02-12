@extends('layouts.admin')

@section('content')
<div class="page-header d-print-none mb-4">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col text-center text-md-start">
                <h2 class="page-title mt-3 test-primary text-blue" style="color:#F8F3F0;">
                    <i class="bi bi-person-badge-fill me-2 text-blue"></i> List of Candidates
                </h2>
                <div class="mt-1 mb-2 text-muted">Manage and monitor all candidates participating in the election.</div>
            </div>
            
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <button type="button" class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-add-candidate">
                        <i class="bi bi-plus-lg"></i>
                        <span class="d-none d-md-inline ms-2">Add Candidate</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="myTable" class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th class="w-1">Picture</th>
                            <th style="width: 25%;">Candidate Info</th>
                            <th style="width: 40%;" class="d-none d-lg-table-cell">Vision & Mission</th>
                            <th class="text-center">Votes</th>
                            <th class="w-1 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidates as $c)
                        <tr>
                            <td>
                                @if($c->photo)
                                    <span class="avatar rounded shadow-sm" style="background-image: url({{ asset('storage/' . $c->photo) }}); width: 100px; height: 100px;"></span>
                                @else
                                    <span class="avatar rounded bg-azure-lt" style="width: 100px; height: 100px;">
                                        <i class="bi bi-person-fill fs-1"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-medium text-dark fs-3">{{ $c->name }}</div>
                                <div class="text-muted small mt-1">
                                    <span class="badge bg-azure-lt text-azure">NIM: {{ $c->nim }}</span>
                                </div>
                            </td>
                            <td class="text-muted d-none d-lg-table-cell">
                                <div class="text-wrap">
                                    <div class="mb-1"><strong class="text-dark">Vision:</strong> {{ Str::limit($c->vision, 100) }}</div>
                                    <div><strong class="text-dark">Mission:</strong> {{ Str::limit($c->mission, 100) }}</div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="status status-blue px-3 py-2">
                                    <span class="status-dot status-dot-animated"></span>
                                    <strong>{{ $c->votes_count ?? 0 }}</strong>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-list flex-nowrap justify-content-end">
                                    <button type="button" class="btn btn-icon btn-warning" data-bs-toggle="modal" data-bs-target="#modal-edit-{{ $c->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
<!--                                     
                                    <form action="{{ route('candidate.destroy', $c->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-danger" onclick="return confirm('Delete this candidate?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form> -->
                                    <button type="button" class="btn btn-icon btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCandidateModal" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <div class="modal modal-blur fade" id="deleteCandidateModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-status bg-danger"></div>
                                    <div class="modal-body text-center py-4">
                                        <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
                                        <h3>Are you absolutely sure?</h3>
                                        <div class="text-muted">You are about to <b>delete this candidate data</b></div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="w-100">
                                            <div class="row">
                                                <div class="col">
                                                    <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                                <div class="col">
                                                    <form action="{{ route('candidate.destroy', $c->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger w-100">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">No candidates found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="modal-add-candidate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('candidate.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-light">Add New Candidate</h5>
                    <button type="button" class="btn-close text-light" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vision</label>
                        <textarea name="vision" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mission</label>
                        <textarea name="mission" class="form-control" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Save Candidate</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($candidates as $c)
<div class="modal modal-blur fade" id="modal-edit-{{ $c->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('candidate.update', $c->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Candidate: {{ $c->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label">Current Photo</label>
                            <div class="mb-2">
                                <span class="avatar avatar-xl rounded" style="background-image: url({{ asset('storage/' . $c->photo) }})"></span>
                            </div>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $c->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim') }}">
                                @error('nim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vision</label>
                        <textarea name="vision" class="form-control" rows="3">{{ $c->vision }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mission</label>
                        <textarea name="mission" class="form-control" rows="4">{{ $c->mission }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary ms-auto">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script type="module">
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable({
                "pageLength": 10,
                "responsive": true,
                "dom": '<"d-flex p-3 justify-content-between align-items-center flex-wrap"lf>rt<"d-flex p-3 justify-content-between align-items-center flex-wrap"ip>',
            });
        }
        @if ($errors->any())
            var addModal = new bootstrap.Modal(document.getElementById('modal-add-candidate'));
            addModal.show();
        @endif
    });
</script>
@endsection