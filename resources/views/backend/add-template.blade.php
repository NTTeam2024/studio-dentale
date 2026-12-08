@extends('layouts.backend')
@section('title', $title)
@section('content')
@if (session('error'))
    <div style="color: red;">
        <p>{{ session('error') }}</p>
    </div>
@endif
<form method="POST" action="{{ isset($template) ? route('admin.updatetemplate', rtrim(base64_encode($template->id), '=')) : route('admin.storetemplate') }}" class="form_auth" id="templateForm">
    @csrf
    <input type="hidden" name="is_encoded" id="is_encoded" value="0">
    <div class="card  h-100">
        <div class="card-body row">
            <div class="col-sm-12 col-lg-9 col-md-12">
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="template_name" class="form-label">Template Name <span class="text-danger">*</span></label>
                            <input type="text" name="template_name" class="form-control" onblur="myFunction()" id="template_name" value="{{ old('template_name', $template->template_name ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="template_url" class="form-label">Template URL <span class="text-danger">*</span></label>
                            <input type="text" name="template_url" class="form-control" id="template_url" value="{{ old('template_url', $template->template_url ?? '') }}" required>
                        </div>
                    </div>
                </div>
                <div class="card-header mb-5">
                    <h4 class="mb-0">File Content</h4>
                </div>
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <div class="form-group mb-4">
                            <label for="code" class="form-label">Code</label>
                            <textarea id="file_code" name="file_code" class="form-control font-monospace" rows="20" style="font-family: monospace; tab-size: 4;">{{ old('file_code', $fileContent ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 col-md-12 mt-3 mt-lg-0">
                <!-- Sidebar info could go here if needed -->
            </div>
        </div>
        @if (session('success'))
            <div style="color: green;">
                <p>{{ session('success') }}</p>
            </div>
        @endif
    </div>
    <div class="page-form-footer">
        <a href="{{ route('admin.template') }}" class="btn btn-outline-danger waves-effect w-md fw-bold"> Cancel </a>
        <button type="submit" class="btn btn-primary waves-effect  w-md fw-bold px-5">Save</button>
    </div>
</form>

<script>
(function() {
    function utf8ToBase64(str) {
        if (!str) return '';
        try {
            var bytes = new TextEncoder().encode(str);
            var binary = '';
            var len = bytes.byteLength;
            var chunkSize = 0x8000;
            for (var i = 0; i < len; i += chunkSize) {
                binary += String.fromCharCode.apply(null, bytes.subarray(i, i + chunkSize));
            }
            return btoa(binary);
        } catch (e) {
            return btoa(unescape(encodeURIComponent(str)));
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('templateForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var codeArea = document.getElementById('file_code');
            var nameInput = document.getElementById('template_name');
            var urlInput = document.getElementById('template_url');
            var submitBtn = form.querySelector('button[type="submit"]');

            if (!nameInput.value.trim() || !urlInput.value.trim()) {
                alert('Please fill in Template Name and Template URL.');
                return false;
            }

            if (window.editor && typeof window.editor.save === 'function') {
                window.editor.save();
            }

            var rawCode = (window.editor && typeof window.editor.getValue === 'function')
                ? window.editor.getValue()
                : (codeArea ? codeArea.value : '');
            var encodedCode = utf8ToBase64(rawCode);

            var tokenEl = form.querySelector('input[name="_token"]');
            var token = tokenEl ? tokenEl.value : '';

            var payload = {
                _token: token,
                template_name: nameInput.value.trim(),
                template_url: urlInput.value.trim(),
                file_code: encodedCode,
                is_encoded: '1'
            };

            var originalText = submitBtn ? submitBtn.innerText : 'Save';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerText = 'Saving...';
            }

            var preloader = document.getElementById('preloader');
            if (preloader) preloader.style.display = 'flex';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    return { ok: res.ok, status: res.status, data: data };
                }).catch(function() {
                    return { ok: res.ok, status: res.status, data: null };
                });
            })
            .then(function(result) {
                if (preloader) preloader.style.display = 'none';

                if (result.ok && result.data && result.data.success) {
                    window.location.href = result.data.redirect || "{{ route('admin.template') }}";
                } else {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerText = originalText;
                    }
                    var msg = (result.data && result.data.message) ? result.data.message : 'Error saving template (HTTP ' + result.status + ')';
                    if (result.data && result.data.errors) {
                        msg += '\n' + Object.values(result.data.errors).flat().join('\n');
                    }
                    alert(msg);
                }
            })
            .catch(function(err) {
                if (preloader) preloader.style.display = 'none';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = originalText;
                }
                alert('Connection error: ' + err.message);
            });

            return false;
        }, true);
    });
})();
</script>
@endsection