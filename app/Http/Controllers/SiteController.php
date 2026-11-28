<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Riverbend will confirm your paddle window within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'solo-kayak-rental' => [
                'title' => 'Solo Kayak Rental',
                'summary' => 'Stable recreational kayaks for scenic French Broad miles.',
                'body' => 'Riverbend outfits solo paddlers with a fitted PFD, paddle, and brief on currents. Ideal for fitness paddles and quiet morning floats when levels cooperate.',
                'image' => 'https://images.unsplash.com/photo-1544551763-6461baad7495?auto=format&fit=crop&w=1600&q=80',
            ],
            'tandem-kayak-rental' => [
                'title' => 'Tandem Kayak Rental',
                'summary' => 'Two-person kayaks for couples and friends who want to share a hull.',
                'body' => 'Tandems keep conversation easy and reduce the boat count for pairs. We brief steering roles so the stern paddler can track straight on mild current.',
                'image' => 'https://images.unsplash.com/photo-1472745942893-4b9f73092574?auto=format&fit=crop&w=1600&q=80',
            ],
            'canoe-rental' => [
                'title' => 'Canoe Rental',
                'summary' => 'Open canoes for families, dogs-friendly crews, and gear-friendly day trips.',
                'body' => 'Canoes offer space and stability for mixed-ability groups. We cover boarding, trim, and how to handle a gentle ferry angle on the French Broad.',
                'image' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80',
            ],
            'river-shuttle' => [
                'title' => 'River Shuttle Service',
                'summary' => 'Van shuttles between put-in and take-out so your car stays put.',
                'body' => 'Skip the two-car puzzle. Riverbend stages shuttles timed to your rental window and tracks seats in the ERP so vans are not overbooked.',
                'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80',
            ],
            'sunset-paddle' => [
                'title' => 'Sunset Paddle',
                'summary' => 'Golden-hour floats with staged take-out before full dark.',
                'body' => 'Sunset paddles launch later and recover before dusk deepens. Bring a light layer — mountain evenings cool fast even in summer.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-outings' => [
                'title' => 'Group Outings',
                'summary' => 'Corporate and family pods with multi-boat staging and briefing.',
                'body' => 'We block a pod of kayaks or canoes, brief the group once, and stagger launches so the shuttle stays efficient. Invoices can roll to one company record.',
                'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}