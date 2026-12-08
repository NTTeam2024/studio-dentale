@extends('layouts.backend')
@section('title', $title)
@section('content')
<div class="card">
    <div class="card-header">
        <form action="{{ url()->current() }}" method="GET" class="form_auth">
            <div class="row justify-content-between align-items-center clearfix">
                <div class="col-md-6 col-sm-12 col-lg-4 col-12">
                    <div class="input-group">
                        <input type="search" id="searchBox_page" name="search" class="form-control" placeholder="Search Patient Name or Content..." value="{{ request('search') }}">
                        <select name="type" class="form-select" onchange="this.form.submit()">
                            <option value="">All Types</option>
                            <option value="text" {{ request('type') == 'text' ? 'selected' : '' }}>Text Reviews</option>
                            <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Video Stories</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 col-lg-8 col-12 text-end">
                    <div class="btn-group me-2" role="group">
                        <a href="{{ route('admin.testimonials') }}" class="btn btn-outline-primary {{ request()->segment(2) == 'testimonials' ? 'active' : '' }}">Active ({{ $allcount }})</a>
                        <a href="{{ route('admin.trashtestimonials') }}" class="btn btn-outline-danger {{ request()->segment(2) == 'trash-testimonials' ? 'active' : '' }}">Trash ({{ $trashcount }})</a>
                    </div>
                    <a href="{{ url('admin/'.$add_url) }}" class="btn btn-primary">Add Testimonial</a>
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
                        <th>Type</th>
                        <th>Patient Name</th>
                        <th>Treatment</th>
                        <th>Rating / Preview</th>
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
                            <td>
                                @if($alldata->type == 'video')
                                    <span class="badge bg-danger"><i data-feather="video" class="icon-xs me-1"></i> Video</span>
                                @else
                                    <span class="badge bg-info"><i data-feather="file-text" class="icon-xs me-1"></i> Text</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $alldata->patient_name }}</strong>
                                @if($alldata->patient_location)
                                    <br><small class="text-muted">{{ $alldata->patient_location }}</small>
                                @endif
                            </td>
                            <td>{{ $alldata->treatment_name ?? ($alldata->post->post_title ?? 'General') }}</td>
                            <td>
                                <div>
                                    <span class="text-warning">
                                        @for($star = 1; $star <= 5; $star++)
                                            {!! $star <= $alldata->rating ? '★' : '☆' !!}
                                        @endfor
                                    </span>
                                </div>
                                @if($alldata->type == 'video' && $alldata->youtube_id)
                                    <small class="text-primary"><i data-feather="youtube" class="icon-xs"></i> {{ $alldata->youtube_id }}</small>
                                @elseif($alldata->content)
                                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ Str::limit($alldata->content, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $alldata->priority }}</td>
                            <td>{{ \Carbon\Carbon::parse($alldata->updated_at)->format('d M, Y (h:i A)') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="{{ url('admin/edit-testimonial/' . rtrim(base64_encode($alldata->id), '=')) }}" class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip" data-template="edit">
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
                            <td>
                                @if($trashdata->type == 'video')
                                    <span class="badge bg-danger">Video</span>
                                @else
                                    <span class="badge bg-info">Text</span>
                                @endif
                            </td>
                            <td><strong>{{ $trashdata->patient_name }}</strong></td>
                            <td>{{ $trashdata->treatment_name ?? 'General' }}</td>
                            <td>{{ Str::limit($trashdata->content ?? $trashdata->video_url, 50) }}</td>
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
        if (confirm('Are you sure you want to move this testimonial to trash?')) {
            $.ajax({
                url: "{{ route('admin.testimonials.trash') }}",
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
            url: "{{ route('admin.testimonials.recover') }}",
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
        if (confirm('Are you sure you want to permanently delete this testimonial?')) {
            $.ajax({
                url: "{{ url('admin/testimonial/delete') }}/" + id,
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
