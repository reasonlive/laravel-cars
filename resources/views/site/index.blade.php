@extends('site.master')

@section('styles')
<link rel="stylesheet" href="{{asset('assetsSite/css/splide.min.css')}}">

<style>
    .splide__pagination {
        right: 150px;
        bottom: 25px;
        left: auto;
    }
    .splide__arrow {
        border-radius: 0;
        width: 40px;
        height: 40px;
        background: #fff0;
        opacity: 1;
    }
    .splide__arrow--prev {
        left: 0;
    }
    .splide__arrow--next {
        right: 0;
    }
    .splide__arrow:hover:not(:disabled) {
        background-color: #000;
    }
    .splide__arrow svg {
        width: 12px;
        height: 12px;
    }
    .splide__arrow:hover:not(:disabled) svg {
        fill: #fff;
    }

    .splide__pagination.splide__pagination--ltr {
        display: none;
    }
</style>
@endsection

@section('content')


<!-- slideshow -->
@if($banners)
    <section class="splide container-fluid" aria-label="Splide Basic HTML Example" data-splide='{"type":"loop", "autoplay": "true", "interval": "5000"}'>
        <div class="splide__track">
            <ul class="splide__list">
                @foreach($banners as $banner)
                        <li class="splide__slide">
                            @if($banner->type_url=="action")
                                <a href="{{route('actionPage',['slug'=>$banner->slug])}}"><img class="img-responsive" src="{{$banner->image}}" alt=""></a>
                            @elseif($banner->type_url=="metka")
                                <a href="{{route('catalogAll')}}?metkaIds={{$banner->slug}}"><img class="img-responsive" src="{{$banner->image}}" alt=""></a>
                            @elseif($banner->type_url=="product")
                                <a href="{{route('site.product',['slug'=>$banner->slug])}}"><img class="img-responsive" src="{{$banner->image}}" alt=""></a>
                            @elseif($banner->type_url=="Brand")
                                <a href="{{route('catalogAll')}}?brandIds={{$banner->slug}}"><img class="img-responsive" src="{{$banner->image}}" alt=""></a>
                            @elseif($banner->type_url=="noUrl")
                                <img class="img-responsive" src="{{$banner->image}}" alt="">
                            @else
                                <img class="img-responsive" src="{{$banner->image}}" alt="">
                            @endif
                        </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

    <section class="bodies">
        <div class="container">
            <div class="title">
                <h2>Тип кузова</h2>
            </div>
            <div class="bodies-cart">
                @if(count($autoBodies))
                    @foreach($autoBodies as $body)
                        <a href="{{$body->link}}" class="cart-body">
                            <img src="{{$body->image}}" alt="img">
                            <div class="cart-name">
                                <p>{{$body->name ?? $body->type ? \App\Enums\UserAuto\BodyType::getName($body->type) : ''}}</p>
                            </div>
                        </a>
                    @endforeach
                @else
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=737" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/krossover.webp" alt="img">
                    <div class="cart-name">
                        <p>кроссовер</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=716" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/liftbek.webp" alt="img">
                    <div class="cart-name">
                        <p>лифтбек</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=740" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/sedan.webp" alt="img">
                    <div class="cart-name">
                        <p>седан</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=732" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/hetchbek.webp" alt="img">
                    <div class="cart-name">
                        <p>хэтчбэк</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=701" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/universal.webp" alt="img">
                    <div class="cart-name">
                        <p>универсал</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=736" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/pikap.webp" alt="img">
                    <div class="cart-name">
                        <p>пикап</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=738" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/vnedorozhnik.webp" alt="img">
                    <div class="cart-name">
                        <p>внедорожник</p>
                    </div>
                </a>
                <a href="https://avto.mediakit.by/catalog?tip-kuzovaIds=735" class="cart-body">
                    <img src="/assetsSite/images/car_bodies/kupe.webp" alt="img">
                    <div class="cart-name">
                        <p>купе</p>
                    </div>
                </a>
               @endif
            </div>
        </div>
    </section>
    <section class="brands">
        <div class="container">
            <div class="title">
                <h2>Марки автомобилей</h2>
            </div>
            <ul class="brands-models">
                @php
                $firstBrands = $brands->filter(fn($item) => $item->order < 4);
                $otherBrands = $brands->filter(fn($item) => $item->order > 3);
                @endphp
                @foreach($firstBrands as $brand)
                    <li style="height: 100%;">
                        <a class="brands-models__body" href="/catalog?brandIds={{$brand->id}}">
                            <div class="brands-models__img">
                                <img src="https://avto.mediakit.by/assets/img/{{strtolower($brand->name)}}.webp" alt="img">
                            </div>
                            <div class="brands-models__in-img">
                                <p class="in-img__name">{{ucfirst(strtolower($brand->name))}}</p>
                                <svg width="68" height="1" viewBox="0 0 68 1" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 0.5H4M8 0.5H12M16 0.5H20M24 0.5H28M32 0.5H36M40 0.5H44M48 0.5H52M56 0.5H60M64 0.5H68" stroke="#F4F4F4"/>
                                </svg>
                                <p class="in-img__quantity"><span>{{$brand->products()->count()}}</span> моделей</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="show-more container">

            <ul class="show-more__list">
                @if(count($otherBrands))
                    @foreach ($otherBrands as $brand)
                        <li>
                            <a class="show-more__item" href="/catalog?brandIds={{ $brand->id }}">
                                <img class="show-more__image" src="{{ $brand->image }}" alt="Mark icon.">
                                <span class="show-more__mark">{{ $brand->name }}</span>
                            </a>
                        </li>
                    @endforeach
                @endif

            </ul>
            <!-- <button class="button button--black show-more__button">Показать еще</button> -->
        </div>
    </section>
    <!-- end/slideshow -->


    <section class="ad">
        <div class="ad__block container">
            <div class="ad__inner">
                <h2 class="ad__title">
                    Посетите СТО и добавьте
                    <br>
                    свой автомобиль в гараж
                </h2>
                <p class="ad__desc">
                    и на любом нашем СТО  мы будем в курсе,
                    <br class="ad__desc-br">
                    что у вас под капотом
                </p>

                <button class="ad__button order-for-service">
                    Записаться на СТО
                    <span class="ad_arrow">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_112_65)">
                            <path d="M0 10C0 11.9778 0.58649 13.9112 1.6853 15.5557C2.78412 17.2002 4.3459 18.4819 6.17317 19.2388C8.00043 19.9957 10.0111 20.1937 11.9509 19.8079C13.8907 19.422 15.6725 18.4696 17.0711 17.0711C18.4696 15.6725 19.422 13.8907 19.8079 11.9509C20.1937 10.0111 19.9957 8.00043 19.2388 6.17317C18.4819 4.3459 17.2002 2.78412 15.5557 1.6853C13.9112 0.58649 11.9778 0 10 0C7.34872 0.00286757 4.80684 1.05736 2.9321 2.9321C1.05736 4.80684 0.00286757 7.34872 0 10ZM12.845 8.82167C13.1575 9.13421 13.333 9.55806 13.333 10C13.333 10.4419 13.1575 10.8658 12.845 11.1783L8.95083 15.0725L7.7725 13.8942L11.6667 10L7.74083 6.07333L8.91667 4.895L12.845 8.82167Z" fill="white"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_112_65">
                            <rect width="20" height="20" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span>
                </button>
            </div>
            <!-- <div>
                <img class="ad__imghav" src="/assetsSite/images/jol2-opt1.webp">
            </div> -->
        </div>
    </section>

    <section class="advantages">
        <div class="container">
            <div class="advantages__block">
                <div class="advantages__wrapper">
                    <h2 class="advantages__title">Автоцентр полного цикла</h2>
                    <p class="advantages__desc">все услуги для вашего автомобиля</p>
                </div>
                <ul class="advantages__list">
                    <li class="advantages__item">
                        <svg width="72" height="71" viewBox="0 0 72 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M68.7084 25.2325C66.9134 25.2325 65.1947 24.9524 63.5651 24.4305C56.6777 22.2917 51.6618 15.7608 51.6618 8.0586C51.6618 5.15596 52.3747 2.41883 53.6351 0.025425C53.6351 0.0126941 53.6351 0.0126953 53.6223 0.0126953H7.58755C3.87014 0.0126953 0.789278 2.7371 0.140004 6.33993C0.140004 6.35266 0.140001 6.35266 0.152732 6.35266H26.773C28.2497 6.35266 29.5356 7.48571 29.5738 8.96249C29.6119 10.4775 28.4025 11.7124 26.9003 11.7124H0.0254231C0.0126922 11.7124 0.0126953 11.7124 0.0126953 11.7251V26.5183C0.0126953 26.5311 0.0126922 26.5311 0.0254231 26.5311H38.6508L38.6763 26.5693H38.8927L39.6693 27.8551C46.4167 38.9055 58.0909 45.5637 71 45.7547C71.0127 45.7547 71.0127 45.7547 71.0127 45.7419V25.2453C71.0127 25.2325 71.0127 25.2325 71 25.2325H68.7084Z" fill="#6826A6" />
                            <path d="M57.2379 8.4151C57.2379 11.8906 58.8038 15.0097 61.2481 17.1103C63.2214 18.7398 65.7294 19.7201 68.4665 19.7201H70.9872C71 19.7201 71 19.7201 71 19.7074V7.7149C71 3.45006 67.6008 0 63.4251 0H60.9681H60.9553C58.6765 2.10059 57.2379 5.09234 57.2379 8.4151Z" fill="#6826A6" />
                            <path d="M35.6591 31.9546H0.0127355C4.66199e-06 31.9546 0 31.9546 0 31.9673V63.2852C0 67.5501 3.39914 71.0001 7.57486 71.0001H63.3997C67.5881 71.0001 70.9745 67.5501 70.9745 63.2852V51.4965C70.9745 51.4837 70.9745 51.4837 70.9618 51.4837C56.6141 51.3692 43.5395 44.1253 35.6591 31.9546Z" fill="#6826A6" />
                        </svg>
                        <div>
                            <h3 class="advantages__item-title">ГРОДНОАВТОСЕРВИС</h3>
                            <p class="advantages__item-desc">Продажа автомобилей</p>
                        </div>
                    </li>
                    <li class="advantages__item">
                        <svg width="70" height="71" viewBox="0 0 70 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.8326 20.5731C12.9854 20.5603 13.2654 20.4967 13.4819 20.1529L26.2891 0.0254613C26.2891 0.0127305 26.2891 0 26.2764 0H7.58748C3.83188 0 0.725548 2.7244 0.127197 6.31451V6.32724L12.1833 20.2675C12.4125 20.5349 12.6671 20.5858 12.8326 20.5731Z" fill="#F3D104" />
                            <path d="M67.3972 2C67.3972 2 67.3844 2 67.3717 2L45.6019 40.1289C43.8578 43.1716 40.5987 45.0685 37.085 45.0685H0.0127316C7.76723e-07 45.0685 0 45.0685 0 45.0812V63.2991C0 67.4875 3.39914 70.8867 7.58759 70.8867H62.1521C66.3405 70.8867 69.7397 67.4875 69.7397 63.2991V7.487C69.7524 5.32275 68.8485 3.37493 67.3972 2Z" fill="#F3D104" />
                            <path d="M32.6547 0L18.0014 23.0174C16.9193 24.7106 15.1879 25.7673 13.2274 25.9073C13.0746 25.92 12.9218 25.92 12.7818 25.92C10.9995 25.92 9.33172 25.1562 8.13502 23.7685L0.0254633 14.3859C0.0127324 14.3731 0 14.3859 0 14.3986V39.8094C0 39.8221 7.7684e-07 39.8221 0.0127316 39.8221H37.085C38.6764 39.8221 40.1659 38.9564 40.9552 37.5815L62.2794 0.241886C62.2157 0.140039 62.203 0.114579 62.1521 0.0127316H32.6547V0Z" fill="#F3D104" />
                        </svg>
                        <div>
                            <h3 class="advantages__item-title">ГРОДНОАВТОСЕРВИС</h3>
                            <p class="advantages__item-desc">Техосмотр</p>
                        </div>
                    </li>
                    <li class="advantages__item">
                        <svg width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.8573 7.58759V53.6096C0.8573 53.6224 0.870031 53.6224 0.870031 53.6224C3.51805 52.2092 6.57345 51.4836 9.81982 51.6746C18.7314 52.222 25.5806 59.835 25.5806 68.7721V70.9618C25.5806 70.9745 25.5806 70.9745 25.5934 70.9745H46.0646C46.0773 70.9745 46.0773 70.9745 46.0773 70.9618C45.9755 57.9636 39.3045 46.1876 28.1777 39.402L26.9046 38.6254V38.6127V0.0127278C26.9046 -3.10831e-06 26.9046 0 26.8919 0H8.45762C4.25644 0 0.8573 3.39914 0.8573 7.58759Z" fill="#00A99D" />
                            <path d="M9.67975 57.0341C6.25515 56.7667 3.12336 58.0271 0.869995 60.1913C0.869995 60.1913 0.869995 60.1913 0.869995 60.204V63.3995C0.869995 67.5879 4.26913 70.9871 8.45759 70.9871H20.2209C20.2336 70.9871 20.2336 70.9871 20.2336 70.9743V68.721C20.2336 62.6866 15.6887 57.4924 9.67975 57.0341Z" fill="#00A99D" />
                            <path d="M63.0221 0H32.2643C32.2516 0 32.2516 -3.10831e-06 32.2516 0.0127278V35.6591V35.6719C44.2059 43.5523 51.3224 56.6141 51.4243 70.9873C51.4243 71 51.4243 71 51.437 71H63.0093C67.1978 71 70.5969 67.6009 70.5969 63.4124V7.58759C70.6097 3.39914 67.2105 0 63.0221 0Z" fill="#00A99D" />
                        </svg>
                        <div>
                            <h3 class="advantages__item-title">ГРОДНОАВТОСЕРВИС</h3>
                            <p class="advantages__item-desc">Ремонт автомобилей</p>
                        </div>
                    </li>
                    <li class="advantages__item">
                        <svg width="70" height="71" viewBox="0 0 70 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M41.6299 21.9478L20.8914 70.9617C20.8914 70.9744 20.8914 70.9744 20.9041 70.9744H62.1393C66.3278 70.9744 69.7269 67.5752 69.7269 63.3868V61.4262C69.7269 61.4135 69.7269 61.4135 69.7142 61.4135H48.0972C45.8693 61.4135 43.8069 60.3187 42.6993 58.5491C41.7572 57.0341 41.6427 55.2009 42.3556 53.5968L50.2869 30.3502L50.3633 30.1974C51.3563 28.186 53.5715 26.8747 56.0031 26.8747H69.7015C69.7142 26.8747 69.7142 26.8747 69.7142 26.862V19.4781C69.7142 19.4653 69.7142 19.4653 69.7015 19.4653H45.6274C43.9342 19.4653 42.3683 20.4456 41.6299 21.9478Z" fill="#295EFF" />
                            <path d="M45.6274 14.1185H69.7269C69.7396 14.1185 69.7396 14.1185 69.7396 14.1058V7.58759C69.7396 3.39914 66.3405 0 62.1521 0H7.58759C3.39914 0 0 3.39914 0 7.58759V63.387C0 67.5754 3.39914 70.9745 7.58759 70.9745H15.0733C15.0733 70.9745 15.0861 70.9745 15.0861 70.9618L36.7794 19.6692C38.3963 16.3082 41.8718 14.1185 45.6274 14.1185Z" fill="#295EFF" />
                            <path d="M55.2139 32.5018L47.3207 55.621L47.2571 55.7483C47.3335 55.8629 47.6135 56.0666 48.0973 56.0666H69.7143C69.727 56.0666 69.727 56.0666 69.727 56.0539V32.2344C69.727 32.2217 69.727 32.2217 69.7143 32.2217H56.0159C55.6212 32.2217 55.3284 32.3872 55.2139 32.5018Z" fill="#295EFF" />
                        </svg>
                        <div>
                            <h3 class="advantages__item-title">ГРОДНОАВТОСЕРВИС</h3>
                            <p class="advantages__item-desc">Кузовной ремонт</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="fast-service">
        <div class="container">
            <h2 class="visually-hidden">Услуги</h2>
            <ul class="fast-service__list">
                <li class="fast-service__item">
                    <a class="fast-service__link fs__img1" href="https://avto.mediakit.by/catalog">
                        <span class="fast-service__text" >Автомобили</span>
                    </a>
                </li>
                <li class="fast-service__item">
                    <a class="fast-service__link fs__img2" href="https://avto.mediakit.by/kuzovnoy-remont">
                        <span class="fast-service__text">Ремонт кузова</span>
                    </a>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img3 order-for-service" href="#">
                        <span class="fast-service__text">Запись на СТО</span>
                    </button>
                </li>
                <li class="fast-service__item">
                    <a class="fast-service__link fs__img4" href="https://avto.mediakit.by/tehosmotr">
                        <span class="fast-service__text">Пройти техосмотр</span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
@endsection

@push('scripts')
<script src="{{asset('assetsSite/js/splide.js')}}"></script>

<script>
    $(document).ready(function () {
        var splide = new Splide( '.splide' );
        splide.mount();
    });
</script>
@endpush
