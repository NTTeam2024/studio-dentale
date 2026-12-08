<div class="card mb-4">
    <div class="card-header">
        <h4 class="mb-0">SEO Information</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" id="meta_title" value="{{ old('meta_title', $post->details->meta_title ?? '') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control" id="meta_keywords" value="{{ old('meta_keywords', $post->details->meta_keywords ?? '') }}">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-4">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" id="meta_description" rows="3">{{ old('meta_description', $post->details->meta_description ?? '') }}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-4">
                    <label for="custom_schema" class="form-label">Custom Schema / Structured Data (JSON-LD)</label>
                    <textarea name="custom_schema" class="form-control font-monospace" id="custom_schema" rows="6" placeholder="Paste custom JSON-LD schema (e.g. &lt;script type=&quot;application/ld+json&quot;&gt;...&lt;/script&gt;)">{{ old('custom_schema', $post->details->custom_schema ?? ($post->custom_schema ?? '')) }}</textarea>
                    <small class="text-muted">Add custom schema for this item manually (e.g. Treatment Procedure Schema, Video Schema, Review Schema, FAQ Schema).</small>
                </div>
            </div>
        </div>
    </div>
</div>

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

    function encodeCustomSchema() {
        var schemaArea = document.getElementById('custom_schema');
        if (schemaArea && schemaArea.value && schemaArea.value.trim() !== '' && !schemaArea.value.startsWith('B64:')) {
            schemaArea.value = 'B64:' + utf8ToBase64(schemaArea.value);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var forms = document.querySelectorAll('form');
        forms.forEach(function(form) {
            form.addEventListener('submit', encodeCustomSchema, true);
            form.addEventListener('submit', encodeCustomSchema, false);
            if (window.jQuery) {
                $(form).on('submit', encodeCustomSchema);
            }
            var btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.addEventListener('click', encodeCustomSchema, true);
            }
        });
    });
})();
</script>
