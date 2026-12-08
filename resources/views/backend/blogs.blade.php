@extends('layouts.backend')
@section('title', $title)
@section('content')
<div class="card">
    <div class="card-header">
        <form action="{{ url()->current() }}" method="GET" class="form_auth">
            <div class="row justify-content-between align-items-center clearfix">
                <div class="col-md-12 col-sm-12 col-lg-2 col-12">
                    <div class="form-group position-relative mb-4 mb-lg-0">
                        <input type="search" id="searchBox_page" name="search" class="form-control" placeholder="Search Blog..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-12 col-sm-12 col-lg-10 col-12">
                    <div class="form-group btn_group float-end">
                        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                            <a href="{{ url('admin/'.$add_url) }}" class="btn btn-primary-soft d-block w-100">Add Blog</a>
                            <div class="btn-group" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn btn-primary-soft dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                    <a class="dropdown-item" href="#"><i class="bi bi-file-earmark-excel"></i> Export CSV</a>
                                    <a class="dropdown-item" href="#"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <th>Title</th>
                        <th>URL</th>
                        <th>Publish Date</th>
                        <th>Template</th>
                        <th>Last Modify</th>
                        <th>User</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(request()->segment(2) == $view_url)
                    @php $i = ($alldatas->currentPage() - 1) * $alldatas->perPage() + 1; @endphp
                    @foreach($alldatas as $alldata)
                        <tr>
                            <td>{{ $i }}</td>
                            <td>{{ $alldata->post_title }}</td>
                            <td><a href="{{ site_url($alldata->post_url) }}" target="_blank">View Page</a></td>
                            <td>
                                {{ \Carbon\Carbon::parse($alldata->created_at)->format('d M, Y (h:i A)') }}
                            </td>
                            <td>{{ optional(\App\Models\Template::find($alldata->template))->template_name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($alldata->updated_at)->format('d M, Y (h:i A)') }}</td>
                            <td>{{ $alldata->uploader ? $alldata->uploader->name : 'Unknown' }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="{{ url('admin/edit-blog/' . rtrim(base64_encode($alldata->id), '=')) }}" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="edit">
                                        <i data-feather="edit" class="icon-xs"></i>
                                        <div id="edit" class="d-none"><span>Edit</span></div>
                                    </a>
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
                                    <td>{{ $trashdata->post_title }}</td>
                                    <td><a href="{{ site_url($trashdata->post_url) }}" target="_blank">View Page</a></td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($trashdata->created_at)->format('d M, Y (h:i A)') }}
                                    </td>
                                    <td>{{ optional(\App\Models\Template::find($trashdata->template))->template_name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($trashdata->updated_at)->format('d M, Y (h:i A)') }}</td>
                                    <td>{{ $trashdata->uploader ? $trashdata->uploader->name : 'Unknown' }}</td>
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