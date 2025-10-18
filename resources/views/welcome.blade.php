<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width,initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta name="theme-color" content="#234556">
    <meta http-equiv="Content-Language" content="vi" />
    <meta content="VN" name="geo.region" />
    <meta name="DC.language" scheme="utf-8" content="vi" />
    <meta name="language" content="Việt Nam">
    <link rel="shortcut icon"
        href="https://www.pngkey.com/png/detail/360-3601772_your-logo-here-your-company-logo-here-png.png"
        type="image/x-icon" />
    <meta name="revisit-after" content="1 days" />
    <meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
    <title>Phim hay - Xem phim hay nhất</title>
    <meta name="description"
        content="Phim hay 2021 - Xem phim hay nhất, xem phim online miễn phí, phim hot , phim nhanh" />
    <link rel="canonical" href="">
    <link rel="next" href="" />
    <meta property="og:locale" content="vi_VN" />
    <meta property="og:title" content="Phim hay 2020 - Xem phim hay nhất" />
    <meta property="og:description"
        content="Phim hay 2020 - Xem phim hay nhất, phim hay trung quốc, hàn quốc, việt nam, mỹ, hong kong , chiếu rạp" />
    <meta property="og:url" content="" />
    <meta property="og:site_name" content="Phim hay 2021- Xem phim hay nhất" />
    <meta property="og:image" content="" />
    <meta property="og:image:width" content="300" />
    <meta property="og:image:height" content="55" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link rel='dns-prefetch' href='//s.w.org' />
    <link rel='stylesheet' id='bootstrap-css' href={{ asset('css/bootstrap.min.css') }} media='all' />
    <link rel='stylesheet' id='style-css' href={{ asset('css/style.css') }} media='all' />
    <link rel='stylesheet' id='wp-block-library-css' href={{ asset('css/style.min.css') }} media='all' />
    <script type='text/javascript' src={{ asset('js/jquery.min.js') }} id='halim-jquery-js'></script>
    <style type="text/css" id="wp-custom-css">
        .textwidget p a img {
            width: 100%;
        }
    </style>
    {{-- <style>
        #header .site-title {
            background: url(https://www.pngkey.com/png/detail/360-3601772_your-logo-here-your-company-logo-here-png.png) no-repeat top left;
            background-size: contain;
            text-indent: -9999px;
        }
    </style> --}}
</head>

<body class="home blog halimthemes halimmovies" data-masonry="">
    <header id="header">
        <div class="container">
            <div class="row" id="headwrap">
                <div class="col-md-3 col-sm-6 slogan">
                    <p class="site-title">
                        <a class="logo" href="/" title="Phim Hay">
                            <img src="{{ asset('images/logo.png') }}" alt="Phim Hay Logo" />
                        </a>
                    </p>

                </div>
                <div class="col-md-5 col-sm-6 halim-search-form hidden-xs">
                    <div class="header-nav">
                        <div class="col-xs-12">
                            <form id="search-form-pc" name="halimForm" role="search" action="{{ route('tim-kiem') }}"
                                method="GET">
                                <div class="form-group">
                                    <div class="input-group col-xs-12" style="position: relative;">
                                        <input id="timkiem" type="text" name="s" class="form-control"
                                            placeholder="Tìm kiếm..." autocomplete="off" required>
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>

                                        <!-- Gợi ý kết quả -->
                                        <ul class="list-group" id="result" style="display: none;"></ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="col-md-4 hidden-xs">
                    <div id="get-bookmark" class="box-shadow"><i class="hl-bookmark"></i><span> Bookmarks</span><span
                            class="count">0</span></div>
                    <div id="bookmark-list" class="hidden bookmark-list-on-pc">
                        <ul style="margin: 0;"></ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="navbar-container">
        <div class="container">
            <nav class="navbar halim-navbar main-navigation" role="navigation" data-dropdown-hover="1">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed pull-left" data-toggle="collapse"
                        data-target="#halim" aria-expanded="false">
                        <span class="sr-only">Menu</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <button type="button" class="navbar-toggle collapsed pull-right expand-search-form"
                        data-toggle="collapse" data-target="#search-form" aria-expanded="false">
                        <span class="hl-search" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="navbar-toggle collapsed pull-right get-bookmark-on-mobile">
                        Bookmarks<i class="hl-bookmark" aria-hidden="true"></i>
                        <span class="count">0</span>
                    </button>
                    <button type="button" class="navbar-toggle collapsed pull-right get-locphim-on-mobile">
                        <a href="javascript:;" id="expand-ajax-filter" style="color: #ffed4d;">Lọc <i
                                class="fas fa-filter"></i></a>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="halim">
                    <div class="menu-menu_1-container">
                        <ul id="menu-menu_1" class="nav navbar-nav navbar-left">
                            <li class="current-menu-item active"><a title="Trang Chủ" href={{ route('home') }}>Trang
                                    Chủ</a>
                            </li>

                            <li class="mega dropdown">
                                <a title="Thể Loại" href="#" data-toggle="dropdown" class="dropdown-toggle"
                                    aria-haspopup="true">Thể Loại <span class="caret"></span></a>
                                <ul role="menu" class=" dropdown-menu">
                                    @foreach ($genre as $item)
                                        <li><a title="{{ $item->title }}"
                                                href="{{ route('genre', $item->slug) }}">{{ $item->title }}</a></li>
                                    @endforeach

                                </ul>
                            </li>
                            <li class="mega dropdown">
                                <a title="Quốc Gia" href="#" data-toggle="dropdown" class="dropdown-toggle"
                                    aria-haspopup="true">Quốc Gia <span class="caret"></span></a>
                                <ul role="menu" class=" dropdown-menu">
                                    @foreach ($country as $item)
                                        <li><a title="{{ $item->title }}"
                                                href="{{ route('country', $item->slug) }}">{{ $item->title }}</a>
                                        </li>
                                    @endforeach

                                </ul>
                            </li>

                            @foreach ($category as $item)
                                <li class="mega"><a title="{{ $item->title }}"
                                        href="{{ route('category', $item->slug) }}">{{ $item->title }}</a>
                                </li>
                            @endforeach
                            {{-- <li class="mega dropdown">
                                <a title="Năm" href="#" data-toggle="dropdown" class="dropdown-toggle"
                                    aria-haspopup="true">Năm <span class="caret"></span></a>
                                <ul role="menu" class=" dropdown-menu">
                                    <li><a title="Phim 2020" href="danhmuc.php">Phim 2020</a></li>
                                    <li><a title="Năm 2019" href="danhmuc.php">Năm 2019</a></li>
                                    <li><a title="Năm 2018" href="danhmuc.php">Năm 2018</a></li>
                                </ul>
                            </li> --}}

                            {{-- <li><a title="Phim Lẻ" href="danhmuc.php">Phim Lẻ</a></li>
                            <li><a title="Phim Bộ" href="danhmuc.php">Phim Bộ</a></li>
                            <li><a title="Phim Chiếu Rạp" href="danhmuc.php">Phim Chiếu Rạp</a></li> --}}
                        </ul>
                    </div>
                    <ul class="nav navbar-nav navbar-left" style="background:#000;">
                        <li><a href="#" onclick="locphim()" style="color: #ffed4d;">Lọc Phim</a></li>
                    </ul>
                </div>
            </nav>
            <div class="collapse navbar-collapse" id="search-form">
                <div id="mobile-search-form" class="halim-search-form"></div>
            </div>
            <div class="collapse navbar-collapse" id="user-info">
                <div id="mobile-user-login"></div>
            </div>
        </div>
    </div>
    </div>
    <div class="container">
        <div class="row fullwith-slider"></div>
    </div>
    <div class="container">

        @yield('content')

    </div>
    <div class="clearfix"></div>
    <footer class="footer">
        <div class="footer-container">
            <!-- Cột 1: Logo + mô tả -->
            <div class="footer-column">
                <img src="/images/logo.png" alt="Phim Hay Logo" class="footer-logo" />
                <p>PhimHay - Cập nhật phim mới nhanh nhất, chất lượng cao, không quảng cáo.</p>
            </div>

            <!-- Cột 2: Liên kết nhanh -->
            <div class="footer-column">
                <h4>Danh mục</h4>
                <ul>
                    <li><a href="/">Trang chủ</a></li>
                    <li><a href="/phim-le">Phim lẻ</a></li>
                    <li><a href="/phim-bo">Phim bộ</a></li>
                    <li><a href="/the-loai/hanh-dong">Hành động</a></li>
                    <li><a href="/lien-he">Liên hệ</a></li>
                </ul>
            </div>

            <!-- Cột 3: Mạng xã hội + liên hệ -->
            <div class="footer-column">
                <h4>Kết nối</h4>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
                <p>Liên hệ QC: <a href="mailto:contact@phimhay.vn">contact@phimhay.vn</a></p>
            </div>
        </div>

        <div class="footer-bottom">
            © 2025 PhimHay.vn | Thiết kế bởi DatNguyen
        </div>
    </footer>



    <div id='easy-top'></div>
    <script type='text/javascript' src={{ asset('js/bootstrap.min.js?ver=5.7.2') }} id='bootstrap-js'></script>
    <script type='text/javascript' src={{ asset('js/owl.carousel.min.js?ver=5.7.2') }} id='carousel-js'></script>
    <script type='text/javascript' src={{ asset('js/halimtheme-core.min.js?ver=1626273138') }} id='halim-init-js'></script>
    <style>
        #overlay_mb {
            position: fixed;
            display: none;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 99999;
            cursor: pointer
        }

        #overlay_mb .overlay_mb_content {
            position: relative;
            height: 100%
        }

        .overlay_mb_block {
            display: inline-block;
            position: relative
        }

        #overlay_mb .overlay_mb_content .overlay_mb_wrapper {
            width: 600px;
            height: auto;
            position: relative;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            text-align: center
        }

        #overlay_mb .overlay_mb_content .cls_ov {
            color: #fff;
            text-align: center;
            cursor: pointer;
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 999999;
            font-size: 14px;
            padding: 4px 10px;
            border: 1px solid #aeaeae;
            background-color: rgba(0, 0, 0, 0.7)
        }

        #overlay_mb img {
            position: relative;
            z-index: 999
        }

        @media only screen and (max-width: 768px) {
            #overlay_mb .overlay_mb_content .overlay_mb_wrapper {
                width: 400px;
                top: 3%;
                transform: translate(-50%, 3%)
            }
        }

        @media only screen and (max-width: 400px) {
            #overlay_mb .overlay_mb_content .overlay_mb_wrapper {
                width: 310px;
                top: 3%;
                transform: translate(-50%, 3%)
            }
        }
    </style>
    <!-- footer-->
    <style>
        /* === Footer Tổng Thể === */
        .footer {
            background-color: #111;
            color: #eee;
            padding: 50px 20px 20px;
            font-family: 'Segoe UI', sans-serif;
        }

        /* === Layout 3 cột === */
        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* === Cột === */
        .footer-column {
            flex: 1 1 280px;
        }

        /* === Logo === */
        .footer-logo {
            width: 150px;
            margin-bottom: 15px;
        }

        /* === Danh sách liên kết === */
        .footer-column h4 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #fff;
        }

        .footer-column ul {
            list-style: none;
            padding: 0;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: #ffc107;
        }

        /* === Icon mạng xã hội === */
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            color: #bbb;
            font-size: 18px;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #ffc107;
        }

        /* === Dòng cuối cùng === */
        .footer-bottom {
            text-align: center;
            padding-top: 25px;
            font-size: 14px;
            color: #777;
            border-top: 1px solid #333;
            margin-top: 30px;
        }
    </style>

    <!--css search--->
    <style>
        #result {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 9999;
            background-color: #fff;
            border: 1px solid #ccc;
            border-top: none;
            border-radius: 0 0 4px 4px;
            max-height: 300px;
            overflow-y: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 0;
        }

        #result li {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            background-color: #fff;
            transition: background-color 0.2s ease;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        #result li:hover {
            background-color: #f5f5f5;
            cursor: pointer;
        }

        #result li img {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: cover;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        #result li strong {
            color: #d9534f;
            /* Màu nổi bật cho từ khóa */
        }
    </style>



    <style>
        #overlay_pc {
            position: fixed;
            display: none;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 99999;
            cursor: pointer;
        }

        #overlay_pc .overlay_pc_content {
            position: relative;
            height: 100%;
        }

        .overlay_pc_block {
            display: inline-block;
            position: relative;
        }

        #overlay_pc .overlay_pc_content .overlay_pc_wrapper {
            width: 600px;
            height: auto;
            position: relative;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        #overlay_pc .overlay_pc_content .cls_ov {
            color: #fff;
            text-align: center;
            cursor: pointer;
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 999999;
            font-size: 14px;
            padding: 4px 10px;
            border: 1px solid #aeaeae;
            background-color: rgba(0, 0, 0, 0.7);
        }

        #overlay_pc img {
            position: relative;
            z-index: 999;
        }

        @media only screen and (max-width: 768px) {
            #overlay_pc .overlay_pc_content .overlay_pc_wrapper {
                width: 400px;
                top: 3%;
                transform: translate(-50%, 3%);
            }
        }

        @media only screen and (max-width: 400px) {
            #overlay_pc .overlay_pc_content .overlay_pc_wrapper {
                width: 310px;
                top: 3%;
                transform: translate(-50%, 3%);
            }
        }
    </style>
    <style>
        .float-ck {
            position: fixed;
            bottom: 0px;
            z-index: 9
        }

        * html .float-ck

        /* IE6 position fixed Bottom */
            {
            position: absolute;
            bottom: auto;
            top: expression(eval (document.documentElement.scrollTop+document.docum entElement.clientHeight-this.offsetHeight-(parseInt(this.currentStyle.marginTop, 10)||0)-(parseInt(this.currentStyle.marginBottom, 10)||0)));
        }

        #hide_float_left a {
            background: #0098D2;
            padding: 5px 15px 5px 15px;
            color: #FFF;
            font-weight: 700;
            float: left;
        }

        #hide_float_left_m a {
            background: #0098D2;
            padding: 5px 15px 5px 15px;
            color: #FFF;
            font-weight: 700;
        }

        span.bannermobi2 img {
            height: 70px;
            width: 300px;
        }

        #hide_float_right a {
            background: #01AEF0;
            padding: 5px 5px 1px 5px;
            color: #FFF;
            float: left;
        }
    </style>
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
                        items: 5
                    }
                }
            })
        });
    </script>

    <script>
        $(document).ready(function() {
            $.ajax({
                url: "{{ url('/filter-topview-default') }}",
                method: 'GET',
                success: function(data) {
                    $('#show0').html(data);
                }
            });
        })



        $('.filter-sidebar').click(function(e) {
            e.preventDefault();

            // Bỏ active các tab và nội dung
            $('.filter-sidebar').removeClass('active');
            $('.tab-content').hide();

            // Thêm active cho tab đang click
            $(this).addClass('active');

            var href = $(this).attr('href');
            var value = 0;

            if (href === '#ngay') {
                value = 0;
            } else if (href === '#tuan') {
                value = 1;
            } else {
                value = 2;
            }

            // Hiển thị đúng content tab tương ứng
            $(href).show(); // ← hiện tab-content tương ứng

            $.ajax({
                url: "{{ url('/filter-topview') }}",
                method: 'GET',
                data: {
                    value: value
                },
                success: function(data) {
                    $('#show' + value).html(data);
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Ngăn form reload
            $('#search-form-pc').on('submit', function(e) {

            });

            let debounceTimer;

            $('#timkiem').keyup(function() {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(function() {
                    $('#result').html('');
                    var search = $('#timkiem').val();

                    if (search != '') {
                        var expression = new RegExp(search, "i");

                        $.getJSON("/json/movie.json", function(data) {
                            let found = false;
                            $.each(data, function(key, value) {
                                if (value.title.search(expression) !== -1) {
                                    found = true;
                                    let highlighted = value.title.replace(
                                        new RegExp(search, "i"),
                                        function(match) {
                                            return match;

                                        }
                                    );

                                    $('#result').append(
                                        '<li style="cursor:pointer" class="list-group-item">' +
                                        '<img src="/uploads/movie/' + value
                                        .image +
                                        '" height="40" width="40" class="" />' +
                                        highlighted + '</li>'
                                    );
                                }
                            });

                            if (found) {
                                $('#result').css('display', 'block');
                            } else {
                                $('#result').css('display', 'none');
                            }
                        });
                    } else {
                        $('#result').css('display', 'none');
                    }
                }, 300);
            });

            $('#result').on('click', 'li', function() {
                var click_text = $(this).text();
                $('#timkiem').val($.trim(click_text));
                $('#result').html('');
            });
        });
    </script>


</body>

</html>
