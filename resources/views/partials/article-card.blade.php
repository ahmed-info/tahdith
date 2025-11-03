<article class="bg-white rounded-lg shadow-md overflow-hidden">
    @if ($new->image_path != null)
        <img src="{{ $new->imageUrl }}" alt="{{ $new->title }}" class="w-full h-48 object-cover">
    @elseif ($new->video_path != null)
        <div class="video-container h-60 mb-4 rounded-lg overflow-hidden">
            <video controls class="w-full mt-1 h-64 rounded shadow">
                <source src="{{ asset('storage/' . $new->video_path) }}" type="video/mp4">
                <source src="{{ asset('storage/' . $new->video_path) }}" type="video/webm">
                Your browser does not support the video tag.
            </video>
        </div>
    @endif

    <div class="p-4">
        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium" data-ar="تجزئة"
            data-en="Retail">{{ $new->section->title }}</span>
        <h3 class="font-bold mt-2 text-lg" data-ar="ارتفاع مبيعات التجزئة بنسبة 8% خلال الربع الأخير"
            data-en="Retail sales rise 8% in the last quarter">{{ $new->title }}</h3>
        <p class="text-gray-600 mt-2 text-sm"
            data-ar="سجلت مبيعات التجزئة ارتفاعاً ملحوظاً خلال الربع الأخير مدعومة بزيادة الإنفاق الاستهلاكي وتحسن الثقة الاقتصادية."
            data-en="Retail sales recorded a noticeable increase during the last quarter, supported by increased consumer spending and improved economic confidence.">
            {{ Str::limit($new->content, 100) }}
        </p>
        <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
            <span data-ar="منذ 6 ساعات" data-en="6 hours ago">{{ $new->created_at->diffForHumans() }}</span>
            <span data-ar="942 مشاهدة" data-en="942 views"></span>
        </div>
    </div>
</article>
