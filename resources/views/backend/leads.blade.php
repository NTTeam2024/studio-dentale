@extends('layouts.backend')
@section('title', $title)
@section('content')
<div class="card">
    <div class="card-header">
        <form action="{{ url()->current() }}" method="GET" class="form_auth">
            <div class="row align-items-center g-2">
                <div class="col-md-3 col-lg-3">
                    <input type="search" name="search" class="form-control" placeholder="Search Patient, Email, Phone..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 col-lg-2">
                    <input type="date" name="from_date" class="form-control" title="From Date" value="{{ request('from_date') }}" placeholder="From Date">
                </div>
                <div class="col-md-2 col-lg-2">
                    <input type="date" name="to_date" class="form-control" title="To Date" value="{{ request('to_date') }}" placeholder="To Date">
                </div>
                <div class="col-md-2 col-lg-2">
                    <select name="date_field" class="form-select">
                        <option value="created_at" {{ request('date_field', 'created_at') == 'created_at' ? 'selected' : '' }}>Submitted Date</option>
                        <option value="preferred_date" {{ request('date_field') == 'preferred_date' ? 'selected' : '' }}>Appointment Date</option>
                    </select>
                </div>
                <div class="col-md-3 col-lg-3 text-end d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm"><i data-feather="filter" class="icon-xs me-1"></i> Filter</button>
                    <a href="{{ route('admin.leads') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    <a href="{{ route('admin.leads.export', request()->all()) }}" class="btn btn-success btn-sm"><i data-feather="download" class="icon-xs me-1"></i> Export CSV</a>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive table-card">
            <table class="table text-wrap mt-0 mb-0 table-centered table-hover" id='data_table'>
                <thead class="table-light">
                    <tr>
                        <th>S No.</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Mode</th>
                        <th>Preferred Date</th>
                        <th>Preferred Time</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(request()->segment(2) == $view_url)
                    @php $i = ($alldatas->currentPage() - 1) * $alldatas->perPage() + 1; @endphp
                    @foreach($alldatas as $alldata)
                        <tr>
                            <td>{{ $i }}</td>
                            <td>{{ $alldata->full_name }}</td>
                            <td>{{ $alldata->phone ?? 'N/A' }}</td>
                            <td>{{ $alldata->email ?? 'N/A' }}</td>
                            <td>{{ $alldata->service ?? 'N/A' }}</td>
                            <td>{{ $alldata->mode ?? 'N/A' }}</td>
                            <td>{{ $alldata->preferred_date ? \Carbon\Carbon::parse($alldata->preferred_date)->format('d M, Y') : 'N/A' }}</td>
                            <td>{{ $alldata->preferred_time ? \Carbon\Carbon::parse($alldata->preferred_time)->format('h:i A') : 'N/A' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($alldata->message, 60) ?: 'N/A' }}</td>
                            <td>
                                @if($alldata->status == 2)
                                    <span class="badge bg-success-soft text-success">Actioned</span>
                                @else
                                    <span class="badge bg-warning-soft text-warning">New</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($alldata->created_at)->format('d M, Y (h:i A)') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($alldata->status == 1)
                                        <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="action" onclick="actionFunction({{ $alldata->id }})">
                                            <i data-feather="check" class="icon-xs"></i>
                                            <div id="action" class="d-none"><span>Mark Actioned</span></div>
                                        </a>
                                    @endif
                                    <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="trash" onclick="delFunction({{ $alldata->id }})">
                                        <i data-feather="trash-2" class="icon-xs"></i>
                                        <div id="trash" class="d-none"><span>Delete</span></div>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @php $i++; @endphp
                        @endforeach
                        @elseif(request()->segment(2) == $trash_url)
                            @php $i = ($trashdatas->currentPage() - 1) * $trashdatas->perPage() + 1; @endphp
                            @foreach($trashdatas as $trashdata)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ $trashdata->full_name }}</td>
                                    <td>{{ $trashdata->phone ?? 'N/A' }}</td>
                                    <td>{{ $trashdata->email ?? 'N/A' }}</td>
                                    <td>{{ $trashdata->service ?? 'N/A' }}</td>
                                    <td>{{ $trashdata->mode ?? 'N/A' }}</td>
                                    <td>{{ $trashdata->preferred_date ? \Carbon\Carbon::parse($trashdata->preferred_date)->format('d M, Y') : 'N/A' }}</td>
                                    <td>{{ $trashdata->preferred_time ? \Carbon\Carbon::parse($trashdata->preferred_time)->format('h:i A') : 'N/A' }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($trashdata->message, 60) ?: 'N/A' }}</td>
                                    <td><span class="badge bg-danger-soft text-danger">Trashed</span></td>
                                    <td>{{ \Carbon\Carbon::parse($trashdata->created_at)->format('d M, Y (h:i A)') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="restore" onclick="revFunction({{ $trashdata->id }})">
                                                <i data-feather="corner-up-left" class="icon-xs"></i>
                                                <div id="restore" class="d-none"><span>Restore</span></div>
                                            </a>
                                            <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="ptrash" onclick="pertrFunction({{ $trashdata->id }})">
                                                <i data-feather="trash-2" class="icon-xs"></i>
                                                <div id="ptrash" class="d-none"><span>Permanent Delete</span></div>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @php $i++; @endphp
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="row">
            <div class="col-sm-1">
                <div class="form-group">
                    <form method="GET" id="perPageForm">
                        <select name="per_page" class="form-select shadow-none" onchange="document.getElementById('perPageForm').submit()">
                            @foreach([25, 50, 75, 100] as $value)
                                <option value="{{ $value }}" {{ request('per_page') == $value ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            <div class="col-sm-11">
                @if(request()->segment(2) == $view_url)
                    {{ $alldatas->links('pagination::bootstrap-5') }}
                @elseif(request()->segment(2) == $trash_url)
                    {{ $trashdatas->links('pagination::bootstrap-5') }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
