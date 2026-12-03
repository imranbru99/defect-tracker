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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Defect Tracker',
                'category' => 'Manufacturing',
                'blurb' => 'Work order, Batch, Good quantity, Released, Reference, Sequence',
                'body' => 'Primehouse records Defect Tracker for Defect Tracker in Casablanca.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Defect Tracker',
                'category' => 'Manufacturing',
                'blurb' => 'Account, Contact, City, Credit ok, Window start, External reference',
                'body' => 'Primehouse records Accounts · Defect Tracker for Defect Tracker in Casablanca.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Primehouse',
                'category' => 'Manufacturing',
                'blurb' => 'Payer, Issued, Due, Tax, Reference, Currency',
                'body' => 'Primehouse records Money · Primehouse for Defect Tracker in Casablanca.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Casablanca',
                'category' => 'Manufacturing',
                'blurb' => 'Role title, Shift, Hourly rate, Overtime ok, Badge, Language',
                'body' => 'Primehouse records Crew · Casablanca for Defect Tracker in Casablanca.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Defect Tracker',
                'category' => 'Manufacturing',
                'blurb' => 'Item, Supplier SKU, Last cost, Supplier contact, Quality ok, Currency',
                'body' => 'Primehouse records Suppliers · Defect Tracker for Defect Tracker in Casablanca.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Primehouse',
                'category' => 'Manufacturing',
                'blurb' => 'Witness, File reference, Extra note, Happened, Time, Follow up',
                'body' => 'Primehouse records Diary · Primehouse for Defect Tracker in Casablanca.',
                'image' => '',
            ],
        ];
    }
}
