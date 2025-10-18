@extends('welcome')
@section('content')
    <div class="row container" id="wrapper">
        <div class="halim-panel-filter">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-6">
                        <div class="yoast_breadcrumb hidden-xs"><span><span><a
                                        href="{{ route('category', $movie->category->slug) }}">{{ $movie->category->title }}</a>
                                    » <span><a
                                            href="{{ route('country', $movie->country->slug) }}">{{ $movie->country->title }}</a>
                                        » <span class="breadcrumb_last"
                                            aria-current="page">{{ $movie->title }}</span></span></span></span></div>
                    </div>
                </div>
            </div>
            <div id="ajax-filter" class="panel-collapse collapse" aria-expanded="true" role="menu">
                <div class="ajax"></div>
            </div>
        </div>
        <main id="main-contents" class="col-xs-12 col-sm-12 col-md-8">
            <section id="content" class="test">
                <div class="clearfix wrap-content">

                    <div class="halim-movie-wrapper">
                        <div class="title-block">
                            <div id="bookmark" class="bookmark-img-animation primary_ribbon" data-id="38424">
                                <div class="halim-pulse-ring"></div>
                            </div>
                            <div class="title-wrapper" style="font-weight: bold;">
                                Bookmark
                            </div>
                        </div>
                        <div class="movie_info col-xs-12">
                            <div class="movie-poster col-md-3">
                                <img class="movie-thumb" src="{{ asset('uploads/movie/' . $movie->image) }}"
                                    alt=" {{ $movie->title }}">
                                @if ($movie->resolution != 5)
                                    <div class="bwa-content">
                                        <div class="loader"></div>
                                        <a href="{{ route('watch', ['slug' => $movie->slug, 'episode' => $episode_tapdau->episode]) }}"
                                            class="bwac-btn">
                                            <i class="fa fa-play"></i>
                                        </a>
                                    </div>
                                @else
                                    <a href="#trailer" style="display: block" class="btn btn-primary">Xem Trailer</a>
                                @endif

                            </div>
                            <div class="film-poster col-md-9">
                                <h1 class="movie-title title-1"
                                    style="display:block;line-height:35px;margin-bottom: -14px;color: #ffed4d;text-transform: uppercase;font-size: 18px;">
                                    {{ $movie->title }}</h1>
                                <h2 class="movie-title title-2" style="font-size: 12px;">{{ $movie->name_english }}</h2>
                                <ul class="list-info-group">
                                    <li class="list-info-group-item"><span>Trạng Thái</span> : <span class="quality">
                                            @if ($movie->resolution == 0)
                                                <span>HD</span>
                                            @elseif($movie->resolution == 1)
                                                <span>SD</span>
                                            @elseif($movie->resolution == 2)
                                                <span>HDCam</span>
                                            @elseif($movie->resolution == 3)
                                                <span>Cam</span>
                                            @elseif($movie->resolution == 4)
                                                <span>Full HD</span>
                                            @elseif($movie->resolution == 5)
                                                <span>Trailer</span>
                                            @endif


                                        </span><span class="episode">
                                            @if ($movie->resolution != 5)
                                                @if ($movie->version == 0)
                                                    <span>Phụ Đề</span>
                                                @elseif($movie->version == 1)
                                                    <span>Thuyết Minh</span>
                                                @elseif($movie->version == 2)
                                                    <span>VietSub</span>
                                                @endif
                                            @endif
                                        </span>

                                    </li>
                                    {{-- 
                                    <li class="list-info-group-item"><span>Điểm IMDb</span> : <span
                                            class="imdb">7.2</span></li> --}}

                                    <li class="list-info-group-item"><span>Thời lượng</span> : {{ $movie->duration }}</li>

                                    <li class="list-info-group-item"><span>Số tập</span> :
                                        @if ($movie->type == 'phimbo')
                                            {{ $episode_count }}/{{ $movie->total_episode }} -
                                            @if ($episode_count == $movie->total_episode)
                                                Hoàn thành
                                            @else
                                                Đang cập nhật
                                            @endif
                                        @else
                                            Phim Lẻ
                                        @endif

                                    </li>


                                    <li class="list-info-group-item"><span>Thể loại</span> : <a
                                            href="{{ route('genre', $movie->genre->slug) }}"
                                            rel="category tag">{{ $movie->genre->title }}</a></li>

                                    <li class="list-info-group-item"><span>Danh mục</span> : <a
                                            href="{{ route('category', $movie->category->slug) }}"
                                            rel="category tag">{{ $movie->category->title }}</a></li>

                                    <li class="list-info-group-item"><span>Quốc gia</span> : <a
                                            href="{{ route('country', $movie->country->slug) }}"
                                            rel="tag">{{ $movie->country->title }}</a></li>


                                    <li class="list-info-group-item last-item"
                                        style="-overflow: hidden;-display: -webkit-box;-webkit-line-clamp: 1;-webkit-box-flex: 1;-webkit-box-orient: vertical;">
                                        <span>Diễn viên</span> :{{ $movie->actor }}
                                        </p>
                                    </li>
                                </ul>
                                <div class="movie-trailer hidden"></div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div id="halim_trailer"></div>
                    <div class="clearfix"></div>
                    <div class="section-bar clearfix">
                        <h2 class="section-title"><span style="color:#ffed4d">Nội dung phim</span></h2>
                    </div>
                    <div class="entry-content htmlwrap clearfix">
                        <div class="video-item halim-entry-box">
                            <article id="post-38424" class="item-content">
                                Phim <a href=""> {{ $movie->title }}</a> - 2021 -
                                {{ $movie->country->title }}:
                                <p> {{ $movie->description }}</p>
                                {{-- <h5>Từ Khoá Tìm Kiếm:</h5>
                                <ul>
                                    <li>black widow vietsub</li>
                                    <li>Black Widow 2021 Vietsub</li>
                                    <li>phim black windows 2021</li>
                                    <li>xem phim black windows</li>
                                    <li>xem phim black widow</li>
                                    <li>phim black windows</li>
                                    <li>goa phu den</li>
                                    <li>xem phim black window</li>
                                    <li>phim black widow 2021</li>
                                    <li>xem black widow</li>
                                </ul> --}}
                            </article>
                        </div>
                    </div>

                    <div class="section-bar clearfix">
                        <h2 class="section-title" id="trailer"><span style="color:#ffed4d">Trailer phim</span></h2>
                    </div>
                    <div class="entry-content htmlwrap clearfix">
                        <div class="video-item halim-entry-box">
                            <article id="post-38424" class="item-content">
                                {!! $movie->trailer !!}
                            </article>
                        </div>
                    </div>
                </div>
            </section>
            <section class="related-movies">
                <div id="halim_related_movies-2xx" class="wrap-slider">
                    <div class="section-bar clearfix">
                        <h3 class="section-title"><span>CÓ THỂ BẠN MUỐN XEM</span></h3>
                    </div>
                    <div id="halim_related_movies-2" class="owl-carousel owl-theme related-film">
                        @foreach ($related_movies as $related)
                            <article class="thumb grid-item post-38498">
                                <div class="halim-item">
                                    <a class="halim-thumb" href="{{ route('movie', $related->slug) }}"
                                        title="{{ $related->title }}">
                                        <figure><img class="lazy img-responsive"
                                                src="{{ asset('uploads/movie/' . $related->image) }}"
                                                alt="{{ $related->title }}" title="{{ $related->title }}">
                                            <span class="status">
                                                @if ($related->resolution == 0)
                                                    <span>HD</span>
                                                @elseif($related->resolution == 1)
                                                    <span>SD</span>
                                                @elseif($related->resolution == 2)
                                                    <span>HDCam</span>
                                                @elseif($related->resolution == 3)
                                                    <span>Cam</span>
                                                @elseif($related->resolution == 4)
                                                    <span>Full HD</span>
                                                @endif
                                            </span><span class="episode"><i class="fa fa-play" aria-hidden="true"></i>
                                                @if ($related->version == 0)
                                                    <span>Phụ Đề</span>
                                                @elseif($related->version == 1)
                                                    <span>Thuyết Minh</span>
                                                @elseif($related->version == 2)
                                                    <span>VietSub</span>
                                                @endif
                                            </span>
                                            <div class="icon_overlay"></div>
                                            <div class="halim-post-title-box">
                                                <div class="halim-post-title ">
                                                    <p class="entry-title">{{ $related->title }}</p>
                                                    <p class="original_title">{{ $related->name_english }}</p>
                                                </div>
                                            </div>
                                    </a>
                                </div>
                            </article>
                        @endforeach

                    </div>
                    <script>
                        jQuery(document).ready(function($) {
                            var owl = $('#halim_related_movies-2');
                            owl.owlCarousel({
                                loop: true,
                                margin: 4,
                                autoplay: true,
                                autoplayTimeout: 4000,
                                autoplayHoverPause: true,
                                nav: true,
                                navText: ['<i class="hl-down-open rotate-left"></i>',
                                    '<i class="hl-down-open rotate-right"></i>'
                                ],
                                responsiveClass: true,
                                responsive: {
                                    0: {
                                        items: 2
                                    },
                                    480: {
                                        items: 3
                                    },
                                    600: {
                                        items: 4
                                    },
                                    1000: {
                                        items: 4
                                    }
                                }
                            })
                        });
                    </script>
                </div>
            </section>
        </main>
        <aside id="sidebar" class="col-xs-12 col-sm-12 col-md-4"></aside>
    </div>
@endsection
