<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Responsive Bootstrap4 Shop Template">

    <title>Anas Store</title>

    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!-- mean menu css -->
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <!-- main style -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- responsive -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <style>
        /* لتحديد لون الخلفية في الوضع العادي */
        .top-header-area {
            background-color: #051922 !important;
            padding: 8px 0 !important;
            /* يقلل ارتفاع الهيدر */
        }

        /* لتحديد لون الخلفية عند التمرير (sticky) */
        .is-sticky .top-header-area {
            background-color: #051922 !important;
            padding: 6px 0 !important;
        }

        /* يمسك القائمة */
        .top-header-area .main-menu-wrap {
            padding: 0 !important;
        }

        /* الروابط في النافبار فقط */
        .top-header-area .main-menu ul li a {
            padding: 8px 12px !important;
            font-size: 14px !important;
        }

        /* اللوجو داخل الهيدر */
        .top-header-area .site-logo span {
            font-size: 16px !important;
        }

        /* الأيقونات داخل الهيدر */
        .top-header-area .header-icons a {
            font-size: 14px !important;
        }
    </style>
    <style>
        /* لتحديد لون الخلفية في الوضع العادي */
        .top-header-area {
            background-color: #051922 !important;
        }

        /* لتحديد لون الخلفية عند التمرير (sticky) */
        .is-sticky .top-header-area {
            background-color: #051922 !important;
        }
    </style>
</head>

<body>

    <!-- PreLoader -->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!-- PreLoader Ends -->


    <!-- header -->
    <div class="top-header-area" id="sticker">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12 text-center">
                    <div class="main-menu-wrap">

                        <!-- logo -->
                        <div class="site-logo">
                            <a href="/" style="text-decoration: none;">
                                <span
                                    style="
                                font-size: 18px;
                                font-weight: 700;
                                font-family: 'Montserrat', 'Poppins', sans-serif;
                                background: linear-gradient(90deg, #f28123, #ff9f50);
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                                letter-spacing: 2px;
                                text-transform: uppercase;
                                text-shadow: 0px 2px 6px rgba(0,0,0,0.6);
                            ">
                                    Anas Store
                                </span>
                            </a>
                        </div>
                        <!-- end logo -->

                        <!-- menu start -->
                        <nav class="main-menu">
                            <ul>

                                <li class="current-list-item">
                                    @auth
                                        <a href="{{ url('/dashboard/index') }}">Home</a>
                                    @else
                                        <a href="{{ url('/') }}">Home</a>
                                    @endauth
                                </li>

                                @auth
                                    <li><a href="{{ url('/dashboard/products') }}">Products</a></li>
                                    <li><a href="{{ url('/dashboard/categories') }}">Categories</a></li>
                                @else
                                    <li><a href="{{ url('/products') }}">Products</a></li>
                                    <li><a href="{{ url('/categories') }}">Categories</a></li>
                                @endauth


                                <li><a href="/shop">Shop</a></li>

                                <li>
                                    <div class="header-icons">
                                        @guest
                                            <a class="shopping-cart" href="/cart"><i class="fas fa-shopping-cart"></i></a>
                                            <a class="mobile-hide search-bar-icon" href="#"><i
                                                    class="fas fa-search"></i></a>
                                        @endguest


                                        @guest('customer')
                                            <a class="login-btn" href="{{ route('customer.login') }}"
                                                style="margin-left: 15px;">
                                                <i class="fas fa-user"></i> تسجيل الدخول
                                            </a>
                                        @else
                                            <a class="login-btn" href="{{ route('customer.logout') }}"
                                                onclick="event.preventDefault(); document.getElementById('customer-logout-form').submit();"
                                                style="margin-left: 15px;">
                                                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                                            </a>

                                            <form id="customer-logout-form" action="{{ route('customer.logout') }}"
                                                method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        @endguest

                                    </div>
                                </li>
                            </ul>
                        </nav>
                        <a class="mobile-show search-bar-icon" href="{{ route('rout_search') }}"><i
                                class="fas fa-search"></i></a>
                        <div class="mobile-menu"></div>
                        <!-- menu end -->

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end header -->
    <div class="search-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="close-btn"><i class="fas fa-window-close"></i></span>
                    <div class="search-bar">
                        <div class="search-bar-tablecell">
                            <h3>: إبحث عن جميع المنتجات</h3>
                            <form action='/search' method="POST">
                                @csrf
                                <input type="text" placeholder="!اسم المنتج " name="searchkey">
                                <button type="submit">بحث <i class="fas fa-search"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
