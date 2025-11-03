<!DOCTYPE html>
<html lang="ar" dir="rtl">
@include('main.layout.head')
<body class="bg-gray-100" dir="rtl">
    <!-- الهيدر -->
    <!-- الأخبار العاجلة -->
    @include('main.layout.navbar')

    <!-- المحتوى الرئيسي -->
    @yield('main_content')

    <!-- التذييل -->
    @include('main.layout.footer')

    @include('main.layout.script_js')
</body>
</html>
