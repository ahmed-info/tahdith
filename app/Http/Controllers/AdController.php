<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Section;
use App\Services\MediaService;
use App\Http\Requests\StoreAdRequest;
use Illuminate\Support\Facades\{DB, Log, Cache, Storage};
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Exception;
class AdController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ads = Ad::latest()->paginate(10);

        return view('ads.index', compact('ads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {

        return view('ads.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            if($request->hasFile('video')){
                $video = $request->file('video');
                $filename = time() . '_' . $video->getClientOriginalName();
                $videoPath = 'ads/videos/' . $filename;
                $video->move(public_path('ads/videos/'), $filename);
                $data['video_path'] = $videoPath;
            }

            if($request->hasFile('image')){
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $imagePath = 'ads/images/' . $filename;
                $image->move(public_path('ads/images/'), $filename);
                $data['image_path'] = $imagePath;
            }
            Ad::create($data);



           DB::commit();
           $this->clearCache();

            return redirect()
                ->route('my-ads.index')
                ->with('status', 'تم إنشاء الاعلان بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Ad creation failed', $e->getMessage(), $request->all());

            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء الاعلان: ' . $e->getMessage());
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Ad $ad): View
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ad $my_ad): View
    {
        $sections = Cache::remember('ads_all', 3600, fn() =>
            Section::select('id', 'title')->get()
        );

        return view('ads.edit', compact('my_ad', 'sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAdRequest $request, Ad $my_ad): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $this->handleMediaRemoval($request, $my_ad);


            if($request->hasFile('video')){
                // حذف الفيديو القديم إذا كان موجوداً
                if ($my_ad->video_path && file_exists(public_path($my_ad->video_path))) {
                    unlink(public_path($my_ad->video_path));
                }

                // رفع الفيديو الجديد
                $video = $request->file('video');
                $filename = time() . '_' . $video->getClientOriginalName();
                $videoPath = 'ads/videos/' . $filename;
                $video->move(public_path('ads/videos/'), $filename);

                // إضافة مسار الفيديو إلى البيانات
                $data['video_path'] = $videoPath;
        }

        if($request->hasFile('image')){
                // حذف الصورة القديمة إذا كانت موجودة
                if ($my_ad->image_path && file_exists(public_path($my_ad->image_path))) {
                    unlink(public_path($my_ad->image_path));
                }

                // رفع الصورة الجديدة
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $imagePath = 'ads/images/' . $filename;
                $image->move(public_path('ads/images/'), $filename);

                // إضافة مسار الصورة إلى البيانات
                $data['image_path'] = $imagePath;
        }

        // تحديث البيانات في قاعدة البيانات
            $my_ad->update($data);

            DB::commit();
            $this->clearCache();

            return redirect()
                ->route('my-ads.index')
                ->with('status', 'تم تحديث الاعلان بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Ad update failed', $e->getMessage(), ['my_ad_id' => $my_ad->id]);

            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث الاعلان: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ad $my_ad): RedirectResponse
    {
        try {
            DB::beginTransaction();
            if($my_ad->video_path && file_exists(public_path($my_ad->video_path))){
                        unlink(public_path($my_ad->video_path));
            }
            if($my_ad->image_path && file_exists(public_path($my_ad->image_path))){
                        unlink(public_path($my_ad->image_path));
            }
            $my_ad->delete();

            DB::commit();
            $this->clearCache();

            return redirect()
                ->route('my-ads.index')
                ->with('status', 'تم حذف الاعلان بنجاح');

        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Ad deletion failed', $e->getMessage(), ['ad_id' => $ad->id]);

            return back()
                ->with('error', 'حدث خطأ أثناء حذف الاعلان');
        }
    }


    /**
     * Handle media removal based on request
     */
    private function handleMediaRemoval(StoreAdRequest $request, Ad $my_ad): void
    {
        // Handle video removal
        if ($request->has('remove_video') && $request->remove_video == 1) {
            if($my_ad->video_path && file_exists(public_path($my_ad->video_path))){
                        unlink(public_path($my_ad->video_path));
            }
            $my_ad->video_path = null;
        }

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image == 1) {
            if($my_ad->image_path && file_exists(public_path($my_ad->image_path))){
                        unlink(public_path($my_ad->image_path));
            }
            $my_ad->image_path = null;
        }
    }

    /**
     * Delete old media files when updating
     */
    private function deleteOldMedia(array $oldMedia, array $newMedia): void
    {
        $pathsToDelete = [];

        // Check if image was replaced
        if (!empty($newMedia['image_path']) && !empty($oldMedia['image_path'])) {
            $pathsToDelete[] = $oldMedia['image_path'];
            if (!empty($oldMedia['image_thumbnail'])) {
                $pathsToDelete[] = $oldMedia['image_thumbnail'];
            }
        }

        // Check if video was replaced
        if (!empty($newMedia['video_path']) && !empty($oldMedia['video_path'])) {
            $pathsToDelete[] = $oldMedia['video_path'];
            if (!empty($oldMedia['video_thumbnail'])) {
                $pathsToDelete[] = $oldMedia['video_thumbnail'];
            }
        }

        if (!empty($pathsToDelete)) {
            try {
                $this->mediaService->deleteMedia($pathsToDelete);
            } catch (Exception $e) {
                Log::error('Failed to delete old media: ' . $e->getMessage(), [
                    'paths' => $pathsToDelete
                ]);
            }
        }
    }

    /**
     * Clear relevant caches
     */
    private function clearCache(): void
    {
        Cache::forget('ads_all');
    }

    /**
     * Log errors with context
     */
    private function logError(string $message, string $error, array $context = []): void
    {
        Log::error($message . ': ' . $error, $context);
    }
}
