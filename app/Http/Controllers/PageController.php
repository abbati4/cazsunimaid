<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'featuredProjects' => Project::where('is_featured', true)->latest()->take(3)->get(),
            'projects' => Project::latest()->take(6)->get(),
            'partners' => Partner::latest()->take(8)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'stats' => [
                'projects' => Project::count(),
                'partners' => Partner::count(),
                'publications' => Publication::count(),
                'team' => TeamMember::count(),
            ],
        ]);
    }

    public function about()
    {
        return view('about', [
            'director' => TeamMember::where('is_director', true)->first(),
            'team' => TeamMember::orderBy('sort_order')->get(),
        ]);
    }

    public function projects()
    {
        return view('projects.index', [
            'projects' => Project::latest()->paginate(9),
            'themes' => Project::whereNotNull('theme')->distinct()->pluck('theme'),
        ]);
    }

    public function project(Project $project)
    {
        return view('projects.show', [
            'project' => $project->load('partners'),
            'related' => Project::where('id', '!=', $project->id)->where('theme', $project->theme)->take(3)->get(),
        ]);
    }

    public function partners()
    {
        return view('partners', [
            'partners' => Partner::all()->groupBy('type'),
        ]);
    }

    public function news()
    {
        return view('news.index', [
            'posts' => Post::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function post(Post $post)
    {
        return view('news.show', [
            'post' => $post,
            'recent' => Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(4)->get(),
        ]);
    }

    public function publications()
    {
        return view('publications', [
            'publications' => Publication::orderByDesc('year')->get()->groupBy('year'),
        ]);
    }

    public function gallery()
    {
        return view('gallery', [
            'albums' => GalleryItem::whereNotNull('image')->get()->groupBy(fn ($i) => $i->album ?: 'General'),
        ]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thank you for your message. The Centre will respond to you shortly.');
    }
}
