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

        return back()->with('success', 'Thanks! Glazehook will follow up within one business day.');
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
            'retail-counter' => [
                'title' => 'Retail Counter',
                'summary' => 'Fresh yeast and cake donuts with daily glaze boards.',
                'body' => 'Glazehook fries in published windows and tickets allergens so counter sales stay clear.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'catering-boxes' => [
                'title' => 'Catering Boxes',
                'summary' => 'Assorted dozens for offices and events with delivery slots.',
                'body' => 'Box counts and glaze mixes live on one catering job — not a sticky note.',
                'image' => 'https://images.unsplash.com/photo-1626094309830-abbb0c99bc17?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-trays' => [
                'title' => 'Wholesale Trays',
                'summary' => 'Morning trays for cafes with standing pickup times.',
                'body' => 'We schedule trays against cafe open so product is still warm.',
                'image' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c2b1?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-glaze' => [
                'title' => 'Custom Glaze Runs',
                'summary' => 'Brand colors and flavors for launches and parties.',
                'body' => 'Pilot notes capture glaze, topping, and count before scaling.',
                'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1600&q=80',
            ],
            'pop-up-fry' => [
                'title' => 'Pop-Up Fry Days',
                'summary' => 'Off-site fry setups for markets and festivals.',
                'body' => 'Event kits and staffing hours are inventory-tracked like any other order.',
                'image' => 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'standing-order' => [
                'title' => 'Office Standing Orders',
                'summary' => 'Weekly trays on a fixed route.',
                'body' => 'Ideal for teams that want predictable mornings without daily calls.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
