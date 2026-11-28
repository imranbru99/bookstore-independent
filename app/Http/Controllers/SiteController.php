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

        return back()->with('success', 'Thanks! Boundleaf will follow up within one business day.');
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
            'special-order' => [
                'title' => 'Special Order',
                'summary' => 'Out-of-stock and hard-to-find titles with hold notifications.',
                'body' => 'Boundleaf tracks publisher ETA on the order so you are not guessing.',
                'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80',
            ],
            'author-event' => [
                'title' => 'Author Event Tickets',
                'summary' => 'Readings and signings with seat counts and book inventory.',
                'body' => 'Event tickets and title stock stay linked so we do not oversell.',
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1600&q=80',
            ],
            'book-club-kit' => [
                'title' => 'Book Club Kit',
                'summary' => 'Multiple copies plus discussion notes for clubs.',
                'body' => 'Kits include holds across editions when needed.',
                'image' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-bulk' => [
                'title' => 'School Bulk Order',
                'summary' => 'Classroom sets with invoicing for districts and PTAs.',
                'body' => 'We manage ISBNs, quantities, and delivery windows.',
                'image' => 'https://images.unsplash.com/photo-1456513080405-487762adb570?auto=format&fit=crop&w=1600&q=80',
            ],
            'gift-wrap' => [
                'title' => 'Gift Wrap Desk',
                'summary' => 'Wrap for birthdays and holidays with bookmark notes.',
                'body' => 'Quick tickets at the counter.',
                'image' => 'https://images.unsplash.com/photo-1476275466078-4007374efbbe?auto=format&fit=crop&w=1600&q=80',
            ],
            'title-search' => [
                'title' => 'Title Search Help',
                'summary' => 'Bookseller-assisted discovery across genres.',
                'body' => 'Bring a mood, a grade level, or a half-remembered cover.',
                'image' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
