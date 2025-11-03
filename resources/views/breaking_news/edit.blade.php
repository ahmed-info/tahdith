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
                        <li class="breadcrumb-item active" aria-current="page">الأخبار العاجلة</li>
                    </ol>
                </nav>
            </div>
            @include('admin.layout.settings')

        </div>
        <!--end breadcrumb-->

        <h2 class="mb-3 text-uppercase" dir="rtl">تعديل الخبر العاجل</h2>

        <div class="card" dir="rtl">
            <div class="card-body">
                <div class="p-4 border rounded">
                    <form method="POST" action="{{ route('breaking-news.update', $breakingNews) }}" class="g-3">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <label for="title" class="form-label">عنوان الخبر العاجل</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ $breakingNews->title }}">
                                @error('title')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="content" class="form-label">محتوى الخبر العاجل (اختياري)</label>
                                        <textarea class="form-control" placeholder="اكتب محتوى الخبر هنا..." name="content" id="content"
                                            rows="5">{{ $breakingNews->content }}</textarea>
                                @error('content')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="link" class="form-label">رابط الخبر العاجل (اختياري)</label>
                                <input type="url" class="form-control" id="link" placeholder="https://example.com/news" name="link" value="{{ $breakingNews->link }}">
                                @error('link')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="text-muted">سيتم توجيه المستخدم لهذا الرابط عند النقر على الخبر</small>

                            </div>

                            <div class="col-md-6">
                                <label for="priority" class="form-label">الأولوية (اختياري)</label>
                                <input type="number" class="form-control" id="priority" name="priority" value="{{ $breakingNews->priority }}">
                                @error('priority')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="text-muted">الاخبار ذات الأولوية الاعلى تظهر اولاً</small>

                            </div>

                            <div class="col-md-6">
                                <label for="expires_at" class="form-label">تاريخ الانتهاء (اختياري)</label>
                                <input type="datetime-local" class="form-control" id="expires_at" name="expires_at" value="{{ $breakingNews->expires_at }}">
                                @error('expires_at')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="text-muted">سيتم إخفاء الخبر تلقائياً بعد هذا التاريخ</small>

                            </div>

                            <div class="col-md-1">
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ $breakingNews->is_active ?? true ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    نشط
                                </label>
                            </div>
                        </div>




                            <div class="col-12 mt-3">
                                <button class="btn btn-primary" type="submit">تعديل الخبر العاجل</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
</div>

@endsection
