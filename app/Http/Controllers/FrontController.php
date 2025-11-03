<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Section;
use App\Models\Article;
use App\Models\Ad;
use App\Models\Socialmedia;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
class FrontController extends Controller
{
    public function home(){
        Carbon::setLocale('ar');
        $sections = Section::select('id','title')->withCount('articles')->get();
        $latestArticles = Article::with('section')
                            ->latest()
                            ->take(6)
                            ->get();

        $ads = Ad::latest()->take(6)->get();
        // أو يمكنك استبدال مباشرة هنا
        $socialmedia = Socialmedia::first();
    return view('welcome', compact('sections', 'latestArticles', 'ads', 'socialmedia'));

    }

    public function section(string $id):View{
        Carbon::setLocale('ar');
        $sections = Section::select('id', 'title')->get();
        $section = Section::withCount('articles')->findOrFail($id);
        $articles = $section->articles()
        ->select('id', 'section_id', 'title', 'content','image_path','video_path', 'created_at','count_views')
        ->latest('created_at') // بديل أفضل لـ orderBy('created_at', 'desc')
        ->paginate(10);
        $socialmedia = Socialmedia::first();

    return view('main.section', compact('sections', 'section', 'articles', 'socialmedia'));
    }

    /**
     * Download the video file for the specified ad.
     */
    public function downloadVideo(string $id)
    {
        // التحقق من وجود الملف
    $ad = Ad::findOrFail($id);
        $videoPath = "storage/{$ad->video_path}";

        if (File::exists($videoPath)) {
            return response()->download($videoPath);
        }
        return back()->with('error', 'ملف الفيديو غير موجود.');
    }

    public function adsDetails(string $id):View{
        Carbon::setLocale('ar');
        $ad = Ad::findOrFail($id);
        $socialmedia = Socialmedia::first();
        $sections = Section::select('id','title')->withCount('articles')->get();

        $relatedAds = Ad::where('id', '!=', $id) // استبعاد الإعلان الحالي
            ->when($ad->section_id ?? false, function($query) use ($ad) {
                // إذا كان لديك عمود section_id
                return $query->where('section_id', $ad->section_id);
            })
            ->latest() // الأحدث أولاً
            ->take(5) // عدد الإعلانات ذات الصلة
            ->get();

        // إذا لم تكن هناك إعلانات ذات صلة كافية، اجلب إعلانات عشوائية
        if ($relatedAds->count() < 3) {
            $relatedAds = Ad::where('id', '!=', $id)
                ->inRandomOrder()
                ->take(5)
                ->get();
        }

        // جلب إعلانات أخرى (إعلانات حديثة متنوعة)
        $otherAds = Ad::where('id', '!=', $id) // استبعاد الإعلان الحالي
            ->whereNotIn('id', $relatedAds->pluck('id')) // استبعاد الإعلانات ذات الصلة
            ->latest()
            ->take(6) // عدد الإعلانات الأخرى
            ->get();

        return view('main.ads_details', compact('ad', 'socialmedia', 'sections', 'relatedAds', 'otherAds'));
    }

    public function articleDetails(string $id):View{
        Carbon::setLocale('ar');
        $article = Article::with('section')->findOrFail($id);
        $sections = Section::select('id','title')->withCount('articles')->get();
        $socialmedia = Socialmedia::first();

         $relatedArticles = Article::where('section_id', $article->section_id)
        ->where('id', '!=', $article->id)
        ->with(['section'])
        ->latest()
        ->take(3)
        ->get();

        if ($relatedArticles->count() < 3) {
        $latestArticles = Article::where('id', '!=', $article->id)
            ->with(['section'])
            ->latest()
            ->take(3 - $relatedArticles->count())
            ->get();

        $relatedArticles = $relatedArticles->merge($latestArticles);
    }
    return view('main.article_details', compact('article', 'sections', 'socialmedia', 'relatedArticles'));

    }

}
