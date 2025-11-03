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
                            <li class="breadcrumb-item active" aria-current="page">الاخبار العاجلة</li>
                        </ol>
                    </nav>
                </div>
                @include('admin.layout.settings')

            </div>
            <!--end breadcrumb-->

            <div class="card" dir="rtl">
                <div class="card-body">
                    <div class="d-lg-flex align-items-center mb-4 gap-3">
                        <div class=""><a href="{{ route('breaking-news.create') }}"
                                class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>اضافة خبر
                                عاجل</a></div>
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
                                    <th>العنوان</th>
                                    <th>الأولوية</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($breakingNews->count() > 0)
                                    @forelse($breakingNews as $index=> $news)
                                        <tr>

                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong class="p-2 px-3">{{ $news->title }}</strong>
                                                @if ($news->link)
                                                    <br><small class="text-muted">{{ Str::limit($news->link, 50) }}</small>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="p-2 px-3">

                                                    <span class="badge bg-info">{{ $news->priority }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="p-2 px-3">
                                                    <form action="{{ route('breaking-news.toggle', $news) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm {{ $news->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                            {{ $news->is_active ? 'نشط' : 'معطل' }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="p-2 px-3">
                                                    @if ($news->expires_at)
                                                        <small>{{ $news->expires_at->format('Y-m-d H:i') }}</small>
                                                        @if ($news->expires_at < now())
                                                            <br><span class="badge bg-danger">منتهي</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">دائم</span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="p-2 px-3">
                                                    <small>{{ $news->created_at->format('Y-m-d H:i') }}</small>
                                                </div>
                                            </td>



                                            <td>
                                                <div class="d-flex order-actions">
                                                    <a href="{{ route('breaking-news.edit', $news) }}" class=""><i
                                                            class='bx bxs-edit'></i></a>
                                                    <form action="{{ route('breaking-news.destroy', $news) }}"
                                                        method="POST" class="mr-2" id="delete_form_{{ $news->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="show_confirm({{ $news->id }})"
                                                            class="custom-btn ms-3"><i class='bx bxs-trash'></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="text-muted">لا توجد أخبار عاجلة</p>
                                </td>
                            </tr>
                        @endforelse
                                @endif


                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                {{ $breakingNews->links() }}
            </div>
                </div>
            </div>


        </div>
    </div>
@endsection
