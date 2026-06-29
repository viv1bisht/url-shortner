<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    /**
     * Display URLs based on user role.
     */
public function index()
{
    $user = auth()->user();

    if ($user->role->name == 'SuperAdmin') {

        $urls = Url::latest()->get();

    } elseif ($user->role->name == 'Admin') {

        $urls = Url::where('company_id', $user->company_id)
                    ->latest()
                    ->get();

    } elseif (in_array($user->role->name, ['Sales', 'Manager'])) {

        $urls = Url::where('user_id', $user->id)
                    ->latest()
                    ->get();

    } else {

        abort(403);

    }

    return view('urls.index', compact('urls'));
}

    /**
     * Show Create Form
     */
    public function create()
    {
        return view('urls.create');
    }

    /**
     * Store Short URL
     */
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => [
                'required',
                'url',
                'max:2048',
            ],
        ]);

        Url::create([
            'company_id'   => auth()->user()->company_id,
            'user_id'      => auth()->id(),
            'original_url' => $request->original_url,
            'short_code'   => $this->generateUniqueCode(),
            'clicks'       => 0,
        ]);

        return redirect()
            ->route('urls.index')
            ->with('success', 'Short URL Created Successfully');
    }

    /**
     * Redirect Short URL
     */
    public function redirect($code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();

        $url->increment('clicks');

        return redirect()->away($url->original_url);
    }

    /**
     * Generate Unique Short Code
     */
    private function generateUniqueCode()
    {
        do {

            $code = Str::random(6);

        } while (Url::where('short_code', $code)->exists());

        return $code;
    }

    public function edit(Url $url)
{
     
    if (
        auth()->user()->role->name == 'Admin' &&
        $url->company_id != auth()->user()->company_id
    ) {
        abort(403);
    }

    // Me
    if (
        auth()->user()->role->name == 'Member' &&
        $url->user_id != auth()->id()
    ) {
        abort(403);
    }

    return view('urls.edit', compact('url'));
}

public function update(Request $request, Url $url)
{
    $request->validate([
        'original_url' => 'required|url|max:2048',
    ]);

    if (
        auth()->user()->role->name == 'Admin' &&
        $url->company_id != auth()->user()->company_id
    ) {
        abort(403);
    }

    if (
        auth()->user()->role->name == 'Member' &&
        $url->user_id != auth()->id()
    ) {
        abort(403);
    }

    $url->update([
        'original_url' => $request->original_url,
    ]);

    return redirect()->route('urls.index')
        ->with('success', 'URL Updated Successfully');
}

public function destroy(Url $url)
{
    if (
        auth()->user()->role->name == 'Admin' &&
        $url->company_id != auth()->user()->company_id
    ) {
        abort(403);
    }

    if (
        auth()->user()->role->name == 'Member' &&
        $url->user_id != auth()->id()
    ) {
        abort(403);
    }

    $url->delete();

    return redirect()->route('urls.index')
        ->with('success', 'URL Deleted Successfully');
}


}