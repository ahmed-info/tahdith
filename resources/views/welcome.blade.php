@extends('main.layout.layout')
@section('main_content')
    @php
        $bgColors = ['bg-red-100', 'bg-blue-100', 'bg-green-100', 'bg-amber-100', 'bg-purple-100', 'bg-yellow-100'];
        $txtColors = [
            'text-red-700',
            'text-sky-600',
            'text-green-700',
            'text-amber-700',
            'text-purple-700',
            'text-yellow-700',
        ];
    @endphp
    <main class="container mx-auto px-4 py-8">
        <!-- الصف الأول: مقال رئيسي وأخبار جانبية -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- المقال الرئيسي -->
            <div class="lg:col-span-2">
                <article class="bg-white rounded-lg shadow-md overflow-hidden">
                    @php
                        // تأكد من وجود مقالات قبل الوصول إلى العنصر الأول
                        if (count($latestArticles) === 0) {
                            echo '<h1>لا توجد مقالات حالياً</h1>';
                            return;
                        }
                    @endphp
                    @if ($latestArticles[0]->image_path != null)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $latestArticles[0]->image_path) }}" alt="Featured News"
                                class="w-full h-64 md:h-80 object-cover">
                            <div
                                class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6 text-white">
                                <span class="bg-red-600 text-white px-3 py-1 rounded text-sm font-medium" data-ar="سياسة"
                                    data-en="Politics">{{ $latestArticles[0]->section->title }}</span>
                                <h2 class="text-xl md:text-2xl font-bold mt-2"
                                    data-ar="قادة العالم يجتمعون في القمة السنوية لمناقشة التحديات العالمية"
                                    data-en="World leaders gather at annual summit to discuss global challenges">
                                    {{ $latestArticles[0]->title }}</h2>
                                <p class="mt-2 text-gray-200 text-sm md:text-base"
                                    data-ar="{{ $latestArticles[0]->content }}"
                                    data-en="Leaders from more than 50 countries gather at the annual global summit to discuss pressing issues such as climate change, global security, and economic cooperation.">
                                    يجتمع قادة من أكثر من 50 دولة في القمة العالمية السنوية لمناقشة القضايا الملحة مثل تغير
                                    المناخ والأمن العالمي والتعاون الاقتصادي.</p>
                                <div class="flex items-center mt-4 text-sm">
                                    <span data-ar="منذ 3 ساعات"
                                        data-en="3 hours ago">{{ $latestArticles[0]->created_at->diffForHumans() }}</span>
                                    <span class="mx-2">•</span>
                                    <span data-ar="1254 مشاهدة" data-en="1254 views">
                                    </span>
                                </div>
                            </div>
                        </div>
                    @elseif ($latestArticles[0]->video_path != null)
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-800 mb-2" data-ar="برنامج اللياقة البدنية الجديد"
                                data-en="New Fitness Program">
                                {{ $latestArticles[0]->title }}
                            </h3>
                            <p class="text-gray-700 mb-4 text-sm"
                                data-ar="انضم إلى برنامجنا المبتكر لللياقة البدنية وابدأ رحلتك نحو حياة أكثر صحة وحيوية."
                                data-en="Join our innovative fitness program and start your journey towards a healthier, more vibrant life.">
                                {{ $latestArticles[0]->content }}
                            </p>

                            <!-- فيديو -->
                            <div class="video-container h-24 md:h-28 mb-4 rounded-lg overflow-hidden">
                                <video controls class="max-w-full mt-1 rounded shadow">
                                    <source src="{{ asset('storage/' . $latestArticles[0]->video_path) }}" type="video/mp4">
                                    <source src="{{ asset('storage/' . $latestArticles[0]->video_path) }}"
                                        type="video/webm">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                            <a href="{{ route('ads.video.download', $latestArticles[0]->id) }}" target="_blank"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors w-full">
                                تحميل الفيديو
                            </a>
                        </div>
                    @endif

                </article>
            </div>
            @php
                $selectedArticles = $latestArticles->slice(1, 3);

                $sectionIcons = ['fa-landmark', 'fa-futbol', 'fa-chart-line', 'fa-music', 'fa-laptop-code'];
            @endphp
            <!-- الأخبار الجانبية -->
            <div class="space-y-6">
                <h3 class="text-lg font-bold border-r-4 border-red-600 pr-2" data-ar="أهم الأخبار" data-en="Top Stories">أهم
                    الأخبار</h3>

                @if (count($selectedArticles) > 0)
                    @foreach ($selectedArticles as $index => $article)
                        <a href="{{ route('articles.details', $article->id) }}" class="bg-white rounded-lg shadow-md p-4 flex space-x-4 space-x-reverse">
                            @if ($article->image_path != null)
                                <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}"
                                    class="w-24 h-24 object-cover rounded">
                            @endif
                            <div>
                                <span
                                    class="{{ $bgColors[$index - 1] }} {{ $txtColors[$index - 1] }}  px-2 py-1 rounded text-xs font-medium"
                                    data-ar="اقتصاد" data-en="Economy">{{ $article->section->title }}</span>
                                <h4 class="font-bold mt-1 text-sm" data-ar="ارتفاع أسعار النفط عالمياً بنسبة 5%"
                                    data-en="Global oil prices rise by 5%">{{ $article->title }}</h4>
                                <p class="text-gray-600 text-xs mt-1" data-ar="منذ ساعة" data-en="1 hour ago">
                                    {{ $article->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    @endforeach
                @endif


            </div>
        </div>

        <!-- الأقسام -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold" data-ar="الأقسام" data-en="Sections">الأقسام</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @forelse ($sections as $i=> $section)
                    <a href="{{ route('section', $section->id) }}"
                        class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow cursor-pointer">
                        <div
                            class="w-12 h-12 {{ $bgColors[$i] }} {{ $txtColors[$i] }} rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas {{ $sectionIcons[$i] }} text-xl"></i>
                        </div>
                        <h3 class="font-bold" data-ar="السياسة" data-en="Politics">{{ $section->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1" data-ar="مقال" data-en="23 new articles">
                            {{ $section->articles_count }} مقال</p>
                    </a>
                @empty
                    <h1>لا توجد اقسام</h1>
                @endforelse



            </div>
        </div>

        <!-- الإعلانات -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold" data-ar="الإعلانات" data-en="Advertisements">الإعلانات</h2>
                <span class="text-gray-500 text-sm" data-ar="إعلان" data-en="Ad">إعلان</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @if (count($ads) > 0)
                    @forelse ($ads as $ad)
                        @if ($ad->image_path != null)
                            <!-- إعلان نصي مع صورة -->
                            <div
                                class="ad-container2 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg shadow-md overflow-hidden border border-blue-200">
                                <div class="relative">
                                    <img src="{{ $ad->imageUrl }}" alt="Tech Ad" class="w-full h-60 object-cover">
                                    <div class="absolute top-3 left-3">
                                        <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs font-bold ad-label"
                                            data-ar="إعلان" data-en="AD">إعلان</span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg text-gray-800 mb-2"
                                        data-ar="أحدث الأجهزة الذكية بأسعار منافسة"
                                        data-en="Latest Smart Devices at Competitive Prices">{{ $ad->title }}</h3>
                                    <p class="text-gray-700 mb-4 text-sm"
                                        data-ar="اكتشف مجموعتنا المميزة من الأجهزة الذكية. عروض حصرية وتوصيل مجاني لجميع أنحاء البلاد."
                                        data-en="Discover our exclusive collection of smart devices. Special offers and free delivery across the country.">
                                        {{ $ad->content }}
                                    </p>

                                </div>
                            </div>
                        @elseif ($ad->video_path != null)
                            <!-- إعلان نصي مع فيديو -->
                            <div
                                class="ad-container2 bg-gradient-to-r from-green-50 to-green-100 rounded-lg shadow-md overflow-hidden border border-green-200">
                                <div class="p-4 pb-6 border-b border-green-200 flex justify-between items-center">

                                    <span class="text-green-600 text-xs font-medium" data-ar="عرض حصري"
                                        data-en="Exclusive Offer">اعلان</span>
                                </div>
                                <a href="{{ route('ads.details', $ad->id) }}" class="p-4">
                                    <h3 class="font-bold text-lg text-gray-800 mb-1 mx-3"
                                        data-ar="برنامج اللياقة البدنية الجديد" data-en="New Fitness Program">
                                        {{ $ad->title }}
                                    </h3>
                                    <div class="flex justify-between content-between">
                                        <p class="text-gray-700 mb-4 text-sm"
                                            data-ar="انضم إلى برنامجنا المبتكر لللياقة البدنية وابدأ رحلتك نحو حياة أكثر صحة وحيوية."
                                            data-en="Join our innovative fitness program and start your journey towards a healthier, more vibrant life.">
                                            {{ $ad->content }}
                                        </p>
                                        <div class="mb-5 mx-2 text-right py-1 px-3 rounded-lg bg-red-400 text-white">
                                            {{ $ad->created_at->diffForHumans() }}</div>

                                    </div>

                                    <!-- فيديو -->
                                    <div class="video-container mb-4 rounded-lg relative">
                                        <video controls
                                            class="mt-1 rounded shadow absolute inset-0 w-full h-full object-contain">
                                            <source src="{{ asset($ad->video_path) }}" type="video/mp4">
                                            <source src="{{ asset($ad->video_path) }}" type="video/webm">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                    <a href="{{ route('ads.video.download', $ad->id) }}" target="_blank"
                                        class="bg-green-500 hover:bg-green-600 mb-2 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors w-full">
                                        تحميل الفيديو
                                    </a>
                                    <div class="mt-5"></div>
                                </a>
                            </div>
                        @elseif ($ad->youtube_url !== null)
                            <!-- إعلان نصي مع يوتيوب -->
                            <div
                                class="ad-container2 bg-gradient-to-r from-green-50 to-green-100 rounded-lg shadow-md overflow-hidden border border-green-200">
                                <div class="p-4 border-b border-green-200 flex justify-between items-center">
                                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold ad-label"
                                        data-ar="إعلان" data-en="AD">إعلان</span>
                                    <span class="text-green-600 text-xs font-medium" data-ar="عرض حصري"
                                        data-en="Exclusive Offer">عرض حصري</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg text-gray-800 mb-2"
                                        data-ar="برنامج اللياقة البدنية الجديد" data-en="New Fitness Program">
                                        {{ $ad->title }}</h3>
                                    <p class="text-gray-700 mb-4 text-sm"
                                        data-ar="انضم إلى برنامجنا المبتكر لللياقة البدنية وابدأ رحلتك نحو حياة أكثر صحة وحيوية."
                                        data-en="Join our innovative fitness program and start your journey towards a healthier, more vibrant life.">
                                        {{ $ad->content }}</p>

                                    <!-- فيديو -->
                                    <div class="video-container mb-4 rounded-lg overflow-hidden">
                                        <iframe src="{{ youtubeToEmbed($ad->youtube_url) }}" title="Fitness Program"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                    </div>
                                    <a href="{{ $ad->youtube_url }}" target="_blank"
                                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors w-full">
                                        شاهد على يوتيوب
                                    </a>

                                </div>
                            </div>
                        @else
                            <!-- إعلان نصي بسيط -->
                            <div
                                class="ad-container2  bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg shadow-md p-6 border border-yellow-200">
                                <div class="flex justify-between items-start mb-4">
                                    <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs font-bold ad-label"
                                        data-ar="إعلان" data-en="AD">إعلان</span>
                                    <span class="text-yellow-600 text-xs" data-ar="راعي رسمي"
                                        data-en="Official Sponsor">راعي
                                        رسمي</span>
                                </div>
                                <h3 class="font-bold text-lg text-gray-800 mb-2" data-ar="عروض خاصة على السيارات الجديدة"
                                    data-en="Special Offers on New Cars">{{ $ad->title }}</h3>
                                <p class="text-gray-700 mb-4 text-sm"
                                    data-ar="استفد من عروضنا الحصرية على مجموعة واسعة من السيارات الجديدة. تمويل ميسر وضمان يصل إلى 5 سنوات."
                                    data-en="Take advantage of our exclusive offers on a wide range of new cars. Easy financing and warranty up to 5 years.">
                                    {{ $ad->content }}</p>

                            </div>
                        @endif



                    @empty
                        <h1>لا توجد إعلانات حالياً</h1>
                    @endforelse
                @endif

            </div>
        </div>

        <!-- أحدث الأخبار -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold" data-ar="أحدث الأخبار" data-en="Latest News">أحدث الأخبار</h2>
                <a href="#" class="text-red-600 font-medium text-sm flex items-center" data-ar="عرض الكل"
                    data-en="View All">عرض الكل <i class="fas fa-arrow-left mr-1"></i></a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- مقالات -->
                @if ($latestArticles)
                    @forelse ($latestArticles as $ind=> $article)
                        <a href="#" class="bg-white rounded-lg shadow-md overflow-hidden">
                            @if ($article->image_path != null)
                                <img src="{{ $article->imageUrl }}" alt="{{ $article->title }}"
                                    class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <span
                                        class="{{ $bgColors[$ind] ?? '' }} {{ $txtColors[$ind] ?? '' }} px-2 py-1 rounded text-xs font-medium"
                                        data-ar="صحة" data-en="Health">{{ $article->section->title }}</span>
                                    <h3 class="font-bold mt-2 text-lg"
                                        data-ar="دراسة جديدة تكشف عن فوائد غير متوقعة للشاي الأخضر"
                                        data-en="New study reveals unexpected benefits of green tea">{{ $article->title }}
                                    </h3>
                                    <p class="text-gray-600 mt-2 text-sm"
                                        data-ar="كشفت دراسة علمية حديثة أن الشاي الأخضر يحتوي على مركبات قد تساعد في الوقاية من عدة أمراض مزمنة."
                                        data-en="A recent scientific study revealed that green tea contains compounds that may help prevent several chronic diseases.">
                                        {{ $article->content }}
                                    </p>
                                    <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                                        <span data-ar="منذ 5 ساعات"
                                            data-en="5 hours ago">{{ $article->created_at->diffForHumans() }}</span>
                                        <span data-ar="784 مشاهدة" data-en="784 views"></span>
                                    </div>
                                </div>
                            @elseif ($article->video_path != null)
                                <div class="p-4">
                                    <h3 class="font-bold text-lg text-gray-800 mb-2"
                                        data-ar="برنامج اللياقة البدنية الجديد" data-en="New Fitness Program">
                                        {{ $article->title }}
                                    </h3>
                                    <p class="text-gray-700 mb-4 text-sm"
                                        data-ar="انضم إلى برنامجنا المبتكر لللياقة البدنية وابدأ رحلتك نحو حياة أكثر صحة وحيوية."
                                        data-en="Join our innovative fitness program and start your journey towards a healthier, more vibrant life.">
                                        {{ $article->content }}
                                    </p>
                                    <video controls class="w-full h-auto object-cover">
                                        <source src="{{ $article->videoUrl }}" type="video/mp4">
                                        <source src="{{ $article->videoUrl }}" type="video/webm">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @endif

                        </a>
                    @empty
                        <h1>لا توجد مقالات حالياً</h1>
                    @endforelse
                @endif

            </div>
        </div>
    </main>
@endsection
