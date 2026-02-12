@extends('layouts.admin')

@section('content')
<div class="page-header d-print-none mb-4">
    <div class="container-fluid">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-auto text-center text-md-start">
                <h1 class="page-title justify-content-center justify-content-md-start" style="color:#014BAA;">
                    <i class="bi bi-people-fill me-2"></i> Voter Management
                </h1>
                <div class="text-muted mt-1">
                    Manage the voter list, import CSV, and generate secure tokens.
                </div>
            </div>

            <div class="col-12 col-md-auto ms-auto">
                <div class="btn-list justify-content-center justify-content-md-end">
                    
                    <button class="btn " data-bs-toggle="modal" data-bs-target="#importModal" title="Import CSV">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <path d="M7 9l5 -5l5 5" />
                            <path d="M12 4l0 12" />
                        </svg>Import CSV
                    </button>
                    
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateTokenModal" title="Generate Tokens">
                        <i class="bi bi-key"></i>
                        <span class="d-none d-md-inline ms-1">Generate Tokens</span>
                    </button>

                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllModal" title="Delete All Data">
                        <i class="bi bi-trash-fill"></i>
                        <span class="d-none d-md-inline ms-1">Delete All</span>
                    </button>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="myTable" class="table table-vcenter card-table">
                    <thead>
                        <tr class="fw-bold">
                            <th class="w-1">Num</th>
                            <th>NIM</th>
                            <th>Name</th>
                            <th>Token</th>
                            <th class="text-center">Status</th>
                            <th class="w-1 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($voters as $index => $v)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $v->nim }}</td>
                            <td>{{ $v->name }}</td>
                            <td><code class="badge bg-red-lt text-red-lt-fg">{{ $v->token ?? '-' }}</code></td>
                            <td class="text-center">
                                @if($v->has_voted)
                                    <span class="badge bg-teal-lt text-teal-lt-fg">Has Voted</span>
                                @else
                                    <span class="badge bg-yellow-lt text-yellow-lt-fg">Not Yet Voted</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <!-- <form action="{{ route('voters.delete', $v->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE') 
                                    <button class="btn btn-sm btn-icon btn-danger" type="submit" onclick="return confirm('Hapus voter ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form> -->
                                <button type="button" class="btn btn-sm btn-icon btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </td>
                        </tr>
                        <div class="modal modal-blur fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-status bg-danger"></div>
                                    <div class="modal-body text-center py-4">
                                        <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
                                        <h3>Are you absolutely sure?</h3>
                                        <div class="text-muted">You are about to <b>delete this voter data</b>. This action is permanent and cannot be recovered.</div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="w-100">
                                            <div class="row">
                                                <div class="col">
                                                    <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                                <div class="col">
                                                    <form action="{{ route('voters.delete', $v->id) }}" method="POST" class="d-inline">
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
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data pemilih.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="importModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Student Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('voters.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Choose Excel/CSV File</label>
                        <input type="file" name="file" class="form-control" required>
                        <div class="form-text mt-2 text-info">
                            Column format: <strong>nim, name</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn ms-auto text-light" style="background-color:#076c44;">Import Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="generateTokenModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-status bg-primary"></div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-shield-lock fs-1 text-primary mb-2"></i>
                <h3>Generate Security Tokens?</h3>
                <div class="text-muted">This will create unique tokens for voters who don't have one. This process cannot be undone.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <form action="{{ route('voters.generate-tokens') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Generate Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="deleteAllModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
                <h3>Are you absolutely sure?</h3>
                <div class="text-muted">You are about to <b>delete all voter data</b>. This action is permanent and cannot be recovered.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <form action="{{ route('voters.deleteAll') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Delete All</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script type="module">
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable({
                "pageLength": 10,
                "responsive": true,
                "dom": '<"d-flex p-3 justify-content-between align-items-center flex-wrap"lf>rt<"d-flex p-3 justify-content-between align-items-center flex-wrap"ip>',
            });
        }
    });
</script>
@endsection