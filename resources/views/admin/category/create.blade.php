<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Thêm danh mục') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {!! Form::open(['route' => 'category.store', 'method' => 'POST']) !!}

                    <div class="form-group mb-3">
                        {!! Form::label('title', 'Title', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('title', null, [
                            'class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : ''),
                            'placeholder' => 'Nhập tiêu đề...',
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
