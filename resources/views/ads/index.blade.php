@extends('admin.layout.layout')
@section('content')
    <div class="page-wrapper" >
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

            <div class="card" dir="rtl">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <div class=""><a href="{{ route('my-ads.create') }}"
                                class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>اضافة اعلان
                                جديد</a></div>
                        <div class="position-relative">
                            <input type="text" class="form-control ps-5 radius-30" placeholder="بحث"> <span
                                class="position-absolute top-50 product-show translate-middle-y"><i
                                    class="bx bx-search"></i></span>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>عنوان الاعلان</th>
                                    <th>محتوى الاعلان</th>
                                    <th>الصورة</th>
                                    <th>عدد المشاهدات</th>
                                    <th>الحدث</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($ads->count() > 0)
                                    @foreach ($ads as $index => $ad)
                                        <tr>

                                            <td>{{ $ads->firstItem() + $index }}</td>
                                            <td>
                                                <div class="p-2 px-3">
                                                    <i class='me-1'></i>{{ $ad->title }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="p-2 px-3">
                                                    <i class='me-1'></i>{{ Str::limit($ad->content, 35, '...') }}
                                                </div>
                                            </td>
                                            <td>
                                                <img src="{{ asset($ad->image_path) }}" width="80" alt="">
                                            </td>
                                            <td>
                                            {{  $ad->count_views }}
                                            </td>



                                            <td>
                                                <div class="d-flex order-actions">
                                                    <a href="{{ route('my-ads.edit', $ad) }}" class=""><i
                                                            class='bx bxs-edit'></i></a>
                                                    <form action="{{ route('my-ads.destroy', $ad) }}" method="POST"
                                                        class="mr-2" id="delete_form_{{ $ad->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="show_confirm({{ $ad->id }})"
                                                            class="custom-btn ms-3"><i class='bx bxs-trash'></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif


                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between" dir="rtl">

                        {{ $ads->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
