@extends('admin.layout.layout')
@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">وكالة تحديث الاخبار</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">الاعلانات</li>
                        </ol>
                    </nav>
                </div>
                @include('admin.layout.settings')

            </div>
            <!--end breadcrumb-->

            <h2 class="mb-3 text-uppercase" dir="rtl">تعديل الاعلان</h2>

            <div class="card" dir="rtl">
                <div class="card-body">
                    <div class="p-4 border rounded">
                        <form method="POST" action="{{ route('my-ads.update', $my_ad->id) }}" class="g-3" id="newsForm"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">عنوان الاعلان</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title', $my_ad->title) }}">
                                    @error('title')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <label for="content" class="form-label">محتوى الاعلان (اختياري)</label>
                                        <textarea class="form-control" placeholder="اكتب محتوى الاعلان هنا..." name="content" id="content"
                                            rows="5">{{ old('content', $my_ad->content) }}</textarea>
                                        @error('content')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <label for="youtube_url" class="form-label">رابط فيديو يوتيوب (اختياري)</label>
                                    <input type="url" class="form-control" id="youtube_url" name="youtube_url"
                                        value="{{ old('youtube_url', $my_ad->youtube_url) }}">
                                    @error('youtube_url')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="image" class="block text-sm font-medium text-gray-700">صورة الاعلان
                                        (اختياري)</label>
                                    <input type="file" name="image" id="image" accept="image/*"
                                        class="mt-1 block w-full" onchange="previewImage(this)">
                                    @error('image')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror

                                    {{-- معاينة الصورة --}}
                                    <div id="imagePreview" class="mt-2 hidden">
                                        <img id="preview" width="200" class="rounded shadow">
                                    </div>

                                    {{-- الصورة الحالية --}}
                                    @if ($my_ad->image_path)
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-600">الصورة الحالية:</p>
                                            <img src="{{ $my_ad->imageUrl }}" width="200" alt="صورة الاعلان"
                                                class="max-w-xs rounded shadow mt-1">
                                            <div class="mt-1">
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="remove_image" value="1"
                                                        class="mr-2">
                                                    <span class="text-sm text-gray-600">حذف الصورة</span>
                                                </label>
                                            </div>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-3">
                                    {{-- حقل الفيديو --}}
                                    <div class="mb-4">
                                        <label for="video" class="block text-sm font-medium text-gray-700">فيديو الاعلان
                                            (اختياري)</label>
                                        <input type="file" name="video" id="video" accept="video/*"
                                            class="mt-1 block w-full" onchange="previewVideo(this)">
                                        @error('video')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror

                                        {{-- معاينة الفيديو --}}
                                        <div id="videoPreview" class="mt-2 hidden">
                                            <video id="videoPlayer" controls width="250">
                                                <source id="videoSource">
                                                متصفحك لا يدعم تشغيل الفيديو
                                            </video>
                                        </div>

                                        {{-- الفيديو الحالي --}}
                                        @if ($my_ad->video_path)
                                            <div class="mt-2">
                                                <p class="text-sm text-gray-600">الفيديو الحالي:</p>
                                                <video src="{{ asset($my_ad->video_path) }}" controls class="mt-1 rounded shadow"
                                                    width="250"></video>
                                                <div class="mt-1">
                                                    <label class="flex items-center">
                                                        <input type="checkbox" name="remove_video" value="1"
                                                            class="mr-2">
                                                        <span class="text-sm text-gray-600">حذف الفيديو</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <button type="submit" class="btn btn-primary text-white px-4 py-2 rounded">
                                        تحديث الاعلان
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewDiv = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewDiv.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                previewDiv.classList.add('hidden');
            }
        }

        function previewVideo(input) {
            const videoSource = document.getElementById('videoSource');
            const videoPlayer = document.getElementById('videoPlayer');
            const previewDiv = document.getElementById('videoPreview');

            if (input.files && input.files[0]) {
                const url = URL.createObjectURL(input.files[0]);
                videoSource.src = url;
                videoPlayer.load();
                previewDiv.classList.remove('hidden');
            } else {
                previewDiv.classList.add('hidden');
            }
        }
    </script>
@endsection
