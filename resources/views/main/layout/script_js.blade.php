<script>
        // تبديل اللغة
        document.getElementById('ar-btn').addEventListener('click', function() {
            if (!this.classList.contains('bg-white')) {
                switchLanguage('ar');
            }
        });

        document.getElementById('en-btn').addEventListener('click', function() {
            if (!this.classList.contains('bg-white')) {
                switchLanguage('en');
            }
        });

        function switchLanguage(lang) {
            const body = document.body;
            const arBtn = document.getElementById('ar-btn');
            const enBtn = document.getElementById('en-btn');

            if (lang === 'ar') {
                body.setAttribute('dir', 'rtl');
                arBtn.classList.add('bg-white', 'shadow');
                enBtn.classList.remove('bg-white', 'shadow');
                arBtn.classList.remove('text-gray-600');
                enBtn.classList.add('text-gray-600');
            } else {
                body.setAttribute('dir', 'ltr');
                enBtn.classList.add('bg-white', 'shadow');
                arBtn.classList.remove('bg-white', 'shadow');
                enBtn.classList.remove('text-gray-600');
                arBtn.classList.add('text-gray-600');
            }

            // تحديث النصوص
            document.querySelectorAll('[data-ar]').forEach(element => {
                if (lang === 'ar') {
                    element.textContent = element.getAttribute('data-ar');

                    // تحديد النصوص البديلة
                    if (element.hasAttribute('data-ar-placeholder')) {
                        element.setAttribute('placeholder', element.getAttribute('data-ar-placeholder'));
                    }
                } else {
                    element.textContent = element.getAttribute('data-en');

                    // تحديد النصوص البديلة
                    if (element.hasAttribute('data-en-placeholder')) {
                        element.setAttribute('placeholder', element.getAttribute('data-en-placeholder'));
                    }
                }
            });
        }

        // عرض التاريخ الحالي
        function updateDate() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('ar-SA', options);
        }

        // تهيئة الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            updateDate();

            // تهيئة شريط الأخبار العاجلة
            const ticker = document.querySelector('.breaking-news-ticker');
            const tickerWidth = ticker.offsetWidth;
            const containerWidth = ticker.parentElement.offsetWidth;

            if (tickerWidth > containerWidth) {
                ticker.style.animationDuration = (tickerWidth / 50) + 's';
            }
        });
    </script>
