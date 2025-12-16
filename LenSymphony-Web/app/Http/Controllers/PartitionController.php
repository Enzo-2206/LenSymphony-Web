<?php

namespace App\Http\Controllers;


use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class PartitionController extends Controller
{
    use AuthorizesRequests;
    public function home()
    {

        $partitions = Partition::withCount('arrangements')
            ->orderBy('arrangements_count', 'desc')
            ->take(8)
            ->get();

        return view('welcome', compact('partitions'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Will be used to display the number of associated arrangements
        $query = Partition::withCount('arrangements')->latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        //Filter by Genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }
        $partitions = $query->get();
        $genres = Partition::select('genre')->distinct()->pluck('genre');
        return view('partitions.index', compact('partitions', 'genres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Partition::class);
        return view('partitions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Partition::class);
        $validated = $request->validate([
            'title'         => 'required|string|max:50',
            'composer'      => 'required|string|max:50',
            'genre'         => 'required|string|max:20',
            'description'   => 'nullable|string',
            'musicxml_file' => 'required|file|mimes:xml,musicxml,txt|max:10240',
        ]);
        if ($request->hasFile('musicxml_file')) {
            $path = $request->file('musicxml_file')->store('partitions', 'public');
            $validated['musicxml_file'] = $path;
        }
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('partitions', 'public');
            $validated['pdf_file'] = $pdfPath;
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
        $partition->load([
            'arrangements' => function($query) {
                $query->with('user')
                    ->withCount(['likes', 'dislikes', 'comments']);
            }
        ]);

        $partition->loadCount('arrangements');

        return view('partitions.show', compact('partition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partition $partition)
    {
        $this->authorize('update', $partition);

        return view('partitions.edit', compact('partition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partition $partition)
    {
        $this->authorize('update', $partition);
        $validated = $request->validate([
            'title'         => 'required|string|max:50',
            'composer'      => 'required|string|max:50',
            'genre'         => 'required|string|max:20',
            'description'   => 'nullable|string',
            'musicxml_file' => 'nullable|file|mimes:xml,musicxml,txt|max:10240',
        ]);
        if ($request->hasFile('musicxml_file')) {

            if ($partition->arrangements()->count() > 0) {
                $count = $partition->arrangements()->count();
                $partition->arrangements()->delete();

                session()->flash('alert.warning', "Attention : Le fichier de partition ayant été modifié, les $count arrangements associés ont été supprimés car ils ne correspondaient plus à l'œuvre.");
            }

            if ($partition->musicxml_file) {
                Storage::disk('public')->delete($partition->musicxml_file);
            }

            $path = $request->file('musicxml_file')->store('partitions', 'public');
            $validated['musicxml_file'] = $path;
        }
        if ($request->hasFile('pdf_file')) {
            if ($partition->pdf_file) {
                Storage::disk('public')->delete($partition->pdf_file);
            }

            $pdfPath = $request->file('pdf_file')->store('partitions', 'public');
            $validated['pdf_file'] = $pdfPath;
        }

        // Update
        $partition->update($validated);

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Partition mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partition $partition)
    {
        $this->authorize('delete', $partition);


        if ($partition->musicxml_file) {
            Storage::disk('public')->delete($partition->musicxml_file);
        }
        if ($partition->pdf_file) {
            Storage::disk('public')->delete($partition->pdf_file);
        }
        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition deleted !.');
    }

}
