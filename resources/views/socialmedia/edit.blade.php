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
                        <li class="breadcrumb-item active" aria-current="page">القسم الرئيسي</li>
                    </ol>
                </nav>
            </div>
            @include('admin.layout.settings')

        </div>
        <!--end breadcrumb-->

        <h2 class="mb-3 text-uppercase" dir="rtl">تعديل التواصل الاجتماعي</h2>

        <div class="card" dir="rtl">
            <div class="card-body">
                <div class="p-4 border rounded">
                    <form method="POST" action="{{ route('socialmedia.update') }}" class="g-3">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <label for="facebook" class="form-label">فيسبوك</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط الفيسبوك" id="facebook" name="facebook" value="{{ $socialmedia->facebook }}">
                                @error('facebook')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="X" class="form-label">X</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط X" id="x" name="x" value="{{ $socialmedia->x }}">
                                @error('x')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="instagram" class="form-label">انستكرام</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط انستكرام" id="instagram" name="instagram" value="{{ $socialmedia->instagram }}">
                                @error('instagram')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="telegram" class="form-label">تيليكرام</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط تيليكرام" id="telegram" name="telegram" value="{{ $socialmedia->telegram }}">
                                @error('telegram')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="tiktok" class="form-label">تيك توك</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط تيك توك" id="tiktok" name="tiktok" value="{{ $socialmedia->tiktok }}">
                                @error('tiktok')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="whatsapp" class="form-label">واتساب</label>
                                <input type="text" class="form-control" placeholder="07xxxxxxxxx" id="whatsapp" name="whatsapp" value="{{ $socialmedia->whatsapp }}">
                                @error('whatsapp')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="youtube" class="form-label">يوتيوب</label>
                                <input type="text" class="form-control" placeholder="ادخل رابط يوتيوب" id="youtube" name="youtube" value="{{ $socialmedia->youtube }}">
                                @error('youtube')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-md-4 mt-3">
                                <label for="email" class="form-label">ايميل</label>
                                <input type="email" class="form-control" placeholder="ادخل الايميل" id="email" name="email" value="{{ $socialmedia->email }}">
                                @error('email')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>





                            <div class="col-12 mt-3">
                                <button class="btn btn-primary" type="submit">اضافة مواقع التواصل الاجتماعي</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>
</div>

@endsection
