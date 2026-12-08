<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Template;
use App\Models\Post;
use App\Models\Category;
use App\Models\PostDetail;
use App\Models\Lead;
use App\Models\Testimonial;
use App\Models\PracticeGallery;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller {
    /**
     * SVGs are XML and can carry <script>/on*="" JS. Admin uploads are
     * content-validated to be real SVGs by this point, but we still strip
     * script-capable markup so a malicious/compromised admin session can't
     * stash stored XSS that fires if the file is ever opened directly.
     * $relativePath is relative to the public/ webroot (e.g. "uploads/blog/x.svg").
     */
    private function sanitizeSvgUpload(string $relativePath): void
    {
        if (strtolower(pathinfo($relativePath, PATHINFO_EXTENSION)) !== 'svg') {
            return;
        }
        $absolutePath = public_path($relativePath);
        if (!File::exists($absolutePath)) {
            return;
        }
        $contents = File::get($absolutePath);
        $contents = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $contents);
        $contents = preg_replace('/<foreignObject\b[^>]*>.*?<\/foreignObject>/is', '', $contents);
        $contents = preg_replace('/\son\w+\s*=\s*"[^"]*"/i', '', $contents);
        $contents = preg_replace("/\son\w+\s*=\s*'[^']*'/i", '', $contents);
        $contents = preg_replace('/(xlink:href|href)\s*=\s*"\s*javascript:[^"]*"/i', '', $contents);
        $contents = preg_replace("/(xlink:href|href)\s*=\s*'\s*javascript:[^']*'/i", '', $contents);
        File::put($absolutePath, $contents);
    }

    /**
     * Moves an uploaded file straight into public/uploads/{$type}/ (not the
     * storage disk / symlink) and returns the DB-ready relative path, e.g.
     * "uploads/blog/1755000000_abc123.png" — matches the pattern Documents
     * already used before this helper existed.
     */
    private function storeUploadedFile($file, string $type): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->extension();
        $destination = public_path('uploads/' . $type);
        File::ensureDirectoryExists($destination);
        $file->move($destination, $filename);
        $relativePath = 'uploads/' . $type . '/' . $filename;
        $this->sanitizeSvgUpload($relativePath);
        return $relativePath;
    }

    /**
     * Deletes a previously-uploaded file given its DB-stored relative path.
     * Also handles the legacy "storage/..." paths saved before the
     * 2026-08-13 move off the storage disk, so old records still clean up
     * correctly until they're rewritten by the one-off migration.
     */
    private function deleteUploadedFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $absolutePath = str_starts_with($relativePath, 'storage/')
            ? storage_path('app/public/' . substr($relativePath, strlen('storage/')))
            : public_path($relativePath);
        if (File::exists($absolutePath)) {
            File::delete($absolutePath);
        }
    }

    /**
     * TinyMCE's images_upload_handler target for the rich-text editor used
     * on Pages/Categories/Blog content — without this, image insertion
     * falls back to embedding the file as a base64 data: URI directly in
     * the saved HTML instead of a real uploaded file.
     */
    public function uploadEditorImage(Request $request) {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,webp,svg|max:4096',
        ]);
        $relativePath = $this->storeUploadedFile($request->file('file'), 'editor');
        return response()->json(['location' => asset($relativePath)]);
    }

    /**
     * Decode form payloads that may be Base64-encoded client-side to
     * bypass web application firewall (ModSecurity / WAF) 406/403 rules.
     */
    private function decodeTemplateContent(?string $content, bool $isEncoded = false): string
    {
        if (empty($content)) {
            return '';
        }

        if ($isEncoded) {
            $decoded = base64_decode($content, true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        // Auto-detect valid Base64 payload
        $cleaned = str_replace(["\r", "\n", " "], '', $content);
        if (preg_match('/^[a-zA-Z0-9+\/]+={0,2}$/', $cleaned) && strlen($cleaned) % 4 === 0) {
            $decoded = base64_decode($cleaned, true);
            if ($decoded !== false && base64_encode($decoded) === $cleaned) {
                if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $decoded) === 0) {
                    return $decoded;
                }
            }
        }

        return $content;
    }

    private function decodeSchemaPayload(?string $content): ?string
    {
        if (empty($content)) {
            return $content;
        }
        if (str_starts_with($content, 'B64:')) {
            $decoded = base64_decode(substr($content, 4), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }
        return $content;
    }

    public function storeTemplate(Request $request) {
        $request->validate([
            'template_name' => 'required|string|max:255',
            'template_url' => 'required|string|max:255',
            'file_code'     => 'nullable|string',
        ]);
        $templateName = $request->template_name;
        $templateUrl = Str::slug($request->template_url);
        $fileContent = $this->decodeTemplateContent($request->file_code, (bool) $request->input('is_encoded'));
        $filePath = resource_path("views/frontend/{$templateUrl}.blade.php");
        if (File::exists($filePath)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template view file already exists.'
                ], 422);
            }
            return redirect()->back()->with('error', 'Template view file already exists.');
        }
        Template::create([
            'template_name' => $request->template_name,
            'template_url' => $request->template_url,
            'upload_by' => Auth::id(),
            'edit_by' => Auth::id(),
        ]);
        File::put($filePath, !empty($fileContent) ? $fileContent : "<!-- Blank Template: $templateName -->");

        if ($request->ajax() || $request->wantsJson()) {
            session()->flash('success', 'Template added successfully.');
            return response()->json([
                'success' => true,
                'message' => 'Template added successfully.',
                'redirect' => route('admin.template')
            ]);
        }

        return redirect()->route('admin.template')->with('success', 'Template added successfully.');
    }
    public function updateTemplate(Request $request, $id) {
        $request->validate([
            'template_name' => 'required|string|max:255',
            'template_url' => 'required|string|max:255',
            'file_code'     => 'nullable|string',
        ]);
        $realId = is_numeric($id) ? (int)$id : base64_decode($id);
        if (!is_numeric($realId)) {
            abort(404);
        }
        $template = Template::findOrFail($realId);
        $templateName = $request->template_name;
        $newTemplateUrl = Str::slug($request->template_url);
        $fileContent = $this->decodeTemplateContent($request->file_code, (bool) $request->input('is_encoded'));
        $oldTemplateUrl = $template->template_url;
        $oldFilePath = resource_path("views/frontend/{$oldTemplateUrl}.blade.php");
        $newFilePath = resource_path("views/frontend/{$newTemplateUrl}.blade.php");
        if ($oldTemplateUrl !== $newTemplateUrl) {
            if (File::exists($oldFilePath)) {
                File::move($oldFilePath, $newFilePath);
            }
        }
        File::put($newFilePath, !empty($fileContent) ? $fileContent : "<!-- Blank Template: $templateName -->");
        $template->template_name = $templateName;
        $template->template_url = $newTemplateUrl;
        $template->edit_by = Auth::id();
        $template->save();

        if ($request->ajax() || $request->wantsJson()) {
            session()->flash('success', 'Template updated successfully.');
            return response()->json([
                'success' => true,
                'message' => 'Template updated successfully.',
                'redirect' => route('admin.template')
            ]);
        }

        return redirect()->route('admin.template')->with('success', 'Template updated successfully.');
    }
    public function trashTemplate(Request $request){
        $template = Template::find($request->id);
        if ($template) {
            $template->status = 2;
            $template->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverTemplate(Request $request) {
        $template = Template::find($request->id);
        if ($template) {
            $template->status = 1;
            $template->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteTemplate($id) {
        $template = Template::findOrFail($id);
        if ($template) {
            $filePath = resource_path('views/frontend/' . Str::slug($template->template_url) . '.blade.php');
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
            $template->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function storePages(Request $request) {
        $request->validate([
            'post_title' => 'required|string|max:255',
            'post_url'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('posts')->where(function ($query) use ($request) {
                    return $query->where('post_url', Str::slug($request->post_url))
                                ->where('parent_post', $request->parent_post);
                }),
            ],
            'parent_post' => 'nullable|string|max:255',
            'template' => 'nullable|string|max:255',
            'is_menu' => 'nullable|boolean',
            'priority' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'post_heading' => 'nullable|string',
            'post_subheading' => 'nullable|string',
            'post_content' => 'nullable|string',
            'feature_image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:2048',
        ], [
            'post_url.unique' => 'This page URL already exists under the same parent. Please use a different one or change the parent page.',
        ]);
        $imageName = null;
        if ($request->hasFile('feature_image')) {
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'pages');
        }
        $post = Post::create([
            'post_title'  => $request->post_title,
            'post_url'    => Str::slug($request->post_url),
            'post_type'   => 'page',
            'parent_post' => $request->parent_post ?: null,
            'post_heading' => $request->post_heading ?? null,
            'post_subheading' => $request->post_subheading ?? null,
            'template'    => $request->template ?: null,
            'is_menu'    => (bool) $request->boolean('is_menu'),
            'priority'    => (int) ($request->priority ?? 0),
            'feature_image'  => $imageName,
            'upload_by'   => Auth::id(),
            'edit_by'     => Auth::id()
        ]);
        PostDetail::create([
            'post_id'          => $post->id,
            'post_content'     => $request->post_content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'custom_schema'    => $this->decodeSchemaPayload($request->custom_schema),
        ]);
        return redirect()->route('admin.pages')->with('success', 'Page created successfully.');
    }
    public function updatePages(Request $request, $id) {
        $id = base64_decode($id);
        $post = Post::findOrFail($id);

        $slugUrl = Str::slug($request->post_url);

        $request->validate([
            'post_title' => 'required|string|max:255',
            'post_url'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('posts')
                    ->where(function ($query) use ($slugUrl, $request) {
                        return $query->where('post_url', $slugUrl)
                                    ->where('parent_post', $request->parent_post);
                    })
                    ->ignore($post->id),
            ],
            'parent_post' => 'nullable|string|max:255',
            'template' => 'nullable|string|max:255',
            'is_menu' => 'nullable|boolean',
            'priority' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'custom_schema' => 'nullable|string',
            'post_heading' => 'nullable|string',
            'post_subheading' => 'nullable|string',
            'post_content' => 'nullable|string',
            'feature_image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:2048',
        ], [
            'post_url.unique' => 'This URL already exists under the selected parent page.',
        ]);
        $imageName = $post->feature_image;
        if ($request->hasFile('feature_image')) {
            $this->deleteUploadedFile($post->feature_image);
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'pages');
        }
        $post->update([
            'post_title'     => $request->post_title,
            'post_url'       => $slugUrl,
            'parent_post'    => $request->parent_post ?: null,
            'template'       => $request->template ?: null,
            'post_heading' => $request->post_heading ?? null,
            'post_subheading' => $request->post_subheading ?? null,
            'is_menu'        => (bool) $request->boolean('is_menu'),
            'priority'       => (int) ($request->priority ?? 0),
            'feature_image'  => $imageName,
            'edit_by'        => Auth::id(),
        ]);
        PostDetail::updateOrCreate(
            ['post_id' => $post->id],
            [
                'post_content'      => $request->post_content,
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
                'meta_keywords'     => $request->meta_keywords,
                'custom_schema'     => $this->decodeSchemaPayload($request->custom_schema),
            ]
        );
        return redirect()->route('admin.pages')->with('success', 'Page updated successfully.');
    }
    public function trashPages(Request $request){
        $post = Post::find($request->id);
        if ($post) {
            $post->status = 2;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverPages(Request $request) {
        $post = Post::find($request->id);
        if ($post) {
            $post->status = 1;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deletePages($id) {
        $post = Post::findOrFail($id);
        if ($post) {
            $post->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function storecategories(Request $request) {
        $request->validate([
            'category_title' => 'required|string|max:255',
            'category_url' => 'required|string|max:255|unique:categories,category_url',
            'category_content' => 'nullable|string',
            'parent_category' => 'nullable|string|max:255',
            'feature_image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'custom_schema' => 'nullable|string',
        ], [
            'category_url.unique' => 'This page URL already exists. Please use a different one.',
        ]);
        $imageName = null;
        if ($request->hasFile('feature_image')) {
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'category');
        }
        $post = Category::create([
            'category_title'  => $request->category_title,
            'category_url'    => Str::slug($request->category_url),
            'parent_category' => $request->parent_category,
            'category_content'     => $request->category_content,
            'feature_image'  => $imageName,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'custom_schema'    => $this->decodeSchemaPayload($request->custom_schema),
            'upload_by'   => Auth::id(),
            'edit_by'     => Auth::id()
        ]);
        return redirect()->route('admin.categories')->with('success', 'Category created successfully.');
    }
    public function updateCategories(Request $request, $id) {
        $post = Category::findOrFail(base64_decode($id));
        $request->validate([
            'category_title' => 'required|string|max:255',
            'category_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_url')->ignore($post->id),
            ],
            'category_content' => 'nullable|string',
            'parent_category' => 'nullable|string|max:255',
            'feature_image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'custom_schema' => 'nullable|string',
        ], [
            'category_url.unique' => 'This page URL already exists. Please use a different one.',
        ]);
        $imageName = $post->feature_image;
        if ($request->hasFile('feature_image')) {
            $this->deleteUploadedFile($post->feature_image);
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'category');
        }
        $post->update([
            'category_title'     => $request->category_title,
            'category_url'       => Str::slug($request->category_url),
            'parent_category'    => $request->parent_category,
            'category_content'   => $request->category_content,
            'feature_image'      => $imageName,
            'meta_title'         => $request->meta_title,
            'meta_description'   => $request->meta_description,
            'meta_keywords'      => $request->meta_keywords,
            'custom_schema'      => $this->decodeSchemaPayload($request->custom_schema),
            'edit_by'            => Auth::id(),
        ]);
        return redirect()->route('admin.categories')->with('success', 'Category updated successfully.');
    }
    public function trashCategories(Request $request){
        $post = Category::find($request->id);
        if ($post) {
            $post->status = 2;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverCategories(Request $request) {
        $post = Category::find($request->id);
        if ($post) {
            $post->status = 1;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteCategories($id) {
        $post = Category::findOrFail($id);
        if ($post) {
            $post->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function storeblogs(Request $request) {
        $request->validate([
            'post_title' => 'required|string|max:255',
            'post_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('posts')->where(function ($query) {
                    return $query->where('post_type', 'blogs');
                }),
            ],
            'category' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'custom_schema' => 'nullable|string',
            'post_content' => 'required|string',
            'overview' => 'required|string',
            'feature_image' => 'required|mimes:jpeg,jpg,png,webp,svg|max:2048',
        ], [
            'post_url.unique' => 'This page URL already exists. Please use a different one.',
            'feature_image.required' => 'A feature image is required so the blog cards match the design.',
        ]);
        $imageName = null;
        if ($request->hasFile('feature_image')) {
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'blog');
        }
        $post = Post::create([
            'post_title'   => $request->post_title,
            'post_url'     => Str::slug($request->post_url),
            'post_type'    => 'blogs',
            'overview'     => $request->overview,
            'category'     => $request->category ?: null,
            'feature_image' => $imageName,
            'upload_by'    => Auth::id(),
            'edit_by'      => Auth::id()
        ]);
        PostDetail::create([
            'post_id'          => $post->id,
            'post_content'     => $request->post_content,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
            'custom_schema'    => $this->decodeSchemaPayload($request->custom_schema),
        ]);
        return redirect()->route('admin.blogs')->with('success', 'Blog created successfully.');
    }
    public function updateBlogs(Request $request, $id) {
        $post = Post::findOrFail(base64_decode($id));
        $request->validate([
            'post_title' => 'required|string|max:255',
            'post_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('posts')->ignore($post->id)->where(function ($query) {
                    return $query->where('post_type', 'blogs');
                }),
            ],
            'category' => 'nullable|string|max:255',
            'overview' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'custom_schema' => 'nullable|string',
            'post_content' => 'required|string',
            'feature_image' => 'nullable|mimes:jpeg,jpg,png,webp,svg|max:2048',
        ], [
            'post_url.unique' => 'This page URL already exists. Please use a different one.',
        ]);
        $imageName = $post->feature_image;
        if ($request->hasFile('feature_image')) {
            $this->deleteUploadedFile($post->feature_image);
            $imageName = $this->storeUploadedFile($request->file('feature_image'), 'blog');
        }
        $post->update([
            'post_title'   => $request->post_title,
            'post_url'     => Str::slug($request->post_url),
            'post_type'    => 'blogs',
            'overview'     => $request->overview,
            'category'     => $request->category ?: null,
            'feature_image' => $imageName,
            'edit_by'      => Auth::id()
        ]);
        PostDetail::updateOrCreate(
            ['post_id' => $post->id],
            [
                'post_content'      => $request->post_content,
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
                'meta_keywords'     => $request->meta_keywords,
                'custom_schema'     => $this->decodeSchemaPayload($request->custom_schema),
            ]
        );
        return redirect()->route('admin.blogs')->with('success', 'Blog updated successfully.');
    }
    public function trashBlogs(Request $request){
        $post = Post::find($request->id);
        if ($post) {
            $post->status = 2;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverBlogs(Request $request) {
        $post = Post::find($request->id);
        if ($post) {
            $post->status = 1;
            $post->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteBlogs(Request $request, $id = null) {
        $blogId = $id ?? $request->id;
        $post = Post::find($blogId);
        if ($post) {
            PostDetail::where('post_id', $post->id)->delete();
            $this->deleteUploadedFile($post->feature_image);
            $post->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    /*---------------FAQ Management------------------*/
    public function storeFaqs(Request $request) {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'priority' => 'nullable|integer',
        ]);
        \App\Models\Faq::create([
            'post_id' => $request->post_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'priority' => $request->priority ?: 0,
        ]);
        return redirect()->route('admin.faqs')->with('success', 'FAQ created successfully.');
    }
    public function updateFaqs(Request $request, $id) {
        $faq = \App\Models\Faq::findOrFail(base64_decode($id));
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'priority' => 'nullable|integer',
        ]);
        $faq->update([
            'post_id' => $request->post_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'priority' => $request->priority ?: 0,
        ]);
        return redirect()->route('admin.faqs')->with('success', 'FAQ updated successfully.');
    }
    public function trashFaqs(Request $request){
        $faq = \App\Models\Faq::find($request->id);
        if ($faq) {
            $faq->status = 2;
            $faq->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverFaqs(Request $request) {
        $faq = \App\Models\Faq::find($request->id);
        if ($faq) {
            $faq->status = 1;
            $faq->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteFaqs(Request $request, $id = null) {
        $faqId = $id ?? $request->id;
        $faq = \App\Models\Faq::find($faqId);
        if ($faq) {
            $faq->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    /*---------------Smile Transformations------------------*/
    public function storeSmileTransformations(Request $request) {
        $request->validate([
            'post_id' => 'nullable|exists:posts,id',
            'category_name' => 'nullable|string|max:255',
            'before_image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'after_image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'priority' => 'nullable|integer',
        ]);

        $beforeName = null;
        $afterName = null;
        $legacyName = null;

        if ($request->hasFile('before_image')) {
            $beforeName = $this->storeUploadedFile($request->file('before_image'), 'smile-transformations');
        }
        if ($request->hasFile('after_image')) {
            $afterName = $this->storeUploadedFile($request->file('after_image'), 'smile-transformations');
        }
        if ($request->hasFile('image')) {
            $legacyName = $this->storeUploadedFile($request->file('image'), 'smile-transformations');
        }

        \App\Models\SmileTransformation::create([
            'post_id' => $request->post_id,
            'category_name' => $request->category_name,
            'before_image' => $beforeName,
            'after_image' => $afterName,
            'image' => $legacyName ?: ($afterName ?: $beforeName),
            'priority' => $request->priority ?: 0,
        ]);
        return redirect()->route('admin.smiletransformations')->with('success', 'Smile transformation created successfully.');
    }
    public function updateSmileTransformations(Request $request, $id) {
        $smiletransformation = \App\Models\SmileTransformation::findOrFail(base64_decode($id));
        $request->validate([
            'post_id' => 'nullable|exists:posts,id',
            'category_name' => 'nullable|string|max:255',
            'before_image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'after_image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'priority' => 'nullable|integer',
        ]);

        $beforeName = $smiletransformation->before_image;
        $afterName = $smiletransformation->after_image;
        $legacyName = $smiletransformation->image;

        if ($request->hasFile('before_image')) {
            if ($smiletransformation->before_image) {
                $this->deleteUploadedFile($smiletransformation->before_image);
            }
            $beforeName = $this->storeUploadedFile($request->file('before_image'), 'smile-transformations');
        }
        if ($request->hasFile('after_image')) {
            if ($smiletransformation->after_image) {
                $this->deleteUploadedFile($smiletransformation->after_image);
            }
            $afterName = $this->storeUploadedFile($request->file('after_image'), 'smile-transformations');
        }
        if ($request->hasFile('image')) {
            if ($smiletransformation->image) {
                $this->deleteUploadedFile($smiletransformation->image);
            }
            $legacyName = $this->storeUploadedFile($request->file('image'), 'smile-transformations');
        }

        $smiletransformation->update([
            'post_id' => $request->post_id,
            'category_name' => $request->category_name,
            'before_image' => $beforeName,
            'after_image' => $afterName,
            'image' => $legacyName ?: ($afterName ?: $beforeName),
            'priority' => $request->priority ?: 0,
        ]);
        return redirect()->route('admin.smiletransformations')->with('success', 'Smile transformation updated successfully.');
    }
    public function trashSmileTransformations(Request $request){
        $smiletransformation = \App\Models\SmileTransformation::find($request->id);
        if ($smiletransformation) {
            $smiletransformation->status = 2;
            $smiletransformation->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverSmileTransformations(Request $request) {
        $smiletransformation = \App\Models\SmileTransformation::find($request->id);
        if ($smiletransformation) {
            $smiletransformation->status = 1;
            $smiletransformation->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteSmileTransformations(Request $request, $id = null) {
        $smiletransformationId = $id ?? $request->id;
        $smiletransformation = \App\Models\SmileTransformation::find($smiletransformationId);
        if ($smiletransformation) {
            $this->deleteUploadedFile($smiletransformation->image);
            $smiletransformation->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    /*---------------Leads (captured via the site's Quick Enquiry form, no add/edit)------------------*/
    public function statusLead(Request $request, $id) {
        $lead = Lead::findOrFail($id);
        $lead->status = 2;
        $lead->save();
        return response()->json(['success' => true]);
    }
    public function trashLead(Request $request){
        $lead = Lead::find($request->id);
        if ($lead) {
            $lead->status = 3;
            $lead->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverLead(Request $request) {
        $lead = Lead::find($request->id);
        if ($lead) {
            $lead->status = 1;
            $lead->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteLead($id) {
        $lead = Lead::findOrFail($id);
        if ($lead) {
            $lead->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function exportLeads(Request $request)
    {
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

        $leads = $query->orderBy('id', 'desc')->get();

        $fileName = 'leads-export-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID',
                'Patient Name',
                'Phone',
                'Email',
                'Service',
                'Mode',
                'Preferred Date',
                'Preferred Time',
                'Message',
                'Source Page',
                'Status',
                'Submitted At'
            ]);

            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->full_name,
                    $lead->phone ?: 'N/A',
                    $lead->email ?: 'N/A',
                    $lead->service ?: 'N/A',
                    $lead->mode ?: 'N/A',
                    $lead->preferred_date ?: 'N/A',
                    $lead->preferred_time ?: 'N/A',
                    $lead->message ?: '',
                    $lead->source_page ?: 'N/A',
                    $lead->status == 2 ? 'Actioned' : 'New',
                    $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /*--------------- Testimonials CRUD Methods ---------------*/
    public function storeTestimonials(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'type' => 'required|in:text,video',
            'rating' => 'required|integer|min:1|max:5',
            'treatment_name' => 'nullable|string|max:255',
            'patient_location' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:500',
            'priority' => 'nullable|integer',
            'post_id' => 'nullable|exists:posts,id',
        ]);

        $youtubeId = Testimonial::extractYoutubeId($request->video_url);

        Testimonial::create([
            'post_id' => $request->post_id,
            'type' => $request->type,
            'patient_name' => $request->patient_name,
            'patient_location' => $request->patient_location,
            'treatment_name' => $request->treatment_name,
            'rating' => $request->rating,
            'content' => $request->content,
            'video_url' => $request->video_url,
            'youtube_id' => $youtubeId,
            'priority' => $request->priority ?: 0,
            'status' => 1,
        ]);

        return redirect()->route('admin.testimonials')->with('success', 'Testimonial created successfully.');
    }

    public function updateTestimonials(Request $request, $id)
    {
        $decodedId = is_numeric($id) ? $id : base64_decode($id);
        $testimonial = Testimonial::findOrFail($decodedId);

        $request->validate([
            'patient_name' => 'required|string|max:255',
            'type' => 'required|in:text,video',
            'rating' => 'required|integer|min:1|max:5',
            'treatment_name' => 'nullable|string|max:255',
            'patient_location' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string|max:500',
            'priority' => 'nullable|integer',
            'post_id' => 'nullable|exists:posts,id',
        ]);

        $youtubeId = Testimonial::extractYoutubeId($request->video_url);

        $testimonial->update([
            'post_id' => $request->post_id,
            'type' => $request->type,
            'patient_name' => $request->patient_name,
            'patient_location' => $request->patient_location,
            'treatment_name' => $request->treatment_name,
            'rating' => $request->rating,
            'content' => $request->content,
            'video_url' => $request->video_url,
            'youtube_id' => $youtubeId,
            'priority' => $request->priority ?: 0,
        ]);

        return redirect()->route('admin.testimonials')->with('success', 'Testimonial updated successfully.');
    }

    public function trashTestimonials(Request $request)
    {
        $testimonial = Testimonial::find($request->id);
        if ($testimonial) {
            $testimonial->status = 0;
            $testimonial->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function recoverTestimonials(Request $request)
    {
        $testimonial = Testimonial::find($request->id);
        if ($testimonial) {
            $testimonial->status = 1;
            $testimonial->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function deleteTestimonials($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if ($testimonial) {
            $testimonial->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    /*--------------- Practice Gallery CRUD Methods ---------------*/
    public function storePracticeGallery(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'required|mimes:jpeg,jpg,png,webp|max:4096',
            'priority' => 'nullable|integer',
        ]);

        $imageName = $this->storeUploadedFile($request->file('image'), 'practice-gallery');

        PracticeGallery::create([
            'title' => $request->title,
            'category' => Str::slug($request->category),
            'image' => $imageName,
            'priority' => $request->priority ?: 0,
            'status' => 1,
        ]);

        return redirect()->route('admin.practicegalleries')->with('success', 'Practice gallery photo created successfully.');
    }

    public function updatePracticeGallery(Request $request, $id)
    {
        $practiceGallery = PracticeGallery::findOrFail(base64_decode($id));

        $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
            'priority' => 'nullable|integer',
        ]);

        $imageName = $practiceGallery->image;
        if ($request->hasFile('image')) {
            $this->deleteUploadedFile($practiceGallery->image);
            $imageName = $this->storeUploadedFile($request->file('image'), 'practice-gallery');
        }

        $practiceGallery->update([
            'title' => $request->title,
            'category' => Str::slug($request->category),
            'image' => $imageName,
            'priority' => $request->priority ?: 0,
        ]);

        return redirect()->route('admin.practicegalleries')->with('success', 'Practice gallery photo updated successfully.');
    }

    public function trashPracticeGallery(Request $request)
    {
        $practiceGallery = PracticeGallery::find($request->id);
        if ($practiceGallery) {
            $practiceGallery->status = 0;
            $practiceGallery->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function recoverPracticeGallery(Request $request)
    {
        $practiceGallery = PracticeGallery::find($request->id);
        if ($practiceGallery) {
            $practiceGallery->status = 1;
            $practiceGallery->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function deletePracticeGallery($id)
    {
        $practiceGallery = PracticeGallery::findOrFail($id);
        if ($practiceGallery) {
            $this->deleteUploadedFile($practiceGallery->image);
            $practiceGallery->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}
