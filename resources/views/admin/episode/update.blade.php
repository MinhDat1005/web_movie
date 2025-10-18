<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cập nhật Tập phim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (@isset($episode))
                        {!! Form::model($episode, ['route' => ['episode.update', $episode->id], 'method' => 'PUT']) !!}
                        <div class="form-group mb-3">
                            {!! Form::label('movie_id', 'Movie_ID', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::select('movie_id', $listMovie, $episode->movie_id, ['class' => 'form-control']) !!}

                        </div>


                        <div class="form-group mb-3">
                            {!! Form::label('link_phim', 'Link_Phim', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('link_phim', isset($episode) ? $episode->link_phim : '', [
                                'class' => 'form-control',
                                'placeholder' => 'Nhập link_phim...',
                            ]) !!}

                        </div>

                        <div class="form-group mb-3">
                            {!! Form::label('episode', 'Tập(Episode)', ['class' => 'form-label fw-bold']) !!}
                            {!! Form::text('episode', isset($episode) ? $episode->episode : '', [
                                'class' => 'form-control',
                                isset($episode) ? ' ' : '',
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
