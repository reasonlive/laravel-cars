<!DOCTYPE html>
<html lang="en">

<head>
    <title>ГРОДНОАВТОСЕРВИС</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- CSS LIBRARY -->
    <link rel="stylesheet" type="text/css" href="{{asset('assetsSite/vendor/slick.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assetsSite/vendor/slick-theme.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assetsSite/vendor/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/fontello-codes.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/fontello-embedded.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/fontello-ie7-codes.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/fontello-ie7.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/fontello.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/ionicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/Pe-icon-7-stroke.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/styles_Ecommerce.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/jquery.fancybox.min.css')}}">
    <link rel="stylesheet" href="{{asset('assetsSite/css/jquery.toast.css')}}">
    <!-- MAIN STYLE -->
    <link rel="stylesheet" type="text/css" href="{{asset('assetsSite/css/style.css')}}">

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <style>
    /* Центрирование модального окна */
    .modal-dialog {
        min-height: calc(100% - 3.5rem);
        display: flex;
        align-items: center;
        position: absolute;
        top: 0px;
        left: 0px !important;
        right: 0px !important;
        /* left: 50%; */
        /* transform: translate(-50%, -50%); */
        margin: auto;
    }
    .modal-content {width: 100%;}
    /* .modal-backdrop {
      background-color: rgba(0, 0, 0, 0.5);
    } */

    .position-relative {
    position: relative;
}

.position-absolute {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    padding: 10px;
    box-sizing: border-box;
}

.metka-product ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.metka-product li {
    background-color: rgba(0, 0, 0, 0.5); /* Полупрозрачный фон */
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}


.select-custom .bootstrap-select {
    width: 100%;
    height: 40px;
    border: 1px solid #e5e5e5;
    padding-left: 20px;
}

.select-custom  .bootstrap-select button {
    width: 100%;
    padding-top: 10px;
    font-size: 13px;
    font-weight: 300;
    color: #888888;
    position: relative;
}

.select-custom .dropdown-menu {
    width: 100%;
    min-width: 100%;
    max-width: 100%;
    top: 97% !important;
}

.item-ip .bootstrap-select button i {
    color: #888888;
    float: right;
    font-size: 14px;
    position: absolute;
    right: 10px;
}

    .image-preview-container {
        display: contents;
    }

    .garage-modal-photo-item {
        position: relative;
        width: 150px;
        height: 150px;
    }

    .garage-modal-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 5px;
    }

    .garage-modal-photo-delete {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        text-align: center;
        line-height: 20px;
        cursor: pointer;
    }

    .garage-modal-photo-delete svg {
        fill: white;
        width: 10px;
        height: 10px;
    }

  </style>

  @yield('styles')
</head>

<body>
    <!-- header -->
     @include('site.include.header2')
    <!-- end/header -->

    @yield('content')
    <!-- footer -->
    @include('site.include.footer')
    <!-- end/footer -->
    @include('site.include.headerMobile')

    <!-- <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content"> -->
            <!-- <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Modal Title</h4>
            </div> -->
            <!-- <div class="modal-body">
                <p>Давайте выберем страну:</p>
                <button class="btn btn_choose_country active" id="belarus">Беларусь</button>
                <button class="btn btn_choose_country" id="russia">Россия</button>
                <button class="btn btn_choose_country" id="kazachstan">Казахстан</button>
                </br>
                </br>
                <p>Давайте выберем язык:</p>
                <button class="btn btn_choose_langvidge active" id="russian_lan">Русский</button>
                <button class="btn btn_choose_langvidge" id="kazach_lan">Казахский</button>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
                <!-- <button type="button" class="btn btn-primary btcCooke">Применить</button>
            </div>
            </div>
        </div>
    </div>  -->

    <div id="modalDeleteCart" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalDeleteCartLabel" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document" style="max-width: 400px;">
            <div class="modal-content">
            <div class="modal-body">
                <p class="f16l20 black-clr mb-0">Вы действительно хотите удалить товар из корзины?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default modalDeleteCartClose" data-dismiss="modal">Отменить</button>
                <button type="button" class="btn btn-primary modalDeleteCartSubmit">Удалить</button>
            </div>
            </div>
        </div>
    </div>




    <!-- LOAD JQUERY -->
    <script src="{{asset('assetsSite/js/jquery-1.12.4.min.js')}}"></script>
    <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBDyCxHyc8z9gMA5IlipXpt0c33Ajzqix4"></script> -->
    <script src="{{asset('assetsSite/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assetsSite/js/slick.min.js')}}"></script>
    <script src="{{asset('assetsSite/js/select.js')}}"></script>
    <script src="{{asset('assetsSite/js/jquery.fancybox.min.js')}}"></script>
    <script src="{{asset('assetsSite/js/jquery.toast.js')}}"></script>
    <script src="{{asset('assetsSite/js/bootstrap-slider.min.js')}}"></script>
    <!-- Custom jQuery -->
    <script src="{{asset('assetsSite/js/main.js')}}"></script>
    <script src="{{asset('assetsSite/js/cart.js')}}"></script>

    @stack('scripts')


   <!-- Ensure jQuery is properly included before this script -->

   <script>
   $(document).ready(function() {
    // Function to check if a cookie exists
    function getCookie(name) {
        var cookieArr = document.cookie.split("; ");
        for (var i = 0; i < cookieArr.length; i++) {
            var cookiePair = cookieArr[i].split("=");
            if (name == cookiePair[0]) {
                return cookiePair[1];
            }
        }
        return null;
    }


    // Function to check if a cookie exists on the server side
    function checkServerCookie() {
        $.ajax({
            url: '/check-cookie',
            method: 'GET',
            success: function(response) {
                if (!response.hasCookies) {
                    $('#myModal').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }


   // Check for cookies on the client side
   if (!getCookie('Country') && !getCookie('Langviges')) {
        checkServerCookie();
    }

    // Event handler for Belarus choose
    $('.btn_choose_country').on('click', function() {
        $('.btn_choose_country').each(function() {
            $(this).removeClass('active');
        });
        $(this).addClass('active');
    });

    $('.btn_choose_langvidge').on('click', function() {
        $('.btn_choose_langvidge').each(function() {
            $(this).removeClass('active');
        });
        $(this).addClass('active');
    });

    $(document).on('click','.btcCooke', function() {
        var country = $('.btn_choose_country.active').attr('id');
        var langviges = $('.btn_choose_langvidge.active').attr('id');

        $.ajax({
            url: '/set-cookie',
            method: 'POST',
            data: {
                country: country,
                language: langviges,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            beforeSend: function() {
                $('.btcCooke').text('Отправка...').prop('disabled', true);
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });

    $(document).on('click','.language-a-click', function() {
        var langviges = $(this).data('language');

        $.ajax({
            url: '/set-cookie-language',
            method: 'POST',
            data: {
                language: langviges,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });

    $(document).on('click','.country-a-click', function() {
        var country = $(this).data('country');


        $.ajax({
            url: '/set-cookie-country',
            method: 'POST',
            data: {
                country: country,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(response) {
              window.location.href = 'https://avto.mediakit.by';
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });


});

    </script>

@if(!Cookie::has('co_Necessary'))
  <style>
    /* .cookies{
        position: fixed;
    } */

     .AgreementCookie_title__2K4PC {
       font-size: 16px;
       line-height: 22px;
     }

     .AgreementCookie_content__FJ6sD {
       font-size: 14px;
       line-height: 20px;
     }

     .AgreementCookie_info__bHY1S {
       font-size: 12px;
       line-height: 18px;
     }

     .AgreementCookie_modalOverlay__nLdV9 {
       display: flex;
       flex-direction: column-reverse;
       background-color: rgba(13, 13, 13, 0.5);
       max-width: 100%;
       position: fixed;
       top: 0;
       left: 0;
       right: 0;
       bottom: 0;
       z-index: 11000;
     }

     .AgreementCookie_modal__2uMAK {
       display: flex;
       justify-content: center;
       background: #fff;
       padding: 40px 0 48px;
       min-width: 1090px;
       font-family: Arial, sans-serif;
     }

     .AgreementCookie_title__2K4PC {
       width: 260px;
       margin-right: 19px;
       font-weight: 700;
     }

     .AgreementCookie_content__FJ6sD {
       width: 625px;
       font-weight: 400;
       color: #1a1a1a;
       transition: all 0.2s ease-out;
     }

     .AgreementCookie_link__24zyH {
       text-decoration: underline;
       cursor: pointer;
       color: #1a1a1a;
     }

     .AgreementCookie_link__24zyH:hover {
       color: #07c;
     }

     .AgreementCookie_info__bHY1S {
       color: #a0a1a3;
       font-weight: 400;
     }

     .AgreementCookie_info__bHY1S a {
       color: #a0a1a3;
     }

     .AgreementCookie_titleWrapper___k03X {
       display: flex;
       justify-content: space-between;
       margin-bottom: 10px;
     }

     .AgreementCookie_titleWrapperNew__35l1Z {
       display: flex;
       justify-content: space-between;
       margin-bottom: 8px;
     }

     .AgreementCookie_titleWrapperNew__35l1Z .AgreementCookie_toogle__2AxAj {
       width: 36px;
       height: 22px;
     }

     .AgreementCookie_line__-XIjv {
       width: 100%;
       border-top: 1px solid #ebedf0;
       margin: 20px 0;
     }

     .AgreementCookie_lineNew__IXJfk {
       width: 100%;
       border-top: 1px solid #ebedf0;
       margin: 16px 0;
     }

     .AgreementCookie_stepOne__4ACy3 {
       height: 132px;
     }

     .AgreementCookie_stepOne__4ACy3 button {
       width: 124px;
       margin-right: 8px;
     }

     .AgreementCookie_stepOne__4ACy3 .AgreementCookie_buttons__F4XNa {
       margin-top: 24px;
       display: block;
     }

     .AgreementCookie_stepOneFT__BNfem {
       height: 132px;
     }

     .AgreementCookie_stepOneFT__BNfem button {
       margin-right: 0;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_buttons__F4XNa {
       margin-top: 32px;
       display: flex;
       justify-content: end;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_settings__3ZOTY {
       padding: 0;
       width: auto;
       margin-right: 20px;
       margin-top: 2px;

       border: none;
       outline: none;
       background-color: #fff;
       cursor: pointer;
       top: -3px;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_settings__3ZOTY:hover {
       color: #07c;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_settings__3ZOTY > div {
       padding-right: 20px;
     }

     .AgreementCookie_stepOneFT__BNfem
       .AgreementCookie_settings__3ZOTY
       > div:last-child {
       border-right: 1px solid #ebedf0;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_filter__2P_IW {
       display: flex;
       align-items: center;
       grid-gap: 4px;
       gap: 4px;
       font-weight: 700;
       font-size: 14px;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_filter__2P_IW > div {
       display: flex;
       align-items: center;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_reject__1_r9k {
       padding: 0;
       margin-right: 6px;

       background-color: #fff;
       border: 1px solid #e6e8db;
     }

     .Button-module__gray-secondary:hover:not(:disabled) {
       background-color: #f7f8fa;
       color: black;
     }

     .AgreementCookie_stepOneFT__BNfem .AgreementCookie_iconFilter__1lB95 {
       display: flex;
     }

     .AgreementCookie_stepTwo__2T6Ao .AgreementCookie_buttons__F4XNa {
       margin-top: 32px;
       justify-content: end;
       display: flex;
     }

     .AgreementCookie_stepTwo__2T6Ao .AgreementCookie_buttons__F4XNa button {
       margin-right: 8px;
     }

     .AgreementCookie_stepTwoNew__3Wc5C .AgreementCookie_buttons__F4XNa {
       margin-top: 32px;
       justify-content: end;
       display: flex;
     }

     .AgreementCookie_stepTwoNew__3Wc5C
       .AgreementCookie_buttons__F4XNa
       button {
       min-width: 108px;
       min-height: 48px;
     }

     .AgreementCookie_stepTwoNew__3Wc5C
       .AgreementCookie_buttons__F4XNa
       button:first-child {
       margin-right: 8px;
     }

     .AgreementCookie_enter__2eH71 {
       opacity: 0;
     }

     .AgreementCookie_exit__24NGG {
       opacity: 1;
     }

     .AgreementCookie_enterActive__l3t09 {
       opacity: 1;
       transition: opacity 0.3s;
     }

     .AgreementCookie_exitActive__31GAo {
       opacity: 0;
       transition: opacity 0.3s;
     }

     .Button-module__blue-primary {
       color: #fff;
       background-color: #07c;
       border: 1px solid #07c;
     }

     .Button-module__button {
       font-size: 14px;
       line-height: 20px;
       position: relative;
       display: inline-flex;
       justify-content: center;
       align-items: center;
       height: 48px;
       padding: 0 24px;
       border-radius: 4px;
     }

     .Button-module__blue-primary:hover:not(:disabled) {
       background-color: #006ebd;
       color: #fff;
       border: 1px solid #006ebd;
     }

     .Button-module__buttonText {
       font-weight: 600;
     }

     .extend-menu {
       display: none;
     }

     .AgreementCookie_content__FJ6sD {
       width: 625px;
       font-weight: 400;
       color: #1a1a1a;
       transition: all 0.2s ease-out;
     }
     .AgreementCookie_content__FJ6sD {
       font-size: 14px;
       line-height: 20px;
     }

     .AgreementCookie_titleWrapperNew__35l1Z {
       display: flex;
       justify-content: space-between;
       margin-bottom: 8px;
     }

     .AgreementCookie_title__2K4PC {
       width: 260px;
       margin-right: 19px;
       font-weight: 700;
     }
     .AgreementCookie_title__2K4PC {
       font-size: 16px;
       line-height: 22px;
     }

     .styles_toggle__pDaEI.styles_checked__25I5K.styles_disabled__36fPb {
       background: rgba(0, 119, 204, 0.7);
     }
     .AgreementCookie_titleWrapperNew__35l1Z .AgreementCookie_toogle__2AxAj {
       width: 36px;
       height: 22px;
     }
     .styles_toggle__pDaEI.styles_checked__25I5K {
       background: #07c;
       justify-content: flex-end;
     }
     .styles_toggle__pDaEI.styles_disabled__36fPb {
       cursor: default;
       background: rgba(220, 221, 224, 0.7);
     }
     .styles_toggle__pDaEI {
       cursor: pointer;
       border: none;
       outline: none;
       width: 36px;
       height: 22px;
       background: #dcdde0;
       border-radius: 18px;
       position: relative;
       display: flex;
       align-items: center;
       justify-content: flex-start;
       transition: 0.1s;
     }

     .styles_circle__2O9cV {
       width: 14px;
       height: 14px;
       border-radius: 7px;
       background: #fff;
       margin: 0 1px;
     }

     .styles_toggle__pDaEI.styles_checked__25I5K:not(.styles_disabled__36fPb):hover {
       background: #006ebd;
     }
     .styles_toggle__pDaEI:not(.styles_disabled__36fPb):hover {
       background: #c8c9cc;
     }
     .styles_toggle__pDaEI.styles_checked__25I5K {
       background: #07c;
       justify-content: flex-end;
     }

     .AgreementCookie_lineNew__IXJfk {
       width: 100%;
       border-top: 1px solid #ebedf0;
       margin: 16px 0;
     }

     .btn-return {
       padding: 0;
       margin-right: 6px;
       background-color: #fff;
       border: 1px solid #e6e8db;

       cursor: pointer;
     }

     .btn-settings-mobile {
       display: none;
     }

     @media (max-width: 986px) {
       .btn-settings {
         order: 1;
         width: 100% !important;
         margin: 20px 0 auto !important;
         border-top: 1px solid #ebedef !important;
         border-radius: 0 !important;
       }
       .AgreementCookie_modal__2uMAK {
         display: block;
         min-height: 290px;
         min-width: 0;
       }

       .AgreementCookie_title__2K4PC {
         text-align: left;
         width: 100vw;

         font-size: 18px;
         margin-bottom: 10px;
       }

       .cookie-title {
         text-align: center;
       }

       .AgreementCookie_buttons__F4XNa {
         display: flex;
         flex-wrap: wrap;
       }

       .start-menu {
         width: 90vw;
         margin: auto;
       }

       .btn-decline,
       .btn-accept {
         width: 49% !important;
       }

       .AgreementCookie_content__FJ6sD {
         width: 90vw !important;
         margin: 30px auto;
       }
     }
  </style>

  <div
    id="modal-cookie"
    class="style_portal__27L6q AgreementCookie_modalOverlay__nLdV9"
    >
    <div class="AgreementCookie_modal__2uMAK" style="overflow-y:auto;">
      <div class="AgreementCookie_title__2K4PC cookie-title">Обработка файлов cookie</div>
      <div
        class="AgreementCookie_content__FJ6sD AgreementCookie_stepTwoNew__3Wc5C extend-menu"
        >
        <div class="AgreementCookie_titleWrapperNew__35l1Z">
          <div class="AgreementCookie_title__2K4PC">Необходимые cookie</div>
          <button
            type="button"
            class="styles_toggle__pDaEI AgreementCookie_toogle__2AxAj styles_disabled__36fPb styles_checked__25I5K" data-value="1"
            disabled=""
            >
            <div class="styles_circle__2O9cV"></div>
          </button>
        </div>
        Необходимы для работы сайта и не могут быть отключены. Вы можете
        настроить браузер, чтобы он блокировал эти файлы cookie или уведомлял
        вас об их использовании, но в таком случае возможно, что некоторые
        разделы сайта не будут работать.
        <div class="AgreementCookie_lineNew__IXJfk"></div>
        <div class="AgreementCookie_titleWrapperNew__35l1Z">
          <div class="AgreementCookie_title__2K4PC">
            Функциональные cookie
          </div>
          <button
            type="button"
            class="styles_toggle__pDaEI AgreementCookie_toogle__2AxAj styles_checked__25I5K" data-value="2"
            >
            <div class="styles_circle__2O9cV"></div>
          </button>
        </div>
        Являются критически важными для работы отдельных страниц сайта и
        обеспечивают работу полезных функций, например для онлайн-чата.
        <!-- <div class="AgreementCookie_lineNew__IXJfk"></div>
        <div class="AgreementCookie_titleWrapperNew__35l1Z">
          <div class="AgreementCookie_title__2K4PC">Аналитические cookie</div>
          <button
            type="button"
            class="styles_toggle__pDaEI AgreementCookie_toogle__2AxAj styles_checked__25I5K" data-value="3"
            >
            <div class="styles_circle__2O9cV"></div>
          </button>
        </div>
        Могут использоваться для сбора данных о ваших интересах, посещаемых
        страницах и&nbsp;источниках трафика, чтобы оценивать и улучшать работу
        нашего сайта. -->
        <div class="AgreementCookie_lineNew__IXJfk"></div>
        <div class="AgreementCookie_info__bHY1S">
          Нажимая на кнопку «Принять», вы даёте согласие на обработку файлов
          cookie в соответствии с
          <a
            href="/obrabotka-failov-cookie"
            target="_blank"
            rel="noreferrer"
            class="AgreementCookie_link__24zyH"
            >Политикой обработки файлов cookie</a
            >.
        </div>
        <div class="AgreementCookie_buttons__F4XNa">
          <button
            class="Button-module__button Button-module__gray-secondary btn-return"
            type="button"
            >
            <div class="Button-module__buttonText">Назад</div>
          </button>
          <button
            class="Button-module__button Button-module__blue-primary"
            type="button"
            style="cursor: pointer;"
            >
            <div class="Button-module__buttonText" id="cookies_add">Принять</div>
          </button>
        </div>
      </div>
      <div
        class="AgreementCookie_content__FJ6sD AgreementCookie_stepOne__4ACy3 AgreementCookie_stepOneFT__BNfem start-menu"
        >
        Наш сайт использует файлы cookie для улучшения пользовательского
        опыта.<br />
        Нажав «Принять», вы даете согласие на обработку файлов cookie в
        соответствии с&nbsp;<a
          href="/obrabotka-failov-cookie"
          target="_blank"
          rel="noreferrer"
          class="AgreementCookie_link__24zyH"
          >Политикой обработки файлов cookie</a
          >.
        <div class="AgreementCookie_buttons__F4XNa">
          <button
            class="Button-module__button AgreementCookie_settings__3ZOTY Button-module__gray-inline Button-module__leftIcon btn-settings"
            type="button"
            >
            <div class="Button-module__iconStart">
              <div
                class="AgreementCookie_iconFilter__1lB95"
                role="presentation"
                >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  >
                  <mask id="path-1-inside-1_61311_215388" fill="white">
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M19.5002 7.7H17.3923C17.0423 6.43153 15.88 5.5 14.5002 5.5C13.1204 5.5 11.9581 6.43153 11.608 7.7H4.5002C4.05837 7.7 3.7002 8.05817 3.7002 8.5C3.7002 8.94183 4.05837 9.3 4.5002 9.3H11.608C11.9581 10.5685 13.1204 11.5 14.5002 11.5C15.88 11.5 17.0423 10.5685 17.3923 9.3H19.5002C19.942 9.3 20.3002 8.94183 20.3002 8.5C20.3002 8.05817 19.942 7.7 19.5002 7.7ZM4.5002 14.7C4.05837 14.7 3.7002 15.0582 3.7002 15.5C3.7002 15.9418 4.05837 16.3 4.5002 16.3H6.60804C6.95814 17.5685 8.12038 18.5 9.5002 18.5C10.88 18.5 12.0423 17.5685 12.3923 16.3H19.5002C19.942 16.3 20.3002 15.9418 20.3002 15.5C20.3002 15.0582 19.942 14.7 19.5002 14.7H12.3923C12.0423 13.4315 10.88 12.5 9.5002 12.5C8.12038 12.5 6.95814 13.4315 6.60804 14.7H4.5002Z"
                      ></path>
                  </mask>
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M19.5002 7.7H17.3923C17.0423 6.43153 15.88 5.5 14.5002 5.5C13.1204 5.5 11.9581 6.43153 11.608 7.7H4.5002C4.05837 7.7 3.7002 8.05817 3.7002 8.5C3.7002 8.94183 4.05837 9.3 4.5002 9.3H11.608C11.9581 10.5685 13.1204 11.5 14.5002 11.5C15.88 11.5 17.0423 10.5685 17.3923 9.3H19.5002C19.942 9.3 20.3002 8.94183 20.3002 8.5C20.3002 8.05817 19.942 7.7 19.5002 7.7ZM4.5002 14.7C4.05837 14.7 3.7002 15.0582 3.7002 15.5C3.7002 15.9418 4.05837 16.3 4.5002 16.3H6.60804C6.95814 17.5685 8.12038 18.5 9.5002 18.5C10.88 18.5 12.0423 17.5685 12.3923 16.3H19.5002C19.942 16.3 20.3002 15.9418 20.3002 15.5C20.3002 15.0582 19.942 14.7 19.5002 14.7H12.3923C12.0423 13.4315 10.88 12.5 9.5002 12.5C8.12038 12.5 6.95814 13.4315 6.60804 14.7H4.5002Z"
                    fill="white"
                    ></path>
                  <path
                    d="M17.3923 7.7L16.0428 8.07247L16.3264 9.1H17.3923V7.7ZM11.608 7.7V9.1H12.674L12.9576 8.07247L11.608 7.7ZM11.608 9.3L12.9576 8.92753L12.674 7.9H11.608V9.3ZM17.3923 9.3V7.9H16.3264L16.0428 8.92753L17.3923 9.3ZM6.60804 16.3L7.95758 15.9275L7.67399 14.9H6.60804V16.3ZM12.3923 16.3V14.9H11.3264L11.0428 15.9275L12.3923 16.3ZM12.3923 14.7L11.0428 15.0725L11.3264 16.1H12.3923V14.7ZM6.60804 14.7V16.1H7.67399L7.95758 15.0725L6.60804 14.7ZM17.3923 9.1H19.5002V6.3H17.3923V9.1ZM14.5002 6.9C15.2341 6.9 15.8559 7.39533 16.0428 8.07247L18.7419 7.32753C18.2286 5.46772 16.5259 4.1 14.5002 4.1V6.9ZM12.9576 8.07247C13.1445 7.39533 13.7663 6.9 14.5002 6.9V4.1C12.4745 4.1 10.7718 5.46772 10.2585 7.32753L12.9576 8.07247ZM4.5002 9.1H11.608V6.3H4.5002V9.1ZM5.1002 8.5C5.1002 8.83137 4.83157 9.1 4.5002 9.1V6.3C3.28517 6.3 2.3002 7.28497 2.3002 8.5H5.1002ZM4.5002 7.9C4.83157 7.9 5.1002 8.16863 5.1002 8.5H2.3002C2.3002 9.71503 3.28517 10.7 4.5002 10.7V7.9ZM11.608 7.9H4.5002V10.7H11.608V7.9ZM14.5002 10.1C13.7663 10.1 13.1445 9.60467 12.9576 8.92753L10.2585 9.67247C10.7718 11.5323 12.4745 12.9 14.5002 12.9V10.1ZM16.0428 8.92753C15.8559 9.60467 15.2341 10.1 14.5002 10.1V12.9C16.5259 12.9 18.2286 11.5323 18.7419 9.67247L16.0428 8.92753ZM19.5002 7.9H17.3923V10.7H19.5002V7.9ZM18.9002 8.5C18.9002 8.16863 19.1688 7.9 19.5002 7.9V10.7C20.7152 10.7 21.7002 9.71503 21.7002 8.5H18.9002ZM19.5002 9.1C19.1688 9.1 18.9002 8.83137 18.9002 8.5H21.7002C21.7002 7.28497 20.7152 6.3 19.5002 6.3V9.1ZM5.1002 15.5C5.1002 15.8314 4.83157 16.1 4.5002 16.1V13.3C3.28517 13.3 2.3002 14.285 2.3002 15.5H5.1002ZM4.5002 14.9C4.83157 14.9 5.1002 15.1686 5.1002 15.5H2.3002C2.3002 16.715 3.28517 17.7 4.5002 17.7V14.9ZM6.60804 14.9H4.5002V17.7H6.60804V14.9ZM9.5002 17.1C8.76629 17.1 8.14447 16.6047 7.95758 15.9275L5.2585 16.6725C5.77181 18.5323 7.47447 19.9 9.5002 19.9V17.1ZM11.0428 15.9275C10.8559 16.6047 10.2341 17.1 9.5002 17.1V19.9C11.5259 19.9 13.2286 18.5323 13.7419 16.6725L11.0428 15.9275ZM19.5002 14.9H12.3923V17.7H19.5002V14.9ZM18.9002 15.5C18.9002 15.1686 19.1688 14.9 19.5002 14.9V17.7C20.7152 17.7 21.7002 16.715 21.7002 15.5H18.9002ZM19.5002 16.1C19.1688 16.1 18.9002 15.8314 18.9002 15.5H21.7002C21.7002 14.285 20.7152 13.3 19.5002 13.3V16.1ZM12.3923 16.1H19.5002V13.3H12.3923V16.1ZM9.5002 13.9C10.2341 13.9 10.8559 14.3953 11.0428 15.0725L13.7419 14.3275C13.2286 12.4677 11.5259 11.1 9.5002 11.1V13.9ZM7.95758 15.0725C8.14447 14.3953 8.76629 13.9 9.5002 13.9V11.1C7.47447 11.1 5.77181 12.4677 5.2585 14.3275L7.95758 15.0725ZM4.5002 16.1H6.60804V13.3H4.5002V16.1Z"
                    fill="currentColor"
                    mask="url(#path-1-inside-1_61311_215388)"
                    ></path>
                </svg>
              </div>
            </div>
            <div class="Button-module__buttonText">
              <div class="AgreementCookie_filter__2P_IW">Настроить</div>
            </div>
          </button>
          <button
            class="Button-module__button AgreementCookie_reject__1_r9k Button-module__gray-secondary btn-decline"
            type="button"
            id="cookies_cancel"
            aria-label="Отклонить"
            style="cursor: pointer;"
            >
            <div class="Button-module__buttonText">Отклонить</div>
          </button>
          <button
            class="Button-module__button Button-module__blue-primary btn-accept"
            type="button"
            style="cursor: pointer;"
            >
            <div class="Button-module__buttonText" id="cookies_add">Принять</div>
          </button>
        </div>
      </div>
    </div>
  </div>
@endif
<script type="text/javascript" src="{{asset('assetsSite/js/cookie.js')}}"></script>

</body>

</html>
