@extends('site.master')

@section('styles')
    <style>
    
    </style>
@endsection



@section('content')
    <section class="centr vw-centr">
        <div class="container" style="background-color: #fff; margin-bottom: 40px;">
            <div class="breadcrumbs row">
                <ul class="breadcrumbs-list">
                    <li class="breadcrumbs-item">
                        <a href="{{route('home')}}">Главная</a>
                    </li>
                    <li class="breadcrumbs-item">
                        <a href="/vw-centr">VW Центр</a>
                    </li> 
                </ul>
            </div>
        </div>

        <div class="container">
            <section class="centr-top">
                <div class="centr-top-wrapper">
                    <h1 class="centr-main-title">VW Центр в Гродно — Официальный сервис Volkswagen и VAG</h1>
                    <p class="centr-main-desc">ОАО «Гродноавтосервис» — официальный сервисный центр Volkswagen в Гродно с опытом более 29 лет. Обслуживаем автомобили VW, Audi, Škoda, SEAT и другие марки группы VAG.</p>
                    <button class="button button--blue open-request-modal">Записаться в сервисный центр</button>
                </div>
                <img src="{{ asset('assetsSite/images/services-bg/vw-bg.webp') }}" alt="Volkswagen.">
            </section>

            <section class="centr-vag-group">
                <p class="centr-vag-group-desc">Группа VAG включает в себя 12 отдельных автомобильных марок. Это Volkswagen, Audi, SEAT, Škoda, Bentley, Bugatti, Lamborghini, Porsche, MAN, Scania, Volkswagen Commercial Vehicles и Ducati.</p>
                <ul class="centr-vag-group-list">
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/vw-icon.png') }}" alt="Volkswagen icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/audi-icon.png') }}" alt="Audi icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/skoda-icon.png') }}" alt="Skoda icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/seat-icon.png') }}" alt="Seat icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/bentley-icon.png') }}" alt="Bentley icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/bugatti-icon.png') }}" alt="Bugatti icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/lamborghini-icon.png') }}" alt="Lamborghini icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/porsche-icon.png') }}" alt="Porsche icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/man-icon.png') }}" alt="Man icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/scania-icon.png') }}" alt="Scania icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/ducati-icon.png') }}" alt="Ducati icon.">
                    </li>
                    <li class="centr-vag-group-item">
                        <img src="{{ asset('assetsSite/images/vag-icons/cmmercial-vw-icon.png') }}" alt="Volkswagen Commercial Vehicles icon.">
                    </li>
                </ul>
            </section>

            <section class="centr-services">
                <h3 class="centr-title">Предоставляем следующие услуги:</h3>
                <ul class="centr-services-list fast-service__list">
                    <li class="centr-services-item fast-service__item">
                        <div class="fast-service__link fs__img1">
                            <span class="fast-service__text">Плановое ТО и слесарный ремонт</span>
                        </div>
                    </li>
                    <li class="centr-services-item fast-service__item">
                        <div class="fast-service__link fs__img2">
                            <span class="fast-service__text">Диагностика электронных систем (VAG)</span>
                        </div>
                    </li>
                    <li class="centr-services-item fast-service__item">
                        <div class="fast-service__link fs__img3">
                            <span class="fast-service__text">Ремонт двигателя, КПП, подвески</span>
                        </div>
                    </li>
                    <li class="centr-services-item fast-service__item">
                        <div class="fast-service__link fs__img4">
                            <span class="fast-service__text">Установка оригинальных запчастей Volkswagen</span>
                        </div>
                    </li>
                </ul>
            </section>

            <section class="centr-numeric">
                <h3 class="centr-title">Почему выбирают нас?</h3>
                <ul class="centr-numeric-list">
                    <li class="centr-numeric-item">
                        <p>Оригинальные детали и аксессуары VW, Audi, Škoda</p>
                    </li>
                    <li class="centr-numeric-item">
                        <p>Оборудование VAG последнего поколения</p>
                    </li>
                    <li class="centr-numeric-item">
                        <p>Подменный авто и доставка машины</p>
                    </li>
                    <li class="centr-numeric-item">
                        <p>Гибкие скидки и бонусные программы</p>
                    </li>
                </ul>
            </section>

            <div class="centr-contacts">
                <img src="{{ asset('assetsSite/images/centr-contacts-bg.webp') }}" alt=""/>
                <img src="{{ asset('assetsSite/images/centr-contacts-bg.webp') }}" alt=""/>
                <div class="centr-contacts-wrapper">
                    <div class="centr-contacts-head">
                        <svg width="50" height="52" viewBox="0 0 50 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 5.70654V38.7021C0 38.7113 0.00912801 38.7113 0.00912801 38.7113C1.90764 37.6981 4.09823 37.1779 6.42573 37.3148C12.8149 37.7072 17.7255 43.1654 17.7255 49.5729V51.1428C17.7255 51.1519 17.7255 51.1519 17.7346 51.1519H32.4116C32.4207 51.1519 32.4207 51.1519 32.4207 51.1428C32.3477 41.8237 27.5649 33.3808 19.5875 28.5159L18.6748 27.9592V27.95V0.275727C18.6748 0.266599 18.6748 0.266602 18.6656 0.266602H5.44909C2.43703 0.266602 0 2.70362 0 5.70654Z" fill="#00A99D" />
                            <path d="M6.32791 41.1563C3.87263 40.9646 1.62728 41.8683 0.0117188 43.4199C0.0117188 43.4199 0.0117188 43.4199 0.0117188 43.4291V45.72C0.0117188 48.7229 2.44875 51.16 5.45168 51.16H13.8854C13.8946 51.16 13.8946 51.16 13.8946 51.1508V49.5353C13.8946 45.2089 10.6361 41.4849 6.32791 41.1563Z" fill="#00A99D" />
                            <path d="M44.5689 0.266602H22.5169C22.5078 0.266602 22.5078 0.266599 22.5078 0.275727V25.8325V25.8416C31.0785 31.4915 36.1807 40.8562 36.2538 51.1611C36.2538 51.1702 36.2538 51.1702 36.2629 51.1702H44.5597C47.5627 51.1702 49.9997 48.7332 49.9997 45.7302V5.70654C50.0088 2.70362 47.5718 0.266602 44.5689 0.266602Z" fill="#00A99D" />
                        </svg>
                        <div>
                            <p>ГРОДНОАВТОСЕРВИС</p>
                            <h3>Ремонт автомобилей</h3>
                        </div>
                        <img src="{{ asset('assetsSite/images/centr-logos/vw-logo.webp') }}" alt="Логотип сервиса.">
                    </div>
                    <ul class="centr-contacts-middle">
                        <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M14.3672 20.8706C14.4688 21.0483 14.6465 21.1245 14.875 21.1245C15.0781 21.1245 15.2559 21.0483 15.3828 20.8706L17.084 18.4331C17.9219 17.2144 18.4805 16.4019 18.7598 15.9702C19.1406 15.3608 19.3945 14.853 19.5469 14.4468C19.6738 14.0405 19.75 13.5581 19.75 12.9995C19.75 12.1362 19.5215 11.3237 19.0898 10.562C18.6328 9.82568 18.0488 9.2417 17.3125 8.78467C16.5508 8.35303 15.7383 8.12451 14.875 8.12451C13.9863 8.12451 13.1738 8.35303 12.4375 8.78467C11.6758 9.2417 11.0918 9.82568 10.6602 10.562C10.2031 11.3237 10 12.1362 10 12.9995C10 13.5581 10.0508 14.0405 10.2031 14.4468C10.3301 14.853 10.584 15.3608 10.9902 15.9702C11.2441 16.4019 11.8027 17.2144 12.666 18.4331C13.3516 19.4233 13.9102 20.2358 14.3672 20.8706ZM14.875 15.0308C14.3164 15.0308 13.834 14.853 13.4277 14.4468C13.0215 14.0405 12.8438 13.5581 12.8438 12.9995C12.8438 12.4409 13.0215 11.9839 13.4277 11.5776C13.834 11.1714 14.3164 10.9683 14.875 10.9683C15.4336 10.9683 15.8906 11.1714 16.2969 11.5776C16.7031 11.9839 16.9062 12.4409 16.9062 12.9995C16.9062 13.5581 16.7031 14.0405 16.2969 14.4468C15.8906 14.853 15.4336 15.0308 14.875 15.0308Z" fill="white"/>
                            </svg>
                            <p>Пр-т Космонавтов, 68 (1 линия)</p>
                        </li>
                        <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M20 18.187C20 18.1323 20 18.0776 19.9766 18.0229C19.9219 17.8589 19.5391 17.687 19.3828 17.6089C18.9375 17.3589 18.4844 17.1167 18.0469 16.8589C17.8438 16.7339 17.5938 16.4995 17.3516 16.4995C16.875 16.4995 16.1797 17.9136 15.7578 17.9136C15.5469 17.9136 15.2734 17.7183 15.0859 17.6089C13.6641 16.8198 12.6797 15.8354 11.8906 14.4136C11.7813 14.2261 11.5859 13.9526 11.5859 13.7417C11.5859 13.3198 13 12.6245 13 12.1479C13 11.9058 12.7656 11.6558 12.6406 11.4526C12.3828 11.0151 12.1406 10.562 11.8906 10.1167C11.8125 9.96045 11.6406 9.57764 11.4766 9.52295C11.4219 9.49951 11.3672 9.49951 11.3125 9.49951C11.0313 9.49951 10.4844 9.62451 10.2266 9.7417C9.84375 9.90576 9.59375 10.3433 9.39844 10.6948C9.14844 11.1558 9 11.6245 9 12.1479C9 12.8745 9.29688 13.5308 9.53906 14.1948C9.71094 14.6714 9.92188 15.1323 10.1875 15.562C11.0078 16.8901 12.6094 18.4917 13.9375 19.312C14.3672 19.5776 14.8281 19.7886 15.3047 19.9604C15.9688 20.2026 16.625 20.4995 17.3516 20.4995C17.875 20.4995 18.3438 20.3511 18.8047 20.1011C19.1563 19.9058 19.5938 19.6558 19.7578 19.2729C19.875 19.0151 20 18.4683 20 18.187Z" fill="white"/>
                            </svg>
                            <p>Короткий номер: 7791</p>
                        </li>
                        <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M20 18.187C20 18.1323 20 18.0776 19.9766 18.0229C19.9219 17.8589 19.5391 17.687 19.3828 17.6089C18.9375 17.3589 18.4844 17.1167 18.0469 16.8589C17.8438 16.7339 17.5938 16.4995 17.3516 16.4995C16.875 16.4995 16.1797 17.9136 15.7578 17.9136C15.5469 17.9136 15.2734 17.7183 15.0859 17.6089C13.6641 16.8198 12.6797 15.8354 11.8906 14.4136C11.7813 14.2261 11.5859 13.9526 11.5859 13.7417C11.5859 13.3198 13 12.6245 13 12.1479C13 11.9058 12.7656 11.6558 12.6406 11.4526C12.3828 11.0151 12.1406 10.562 11.8906 10.1167C11.8125 9.96045 11.6406 9.57764 11.4766 9.52295C11.4219 9.49951 11.3672 9.49951 11.3125 9.49951C11.0313 9.49951 10.4844 9.62451 10.2266 9.7417C9.84375 9.90576 9.59375 10.3433 9.39844 10.6948C9.14844 11.1558 9 11.6245 9 12.1479C9 12.8745 9.29688 13.5308 9.53906 14.1948C9.71094 14.6714 9.92188 15.1323 10.1875 15.562C11.0078 16.8901 12.6094 18.4917 13.9375 19.312C14.3672 19.5776 14.8281 19.7886 15.3047 19.9604C15.9688 20.2026 16.625 20.4995 17.3516 20.4995C17.875 20.4995 18.3438 20.3511 18.8047 20.1011C19.1563 19.9058 19.5938 19.6558 19.7578 19.2729C19.875 19.0151 20 18.4683 20 18.187Z" fill="white"/>
                            </svg>
                            <p>+375 (33) 346-54-25 (Viber, Telegram, WhatsApp)</p>
                        </li>
                        <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M20.7461 12.9741C20.8477 12.8979 21 12.9741 21 13.1011V18.2808C21 18.9663 20.4414 19.4995 19.7812 19.4995H9.21875C8.5332 19.4995 8 18.9663 8 18.2808V13.1011C8 12.9741 8.12695 12.8979 8.22852 12.9741C8.8125 13.4312 9.54883 13.9897 12.1387 15.8687C12.6719 16.2495 13.5859 17.0874 14.5 17.0874C15.3887 17.0874 16.3281 16.2495 16.8359 15.8687C19.4258 13.9897 20.1621 13.4312 20.7461 12.9741ZM14.5 16.2495C13.8906 16.2749 13.0527 15.5132 12.6211 15.2085C9.24414 12.771 8.99023 12.5425 8.22852 11.9331C8.07617 11.8315 8 11.6538 8 11.4507V10.9683C8 10.3081 8.5332 9.74951 9.21875 9.74951H19.7812C20.4414 9.74951 21 10.3081 21 10.9683V11.4507C21 11.6538 20.8984 11.8315 20.7461 11.9331C19.9844 12.5425 19.7305 12.771 16.3535 15.2085C15.9219 15.5132 15.084 16.2749 14.5 16.2495Z" fill="white"/>
                            </svg>
                            <p>sn.vw@grodnoauto.by (сервис)</p>
                        </li>
                         <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M20.7461 12.9741C20.8477 12.8979 21 12.9741 21 13.1011V18.2808C21 18.9663 20.4414 19.4995 19.7812 19.4995H9.21875C8.5332 19.4995 8 18.9663 8 18.2808V13.1011C8 12.9741 8.12695 12.8979 8.22852 12.9741C8.8125 13.4312 9.54883 13.9897 12.1387 15.8687C12.6719 16.2495 13.5859 17.0874 14.5 17.0874C15.3887 17.0874 16.3281 16.2495 16.8359 15.8687C19.4258 13.9897 20.1621 13.4312 20.7461 12.9741ZM14.5 16.2495C13.8906 16.2749 13.0527 15.5132 12.6211 15.2085C9.24414 12.771 8.99023 12.5425 8.22852 11.9331C8.07617 11.8315 8 11.6538 8 11.4507V10.9683C8 10.3081 8.5332 9.74951 9.21875 9.74951H19.7812C20.4414 9.74951 21 10.3081 21 10.9683V11.4507C21 11.6538 20.8984 11.8315 20.7461 11.9331C19.9844 12.5425 19.7305 12.771 16.3535 15.2085C15.9219 15.5132 15.084 16.2749 14.5 16.2495Z" fill="white"/>
                            </svg>
                            <p>parts@grodnoauto.by (запчасти)</p>
                        </li>
                        <li class="centr-contacts-item">
                            <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                                <path d="M14.5 8.32764C17.9785 8.32764 20.7969 11.146 20.7969 14.6245C20.7969 18.103 17.9785 20.9214 14.5 20.9214C11.0215 20.9214 8.20312 18.103 8.20312 14.6245C8.20312 11.146 11.0215 8.32764 14.5 8.32764ZM16.8359 16.2749C16.8867 16.2241 16.9375 16.1226 16.9375 16.021C16.9375 15.894 16.8613 15.7925 16.7852 15.7163L15.3125 14.6245V10.9683C15.3125 10.7651 15.1094 10.562 14.9062 10.562H14.0938C13.8652 10.562 13.6875 10.7651 13.6875 10.9683V14.9292C13.6875 15.2593 13.8145 15.5386 14.0684 15.7163L15.7695 16.9858C15.8203 17.0366 15.9219 17.0874 15.998 17.0874C16.1504 17.0874 16.252 17.0112 16.3281 16.9097L16.8359 16.2749Z" fill="white"/>
                            </svg>
                            <p>Пн - Вс: 08:00 - 20:00</p>
                        </li>
                    </ul>
                    <div class="centr-contacts-footer">
                        <p>Если у вас возникли вопросы или вы хотите получить консультацию, пожалуйста, свяжитесь с нами! Мы всегда рады помочь вам в вопросе обслуживания вашего автомобиля.</p>
                        <button class="button button--blue order-for-service">Запросить консультацию</button>
                    </div>
                </div>
                <img src="{{ asset('assetsSite/images/centr-contacts-bg.webp') }}" alt=""/>
            </div>

            <div class="centr-map centr-map--mobile">
                <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A7fc386274591d039af192caac00d303693a58f916ac5c78d1b6519f551401a33&amp;width=100%25&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
            </div>
            <div class="centr-map centr-map--desktop">
                <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A7fc386274591d039af192caac00d303693a58f916ac5c78d1b6519f551401a33&amp;width=100%25&amp;height=510&amp;lang=ru_RU&amp;scroll=true"></script>
            </div>
        </div>
        
    </section>
@endsection
