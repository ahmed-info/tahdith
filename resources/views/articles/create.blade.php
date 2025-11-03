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
                            <li class="breadcrumb-item active" aria-current="page">اضافة خبر جديد</li>
                        </ol>
                    </nav>
                </div>
                @include('admin.layout.settings')

            </div>
            <!--end breadcrumb-->

            <h2 class="mb-3 text-uppercase" dir="rtl">اضافة خبر جديد</h2>

            <div class="card" dir="rtl">
                <div class="card-body">
                    <div class="p-4 border rounded">
                        <form method="POST" action="{{ route('articles.store') }}" class="g-3" id="newsForm"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">اختر القسم الرئيسي</label>
                                    <select name="section_id" class="form-select" id="section_id">
                                        <option value="">اختر القسم</option>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->id }}"
                                                {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                                {{ $section->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('section_id')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="title" class="form-label">عنوان الخبر</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title') }}">
                                    @error('title')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="my-3">
                                        <label for="content" class="form-label">محتوى الخبر</label>
                                        <textarea class="form-control" placeholder="اكتب محتوى الخبر هنا..." required name="content" id="content"
                                            rows="5">{{ old('content') }}</textarea>
                                        @error('content')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <label for="image" class="block text-sm font-medium text-gray-700">صورة الخبر</label>
                                    <input type="file" name="image" id="image" accept="image/*"
                                        class="mt-1 block w-full" onchange="previewImage(this)">
                                    @error('image')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror

                                    {{-- معاينة الصورة --}}
                                    <div id="imagePreview" class="mt-2 hidden">
                                        <img id="preview" class="rounded shadow" width="250">
                                    </div>

                                    {{-- الصورة الحالية --}}
                                    @if (isset($news) && $news->image_path)
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-600">الصورة الحالية:</p>
                                            <img src="{{ $news->imageUrl }}" width="200" alt="صورة الخبر"
                                                class="max-w-xs rounded shadow mt-1">
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-3">
                                   {{-- حقل الفيديو --}}
    <div class="mb-4">
        <label for="video" class="block text-sm font-medium text-gray-700">فيديو الخبر</label>
        <input type="file" name="video" id="video"
               accept="video/*" class="mt-1 block w-full"
               onchange="previewVideo(this)">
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
        @if(isset($news) && $news->video_path)
            <div class="mt-2">
                <p class="text-sm text-gray-600">الفيديو الحالي:</p>
                <video src="{{ $news->videoUrl }}" controls
                       class="mt-1 rounded shadow" width="250"></video>
            </div>
        @endif
    </div>

    <button type="submit" class="btn btn-primary text-white px-4 py-2 rounded">
        حفظ الخبر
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
