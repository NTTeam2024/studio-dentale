$(".toggle-password").click(function() {
    $(this).toggleClass("uil-eye uil-eye-slash");
    input = $(this).parent().find("input");
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
  });

  