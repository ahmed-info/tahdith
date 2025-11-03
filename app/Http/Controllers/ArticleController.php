<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Section;
use App\Services\MediaService;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use Illuminate\Support\Facades\{DB, Log, Cache, Storage};
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Exception;

class ArticleController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $articles = Article::with('section')
            ->latest()
            ->paginate(20);

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $sections = Cache::remember('articles_all', 3600, fn() =>
            Section::select('id', 'title')->get()
        );

        return view('articles.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            if($request->hasFile('video')){
                $video = $request->file('video');
                $filenameVideo = time() . '_' . $video->getClientOriginalName();
                $videoPath = 'articles/videos/' . $filenameVideo;
                $video->move(public_path('articles/videos/'), $filenameVideo);
                $data['video_path'] = $videoPath;
            }

            if($request->hasFile('image')){
                $image = $request->file('image');
                $filenameImage = time() . '_' . $image->getClientOriginalName();
                $imagePath = 'articles/images/' . $filenameImage;
                $image->move(public_path('articles/images/'), $filenameImage);
                $data['image_path'] = $imagePath;
            }
            Article::create($data);



           DB::commit();
           $this->clearCache();

            return redirect()
                ->route('articles.index')
                ->with('status', 'تم إنشاء المقال بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
             // Delete uploaded files if any
        if ($videoPath && file_exists(public_path($videoPath))) {
            unlink(public_path($videoPath));
        }
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }

        $this->logError('Article creation failed', $e->getMessage(), $request->all());

        return back()
            ->withInput()
            ->with('error', 'حدث خطأ أثناء إنشاء المقال: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article): View
    {
        $article->load('section');

        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article): View
    {
        $sections = Cache::remember('articles_all', 3600, fn() =>
            Section::select('id', 'title')->get()
        );

        return view('articles.edit', compact('article', 'sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreArticleRequest $request, Article $article): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $this->handleMediaRemoval($request, $article);


            if($request->hasFile('video')){
                // حذف الفيديو القديم إذا كان موجوداً
                if ($article->video_path && file_exists(public_path($article->video_path))) {
                    unlink(public_path($article->video_path));
                }

                // رفع الفيديو الجديد
                $video = $request->file('video');
                $filename = time() . '_' . $video->getClientOriginalName();
                $videoPath = 'articles/videos/' . $filename;
                $video->move(public_path('articles/videos/'), $filename);

                // إضافة مسار الفيديو إلى البيانات
                $data['video_path'] = $videoPath;
        }

        if($request->hasFile('image')){
                // حذف الصورة القديمة إذا كانت موجودة
                if ($article->image_path && file_exists(public_path($article->image_path))) {
                    unlink(public_path($article->image_path));
                }

                // رفع الصورة الجديدة
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $imagePath = 'articles/images/' . $filename;
                $image->move(public_path('articles/images/'), $filename);

                // إضافة مسار الصورة إلى البيانات
                $data['image_path'] = $imagePath;
        }

        // تحديث البيانات في قاعدة البيانات
            $article->update($data);

            DB::commit();
            $this->clearCache();

            return redirect()
                ->route('articles.index')
                ->with('status', 'تم تحديث المقال بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Article update failed', $e->getMessage(), ['article_id' => $article->id]);

            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث المقال: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        try {
            DB::beginTransaction();
            if($article->video_path && file_exists(public_path($article->video_path))){
                        unlink(public_path($article->video_path));
            }
            if($article->image_path && file_exists(public_path($article->image_path))){
                        unlink(public_path($article->image_path));
            }
            $article->delete();

            DB::commit();
            $this->clearCache();

            return redirect()
                ->route('articles.index')
                ->with('status', 'تم حذف المقال بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Article deletion failed', $e->getMessage(), ['article_id' => $article->id]);

            return back()
                ->with('error', 'حدث خطأ أثناء حذف المقال');
        }
    }

    /**
     * Handle media removal based on request
     */
    private function handleMediaRemoval(StoreArticleRequest $request, Article $article): void
    {
        // Handle video removal
        if ($request->has('remove_video') && $request->remove_video == 1) {
            if ($article->video_path && Storage::disk('public')->exists($article->video_path)) {
                Storage::disk('public')->delete($article->video_path);
            }
            if ($article->video_thumbnail && Storage::disk('public')->exists($article->video_thumbnail)) {
                Storage::disk('public')->delete($article->video_thumbnail);
            }
            $article->video_path = null;
            $article->video_thumbnail = null;

            // Reset video-related metadata
            $currentMetadata = is_string($article->media_metadata)
                ? json_decode($article->media_metadata, true)
                : ($article->media_metadata ?? []);
            unset($currentMetadata['video']);
            $article->media_metadata = json_encode($currentMetadata);
        }

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image == 1) {
            if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
                Storage::disk('public')->delete($article->image_path);
            }
            if ($article->image_thumbnail && Storage::disk('public')->exists($article->image_thumbnail)) {
                Storage::disk('public')->delete($article->image_thumbnail);
            }
            $article->image_path = null;
            $article->image_thumbnail = null;

            // Reset image-related metadata
            $currentMetadata = is_string($article->media_metadata)
                ? json_decode($article->media_metadata, true)
                : ($article->media_metadata ?? []);
            unset($currentMetadata['image']);
            $article->media_metadata = json_encode($currentMetadata);
        }
    }

    /**
     * Get old media data for cleanup
     */
    private function getOldMediaData(Article $article): array
    {
        return [
            'image_path' => $article->image_path,
            'video_path' => $article->video_path,
            'image_thumbnail' => $article->image_thumbnail,
            'video_thumbnail' => $article->video_thumbnail
        ];
    }

    /**
     * Clear relevant caches
     */
    private function clearCache(): void
    {
        Cache::forget('articles_all');
    }

    /**
     * Log errors with context
     */
    private function logError(string $message, string $error, array $context = []): void
    {
        Log::error($message . ': ' . $error, $context);
    }
}
