////-------------User delete ------------/////
if(current_url == 'users') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/users/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-users') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/users/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(userId) {
      if(confirm('Are you sure you want to permanently delete this user? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/users/delete/' + userId,
               data: {
                  _token: $('meta[name="csrf-token"]').attr('content') // CSRF token zaroor bhejein
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + 'assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete user.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting user.');
               }
         });
      }
   }
}
////-------------Template delete ------------/////
if(current_url == 'template') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/template/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-template') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/template/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(userId) {
      if(confirm('Are you sure you want to permanently delete this template? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/template/delete/' + userId,
               data: {
                  _token: $('meta[name="csrf-token"]').attr('content') // CSRF token zaroor bhejein
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + 'assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete user.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting user.');
               }
         });
      }
   }
}
////-------------Page delete ------------/////
if(current_url == 'pages') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/page/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-pages') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/page/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(userId) {
      if(confirm('Are you sure you want to permanently delete this page? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/page/delete/' + userId,
               data: {
                  _token: $('meta[name="csrf-token"]').attr('content') // CSRF token zaroor bhejein
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + 'assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete user.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting user.');
               }
         });
      }
   }
}
////-------------Category delete ------------/////
if(current_url == 'categories') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/categories/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-categories') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/categories/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(userId) {
      if(confirm('Are you sure you want to permanently delete this category? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/categories/delete/' + userId,
               data: {
                  _token: $('meta[name="csrf-token"]').attr('content') // CSRF token zaroor bhejein
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + 'assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete user.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting user.');
               }
         });
      }
   }
}

////-------------Blog delete ------------/////
if(current_url == 'blogs') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/blog/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-blogs') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/blog/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Restore failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(blogId) {
      if(confirm('Are you sure you want to permanently delete this blog? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/blog/delete/' + blogId,
               data: {
                  id: blogId,
                  _token: $('meta[name="csrf-token"]').attr('content')
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete blog.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting blog.');
               }
         });
      }
   }
}

if(current_url == 'faqs') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/faq/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-faqs') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/faq/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Restore failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(faqId) {
      if(confirm('Are you sure you want to permanently delete this FAQ? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/faq/delete/' + faqId,
               data: {
                  id: faqId,
                  _token: $('meta[name="csrf-token"]').attr('content')
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete FAQ.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting FAQ.');
               }
         });
      }
   }
}

if(current_url == 'smile-transformations') {
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/smile-transformation/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-smile-transformations') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/smile-transformation/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Restore failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(smileId) {
      if(confirm('Are you sure you want to permanently delete this smile transformation? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/smile-transformation/delete/' + smileId,
               data: {
                  id: smileId,
                  _token: $('meta[name="csrf-token"]').attr('content')
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete smile transformation.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting smile transformation.');
               }
         });
      }
   }
}

////-------------Lead actions ------------/////
if(current_url == 'leads') {
   function actionFunction(leadId) {
      $.ajax({
         type: "POST",
         url: site_url + '/lead/status/' + leadId,
         data : {
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Update failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function delFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/lead/trash',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Delete failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
}

if(current_url == 'trash-leads') {
   function revFunction(pageid) {
      $.ajax({
         type: "POST",
         url: site_url + '/lead/recover',
         data : {
            id: pageid,
            _token: $('meta[name="csrf-token"]').attr('content')
         },
         beforeSend: function(){
            $(".card .preloaderremove").remove();
            $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
         },
         success: function(response) {
            if(response.success) {
               location.reload();
            } else {
               $(".card .preloaderremove").remove();
               alert('Restore failed!');
            }
         },
         error: function() {
            $(".card .preloaderremove").remove();
            alert('Something went wrong!');
         }
      });
   }
   function pertrFunction(leadId) {
      if(confirm('Are you sure you want to permanently delete this lead? This action cannot be undone.')) {
         $.ajax({
               type: 'POST',
               url: site_url + '/lead/delete/' + leadId,
               data: {
                  _token: $('meta[name="csrf-token"]').attr('content')
               },
               beforeSend: function(){
                  $(".card .preloaderremove").remove();
                  $(".card").append('<div class="preloaderremove"><div class="preloader"><img src="' + site_url + '/assets/images/loader.svg" class="loader-img" alt="Loader"></div></div>');
               },
               success: function(response) {
                  if(response.success) {
                     $(".card .preloaderremove").remove();
                     location.reload();
                  } else {
                     alert('Failed to delete lead.');
                  }
               },
               error: function() {
                  $(".card .preloaderremove").remove();
                  alert('Error deleting lead.');
               }
         });
      }
   }
}