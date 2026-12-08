// ______________ PAGE LOADING

$(window).on('load', function() {
  let progress = 0;
  const intervalTime = 50;
  const increment = 2;

  const interval = setInterval(function() {
      if (progress >= 100) {
          clearInterval(interval);
          $('.loader-bar').delay(300).fadeOut(400);
      } else {
          progress += increment;
          $('.loader-progress').css('width', progress + '%');
      }
  }, intervalTime);
});

$(document).ready(function() {
  var url = window.location.href;
  // Add 'active' class to the nav-link matching the current URL
  $('.navbar-nav li a[href="' + url + '"]').addClass('active');
  $('.navbar-nav li a').filter(function() {
      return this.href === url;
  }).addClass('active');

  // Loop through all divs with class 'collapse'
  $('.collapse').each(function() {
      // Check if any child '.nav-link' has the 'active' class
      if ($(this).find('.nav-link.active').length > 0) {
          // Add the 'show' class to the current div
          $(this).addClass('show');
      }
  });

});




// selectpicker jquery

$('.selectpicker').selectpicker();

// Date picker


$('#event_time').datetimepicker({
  datepicker: false,
  format: 'H:i'

});
$('#timepicker_open').click(function() {
  $('#event_time').datetimepicker('show');
});

$('#event_date').datetimepicker({
  timepicker: false,
  format: 'd/M/Y',
  // minDate: 0
});
$('#datepicker_open').click(function() {
  $('#event_date').datetimepicker('show');
});

$('#form_date').datetimepicker({
  timepicker: false,
  format: 'd/M/Y',
  maxDate: 0
});
$('#datepicker_open').click(function() {
  $('#form_date').datetimepicker('show');
});

$('#to_date').datetimepicker({
  timepicker: false,
  format: 'd/M/Y',
  maxDate: 0
});

$('#datepicker_to_open').click(function() {
  $('#to_date').datetimepicker('show');
});



$('#blog_date_time').datetimepicker({
  // value: new Date(),
  step: 15,
  closeOnDateSelect: true,
  format: 'd/M/Y H:i',
});
$('#datepicker_open').click(function() {
  $('#blog_date_time').datetimepicker('show');
});



$(document).ready(function() {
  var table = $('#blogs_table').DataTable({
      paging: false,
      searching: false,
      info: false
  });

  $('#customSearch').on('keyup', function() {
      table.search(this.value).draw();
  });

});


$(document).ready(function() {
  $('#enabled').on('change', function() {
      $('#apiform').toggle(this.checked);
  });

  function generateApiKey() {
      const length = 40;
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      let apiKey = '';
      for (let i = 0; i < length; i++) {
          apiKey += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      return apiKey;
  }

  $('.api-key').val(generateApiKey());

  $('.regentrate-api').on('click', function() {
      $('.api-key').val(generateApiKey());
      alert("Are you sure you want to refresh API key?");
  });

  $('.copy-api').on('click', function() {
      const apiKeyInput = $('.api-key');
      apiKeyInput.select();
      navigator.clipboard.writeText(apiKeyInput.val())
          .then(() => {
                $.toast({
                  heading: 'API Key copied to clipboard!',
                  bgColor: '#dffcf0',
                  textColor: '#172b4d',
                  loader: false,
                  hideAfter: 2500,
                  position: 'top-center',
              });

              // Update button to show "copied" state
              const copyButton = $('.copy-api');
              copyButton.html('<i class="uil uil-check-circle icon-color fs-3"></i>');
              copyButton.addClass('copied');

              // Reset button after 2 seconds
              setTimeout(() => {
                  copyButton.html('<i class="uil uil-copy icon-color fs-3"></i>');
                  copyButton.removeClass('copied');
              }, 2000);
          })
          .catch(() => {
              // Failure: Show failure toast
              $.toast({
                  heading: 'Failed to copy API Key.',
                  bgColor: '#fbd8d8',
                  textColor: '#172b4d',
                  loader: false,
                  position: 'top-center',
              });
          });
  });



  $('.repeater').repeater({
    isFirstItemUndeletable: true,
    show: function() {
        var repeaterItems = $("div[data-repeater-item]");
        if (repeaterItems.length < 5) {
           $(this).slideDown();
                  } else {
            alert('Maximum limit exceeded. You cannot add more than 3 items.');
        }
    },
    hide: function(deleteElement) {
        if (confirm('Are you sure you want to delete this element?')) {
            $(this).slideUp(deleteElement);
        }
    },
});

});




$(document).ready(function() {

  var dataTable = $('#data_table').DataTable({
      dom: 'Bfrtip',
      paging: false,
      lengthMenu: [10, 20, 40, 60, 100],
      info: false,
      language: {
          zeroRecords: `
          <div style="no-result-found">
              <img src="/backend/images/no-result-found.svg" class="img-fluid" style="width: 300px; height: 250px; object-fit: contain;" alt="No Records Found">
              <h4 class="fw-bold mb-0">No results found</h4>
              <p>Please try again with a different keyword or filter.</p>
          </div>
      `,
      },
      buttons: [{
          extend: 'csvHtml5',
          text: 'Export CSV',
          className: 'd-none',
          exportOptions: {

          }
      }],
      dom: "<'row d-flex justify-content-between'<'col-sm-12'tr>>" +
          "<'row d-flex justify-content-between'<'col-sm-4 col-6'l><'col-sm-8 col-6'p>>",
  });

  function filterTable() {
      var searchTerm = $('#searchBox').val();
      dataTable.search(searchTerm).draw();

      if (statusTerm) {
          dataTable.column(5).search('^' + statusTerm + '$', true, false).draw();
      } else {
          dataTable.column(5).search('').draw();
      }
  }

  $('#searchBox').on('keyup', function() {
      filterTable();
  });


});




// profile upload jquery

const $fileInput = $('.file-input');
const $preview = $('#preview');

$fileInput.on('change', function(e) {
  const file = e.target.files[0];
  if (file) {
      const url = URL.createObjectURL(file);
      $preview.attr('src', url).show();
      $cameraIcon.hide();
  }
});


// password regenrate
$(".toggle-password").click(function() {
  $(this).toggleClass("uil-eye uil-eye-slash");
  input = $(this).parent().find("input");
  if (input.attr("type") == "password") {
      input.attr("type", "text");
  } else {
      input.attr("type", "password");
  }
});

$('.toggle-regenrate').click(function() {
  $(this).addClass("spin_icon");

  const passwordField = $('#password');
  const confirmPasswordField = $('#confirmpassword');
  const newPassword = generatePassword(12);
  passwordField.val(newPassword);
  confirmPasswordField.val(newPassword);
  // alert('A new password has been generated: ' + newPassword);
  new Notify({
      status: 'success',
      title: 'A new password has been generated successfuly',
      text: '',
      effect: 'fade',
      speed: 300,
      customClass: '',
      customIcon: '',
      showIcon: true,
      showCloseButton: true,
      autoclose: true,
      autotimeout: 2000,
      gap: 20,
      distance: 20,
      type: 3,
      position: 'right top'
  });

  function generatePassword(length) {
      const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]:;?><,./-=";
      let password = "";
      for (let i = 0, n = charset.length; i < length; ++i) {
          password += charset.charAt(Math.floor(Math.random() * n));
      }
      return password;
  }
  setTimeout(function() {
      $('.toggle-regenrate').removeClass("spin_icon");
  }, 2500);


});





$(document).ready(function() {
  // Toggle tree items
  $('.toggle-icon').click(function() {
      const $item = $(this).closest('.tree-item');
      $item.toggleClass('collapsed');
      $(this).html($item.hasClass('collapsed') ? 
          '<i class="bi bi-caret-right-fill"></i>' : 
          '<i class="bi bi-caret-down-fill"></i>'
      );
  });

  // Handle checkbox hierarchy
  $('.form-check-input').change(function() {
      const $item = $(this).closest('.tree-item');
      const checked = $(this).prop('checked');

      // Check/uncheck all children
      $item.find('.form-check-input').prop('checked', checked);

      // Update parent checkboxes
      updateParentCheckboxes($item);
  });

  function updateParentCheckboxes($item) {
      const $parent = $item.parent().closest('.tree-item');
      if ($parent.length) {
          const $parentCheckbox = $parent.find('> .form-check > .form-check-input');
          const $siblings = $parent.find('> ul > .tree-item > .form-check > .form-check-input');
          const allChecked = $siblings.length === $siblings.filter(':checked').length;
          
          $parentCheckbox.prop('checked', allChecked);
          updateParentCheckboxes($parent);
      }
  }
});

// Img preview jquery

$("#file-upload").change(function() {
  const file = this.files[0];
  const fileName = file ? file.name : "No file chosen";
  $("#file-name").text(fileName);

  // Check if the selected file is an image
  if (file && file.type.startsWith("image/")) {
      const reader = new FileReader();
      reader.onload = function(e) {
          $("#file-preview").attr("src", e.target.result).fadeIn();
      };
      reader.readAsDataURL(file);
  } else {
      $("#file-preview").fadeOut();
  }
});
