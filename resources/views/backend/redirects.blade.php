@extends('layouts.backend')
@section('title', $title)
@section('content')

<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <!-- Page header -->
        <div class="border-bottom pb-4 mb-4 d-md-flex align-items-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-1 h2 fw-bold">URL Redirects Manager</h1>
                <p class="mb-0 text-muted">Create and manage 301 / 302 redirects for old or changed page URLs.</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRedirectModal">
                    <i data-feather="plus" class="icon-xs me-1"></i> Add New Redirect
                </button>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header border-bottom-0">
        <form method="GET" action="{{ route('admin.redirects') }}" class="row g-2 align-items-center">
            <div class="col-md-6 col-lg-4">
                <input type="search" name="search" class="form-control" placeholder="Search from or to URL..." value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-secondary">Search</button>
                @if(!empty($search))
                    <a href="{{ route('admin.redirects') }}" class="btn btn-ghost text-danger">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive border-0">
        <table class="table mb-0 text-nowrap table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Source URL (From)</th>
                    <th>Target URL (To)</th>
                    <th>Status Code</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($redirects as $index => $redirect)
                <tr>
                    <td>{{ $redirects->firstItem() + $index }}</td>
                    <td><code class="text-primary">{{ $redirect->from_url }}</code></td>
                    <td><code>{{ $redirect->to_url }}</code></td>
                    <td>
                        <span class="badge {{ $redirect->status_code == 301 ? 'bg-success-soft text-success' : 'bg-warning-soft text-warning' }}">
                            {{ $redirect->status_code }} ({{ $redirect->status_code == 301 ? 'Permanent' : 'Temporary' }})
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.redirects.status', $redirect->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $redirect->status == 1 ? 'btn-success' : 'btn-secondary' }}">
                                {{ $redirect->status == 1 ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-ghost btn-icon btn-sm rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $redirect->id }}">
                                <i data-feather="edit" class="icon-xs"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.redirects.delete', $redirect->id) }}" onsubmit="return confirm('Are you sure you want to delete this redirect rule?');">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-icon btn-sm rounded-circle text-danger">
                                    <i data-feather="trash-2" class="icon-xs"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $redirect->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.redirects.update', $redirect->id) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Redirect Rule</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Source Path (From) <span class="text-danger">*</span></label>
                                                <input type="text" name="from_url" class="form-control" value="{{ $redirect->from_url }}" required>
                                                <small class="text-muted">e.g. <code>/old-services/</code> or <code>/treatments</code></small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Destination URL (To) <span class="text-danger">*</span></label>
                                                <input type="text" name="to_url" class="form-control" value="{{ $redirect->to_url }}" required>
                                                <small class="text-muted">e.g. <code>/dental-implants/</code> or full HTTPS URL</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Redirect Type</label>
                                                <select name="status_code" class="form-select">
                                                    <option value="301" {{ $redirect->status_code == 301 ? 'selected' : '' }}>301 Permanent Redirect</option>
                                                    <option value="302" {{ $redirect->status_code == 302 ? 'selected' : '' }}>302 Temporary Redirect</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No redirect rules found. Click <strong>Add New Redirect</strong> to create one.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($redirects->hasPages())
    <div class="card-footer">
        {{ $redirects->links() }}
    </div>
    @endif
</div>

<!-- Add Redirect Modal -->
<div class="modal fade" id="addRedirectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.redirects.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New URL Redirect</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Source Path (From) <span class="text-danger">*</span></label>
                        <input type="text" name="from_url" class="form-control" placeholder="/old-page" required>
                        <small class="text-muted">Relative URL path to redirect from, e.g. <code>/old-teeth-whitening</code></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Destination URL (To) <span class="text-danger">*</span></label>
                        <input type="text" name="to_url" class="form-control" placeholder="/teeth-whitening/" required>
                        <small class="text-muted">Target page URL, e.g. <code>/teeth-whitening/</code> or full URL</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Redirect Type</label>
                        <select name="status_code" class="form-select">
                            <option value="301" selected>301 Permanent Redirect (Recommended for SEO)</option>
                            <option value="302">302 Temporary Redirect</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Redirect</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
