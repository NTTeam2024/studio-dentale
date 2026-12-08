<?php

namespace App\Http\Controllers\Backend;
use App\Models\User;
use App\Models\Template;
use App\Models\Category;
use App\Models\Post;
use App\Models\Lead;
use App\Models\Faq;
use App\Models\SmileTransformation;
use App\Models\Testimonial;
use App\Models\PracticeGallery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    public function index()
    {
        return view('backend.dashboard', [
            'allusers' => User::where('status', 1)->count(),
            'allpages' => Post::where('status', 1)->where('post_type', 'page')->count(),
            'allblog' => Post::where('status', 1)->where('post_type', 'blogs')->count(),
            'allcategory' => Category::where('status', 1)->count(),
            'title' => 'Dashboard',
        ]);
    }
    public function users(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = User::where('status', 1);
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%");
            });
        }
        return view('backend.users', [
            'title' => 'Users',
            'add_url' => 'add-user',
            'view_url' => 'users',
            'trash_url' => 'trash-users',
            'alldatas' => $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString(),
            'allcount' => User::where('status', 1)->count(),
            'trashcount' => User::where('status', 2)->count(),
            'search' => $search,
        ]);
    }
    public function trashusers(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = User::where('status', 2);
        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%");
            });
        }
        return view('backend.users', [
            'title' => 'Trash Users',
            'add_url' => 'add-user',
            'view_url' => 'users',
            'trash_url' => 'trash-users',
            'allcount' => User::where('status', 1)->count(),
            'trashcount' => User::where('status', 2)->count(),
            'trashdatas' => $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString(),
            'search' => $search,
        ]);
    }
    public function addusers()
    {
        return view('backend.add-user', [
            'title' => 'Add Users',
            'add_url' => 'add-user',
            'view_url' => 'users',
            'trash_url' => 'trash-users'
        ]);
    }
    public function editUser($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $user = User::findOrFail($id);
        return view('backend.add-user', [
            'title' => 'Edit Users',
            'add_url' => 'add-user',
            'view_url' => 'users',
            'trash_url' => 'trash-users'
        ], compact('user'));
    }
    public function templates(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = Template::with('uploader')->where('status', 1);
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('template_name', 'like', "%{$search}%")->orWhere('template_url', 'like', "%{$search}%");
            });
        }
        $alldatas = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $alldatas->withPath(route('admin.template'));
        return view('backend.template', [
            'title' => 'Template',
            'add_url' => 'add-template',
            'view_url' => 'template',
            'trash_url' => 'trash-template',
            'alldatas' => $alldatas,
            'allcount' => Template::where('status', 1)->count(),
            'trashcount' => Template::where('status', 2)->count(),
            'search' => $search,
        ]);
    }
    public function trashtemplates(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = Template::with('uploader')->where('status', 2);
        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('template_name', 'like', "%{$search}%")->orWhere('template_url', 'like', "%{$search}%");
            });
        }
        $trashdatas = $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $trashdatas->withPath(route('admin.trashtemplate'));
        return view('backend.template', [
            'title' => 'Trash Template',
            'add_url' => 'add-template',
            'view_url' => 'template',
            'trash_url' => 'trash-template',
            'allcount' => Template::where('status', 1)->count(),
            'trashcount' => Template::where('status', 2)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addtemplates()
    {
        return view('backend.add-template', [
            'title' => 'Add Template',
            'add_url' => 'add-template',
            'view_url' => 'template',
            'trash_url' => 'trash-template'
        ]);
    }
    public function editTemplate($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $template = Template::findOrFail($id);
        $filePath = resource_path("views/frontend/{$template->template_url}.blade.php");
        $fileContent = File::exists($filePath) ?File::get($filePath) : '';
        return view('backend.add-template', [
            'title' => 'Edit Template',
            'add_url' => 'add-template',
            'view_url' => 'template',
            'trash_url' => 'trash-template',
            'fileContent' => $fileContent,
        ], compact('template'));
    }
    public function pages(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = Post::with('uploader')->where('status', 1)->where('post_type', 'page');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")->orWhere('post_url', 'like', "%{$search}%");
            });
        }
        $alldatas = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $alldatas->withPath(route('admin.pages'));

        return view('backend.pages', [
            'title' => 'Pages',
            'add_url' => 'add-page',
            'view_url' => 'pages',
            'trash_url' => 'trash-pages',
            'alldatas' => $alldatas,
            'allcount' => Post::where('status', 1)->where('post_type', 'page')->count(),
            'trashcount' => Post::where('status', 2)->where('post_type', 'page')->count(),
            'search' => $search
        ]);
    }
    public function trashpages(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = Post::with('uploader')->where('status', 2)->where('post_type', 'page');
        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")->orWhere('post_url', 'like', "%{$search}%");
            });
        }
        $trashdatas = $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $trashdatas->withPath(route('admin.trashpages'));
        return view('backend.pages', [
            'title' => 'Trash Pages',
            'add_url' => 'add-page',
            'view_url' => 'pages',
            'trash_url' => 'trash-pages',
            'allcount' => Post::where('status', 1)->where('post_type', 'page')->count(),
            'trashcount' => Post::where('status', 2)->where('post_type', 'page')->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addpages()
    {
        return view('backend.add-page', [
            'title' => 'Add Pages',
            'add_url' => 'add-page',
            'view_url' => 'pages',
            'trash_url' => 'trash-pages',
            'alldatas' => Post::where('status', 1)->where('post_type', 'page')->orderBy('id', 'desc')->get(),
            'alltemplets' => Template::where('status', 1)->orderBy('id', 'desc')->get(),
        ]);
    }
    public function editPages($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $post = Post::findOrFail($id);
        return view('backend.add-page', [
            'title' => 'Edit Page',
            'add_url' => 'add-page',
            'view_url' => 'pages',
            'trash_url' => 'trash-pages',
            'alldatas' => Post::where('status', 1)->where('post_type', 'page')->orderBy('id', 'desc')->get(),
            'alltemplets' => Template::where('status', 1)->orderBy('id', 'desc')->get(),
        ], compact('post'));
    }
    public function blogs(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = Post::with('uploader')->where('status', 1)->where('post_type', 'blogs');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")->orWhere('post_url', 'like', "%{$search}%");
            });
        }
        $alldatas = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $alldatas->withPath(route('admin.blogs'));
        return view('backend.blogs', [
            'title' => 'Blogs',
            'add_url' => 'add-blog',
            'view_url' => 'blogs',
            'trash_url' => 'trash-blogs',
            'alldatas' => $alldatas,
            'allcount' => Post::where('status', 1)->where('post_type', 'blogs')->count(),
            'trashcount' => Post::where('status', 2)->where('post_type', 'blogs')->count(),
            'search' => $search
        ]);
    }
    public function trashblogs(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = Post::with('uploader')->where('status', 2)->where('post_type', 'blogs');
        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%")->orWhere('post_url', 'like', "%{$search}%");
            });
        }
        $trashdatas = $trashQuery->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        $trashdatas->withPath(route('admin.trashblogs'));
        return view('backend.blogs', [
            'title' => 'Trash Blogs',
            'add_url' => 'add-blog',
            'view_url' => 'blogs',
            'trash_url' => 'trash-blogs',
            'allcount' => Post::where('status', 1)->where('post_type', 'blogs')->count(),
            'trashcount' => Post::where('status', 2)->where('post_type', 'blogs')->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addblogs()
    {
        return view('backend.add-blog', [
            'title' => 'Add Blog',
            'add_url' => 'add-blog',
            'view_url' => 'blogs',
            'trash_url' => 'trash-blogs',
            'allcategory' => Category::where('status', 1)->get(),
        ]);
    }
    public function editBlogs($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $post = Post::findOrFail($id);
        return view('backend.add-blog', [
            'title' => 'Edit Blog',
            'add_url' => 'add-blog',
            'view_url' => 'blogs',
            'trash_url' => 'trash-blogs',
            'alldatas' => Post::where('status', 1)->where('post_type', 'blogs')->orderBy('id', 'desc')->get(),
            'allcategory' => Category::where('status', 1)->get(),
        ], compact('post'));
    }
    /*---------------FAQ Management------------------
      Each FAQ belongs to one page/treatment (post_id) and its
      question/answer render on that page's frontend FAQ section
      instead of being hardcoded per Blade template. */
    public function faqs(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = Faq::with('post')->where('status', 1);
        if (!empty($search)) {
            $query->where('question', 'like', "%{$search}%");
        }
        $alldatas = $query->orderBy('post_id')->orderBy('priority')->paginate($perPage)->withQueryString();
        $alldatas->withPath(route('admin.faqs'));
        return view('backend.faqs', [
            'title' => 'FAQs',
            'add_url' => 'add-faq',
            'view_url' => 'faqs',
            'trash_url' => 'trash-faqs',
            'alldatas' => $alldatas,
            'allcount' => Faq::where('status', 1)->count(),
            'trashcount' => Faq::where('status', 2)->count(),
            'search' => $search,
        ]);
    }
    public function trashfaqs(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = Faq::with('post')->where('status', 2);
        if (!empty($search)) {
            $trashQuery->where('question', 'like', "%{$search}%");
        }
        $trashdatas = $trashQuery->orderBy('post_id')->orderBy('priority')->paginate($perPage)->withQueryString();
        $trashdatas->withPath(route('admin.trashfaqs'));
        return view('backend.faqs', [
            'title' => 'Trash FAQs',
            'add_url' => 'add-faq',
            'view_url' => 'faqs',
            'trash_url' => 'trash-faqs',
            'allcount' => Faq::where('status', 1)->count(),
            'trashcount' => Faq::where('status', 2)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addfaqs()
    {
        return view('backend.add-faq', [
            'title' => 'Add FAQ',
            'add_url' => 'add-faq',
            'view_url' => 'faqs',
            'trash_url' => 'trash-faqs',
            'allpages' => Post::where('status', 1)->where('post_type', 'page')->orderBy('post_title')->get(),
        ]);
    }
    public function editFaqs($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $faq = Faq::findOrFail($id);
        return view('backend.add-faq', [
            'title' => 'Edit FAQ',
            'add_url' => 'add-faq',
            'view_url' => 'faqs',
            'trash_url' => 'trash-faqs',
            'allpages' => Post::where('status', 1)->where('post_type', 'page')->orderBy('post_title')->get(),
        ], compact('faq'));
    }
    public function smiletransformations(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = SmileTransformation::with('post')->where('status', 1);
        if (!empty($search)) {
            $query->whereHas('post', function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%");
            });
        }
        $alldatas = $query->orderBy('post_id')->orderBy('priority')->paginate($perPage)->withQueryString();
        $alldatas->withPath(route('admin.smiletransformations'));
        return view('backend.smile-transformations', [
            'title' => 'Smile Transformations',
            'add_url' => 'add-smile-transformation',
            'view_url' => 'smile-transformations',
            'trash_url' => 'trash-smile-transformations',
            'alldatas' => $alldatas,
            'allcount' => SmileTransformation::where('status', 1)->count(),
            'trashcount' => SmileTransformation::where('status', 2)->count(),
            'search' => $search,
        ]);
    }
    public function trashsmiletransformations(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = SmileTransformation::with('post')->where('status', 2);
        if (!empty($search)) {
            $trashQuery->whereHas('post', function ($q) use ($search) {
                $q->where('post_title', 'like', "%{$search}%");
            });
        }
        $trashdatas = $trashQuery->orderBy('post_id')->orderBy('priority')->paginate($perPage)->withQueryString();
        $trashdatas->withPath(route('admin.trashsmiletransformations'));
        return view('backend.smile-transformations', [
            'title' => 'Trash Smile Transformations',
            'add_url' => 'add-smile-transformation',
            'view_url' => 'smile-transformations',
            'trash_url' => 'trash-smile-transformations',
            'allcount' => SmileTransformation::where('status', 1)->count(),
            'trashcount' => SmileTransformation::where('status', 2)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addsmiletransformations()
    {
        return view('backend.add-smile-transformation', [
            'title' => 'Add Smile Transformation',
            'add_url' => 'add-smile-transformation',
            'view_url' => 'smile-transformations',
            'trash_url' => 'trash-smile-transformations',
            'allpages' => Post::where('status', 1)->where('post_type', 'page')->orderBy('post_title')->get(),
        ]);
    }
    public function editSmileTransformations($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $smiletransformation = SmileTransformation::findOrFail($id);
        return view('backend.add-smile-transformation', [
            'title' => 'Edit Smile Transformation',
            'add_url' => 'add-smile-transformation',
            'view_url' => 'smile-transformations',
            'trash_url' => 'trash-smile-transformations',
            'allpages' => Post::where('status', 1)->where('post_type', 'page')->orderBy('post_title')->get(),
        ], compact('smiletransformation'));
    }
    public function categories(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $query = Category::with('uploader')->where('status', 1);
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('category_title', 'like', "%{$search}%")->orWhere('category_url', 'like', "%{$search}%");
            });
        }
        return view('backend.categories', [
            'title' => 'Categories',
            'add_url' => 'add-categories',
            'view_url' => 'categories',
            'trash_url' => 'trash-categories',
            'alldatas' => $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString(),
            'allcount' => Category::where('status', 1)->count(),
            'trashcount' => Category::where('status', 2)->count(),
            'search' => $search
        ]);
    }
    public function trashcategories(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $trashQuery = Category::with('uploader')->where('status', 2);
        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('category_title', 'like', "%{$search}%")->orWhere('category_url', 'like', "%{$search}%");
            });
        }
        $trashdatas = $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        return view('backend.categories', [
            'title' => 'Trash Categories',
            'add_url' => 'add-categories',
            'view_url' => 'categories',
            'trash_url' => 'trash-categories',
            'allcount' => Category::where('status', 1)->count(),
            'trashcount' => Category::where('status', 2)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }
    public function addcategories()
    {
        return view('backend.add-categories', [
            'title' => 'Add Category',
            'add_url' => 'add-categories',
            'view_url' => 'categories',
            'trash_url' => 'trash-categories',
            'alldatas' => Category::where('status', 1)->orderBy('id', 'desc')->get(),
        ]);
    }
    public function editCategories($id)
    {
        $id = base64_decode($id);
        if (!is_numeric($id)) {
            abort(404);
        }
        $post = Category::findOrFail($id);
        return view('backend.add-categories', [
            'title' => 'Edit Category',
            'add_url' => 'add-categories',
            'view_url' => 'categories',
            'trash_url' => 'trash-categories',
            'alldatas' => Category::where('status', 1)->orderBy('id', 'desc')->get(),
        ], compact('post'));
    }
    /*---------------Leads (captured via the site's Quick Enquiry form, no add/edit)------------------*/
    public function leads(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $dateField = $request->input('date_field', 'created_at');

        $query = Lead::whereIn('status', [1, 2]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%");
            });
        }

        if (!empty($fromDate)) {
            $query->whereDate($dateField, '>=', $fromDate);
        }
        if (!empty($toDate)) {
            $query->whereDate($dateField, '<=', $toDate);
        }

        return view('backend.leads', [
            'title' => 'Leads',
            'add_url' => '',
            'view_url' => 'leads',
            'trash_url' => 'trash-leads',
            'alldatas' => $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString(),
            'allcount' => Lead::whereIn('status', [1, 2])->count(),
            'trashcount' => Lead::where('status', 3)->count(),
            'search' => $search,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'date_field' => $dateField,
        ]);
    }
    public function trashleads(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $dateField = $request->input('date_field', 'created_at');

        $trashQuery = Lead::where('status', 3);

        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%");
            });
        }

        if (!empty($fromDate)) {
            $trashQuery->whereDate($dateField, '>=', $fromDate);
        }
        if (!empty($toDate)) {
            $trashQuery->whereDate($dateField, '<=', $toDate);
        }

        return view('backend.leads', [
            'title' => 'Trash Leads',
            'add_url' => '',
            'view_url' => 'leads',
            'trash_url' => 'trash-leads',
            'allcount' => Lead::whereIn('status', [1, 2])->count(),
            'trashcount' => Lead::where('status', 3)->count(),
            'trashdatas' => $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString(),
            'search' => $search,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'date_field' => $dateField,
        ]);
    }

    /*--------------- Testimonials Methods ---------------*/
    public function testimonials(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');
        $type = $request->input('type');

        $query = Testimonial::where('status', 1);

        if (!empty($type)) {
            $query->where('type', $type);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('treatment_name', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $alldatas = $query->orderBy('priority', 'asc')->orderBy('id', 'desc')->paginate($perPage)->withQueryString();

        return view('backend.testimonials', [
            'title' => 'Testimonials',
            'add_url' => 'add-testimonial',
            'view_url' => 'testimonials',
            'trash_url' => 'trash-testimonials',
            'alldatas' => $alldatas,
            'allcount' => Testimonial::where('status', 1)->count(),
            'trashcount' => Testimonial::where('status', 0)->count(),
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function trashtestimonials(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search = $request->input('search');

        $trashQuery = Testimonial::where('status', 0);

        if (!empty($search)) {
            $trashQuery->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('treatment_name', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $trashdatas = $trashQuery->orderBy('id', 'desc')->paginate($perPage)->withQueryString();

        return view('backend.testimonials', [
            'title' => 'Trash Testimonials',
            'add_url' => 'add-testimonial',
            'view_url' => 'testimonials',
            'trash_url' => 'trash-testimonials',
            'allcount' => Testimonial::where('status', 1)->count(),
            'trashcount' => Testimonial::where('status', 0)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }

    public function addtestimonials()
    {
        $posts = Post::where('status', 1)->orderBy('post_title', 'asc')->get();
        return view('backend.add-testimonial', [
            'title' => 'Add Testimonial',
            'add_url' => 'add-testimonial',
            'view_url' => 'testimonials',
            'trash_url' => 'trash-testimonials',
            'posts' => $posts,
        ]);
    }

    public function editTestimonials($id)
    {
        $decodedId = is_numeric($id) ? $id : base64_decode($id);
        $testimonial = Testimonial::findOrFail($decodedId);
        $posts = Post::where('status', 1)->orderBy('post_title', 'asc')->get();

        return view('backend.add-testimonial', [
            'title' => 'Edit Testimonial',
            'add_url' => 'add-testimonial',
            'view_url' => 'testimonials',
            'trash_url' => 'trash-testimonials',
            'posts' => $posts,
            'testimonial' => $testimonial,
        ]);
    }

    /*--------------- Practice Gallery Methods ---------------*/
    public function practiceGalleries(Request $request)
    {
        $search = $request->input('search');
        $query = PracticeGallery::where('status', 1);

        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        $alldatas = $query->orderBy('priority', 'asc')->orderBy('id', 'desc')->paginate(15);
        if ($search) {
            $alldatas->appends(['search' => $search]);
        }

        return view('backend.practice-galleries', [
            'title' => 'All Practice Galleries',
            'add_url' => 'add-practice-gallery',
            'view_url' => 'practice-galleries',
            'trash_url' => 'trash-practice-galleries',
            'allcount' => PracticeGallery::where('status', 1)->count(),
            'trashcount' => PracticeGallery::where('status', 0)->count(),
            'alldatas' => $alldatas,
            'search' => $search,
        ]);
    }

    public function trashPracticeGalleries(Request $request)
    {
        $search = $request->input('search');
        $query = PracticeGallery::where('status', 0);

        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        $trashdatas = $query->orderBy('id', 'desc')->paginate(15);
        if ($search) {
            $trashdatas->appends(['search' => $search]);
        }

        return view('backend.practice-galleries', [
            'title' => 'Trash Practice Galleries',
            'add_url' => 'add-practice-gallery',
            'view_url' => 'practice-galleries',
            'trash_url' => 'trash-practice-galleries',
            'allcount' => PracticeGallery::where('status', 1)->count(),
            'trashcount' => PracticeGallery::where('status', 0)->count(),
            'trashdatas' => $trashdatas,
            'search' => $search,
        ]);
    }

    public function addPracticeGallery()
    {
        return view('backend.add-practice-gallery', [
            'title' => 'Add Practice Gallery Photo',
            'add_url' => 'add-practice-gallery',
            'view_url' => 'practice-galleries',
            'trash_url' => 'trash-practice-galleries',
        ]);
    }

    public function editPracticeGallery($id)
    {
        $decodedId = is_numeric($id) ? $id : base64_decode($id);
        $practiceGallery = PracticeGallery::findOrFail($decodedId);

        return view('backend.add-practice-gallery', [
            'title' => 'Edit Practice Gallery Photo',
            'add_url' => 'add-practice-gallery',
            'view_url' => 'practice-galleries',
            'trash_url' => 'trash-practice-galleries',
            'practiceGallery' => $practiceGallery,
        ]);
    }
}
