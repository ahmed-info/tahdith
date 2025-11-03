<footer class="bg-gray-800 text-white pt-10 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <!-- معلومات الموقع -->
                <div>
                    <h3 class="text-lg font-bold mb-4" data-ar="عن الموقع" data-en="About Us">عن الموقع</h3>
                    <p class="text-gray-300 text-sm mb-4" data-ar="موقع إخباري متخصص يقدم آخر الأخبار المحلية والعالمية في مختلف المجالات بموضوعية ومهنية عالية." data-en="A specialized news website that provides the latest local and international news in various fields with high objectivity and professionalism.">موقع إخباري متخصص يقدم آخر الأخبار المحلية والعالمية في مختلف المجالات بموضوعية ومهنية عالية.</p>
                    <div class="flex space-x-4 space-x-reverse">
                        <a href="{{ $socialmedia->facebook ? $socialmedia->facebook : '#' }}" class="text-gray-300 hover:text-white hover:bg-red-700 bg-red-600 w-10 text-center h-10 p-2 rounded-full"><i class="fab fa-facebook-f"></i></a>
                        <a href="{{ $socialmedia->x ? $socialmedia->x : '#' }}" class="text-gray-300 hover:text-white hover:bg-red-700 bg-red-600 w-10 text-center h-10 p-2 rounded-full"><i class="fab fa-twitter"></i></a>
                        <a href="{{ $socialmedia->instagram ? $socialmedia->instagram : '#' }}" class="text-gray-300 hover:text-white hover:bg-red-700 bg-red-600 w-10 text-center h-10 p-2 rounded-full"><i class="fab fa-instagram"></i></a>
                        <a href="{{ $socialmedia->youtube ? $socialmedia->youtube : '#' }}" class="text-gray-300 hover:text-white hover:bg-red-700 bg-red-600 w-10 text-center h-10 p-2 rounded-full"><i class="fab fa-youtube"></i></a>
                        <a href="{{ $socialmedia->tiktok ? $socialmedia->tiktok : '#' }}" class="text-gray-300 hover:text-white hover:bg-red-700 bg-red-600 w-10 text-center h-10 p-2 rounded-full"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>

                <!-- روابط سريعة -->
                <div>
                    <h3 class="text-lg font-bold mb-4" data-ar="روابط سريعة" data-en="Quick Links">روابط سريعة</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="text-gray-300 hover:text-white transition-colors" data-ar="الرئيسية" data-en="Home">الرئيسية</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors" data-ar="عن الموقع" data-en="About Us">عن الموقع</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors" data-ar="اتصل بنا" data-en="Contact Us">اتصل بنا</a></li>
                    </ul>
                </div>

                <!-- الأقسام -->
                <div>
                    <h3 class="text-lg font-bold mb-4" data-ar="الأقسام" data-en="Sections">الأقسام</h3>
                    <ul class="space-y-2 text-sm">
                        @forelse($sections as $section)
                                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors" data-ar="{{ $section->title }}" data-en="Politics">{{ $section->title }}</a></li>

                        @empty
                        @endforelse

                    </ul>
                </div>

                <!-- النشرة البريدية -->
                <div>
                    <h3 class="text-lg font-bold mb-4" data-ar="النشرة البريدية" data-en="Newsletter"> البريدية</h3>
                    <p class="text-gray-300 text-sm mb-4" data-ar="اشترك في نشرتنا البريدية لتلقي آخر الأخبار والتحديثات مباشرة إلى بريدك الإلكتروني." data-en="Subscribe to our newsletter to receive the latest news and updates directly to your email.">اشترك في نشرتنا البريدية لتلقي آخر الأخبار والتحديثات مباشرة إلى بريدك الإلكتروني.</p>
                    <div class="flex">
                        <input type="email" placeholder="بريدك الإلكتروني" class="px-4 py-2 w-full rounded-r-lg focus:outline-none text-gray-800 text-sm" data-ar-placeholder="بريدك الإلكتروني" data-en-placeholder="Your email">
                        <button class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-l-lg text-sm font-medium transition-colors" data-ar="اشتراك" data-en="Subscribe">اشتراك</button>
                    </div>
                </div>
            </div>

            <!-- حقوق النشر -->
            <div class="pt-6 border-t border-gray-700 text-center text-sm text-gray-400">
                <p data-ar="جميع الحقوق محفوظة © 2023 موقع NewsHub" data-en="All rights reserved © 2023 NewsHub">جميع الحقوق محفوظة © {{ date('Y') }} وكالة تحديث الاخبار</p>
            </div>
        </div>
    </footer>
