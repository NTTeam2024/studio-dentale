<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\PostController;

Route::get('/admin/login', function () {
    return view('backend.login');
})->middleware('guest')->name('login');

Route::post('/admin/login', [AuthController::class , 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::post('/admin/logout', [AuthController::class , 'logout'])->name('logout');

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [DashboardController::class , 'index'])->name('admin.dashboard');
    /*---------------TinyMCE Inline Content Image Upload------------------*/
    Route::post('/editor-upload-image', [PostController::class , 'uploadEditorImage'])->name('admin.editor.upload-image');
    /*---------------User Management Routes------------------*/
    Route::get('/users', [DashboardController::class , 'users'])->name('admin.users');
    Route::get('/trash-users', [DashboardController::class , 'trashusers'])->name('admin.trashusers');
    Route::get('/add-user', [DashboardController::class , 'addusers'])->name('admin.addusers');
    Route::post('/add-user', [AuthController::class , 'storeUser'])->name('admin.storeuser');
    Route::get('/edit-user/{id}', [DashboardController::class , 'editUser'])->name('admin.edituser');
    Route::post('/update-user/{id}', [AuthController::class , 'updateUser'])->name('admin.updateuser');
    Route::post('/users/trash', [AuthController::class , 'trashUser'])->name('admin.users.trash');
    Route::post('/users/recover', [AuthController::class , 'recoverUser'])->name('admin.users.recover');
    Route::post('/users/delete/{id}', [AuthController::class , 'deleteUser'])->name('admin.users.delete');
    /*---------------Template Routes------------------*/
    Route::get('/template', [DashboardController::class , 'templates'])->name('admin.template');
    Route::get('/trash-template', [DashboardController::class , 'trashtemplates'])->name('admin.trashtemplate');
    Route::get('/add-template', [DashboardController::class , 'addtemplates'])->name('admin.addtemplates');
    Route::post('/add-template', [PostController::class , 'storeTemplate'])->name('admin.storetemplate');
    Route::get('/edit-template/{id}', [DashboardController::class , 'editTemplate'])->name('admin.edittemplate');
    Route::post('/update-template/{id}', [PostController::class , 'updateTemplate'])->name('admin.updatetemplate');
    Route::post('/template/trash', [PostController::class , 'trashTemplate'])->name('admin.template.trash');
    Route::post('/template/recover', [PostController::class , 'recoverTemplate'])->name('admin.template.recover');
    Route::post('/template/delete/{id}', [PostController::class , 'deleteTemplate'])->name('admin.template.delete');
    /*---------------Page Management Routes------------------*/
    Route::get('/pages', [DashboardController::class , 'pages'])->name('admin.pages');
    Route::get('/trash-pages', [DashboardController::class , 'trashpages'])->name('admin.trashpages');
    Route::get('/add-page', [DashboardController::class , 'addpages'])->name('admin.addpages');
    Route::post('/add-page', [PostController::class , 'storePages'])->name('admin.storepages');
    Route::get('/edit-page/{id}', [DashboardController::class , 'editPages'])->name('admin.editpages');
    Route::post('/update-page/{id}', [PostController::class , 'updatePages'])->name('admin.updatepages');
    Route::post('/page/trash', [PostController::class , 'trashPages'])->name('admin.pages.trash');
    Route::post('/page/recover', [PostController::class , 'recoverPages'])->name('admin.pages.recover');
    Route::post('/page/delete/{id}', [PostController::class , 'deletePages'])->name('admin.pages.delete');
    /*---------------Blog Management Routes------------------*/
    Route::get('/blogs', [DashboardController::class , 'blogs'])->name('admin.blogs');
    Route::get('/trash-blogs', [DashboardController::class , 'trashblogs'])->name('admin.trashblogs');
    Route::get('/add-blog', [DashboardController::class , 'addblogs'])->name('admin.addblogs');
    Route::post('/add-blog', [PostController::class , 'storeblogs'])->name('admin.storeblogs');
    Route::get('/edit-blog/{id}', [DashboardController::class , 'editBlogs'])->name('admin.editblogs');
    Route::post('/update-blog/{id}', [PostController::class , 'updateBlogs'])->name('admin.updateblogs');
    Route::post('/blog/trash', [PostController::class , 'trashBlogs'])->name('admin.blogs.trash');
    Route::post('/blog/recover', [PostController::class , 'recoverBlogs'])->name('admin.blogs.recover');
    Route::post('/blog/delete/{id}', [PostController::class , 'deleteBlogs'])->name('admin.blogs.delete');
    /*---------------Category Management Routes------------------*/
    Route::get('/categories', [DashboardController::class , 'categories'])->name('admin.categories');
    Route::get('/trash-categories', [DashboardController::class , 'trashcategories'])->name('admin.trashcategories');
    Route::get('/add-categories', [DashboardController::class , 'addcategories'])->name('admin.addcategories');
    Route::post('/add-categories', [PostController::class , 'storecategories'])->name('admin.storecategories');
    Route::get('/edit-categories/{id}', [DashboardController::class , 'editCategories'])->name('admin.editcategories');
    Route::post('/update-categories/{id}', [PostController::class , 'updateCategories'])->name('admin.updatecategories');
    Route::post('/categories/trash', [PostController::class , 'trashCategories'])->name('admin.categories.trash');
    Route::post('/categories/recover', [PostController::class , 'recoverCategories'])->name('admin.categories.recover');
    Route::post('/categories/delete/{id}', [PostController::class , 'deleteCategories'])->name('admin.categories.delete');
    /*---------------FAQ Management Routes------------------*/
    Route::get('/faqs', [DashboardController::class , 'faqs'])->name('admin.faqs');
    Route::get('/trash-faqs', [DashboardController::class , 'trashfaqs'])->name('admin.trashfaqs');
    Route::get('/add-faq', [DashboardController::class , 'addfaqs'])->name('admin.addfaqs');
    Route::post('/add-faq', [PostController::class , 'storeFaqs'])->name('admin.storefaqs');
    Route::get('/edit-faq/{id}', [DashboardController::class , 'editFaqs'])->name('admin.editfaqs');
    Route::post('/update-faq/{id}', [PostController::class , 'updateFaqs'])->name('admin.updatefaqs');
    Route::post('/faq/trash', [PostController::class , 'trashFaqs'])->name('admin.faqs.trash');
    Route::post('/faq/recover', [PostController::class , 'recoverFaqs'])->name('admin.faqs.recover');
    Route::post('/faq/delete/{id}', [PostController::class , 'deleteFaqs'])->name('admin.faqs.delete');
    /*---------------Smile Transformations Management Routes------------------*/
    Route::get('/smile-transformations', [DashboardController::class , 'smiletransformations'])->name('admin.smiletransformations');
    Route::get('/trash-smile-transformations', [DashboardController::class , 'trashsmiletransformations'])->name('admin.trashsmiletransformations');
    Route::get('/add-smile-transformation', [DashboardController::class , 'addsmiletransformations'])->name('admin.addsmiletransformations');
    Route::post('/add-smile-transformation', [PostController::class , 'storeSmileTransformations'])->name('admin.storesmiletransformations');
    Route::get('/edit-smile-transformation/{id}', [DashboardController::class , 'editSmileTransformations'])->name('admin.editsmiletransformations');
    Route::post('/update-smile-transformation/{id}', [PostController::class , 'updateSmileTransformations'])->name('admin.updatesmiletransformations');
    Route::post('/smile-transformation/trash', [PostController::class , 'trashSmileTransformations'])->name('admin.smiletransformations.trash');
    Route::post('/smile-transformation/recover', [PostController::class , 'recoverSmileTransformations'])->name('admin.smiletransformations.recover');
    Route::post('/smile-transformation/delete/{id}', [PostController::class , 'deleteSmileTransformations'])->name('admin.smiletransformations.delete');
    /*---------------Lead Management Routes (captured via the Quick Enquiry form, no add/edit)------------------*/
    Route::get('/leads', [DashboardController::class , 'leads'])->name('admin.leads');
    Route::get('/leads/export', [PostController::class , 'exportLeads'])->name('admin.leads.export');
    Route::get('/trash-leads', [DashboardController::class , 'trashleads'])->name('admin.trashleads');
    Route::post('/lead/status/{id}', [PostController::class , 'statusLead'])->name('admin.leads.status');
    Route::post('/lead/trash', [PostController::class , 'trashLead'])->name('admin.leads.trash');
    Route::post('/lead/recover', [PostController::class , 'recoverLead'])->name('admin.leads.recover');
    Route::post('/lead/delete/{id}', [PostController::class , 'deleteLead'])->name('admin.leads.delete');
    /*---------------Testimonials Management Routes------------------*/
    Route::get('/testimonials', [DashboardController::class , 'testimonials'])->name('admin.testimonials');
    Route::get('/trash-testimonials', [DashboardController::class , 'trashtestimonials'])->name('admin.trashtestimonials');
    Route::get('/add-testimonial', [DashboardController::class , 'addtestimonials'])->name('admin.addtestimonials');
    Route::post('/add-testimonial', [PostController::class , 'storeTestimonials'])->name('admin.storetestimonials');
    Route::get('/edit-testimonial/{id}', [DashboardController::class , 'editTestimonials'])->name('admin.edittestimonials');
    Route::post('/update-testimonial/{id}', [PostController::class , 'updateTestimonials'])->name('admin.updatetestimonials');
    Route::post('/testimonial/trash', [PostController::class , 'trashTestimonials'])->name('admin.testimonials.trash');
    Route::post('/testimonial/recover', [PostController::class , 'recoverTestimonials'])->name('admin.testimonials.recover');
    /*---------------Practice Gallery Management Routes------------------*/
    Route::get('/practice-galleries', [DashboardController::class , 'practiceGalleries'])->name('admin.practicegalleries');
    Route::get('/trash-practice-galleries', [DashboardController::class , 'trashPracticeGalleries'])->name('admin.trashpracticegalleries');
    Route::get('/add-practice-gallery', [DashboardController::class , 'addPracticeGallery'])->name('admin.addpracticegallery');
    Route::post('/add-practice-gallery', [PostController::class , 'storePracticeGallery'])->name('admin.storepracticegallery');
    Route::get('/edit-practice-gallery/{id}', [DashboardController::class , 'editPracticeGallery'])->name('admin.editpracticegallery');
    Route::post('/update-practice-gallery/{id}', [PostController::class , 'updatePracticeGallery'])->name('admin.updatepracticegallery');
    Route::post('/practice-gallery/trash', [PostController::class , 'trashPracticeGallery'])->name('admin.practicegalleries.trash');
    Route::post('/practice-gallery/recover', [PostController::class , 'recoverPracticeGallery'])->name('admin.practicegalleries.recover');
    Route::post('/practice-gallery/delete/{id}', [PostController::class , 'deletePracticeGallery'])->name('admin.practicegalleries.delete');
    /*---------------URL Redirects Management Routes------------------*/
    Route::get('/redirects', [\App\Http\Controllers\Backend\RedirectController::class, 'index'])->name('admin.redirects');
    Route::post('/redirects', [\App\Http\Controllers\Backend\RedirectController::class, 'store'])->name('admin.redirects.store');
    Route::post('/redirects/update/{id}', [\App\Http\Controllers\Backend\RedirectController::class, 'update'])->name('admin.redirects.update');
    Route::post('/redirects/delete/{id}', [\App\Http\Controllers\Backend\RedirectController::class, 'destroy'])->name('admin.redirects.delete');
    Route::post('/redirects/status/{id}', [\App\Http\Controllers\Backend\RedirectController::class, 'toggleStatus'])->name('admin.redirects.status');
});
