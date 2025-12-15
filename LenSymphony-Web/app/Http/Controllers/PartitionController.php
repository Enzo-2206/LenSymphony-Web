<?php

namespace App\Http\Controllers;


use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class PartitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partitions = Partition::latest()->paginate(10);
        return view('partitions.index', compact('partitions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('partitions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:50',
            'composer'      => 'required|string|max:50',
            'genre'         => 'required|string|max:20',
            'description'   => 'nullable|string', // Peut être vide
            'musicxml_file' => 'required|file|mimes:xml,musicxml,txt|max:10240', // Max 10Mo
        ]);
        if ($request->hasFile('musicxml_file')) {
            $path = $request->file('musicxml_file')->store('partitions', 'public');
            $validated['musicxml_file'] = $path;
        }
        $validated['user_id'] = Auth::id();
        Partition::create($validated);
        return redirect()->route('partitions.index')
            ->with('success', 'Score successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Partition $partition)
    {
        return view('partitions.show', compact('partition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partition $partition)
    {
        // Security: We verify that the user is indeed the owner.
        if (Auth::id() !== $partition->user_id) {
            abort(403, 'Action non autorisée.');
        }

        return view('partitions.edit', compact('partition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partition $partition)
    {
        if (Auth::id() !== $partition->user_id) {
            abort(403);
        }
        $validated = $request->validate([
            'title'         => 'required|string|max:50',
            'composer'      => 'required|string|max:50',
            'genre'         => 'required|string|max:20',
            'description'   => 'nullable|string',
            'musicxml_file' => 'nullable|file|mimes:xml,musicxml,txt|max:10240',
        ]);
        if ($request->hasFile('musicxml_file')) {
            // Delete the old file so as not to clutter up the server
            if ($partition->musicxml_file) {
                Storage::disk('public')->delete($partition->musicxml_file);
            }
            // Store the new one
            $path = $request->file('musicxml_file')->store('partitions', 'public');
            $validated['musicxml_file'] = $path;
        }

        // Update
        $partition->update($validated);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition updated successfully! !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partition $partition)
    {
        if (Auth::id() !== $partition->user_id) {
            abort(403);
        }


        if ($partition->musicxml_file) {
            Storage::disk('public')->delete($partition->musicxml_file);
        }
        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition deleted !.');
    }

}
