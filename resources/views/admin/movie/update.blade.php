<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cập nhật Thể loại') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (isset($movie))
                        {!! Form::model($movie, [
                            'route' => ['movie.update', $movie->id],
                            'method' => 'PUT',
                            'enctype' => 'multipart/form-data',
                        ]) !!}
                        <div class="form-group mb-3">
                            {!! Form::label('title', 'Title', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('title', isset($movie) ? $movie->title : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập tiêu đề...',
                                'id' => 'slug',
                                'onkeyup' => 'ChangeToSlug()',
                            ]) !!}

                        </div>
                        <div class="form-group mb-3">
                            {!! Form::label('trailer', 'Trailer', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('trailer', isset($movie) ? $movie->trailer : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập link trailer...',
                            ]) !!}

                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('name_english', 'Name_English', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('name_english', isset($movie) ? $movie->name_english : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập tên phim...',
                            ]) !!}

                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('duration', 'Thời lượng', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('duration', isset($movie) ? $movie->duration : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập thời lượng...',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('actor', 'Diễn viên', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('actor', isset($movie) ? $movie->actor : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập diễn viên...',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('slug', 'Slug', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('slug', isset($movie) ? $movie->slug : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập slug...',
                                'id' => 'convert_slug',
                            ]) !!}

                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('description', 'Description', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::textarea('description', isset($movie) ? $movie->description : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập mô tả...',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('category_id', 'Category_ID', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('category_id', $category, isset($movie) ? $movie->category_id : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('type', 'Thuộc thể loại phim', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('type', ['phimle' => 'Phim Lẻ', 'phimbo' => 'Phim Bộ'], isset($movie) ? $movie->type : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>


                        <div class="form-group mb-3">
                            {!! Form::label('country_id', 'Country_ID', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('country_id', $country, isset($movie) ? $movie->country_id : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>
                        <div class="form-group mb-3">
                            {!! Form::label('genre_id', 'Genre_ID', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('genre_id', $genre, isset($movie) ? $movie->genre_id : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('phim_hot', 'Phim Hot', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('phim_hot', ['0' => 'Có', '1' => 'Không'], isset($movie) ? $movie->phim_hot : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('resolution', 'Chất Lượng Phim', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select(
                                'resolution',
                                ['0' => 'HD', '1' => 'SD', '2' => 'HDCam', '3' => 'Cam', '4' => 'Full HD', '5' => 'Trailer'],
                                isset($movie) ? $movie->resolution : '',
                                [
                                    'class' => 'form-control',
                                ],
                            ) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('version', 'Bản Chiếu', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select(
                                'version',
                                ['0' => 'Phụ Đề', '1' => 'Thuyết Minh', '2' => 'VietSub'],
                                isset($movie) ? $movie->version : '',
                                [
                                    'class' => 'form-control',
                                ],
                            ) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('imgae', 'Image', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::file('image', ['class' => 'form-control-file']) !!}
                            @if ($movie)
                                <img src="{{ asset('uploads/movie/' . $movie->image) }}" alt="Hình ảnh"
                                    style="width:100px; height:auto;">
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('status', 'Status', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('status', ['0' => 'Hiện', '1' => 'Ẩn'], isset($movie) ? $movie->status : '', [
                                'class' => 'form-control',
                            ]) !!}
                        </div>


                        {!! Form::submit('Cập nhật', ['class' => 'btn btn-primary']) !!}

                        {!! Form::close() !!}
                    @endif


                </div>
            </div>
        </div>
    </div>
</x-app-layout>
