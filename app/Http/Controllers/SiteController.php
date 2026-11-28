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

        return back()->with('success', 'Thanks! Baskethollow will follow up within one business day.');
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
            'strawberry-u-pick' => [
                'title' => 'Strawberry U-Pick',
                'summary' => 'June rows with morning maps and flat containers.',
                'body' => 'Strawberry mornings open the ripest beds first. Guests check out by flat with calibrated scales when needed.',
                'image' => 'https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=1600&q=80',
            ],
            'blueberry-u-pick' => [
                'title' => 'Blueberry U-Pick',
                'summary' => 'Midsummer highbush rows with shade stops.',
                'body' => 'Blueberry blocks rotate so bushes rest between heavy days while maps stay current.',
                'image' => 'https://images.unsplash.com/photo-1498557850523-fd3d11862cc4?auto=format&fit=crop&w=1600&q=80',
            ],
            'cherry-u-pick' => [
                'title' => 'Cherry U-Pick',
                'summary' => 'Sweet cherry windows with ladder rules posted.',
                'body' => 'Cherry days include height and ladder guidance so families pick safely and leave trees healthy.',
                'image' => 'https://images.unsplash.com/photo-1559181567-c3190ca9959b?auto=format&fit=crop&w=1600&q=80',
            ],
            'peach-u-pick' => [
                'title' => 'Peach U-Pick',
                'summary' => 'Soft-fruit etiquette and gentle handling reminders.',
                'body' => 'Peach rows open by ripeness wave. Staff remind guests to cradle fruit — no shaking trees.',
                'image' => 'https://images.unsplash.com/photo-1598514982901-ae62764f74fd?auto=format&fit=crop&w=1600&q=80',
            ],
            'apple-u-pick' => [
                'title' => 'Apple U-Pick',
                'summary' => 'Fall varieties labeled by block with taste notes.',
                'body' => 'Apple weekends post variety maps so guests looking for baking vs fresh-eating know where to walk.',
                'image' => 'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-picking-day' => [
                'title' => 'Group Picking Day',
                'summary' => 'Clubs and camps with reserved arrival windows.',
                'body' => 'Groups get container counts, chaperone notes, and invoice-ready totals after weigh-out.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
