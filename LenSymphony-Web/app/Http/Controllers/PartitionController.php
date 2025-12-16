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
        // On récupère les partitions, on compte les arrangements
        // On trie par celles qui en ont le plus (descending)
        // On en prend juste 8 pour la vitrine
        $partitions = Partition::withCount('arrangements')
            ->orderBy('arrangements_count', 'desc')
            ->take(8)
            ->get();

        // Assurez-vous que votre fichier de vue "Bienvenue" s'appelle bien 'welcome.blade.php' ou 'home.blade.php'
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
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('composer', 'like', "%{$search}%");
            });
        }

        //Filter by Genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }
        $partitions = Partition::all();
        $genres = Partition::select('genre')->distinct()->pluck('genre');
        return view('partitions.index', compact('partitions'));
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
        $partition->load('arrangements');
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
        $this->authorize('delete', $partition);


        if ($partition->musicxml_file) {
            Storage::disk('public')->delete($partition->musicxml_file);
        }
        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition deleted !.');
    }

}
