<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Redirect as CustomRedirect;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = CustomRedirect::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('from_url', 'like', "%{$search}%")
                  ->orWhere('to_url', 'like', "%{$search}%");
            });
        }

        $redirects = $query->orderBy('id', 'desc')->paginate(25)->withQueryString();

        return view('backend.redirects', [
            'title' => 'URL Redirects',
            'redirects' => $redirects,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_url' => 'required|string|max:255|unique:redirects,from_url',
            'to_url' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
        ], [
            'from_url.unique' => 'A redirect rule for this Source URL already exists.',
        ]);

        $fromUrl = '/' . ltrim(trim($request->from_url), '/');
        $toUrl = trim($request->to_url);

        CustomRedirect::create([
            'from_url' => $fromUrl,
            'to_url' => $toUrl,
            'status_code' => (int) $request->status_code,
            'status' => 1,
        ]);

        return redirect()->route('admin.redirects')->with('success', 'URL Redirect rule added successfully.');
    }

    public function update(Request $request, $id)
    {
        $redirect = CustomRedirect::findOrFail($id);

        $request->validate([
            'from_url' => 'required|string|max:255|unique:redirects,from_url,' . $redirect->id,
            'to_url' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
        ]);

        $fromUrl = '/' . ltrim(trim($request->from_url), '/');
        $toUrl = trim($request->to_url);

        $redirect->update([
            'from_url' => $fromUrl,
            'to_url' => $toUrl,
            'status_code' => (int) $request->status_code,
        ]);

        return redirect()->route('admin.redirects')->with('success', 'URL Redirect rule updated successfully.');
    }

    public function destroy($id)
    {
        $redirect = CustomRedirect::findOrFail($id);
        $redirect->delete();

        return redirect()->route('admin.redirects')->with('success', 'URL Redirect rule deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $redirect = CustomRedirect::findOrFail($id);
        $redirect->status = $redirect->status == 1 ? 0 : 1;
        $redirect->save();

        return redirect()->route('admin.redirects')->with('success', 'Redirect status updated.');
    }
}
