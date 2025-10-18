<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Danh sách Phim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-3">
                        <a href="{{ route('movie.create') }}" class="btn btn-primary">Thêm phim</a>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Title</th>
                                    {{-- <th>Name_ENG</th>
                                <th>Description</th> --}}
                                    <th>Category_ID</th>
                                    <th>Genre_ID</th>
                                    <th>Country_ID</th>
                                    <th>Phim_Hot</th>
                                    <th>Chất lượng</th>
                                    <th>Phiên Bản</th>
                                    <th>Type</th>
                                    <th>TopView</th>
                                    <th>Trailer</th>
                                    <th>Image</th>
                                    <th>Tổng Tập</th>
                                    <th>Status</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list_Movie as $item)
                                    <tr class="text-center">
                                        <th scope="row">{{ $item->id }}</th>
                                        <td>{{ $item->title }}</td>
                                        {{-- <td>{{ $item->name_english }}</td>
                                    <td>
                                        <details>
                                            {{ $item->description }}
                                        </details>
                                    </td> --}}
                                        <td>{{ $item->category->title }}</td>
                                        <td>
                                            @foreach ($item->movie_genre as $genre)
                                                <span>{{ $genre->title }},</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $item->country->title }}</td>
                                        <td>
                                            @if ($item->phim_hot == 0)
                                                <span class="badge bg-success">Có</span>
                                            @else
                                                <span class="badge bg-secondary">Không</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->resolution == 0)
                                                <span class="badge bg-success">HD</span>
                                            @elseif($item->resolution == 1)
                                                <span class="badge bg-secondary">SD</span>
                                            @elseif($item->resolution == 2)
                                                <span class="badge bg-primary">HDCam</span>
                                            @elseif($item->resolution == 3)
                                                <span class="badge bg-warning">Cam</span>
                                            @elseif($item->resolution == 4)
                                                <span class="badge bg-danger">Full HD</span>
                                            @elseif($item->resolution == 5)
                                                <span class="badge bg-danger">Trailer</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->version == 0)
                                                <span class="badge bg-success">Phụ Đề</span>
                                            @elseif($item->version == 1)
                                                <span class="badge bg-secondary">Thuyết Minh</span>
                                            @elseif($item->version == 2)
                                                <span class="badge bg-primary">VietSub</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->type }}</td>
                                        <td>
                                            {!! Form::select(
                                                'topview',
                                                ['0' => 'Ngày', '1' => 'Tuần', '2' => 'Tháng'],
                                                isset($item->topview) ? $item->topview : '',
                                                ['class' => 'select-topview', 'data-id' => $item->id],
                                            ) !!}

                                        </td>
                                        <td>{!! $item->trailer !!}</td>

                                        <td><img src="{{ asset('uploads/movie/' . $item->image) }}" alt="Hình ảnh"
                                                style="width:100px; height:auto;">
                                        </td>
                                        <td>{{ $item->total_episode }}</td>

                                        <td>
                                            @if ($item->status == 0)
                                                <span class="badge bg-success">Hiện</span>
                                            @else
                                                <span class="badge bg-secondary">Ẩn</span>
                                            @endif
                                        </td>
                                        <td class="d-flex justify-content-center">
                                            {!! Form::open([
                                                'route' => ['movie.destroy', $item->id],
                                                'method' => 'DELETE',
                                                'onsubmit' => 'return confirm("Bạn có chắc muốn xóa danh mục này !")',
                                            ]) !!}
                                            {!! Form::submit('Xóa', ['class' => 'btn btn-danger']) !!}
                                            {!! Form::close() !!}
                                            <a href="{{ route('movie.edit', $item->id) }}" class="btn btn-warning"
                                                style="margin-left:5px ">Sửa</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
