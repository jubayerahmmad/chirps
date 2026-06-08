<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $chirps = Chirp::with('user')->latest()->take(50)->get();

        // Web version: render the home page.
        if (! $request->is('api/*')) {
            return view('home', ['chirps' => $chirps]);
        }

        // API version: return JSON.
        return response()->json($chirps);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request.
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        // Create the chirp for the authenticated user.
        $chirp = auth()->user()->chirps()->create($validated);

        // Web version: redirect back to the timeline.
        if (! $request->is('api/*')) {
            return redirect('/')->with('success', 'Chirp Created');
        }

        // API version: return the new record.
        return response()->json($chirp, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chirp $chirp)
    {
        if ($chirp->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('chirps.edit', compact('chirp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chirp $chirp)
    {
        if ($chirp->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Validate the request.
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        // Update the chirp.
        $chirp->update($validated);

        // Web version: redirect with a flash message.
        if (! $request->is('api/*')) {
            return redirect('/')->with('success', 'Chirp updated!');
        }

        // API version: return the updated record.
        return response()->json($chirp);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Chirp $chirp)
    {
        if ($chirp->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $chirp->delete($chirp->id);

        // Web version: redirect back to the timeline.
        if (! $request->is('api/*')) {
            return redirect('/')->with('success', 'Chirp Deleted');
        }

        // API version: no content is needed after delete.
        return response()->noContent();
    }
}
