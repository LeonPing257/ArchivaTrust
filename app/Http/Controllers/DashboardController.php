<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DashboardController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isContributor()) {
            return $this->contributorDashboard();
        } else {
            return $this->readerDashboard();
        }
    }

    /**
     * Admin Dashboard
     */
    private function adminDashboard()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalDocuments' => Document::count(),
            'totalCategories' => Category::count(),
            'totalTags' => Tag::count(),
            'recentAccessLogs' => AccessLog::with(['user', 'document' => function ($query) {
                $query->withTrashed();
            }])
                                           ->orderBy('accessed_at', 'desc')
                                           ->limit(20)
                                           ->get(),
            'documentsPerCategory' => Category::withCount('documents')
                                              ->where('parent_id', null)
                                              ->get(),
            'topDownloads' => Document::orderBy('download_count', 'desc')
                                      ->limit(10)
                                      ->get(),
            'topViews' => Document::orderBy('view_count', 'desc')
                                   ->limit(10)
                                   ->get(),
            'topTags' => Tag::orderBy('usage_count', 'desc')
                            ->limit(10)
                            ->get(),
        ];

        return view('dashboard.admin', compact('stats'));
    }

    /**
     * Contributor Dashboard
     */
    private function contributorDashboard()
    {
        $user = auth()->user();

        $stats = [
            'myDocuments' => $user->documents()->count(),
            'myDocumentsArchived' => $user->documents()->where('is_archived', true)->count(),
            'recentDocuments' => $user->documents()
                                      ->with('category')
                                      ->orderBy('created_at', 'desc')
                                      ->limit(10)
                                      ->get(),
            'recentAccess' => $user->accessLogs()
                                   ->with(['document' => function ($query) {
                                       $query->withTrashed();
                                   }])
                                   ->orderBy('accessed_at', 'desc')
                                   ->limit(10)
                                   ->get(),
            'mostDownloaded' => $user->documents()
                                     ->orderBy('download_count', 'desc')
                                     ->limit(5)
                                     ->get(),
        ];

        return view('dashboard.contributor', compact('stats'));
    }

    /**
     * Reader Dashboard
     */
    private function readerDashboard()
    {
        $user = auth()->user();

        $stats = [
            'recentAccess' => $user->accessLogs()
                                   ->with(['document' => function ($query) {
                                       $query->withTrashed();
                                   }])
                                   ->orderBy('accessed_at', 'desc')
                                   ->limit(20)
                                   ->get(),
            'recentDocuments' => Document::where('published_at', '!=', null)
                                         ->where('is_archived', false)
                                         ->orderBy('published_at', 'desc')
                                         ->limit(10)
                                         ->get(),
            'mostPopular' => Document::where('published_at', '!=', null)
                                      ->where('is_archived', false)
                                      ->orderBy('view_count', 'desc')
                                      ->limit(5)
                                      ->get(),
        ];

        return view('dashboard.reader', compact('stats'));
    }

    /**
     * Global statistics
     */
    public function statistics()
    {
        $this->authorize('isAdmin', User::class);

        $totalAccesses = AccessLog::count();
        $totalDownloads = AccessLog::where('action', 'download')->count();
        $totalViews = AccessLog::where('action', 'view')->count();

        $accessesByDay = AccessLog::selectRaw('DATE(accessed_at) as date, COUNT(*) as count')
                                   ->groupBy('date')
                                   ->orderBy('date', 'desc')
                                   ->limit(30)
                                   ->get();

        $accessesByUser = AccessLog::selectRaw('user_id, COUNT(*) as count')
                                    ->with('user')
                                    ->groupBy('user_id')
                                    ->orderBy('count', 'desc')
                                    ->limit(20)
                                    ->get();

        return view('dashboard.statistics', compact(
            'totalAccesses',
            'totalDownloads',
            'totalViews',
            'accessesByDay',
            'accessesByUser'
        ));
    }
}
