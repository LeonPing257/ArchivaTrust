<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Category;
use App\Models\Document;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Document::query();

        // Filtrer selon les permissions de l'utilisateur
        if (!auth()->user()->isAdmin()) {
            $query->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhere('published_at', '!=', null);
            });
        }

        // Filtrage et recherche
        if ($request->has('search')) {
            $query->search($request->input('search'));
        }

        if ($request->has('category')) {
            $query->byCategory($request->input('category'));
        }

        if ($request->has('tag')) {
            $query->byTag($request->input('tag'));
        }

        if ($request->has('author')) {
            $query->byAuthor($request->input('author'));
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->betweenDates($request->input('date_from'), $request->input('date_to'));
        }

        $documents = $query->with(['category', 'user', 'tags'])
                           ->active()
                           ->paginate(12);

        $categories = Category::where('is_active', true)
                             ->where('parent_id', null)
                             ->get();

        $tags = Tag::all();

        return view('documents.index', compact('documents', 'categories', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('create', Document::class);

        $categories = Category::where('is_active', true)->get();
        $tags = Tag::all();

        return view('documents.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDocumentRequest $request)
    {
        // L'autorisation est vérifiée dans la FormRequest

        // Traiter le fichier
        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents/' . auth()->id(), $filename, 'public');

        // Créer le document
        $document = Document::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'file_path' => $filePath,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'category_id' => $request->input('category_id'),
            'user_id' => auth()->id(),
            'published_at' => $request->has('publish') ? now() : null,
        ]);

        // Ajouter les tags
        if ($request->has('tags')) {
            $document->syncTags($request->input('tags'));
        }

        return redirect()->route('documents.show', $document)
                       ->with('success', 'Document créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('view', $document);

        // Récupérer les accès récents au document
        $recent_access = $document->accessLogs()->latest()->get();

        return view('documents.show', compact('document', 'recent_access'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('update', $document);

        $categories = Category::where('is_active', true)->get();
        $tags = Tag::all();

        return view('documents.edit', compact('document', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDocumentRequest $request, Document $document)
    {
        // L'autorisation est vérifiée dans la FormRequest

        $document->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
            'is_archived' => $request->input('is_archived', false),
        ]);

        // Synchroniser les tags
        if ($request->has('tags')) {
            $document->syncTags($request->input('tags'));
        }

        return redirect()->route('documents.show', $document)
                       ->with('success', 'Document mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('delete', $document);

        $document->delete();

        return redirect()->route('documents.index')
                       ->with('success', 'Document supprimé avec succès.');
    }

    /**
     * Download the specified resource.
     */
    public function download(Document $document)
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('download', $document);

        // Enregistrer l'accès
        $document->logAccess(auth()->user(), 'download', request()->ip(), request()->userAgent());

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    /**
     * Preview the specified resource (PDF ou image).
     */
    public function preview(Document $document)
    {
        // Vérifier l'autorisation via la policy
        $this->authorize('view', $document);

        // Enregistrer l'accès
        $document->logAccess(auth()->user(), 'preview', request()->ip(), request()->userAgent());

        return view('documents.preview', compact('document'));
    }

    /**
     * Search for documents with advanced criteria.
     */
    public function search(Request $request)
    {
        $query = Document::query();

        // Filtrer selon les permissions
        if (!auth()->user()->isAdmin()) {
            $query->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhere('published_at', '!=', null);
            });
        }

        // Critères de recherche
        if ($request->has('keyword')) {
            $query->search($request->input('keyword'));
        }

        if ($request->has('category_id')) {
            $query->byCategory($request->input('category_id'));
        }

        if ($request->has('tag_id')) {
            $tagId = $request->input('tag_id');
            $tag = Tag::find($tagId);
            if ($tag) {
                $query->byTag($tag->slug);
            }
        }

        if ($request->has('author_id')) {
            $query->byAuthor($request->input('author_id'));
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->betweenDates($request->input('date_from'), $request->input('date_to'));
        }

        if ($request->has('file_type')) {
            $query->byFileType($request->input('file_type'));
        }

        $documents = $query->with(['category', 'user', 'tags'])
                           ->active()
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);

        return view('documents.search-results', compact('documents'));
    }
}
