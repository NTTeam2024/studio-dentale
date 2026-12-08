@if (request()->segment(2) == 'add-template' || request()->segment(2) == 'edit-template')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.63.0/codemirror.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.63.0/theme/material.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.63.0/codemirror.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.63.0/mode/clike/clike.js"></script>
<script>
  if (document.getElementById("file_code")) {
    window.editor = CodeMirror.fromTextArea(document.getElementById("file_code"), {
      lineNumbers: true,
      theme: "material",
      lineWrapping: true,
    });
  }
</script>
<style>
  .CodeMirror {
    height: 700px;
  }
</style>
<script>
   function myFunction() {
       var x = document.getElementById("template_name"); 
       var y = document.getElementById("template_url"); 
       var myval =x.value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g,'');
       y.value =myval.replace(/\s+/g, '-').toLowerCase();
    }
</script>
@endif

@if (request()->segment(2) == 'add-page' || request()->segment(2) == 'edit-page' || request()->segment(2) == 'add-categories' || request()->segment(2) == 'edit-categories'|| request()->segment(2) == 'add-blog' || request()->segment(2) == 'edit-blog' || request()->segment(2) == 'add-newsletter' || request()->segment(2) == 'edit-newsletter' || request()->segment(2) == 'add-job' || request()->segment(2) == 'edit-job')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.0.0/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '.tinymce', // Change this if your textarea has a different ID
        setup: function (editor) {
            editor.on('change keyup', function () {
                editor.save();
            });
        },
        plugins: 'anchor fullscreen  autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount code',
        toolbar: "undo redo | blocks fontsizeinput fontsizeselect styleselect | fontselect | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | code | fullscreen ",
        font_formats: "Andale Mono=andale mono,times; Arial=arial,helvetica,sans-serif; Arial Black=arial black,avant garde; Book Antiqua=book antiqua,palatino; Comic Sans MS=comic sans ms,sans-serif; Courier New=courier new,courier; Georgia=georgia,palatino; Helvetica=helvetica; Impact=impact,chicago; Anton=Anton; Roboto=Roboto; Glacial Indifference=Glacial Indifference; Symbol=symbol; Tahoma=tahoma,arial,helvetica,sans-serif; Terminal=terminal,monaco; Times New Roman=times new roman,times; Trebuchet MS=trebuchet ms,geneva; Verdana=verdana,geneva; Webdings=webdings; Wingdings=wingdings,zapf dingbats",
        fontsize_formats: "8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt 72pt",
        content_style: "@import url('https://fonts.googleapis.com/css2?family=Anton&family=Roboto:wght@100..900&display=swap'); @import url('https://fonts.cdnfonts.com/css/glacial-indifference-2');",
        automatic_uploads: true,
        height: 500,
        file_picker_types: 'image file media',
        menubar: false,
        branding: false,
        images_upload_handler: function (blobInfo) {
            return new Promise(function (resolve, reject) {
                var formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                fetch('{{ route("admin.editor.upload-image") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                })
                    .then(function (res) { return res.json(); })
                    .then(function (json) {
                        if (json.location) {
                            resolve(json.location);
                        } else {
                            reject('Image upload failed.');
                        }
                    })
                    .catch(function () { reject('Image upload failed.'); });
            });
        },
    });
</script>
<script>
   function myFunction() {
       var x = document.getElementById("post_title"); 
       var y = document.getElementById("post_url"); 
       var myval =x.value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g,'');
       y.value =myval.replace(/\s+/g, '-').toLowerCase();
    }
</script>
@endif


@if (request()->segment(2) == 'add-page' || request()->segment(2) == 'edit-page')
<script>
   function mySlug() {
    var x = document.getElementById("post_title"); 
    var y = document.getElementById("post_url"); 
    var myval =x.value.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g,'');
    y.value =myval.replace(/\s+/g, '-').toLowerCase();
}
</script>
<script>
    function toggleMenuPriority() {
        const isMenu = document.querySelector('input[name="is_menu"]:checked').value;
        const menuPriorityGroup = document.getElementById('menuPriorityGroup');
        const priorityInput = document.getElementById('priority');
        if (isMenu === '1') {
            menuPriorityGroup.style.display = 'block';
            priorityInput.disabled = false;
            if (!priorityInput.value || parseInt(priorityInput.value, 10) < 1) {
                priorityInput.value = 1; // set a valid default
            }
        } else {
            menuPriorityGroup.style.display = 'none';
            // Disable and clear to avoid browser validation on hidden field
            priorityInput.disabled = true;
            priorityInput.value = '';
        }
    }

    document.querySelectorAll('input[name="is_menu"]').forEach(function(radio) {
        radio.addEventListener('change', toggleMenuPriority);
    });

    // Initial check on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleMenuPriority();
    });
</script>
@endif
