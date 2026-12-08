@extends('layouts.backend')
@section('title', $title)
@section('content')
<div class="card">
    <div class="card-header">
        <form action="{{ url()->current() }}" method="GET" class="form_auth">
            <div class="row justify-content-between align-items-center clearfix">
                <div class="col-md-6 col-sm-12 col-lg-4 col-12">
                    <div class="form-group position-relative mb-4 mb-lg-0">
                        <input type="search" id="searchBox_page" name="search" class="form-control" placeholder="Search Title or Category..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 col-lg-8 col-12 text-end">
                    <a href="{{ url('admin/'.$add_url) }}" class="btn btn-primary">Add Practice Photo</a>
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
                        <th>Photo</th>
                        <th>Caption / Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Last Modified</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(request()->segment(2) == $view_url)
                    @php $i = ($alldatas->currentPage() - 1) * $alldatas->perPage() + 1; @endphp
                    @foreach($alldatas as $alldata)
                        <tr>
                            <td>{{ $i }}</td>
                            <td><img src="{{ asset($alldata->image) }}" alt="{{ $alldata->title }}" style="width:70px;height:50px;object-fit:cover;border-radius:6px;"></td>
                            <td><strong>{{ $alldata->title ?? 'Untitled Photo' }}</strong></td>
                            <td><span class="badge bg-info">{{ $alldata->category_title }}</span></td>
                            <td>{{ $alldata->priority }}</td>
                            <td>{{ \Carbon\Carbon::parse($alldata->updated_at)->format('d M, Y (h:i A)') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="{{ url('admin/edit-practice-gallery/' . rtrim(base64_encode($alldata->id), '=')) }}" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="edit">
                                        <i data-feather="edit" class="icon-xs"></i>
                                        <div id="edit" class="d-none"><span>Edit</span></div>
                                    </a>
                                    <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="trash" onclick="delFunction({{ $alldata->id }})">
                                        <i data-feather="trash-2" class="icon-xs text-danger"></i>
                                        <div id="trash" class="d-none"><span>Trash</span></div>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @php $i++; @endphp
                        @endforeach
                    @else
                    @php $i = ($trashdatas->currentPage() - 1) * $trashdatas->perPage() + 1; @endphp
                    @foreach($trashdatas as $trashdata)
                        <tr>
                            <td>{{ $i }}</td>
                            <td><img src="{{ asset($trashdata->image) }}" alt="{{ $trashdata->title }}" style="width:70px;height:50px;object-fit:cover;border-radius:6px;"></td>
                            <td><strong>{{ $trashdata->title ?? 'Untitled Photo' }}</strong></td>
                            <td><span class="badge bg-info">{{ $trashdata->category_title }}</span></td>
                            <td>{{ $trashdata->priority }}</td>
                            <td>{{ \Carbon\Carbon::parse($trashdata->updated_at)->format('d M, Y (h:i A)') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="recover" onclick="recoverFunction({{ $trashdata->id }})">
                                        <i data-feather="rotate-ccw" class="icon-xs text-success"></i>
                                        <div id="recover" class="d-none"><span>Recover</span></div>
                                    </a>
                                    <a href="javascript:void(0);" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="permanentDelete" onclick="permanentDeleteFunction({{ $trashdata->id }})">
                                        <i data-feather="trash" class="icon-xs text-danger"></i>
                                        <div id="permanentDelete" class="d-none"><span>Delete Permanently</span></div>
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
        <div class="mt-3">
            @if(request()->segment(2) == $view_url)
                {{ $alldatas->links() }}
            @else
                {{ $trashdatas->links() }}
            @endif
        </div>
    </div>
</div>

<script>
    function delFunction(id) {
        if (confirm('Are you sure you want to move this photo to trash?')) {
            $.ajax({
                url: "{{ route('admin.practicegalleries.trash') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error trashing item');
                    }
                }
            });
        }
    }

    function recoverFunction(id) {
        $.ajax({
            url: "{{ route('admin.practicegalleries.recover') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error recovering item');
                }
            }
        });
    }

    function permanentDeleteFunction(id) {
        if (confirm('Are you sure you want to permanently delete this photo?')) {
            $.ajax({
                url: "{{ url('admin/practice-gallery/delete') }}/" + id,
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error deleting item');
                    }
                }
            });
        }
    }
</script>
@endsection
