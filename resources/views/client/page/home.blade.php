<!--Trang Chủ -->
@extends('welcome')
@section('content')
    <div class="row container" id="wrapper">
        <div class="halim-panel-filter">
            <div id="ajax-filter" class="panel-collapse collapse" aria-expanded="true" role="menu">
                <div class="ajax"></div>
            </div>
        </div>
        {{-- <div class="col-xs-12 carausel-sliderWidget">
            <section id="halim-advanced-widget-4">
                <div class="section-heading">
                    <a href="danhmuc.php" title="Phim Chiếu Rạp">
                        <span class="h-text">Phim Chiếu Rạp</span>
                    </a>
                    <ul class="heading-nav pull-right hidden-xs">
                        <li class="section-btn halim_ajax_get_post" data-catid="4" data-showpost="12"
                            data-widgetid="halim-advanced-widget-4" data-layout="6col"><span data-text="Chiếu Rạp"></span>
                        </li>
                    </ul>
                </div>
                <div id="halim-advanced-widget-4-ajax-box" class="halim_box">
                    <article class="col-md-2 col-sm-4 col-xs-6 thumb grid-item post-38424">
                        <div class="halim-item">
                            <a class="halim-thumb" href="{{ route('movie') }}" title="GÓA PHỤ ĐEN">
                                <figure><img class="lazy img-responsive"
                                        src="https://lumiere-a.akamaihd.net/v1/images/p_blackwidow_disneyplus_21043-1_63f71aa0.jpeg"
                                        alt="GÓA PHỤ ĐEN" title="GÓA PHỤ ĐEN"></figure>
                                <span class="status">HD</span><span class="episode"><i class="fa fa-play"
                                        aria-hidden="true"></i>Vietsub</span>
                                <div class="icon_overlay"></div>
                                <div class="halim-post-title-box">
                                    <div class="halim-post-title ">
                                        <p class="entry-title">GÓA PHỤ ĐEN</p>
                                        <p class="original_title">Black Widow</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </article>
                </div>
            </section>
            <div class="clearfix"></div>
        </div> --}}
        <section class="related-movies">
            <div id="halim_related_movies-2xx" class="wrap-slider">
                <div class="section-bar clearfix">
                    <h3 class="section-title"><span>PHIM HOT</span></h3>
                </div>
                <div id="halim_related_movies-2" class="owl-carousel owl-theme related-film">
                    @foreach ($phimhot as $hot)
                        <article class="thumb grid-item post-38498">
                            <div class="halim-item">
                                <a class="halim-thumb" href="{{ route('movie', $hot->slug) }}" title="{{ $hot->title }}">
                                    <figure><img class="lazy img-responsive"
                                            src="{{ asset('uploads/movie/' . $hot->image) }}" alt="{{ $hot->title }}"
                                            title="{{ $hot->title }}">
                                        <span class="status">
                                            @if ($hot->resolution == 0)
                                                <span>HD</span>
                                            @elseif($hot->resolution == 1)
                                                <span>SD</span>
                                            @elseif($hot->resolution == 2)
                                                <span>HDCam</span>
                                            @elseif($hot->resolution == 3)
                                                <span>Cam</span>
                                            @elseif($hot->resolution == 4)
                                                <span>Full HD</span>
                                            @elseif($hot->resolution == 5)
                                                <span>Trailer</span>
                                            @endif
                                        </span><span class="episode">
                                            @if ($hot->resolution != 5)
                                                @if ($hot->version == 0)
                                                    <span>Phụ Đề</span>
                                                @elseif($hot->version == 1)
                                                    <span>Thuyết Minh</span>
                                                @elseif($hot->version == 2)
                                                    <span>VietSub</span>
                                                @endif
                                            @endif
                                        </span>
                                        <div class="icon_overlay"></div>
                                        <div class="halim-post-title-box">
                                            <div class="halim-post-title ">
                                                <p class="entry-title">{{ $hot->title }}</p>
                                                <p class="original_title">{{ $hot->name_english }}</p>
                                            </div>
                                        </div>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

            </div>
        </section>
        <!--Script ngay đây-->

        <main id="main-contents" class="col-xs-12 col-sm-12 col-md-8">
            @foreach ($category_home as $cate_home)
                <section id="halim-advanced-widget-2">
                    <div class="section-heading">
                        <a href="#" title="{{ $cate_home->title }}">
                            <span class="h-text">{{ $cate_home->title }}</span>
                        </a>
                    </div>

                    <div id="halim-advanced-widget-2-ajax-box" class="halim_box">
                        @foreach ($cate_home->movies as $movie)
                            <article class="col-md-3 col-sm-3 col-xs-6 thumb grid-item post-37606">
                                <div class="halim-item">
                                    <a class="halim-thumb" href="{{ route('movie', $movie->slug) }}">
                                        <figure><img class="lazy img-responsive"
                                                src="{{ asset('uploads/movie/' . $movie->image) }}"
                                                alt="{{ $movie->title }}" title="{{ $movie->title }}">
                                        </figure>
                                        <span class="status">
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
                                        <div class="icon_overlay"></div>
                                        <div class="halim-post-title-box">
                                            <div class="halim-post-title ">
                                                <p class="entry-title">{{ $movie->title }}</p>
                                                <p class="original_title">{{ $movie->name_english }}</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                </section>
                <div class="clearfix"></div>
            @endforeach

        </main>
        <!--SideBar-->
        @include('client.page.include.sidebar')
    </div>
@endsection
