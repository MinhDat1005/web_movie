<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Thêm tập phim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {!! Form::open(['route' => 'episode.store', 'method' => 'POST']) !!}

                    <div class="form-group mb-3">
                        {!! Form::label('movie_id', 'Movie_ID', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::select('movie_id', ['0' => 'Chọn phim', 'Phim' => $listMovie], null, [
                            'class' => 'form-control select-movie',
                        ]) !!}
                    </div>


                    <div class="form-group mb-3">
                        {!! Form::label('link_phim', 'Link_Phim', ['class' => 'form-label fw-bold']) !!}
                        {!! Form::text('link_phim', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập link_phim...',
                        ]) !!}

                    </div>

                    <div class="form-group mb-3">
                        {!! Form::label('episode', 'Tập(Episode)', ['class' => 'form-label fw-bold']) !!}
                        <select name="episode" class="form-control" id="show_movie">

                        </select>

                    </div>

                    {!! Form::submit('Lưu', ['class' => 'btn btn-primary']) !!}

                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>


</x-app-layout>
