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

        return back()->with('success', 'Thanks! Atomvale will follow up within one business day.');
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
            'stem-admissions' => [
                'title' => 'STEM Admissions',
                'summary' => 'STEM Admissions intake with ERP tracking.',
                'body' => 'Atomvale stem admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1532094349784-9f70fa81e398?auto=format&fit=crop&w=1600&q=80',
            ],
            'laboratory-programs' => [
                'title' => 'Laboratory Degree Programs',
                'summary' => 'Laboratory Degree Programs intake with ERP tracking.',
                'body' => 'Atomvale laboratory degree programs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1507417901619-d7a065a39624?auto=format&fit=crop&w=1600&q=80',
            ],
            'field-research' => [
                'title' => 'Field Research Intake',
                'summary' => 'Field Research Intake intake with ERP tracking.',
                'body' => 'Atomvale field research intake desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1507417901619-d7a065a39624?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-support' => [
                'title' => 'Student Support Desk',
                'summary' => 'Student Support Desk intake with ERP tracking.',
                'body' => 'Atomvale student support desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1532186647961-855e7280c79f?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-housing-registrar' => [
                'title' => 'Campus Housing & Registrar',
                'summary' => 'Campus Housing & Registrar intake with ERP tracking.',
                'body' => 'Atomvale campus housing & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-science' => [
                'title' => 'Continuing Science Education',
                'summary' => 'Continuing Science Education intake with ERP tracking.',
                'body' => 'Atomvale continuing science education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1582719471381-6f2b77c16732?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
