<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cập nhật danh mục') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (@isset($category))
                        {!! Form::model($category, ['route' => ['category.update', $category->id], 'method' => 'PUT']) !!}

                        <div class="form-group mb-3">
                            {!! Form::label('title', 'Title', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('title', isset($category) ? $category->title : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập tiêu đề...',
                                'id' => 'slug',
                                'onkeyup' => 'ChangeToSlug()',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('slug', 'Slug', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('slug', isset($category) ? $category->slug : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập slug...',
                                'id' => 'convert_slug',
                            ]) !!}

                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('description', 'Description', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::textarea('description', isset($category) ? $category->description : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập mô tả...',
                            ]) !!}
                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('status', 'Status', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('status', ['0' => 'Hiện', '1' => 'Ẩn'], isset($category) ? $category->status : '', [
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
