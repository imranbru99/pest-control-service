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

        return back()->with('success', 'Thanks! Shieldroot will follow up within one business day.');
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
            'quarterly-barrier' => [
                'title' => 'Quarterly Exterior Barrier',
                'summary' => 'Perimeter treatments on a published cadence.',
                'body' => 'Shieldroot reminds owners before each quarter and logs products on the ticket.',
                'image' => 'https://images.unsplash.com/photo-1632935254449-e999e5f4c1c0?auto=format&fit=crop&w=1600&q=80',
            ],
            'interior-treatment' => [
                'title' => 'Interior Treatment',
                'summary' => 'Targeted indoor follow-ups for activity spots.',
                'body' => 'Interiors focus on kitchens, baths, and entry paths with pet-aware timing notes.',
                'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80',
            ],
            'rodent-exclusion' => [
                'title' => 'Rodent Exclusion',
                'summary' => 'Seal points, station maps, and monitoring.',
                'body' => 'Exclusion comes before baiting so populations do not rebound through the same gaps.',
                'image' => 'https://images.unsplash.com/photo-1584622781867-64310d961c86?auto=format&fit=crop&w=1600&q=80',
            ],
            'wasp-nest-removal' => [
                'title' => 'Wasp / Nest Removal',
                'summary' => 'Safe nest treatments and removal windows.',
                'body' => 'Same-day slots open when weather and access allow.',
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'termite-inspection' => [
                'title' => 'Termite Inspection',
                'summary' => 'Visual inspections with moisture notes.',
                'body' => 'Findings are documented for owners and, when needed, specialist referrals.',
                'image' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-kitchen-ipm' => [
                'title' => 'Commercial Kitchen IPM',
                'summary' => 'Scheduled IPM for restaurants and cafes.',
                'body' => 'Kitchen plans include station maps and service logs for health audits.',
                'image' => 'https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
