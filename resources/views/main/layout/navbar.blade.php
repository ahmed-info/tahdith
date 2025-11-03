<!-- الهيدر -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <!-- الشريط العلوي -->
            <div class="flex flex-col md:flex-row justify-between items-center py-3 border-b border-gray-200">
                <!-- الشعار وتاريخ اليوم -->
                <div class="flex items-center mb-2 md:mb-0">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="شعار الموقع" />
                    </div>
                    <h1 class="mr-2 text-xl md:text-2xl font-bold text-gray-800">وكالة تحديث الاخبار</h1>
                    <span class="text-gray-500 text-sm hidden md:block" id="current-date"></span>
                </div>

                <!-- شريط البحث وتبديل اللغة -->
                <div class="flex items-center space-x-4 space-x-reverse w-full md:w-auto">
                    <!-- تبديل اللغة -->
                    {{-- <div class="flex items-center bg-gray-100 rounded-full p-1 language-switcher" id="language-switcher">
                        <button class="px-3 py-1 rounded-full bg-white shadow text-sm font-medium transition-all duration-300" id="ar-btn">العربية</button>
                        <button class="px-3 py-1 rounded-full text-gray-600 text-sm font-medium transition-all duration-300" id="en-btn">English</button>
                    </div> --}}

                    <!-- شريط البحث -->
                    <div class="relative flex-grow md:w-48">
                        <input type="text" placeholder="ابحث في الأخبار..." class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                        <button class="absolute left-3 top-2 text-gray-500">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- القائمة الرئيسية -->
            <nav class="py-3">
                <ul class="flex flex-wrap justify-center md:justify-between space-x-6 space-x-reverse text-sm md:text-base">
                    <li class="mb-2 md:mb-0">
                    @if (Route::is('home'))
                        <a href="{{ route('home') }}" class="font-medium text-gray-700 hover:text-red-600 activeColor transition-colors" data-ar="الرئيسية" data-en="Home">الرئيسية</a>
                    @else
                        <a href="{{ route('home') }}" class="font-medium text-gray-700 hover:text-red-600 transition-colors" data-ar="الرئيسية" data-en="Home">الرئيسية</a>
                    @endif
                    </li>
                    @if (count($sections) > 0)
                        @foreach ($sections as $section)

                        <li class="mb-2 md:mb-0">
                             @if(Request::is('section/'.$section->id))
                            <a href="{{ route('section', ['id'=>$section->id]) }}" class="font-medium text-gray-700 hover:text-red-600 activeColor transition-colors" data-ar="السياسة" data-en="Politics">{{ $section->title }}</a>
                            @else
                            <a href="{{ route('section', ['id'=>$section->id]) }}" class="font-medium text-gray-700 hover:text-red-600 transition-colors" data-ar="السياسة" data-en="Politics">{{ $section->title }}</a>
                            @endif
                        </li>
                        @endforeach
                    @endif
                    <li class="mb-2 md:mb-0"><a href="#" class="font-medium text-gray-700 hover:text-red-600 transition-colors" data-ar="المزيد" data-en="More">المزيد</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- الأخبار العاجلة -->
    <div class="bg-red-600 text-white py-2 overflow-hidden">
        <div class="container mx-auto px-4 flex items-center">
            <span class="bg-red-800 px-3 py-1 rounded text-sm font-bold ml-4" data-ar="عاجل" data-en="Breaking">عاجل</span>
            <div class="flex-1 overflow-hidden">
                <div class="breaking-news-ticker whitespace-nowrap">
                    <span data-ar="اجتماع طارئ لمجلس الأمن الدولي لمناقشة الأوضاع في المنطقة" data-en="Emergency meeting of the UN Security Council to discuss the situation in the region">اجتماع طارئ لمجلس الأمن الدولي لمناقشة الأوضاع في المنطقة</span>
                </div>
            </div>
        </div>
    </div>
