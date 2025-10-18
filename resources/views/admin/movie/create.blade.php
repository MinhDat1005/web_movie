<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Thêm Phim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {!! Form::open(['route' => 'movie.store', 'method' => 'POST', 'enctype' => 'multipart/form-data']) !!}

                    <div class="form-group mb-3">
                        {!! Form::label('title', 'Title', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('title', null, [
                            'class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : ''),
                            'placeholder' => 'Nhập tên phim...',
                            'id' => 'slug',
                            'onkeyup' => 'ChangeToSlug()',
                        ]) !!}
                        @if ($errors->has('title'))
                            <div class="invalid-feedback">
                                {{ $errors->first('title') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('name_english', 'Name_English', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('name_english', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập tên phim...',
                        ]) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('duration', 'Thời lượng', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('duration', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập thời lượng...',
                        ]) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('actor', 'Diễn viên', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('actor', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập diễn viên...',
                        ]) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('slug', 'Slug', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('slug', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập slug...',
                            'id' => 'convert_slug',
                        ]) !!}

                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('description', 'Description', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::textarea('description', null, [
                            'class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''),
                            'placeholder' => 'Nhập mô tả...',
                        ]) !!}
                        @if ($errors->has('description'))
                            <div class="invalid-feedback">
                                {{ $errors->first('description') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('category_id', 'Category_ID', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('category_id', $category, null, [
                            'class' => 'form-control' . ($errors->has('category_id') ? ' is-invalid' : ''),
                        ]) !!}
                        @if ($errors->has('category_id'))
                            <div class="invalid-feedback">
                                {{ $errors->first('category_id') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('type', 'Thuộc thể loại phim', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('type', ['phimle' => 'Phim Lẻ', 'phimbo' => 'Phim Bộ'], null, [
                            'class' => 'form-control',
                        ]) !!}
                    </div>


                    <div class="form-group mb-3">
                        {!! Form::label('genre_id', 'Genre_ID', ['class' => 'form-label fw-bold']) !!}</br>
                        {{-- {!! Form::select('genre_id', $genre, null, [
                            'class' => 'form-control' . ($errors->has('genre_id') ? ' is-invalid' : ''),
                        ]) !!} --}}

                        @foreach ($genre_list as $item)
                            {!! Form::checkbox('genre[]', $item->id) !!}
                            {!! Form::label('genre', $item->title) !!}
                        @endforeach

                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('country_id', 'Country_ID', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('country_id', $country, null, [
                            'class' => 'form-control' . ($errors->has('country_id') ? ' is-invalid' : ''),
                        ]) !!}
                        @if ($errors->has('country_id'))
                            <div class="invalid-feedback">
                                {{ $errors->first('country_id') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('phim_hot', 'Phim Hot', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('phim_hot', ['0' => 'Có', '1' => 'Không'], null, [
                            'class' => 'form-control',
                        ]) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('resolution', 'Chất Lượng Phim', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select(
                            'resolution',
                            ['0' => 'HD', '1' => 'SD', '2' => 'HDCam', '3' => 'Cam', '4' => 'Full HD', '5' => 'Trailer'],
                            null,
                            [
                                'class' => 'form-control',
                            ],
                        ) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('trailer', 'Trailer', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('trailer', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập link trailer...',
                        ]) !!}

                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('version', 'Bản Chiếu', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('version', ['0' => 'Phụ Đề', '1' => 'Thuyết Minh', '2' => 'VietSub'], null, [
                            'class' => 'form-control',
                        ]) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('imgae', 'Image', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::file('image', ['class' => 'form-control-file']) !!}
                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('status', 'Status', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('status', ['0' => 'Hiện', '1' => 'Ẩn'], null, [
                            'class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : ''),
                        ]) !!}
                        @if ($errors->has('status'))
                            <div class="invalid-feedback">
                                {{ $errors->first('status') }}
                            </div>
                        @endif
                    </div>

                    {!! Form::submit('Lưu', ['class' => 'btn btn-primary']) !!}

                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
