@extends('site.master')

@section('styles')
    <style>
        .loader_block {
            display: none;
        }
        .loader_block.active {
            position: fixed;
            top: 0;
            left: 0;
            background-color: #00000039;
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            z-index: 123;
        }
        .loader {
            width: 50px;
            aspect-ratio: 1;
            border-radius: 50%;
            border: 8px solid #000;
            animation:
                l20-1 0.8s infinite linear alternate,
                l20-2 1.6s infinite linear;
        }
        @keyframes l20-1{
            0%    {clip-path: polygon(50% 50%,0       0,  50%   0%,  50%    0%, 50%    0%, 50%    0%, 50%    0% )}
            12.5% {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100%   0%, 100%   0%, 100%   0% )}
            25%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 100% 100%, 100% 100% )}
            50%   {clip-path: polygon(50% 50%,0       0,  50%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
            62.5% {clip-path: polygon(50% 50%,100%    0, 100%   0%,  100%   0%, 100% 100%, 50%  100%, 0%   100% )}
            75%   {clip-path: polygon(50% 50%,100% 100%, 100% 100%,  100% 100%, 100% 100%, 50%  100%, 0%   100% )}
            100%  {clip-path: polygon(50% 50%,50%  100%,  50% 100%,   50% 100%,  50% 100%, 50%  100%, 0%   100% )}
        }
        @keyframes l20-2{
            0%    {transform:scaleY(1)  rotate(0deg)}
            49.99%{transform:scaleY(1)  rotate(135deg)}
            50%   {transform:scaleY(-1) rotate(0deg)}
            100%  {transform:scaleY(-1) rotate(-135deg)}
        }
    </style>
@endsection

@section('content')

 <!-- banner -->
 <!-- <section class="banner-top-v1 banner-blog"> -->
        <!-- <h3>Каталог</h3> -->
        <!-- <p>Lorem Ipsum is not simply random text.</p> -->
    <!-- </section> -->
    <!-- end/banner -->
    <!-- content-slidebar -->


    <section class="content-slidebar content-details-product">
        <div class="container" style="background-color: #fff; margin-bottom: 40px;">
            <div class="breadcrumbs row">
                <ul class="breadcrumbs-list">
                    <li class="breadcrumbs-item">
                        <a href="{{route('home')}}">Главная</a>
                    </li>
                    <li class="breadcrumbs-item">
                        <a href="{{route('catalogAll')}}">Автомобили в наличии</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="filter-wrapper" style="z-index: 10000;">
                    <div class="item col-md-2 p-0" style="background-color: #f4f4f4;">
                        <ul class="category-list">
                            <li class="category-item category-item--current">
                                <a href="{{route('catalogAll')}}">Все автомобили</a>
                            </li>
                            @foreach($categories as $category)
                                <li class="category-item">
                                    <a href="{{route('catalog',['slug'=>$category->slug])}}">{{$category->name}}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-md-10 filter-menu" style="background-color: #fbfbfb; padding-top: 15px; padding-bottom: 15px;">
                        <div>
                            <h3 class="filter-title col-md-12">Подобрать автомобиль</h3>
                            <h3 class="filter-title col-md-12 filter-mobile-title">Фильтр</h3>
                            <div class="item col-md-4">
                                <div class="coast-wrapper attribute-item-wrapper">
                                    <div class="coast-text">Стоимость, BYN:</div>
                                    <label class="coast-item">
                                        от <input type="text" placeholder="000 000">
                                    </label>
                                    <label class="coast-item">
                                        до <input type="text" placeholder="000 000">
                                    </label>
                                </div>
                            </div>

                            <div class="item col-md-4">
                                <div class="attribute-item-wrapper">
                                    <div class="attribute-item--current">Бренд</div>
                                    <ul class="attribute-list">
                                        <li class="attribute-item attribute-item--null attribute-item--active">
                                            <a href="" data-id="" data-slug="brand">
                                                Бренд
                                            </a>
                                        </li>
                                        @foreach($brands as $key => $brand)
                                            <li class="attribute-item"><a href="#" data-id="{{$brand->id}}" data-slug="brand">{{ $brand->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            @if(is_array($metkas) && !empty($metkas))
                                <div class="item col-md-4">
                                    <div class="attribute-item-wrapper">
                                        <div class="attribute-item--current">Метки</div>
                                        <ul class="attribute-list">
                                            <li class="attribute-item attribute-item--null attribute-item--active">
                                                <a href="" data-id="" data-slug="{{$metkas->slug}}">
                                                    Метки
                                                </a>
                                            </li>
                                            @foreach($metkas as $key => $metka)
                                                <li class="attribute-item">
                                                    <a href="#" data-id="{{$metka->id}}" data-slug="{{$metkas->slug}}">{{ $metka->name_ru }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            @if(!empty($filterAttributeVariant))
                                @foreach($filterAttributeVariant as $attribute)
                                    <div class="item col-md-4">
                                        <div class="attribute-item-wrapper">
                                            <div class="attribute-item--current">{{$attribute->name_ru}}</div>
                                            <ul class="attribute-list">
                                                <li class="attribute-item attribute-item--null attribute-item--active">
                                                    <a href="" data-id="" data-slug="{{$attribute->slug}}">
                                                        {{$attribute->name_ru}}
                                                    </a>
                                                </li>
                                                @foreach($attribute->variants as $key => $variant)
                                                    <li class="attribute-item">
                                                        <a href="#" data-id="{{$variant->id}}" data-slug="{{$attribute->slug}}">{{ $variant->name_ru }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="filter-controls col-xs-12">
                            <div class="filter-controls-left">
                                <button class="metka-button">
                                    <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.8616 2.29581C12.2576 1.7939 11.6244 1.26665 10.9798 0.693479C10.6863 0.431342 10.3374 0.235552 9.95805 0.119955C9.57865 0.00435838 9.17795 -0.0282213 8.78427 0.0245202C8.40135 0.0735499 8.03408 0.20424 7.70837 0.40737C7.38266 0.610501 7.10646 0.881123 6.89923 1.20015C6.131 2.43558 5.55177 3.77452 5.17998 5.17432C5.00342 4.94449 4.77703 4.75584 4.51709 4.62191C4.25715 4.48799 3.97013 4.41213 3.67666 4.39979C3.38319 4.38745 3.09057 4.43894 2.81986 4.55055C2.54914 4.66216 2.30706 4.83112 2.11103 5.04527C0.740214 6.41767 -0.0188056 8.26619 0.00037421 10.1856C-0.0178516 12.1335 0.630159 14.0314 1.84123 15.5771C3.05229 17.1228 4.75679 18.2274 6.68332 18.715C7.43847 18.903 8.21452 18.9988 8.99372 19C10.1761 19.0016 11.3473 18.7749 12.4401 18.3329C13.5329 17.8909 14.526 17.2423 15.3625 16.4242C16.199 15.6061 16.8626 14.6345 17.3151 13.5651C17.7677 12.4957 18.0004 11.3494 18 10.1919C18 6.57082 15.6192 4.59165 12.8616 2.29581ZM13.0379 15.2681C12.8066 15.4424 12.5634 15.601 12.3101 15.7431C12.5422 15.2687 12.6637 14.7498 12.6659 14.2239C12.6659 12.6983 11.5799 10.9274 10.2399 9.3749C10.0862 9.19878 9.89526 9.05736 9.68034 8.9604C9.46542 8.86343 9.23158 8.81322 8.99493 8.81322C8.75828 8.81322 8.52445 8.86343 8.30952 8.9604C8.0946 9.05736 7.9037 9.19878 7.74997 9.3749C5.84795 11.5583 4.65676 13.9191 5.76708 15.8333C4.74597 15.2711 3.89757 14.4511 3.31029 13.4587C2.72301 12.4664 2.41834 11.338 2.42804 10.1911C2.40295 9.0679 2.7887 7.9729 3.51571 7.10361C3.63 7.28728 3.75265 7.46487 3.88366 7.6364C4.10002 7.92238 4.39723 8.14003 4.73858 8.26244C5.07992 8.38484 5.45042 8.40665 5.80428 8.32515C6.16324 8.2468 6.49149 8.06874 6.74968 7.81234C7.00787 7.55593 7.18502 7.23206 7.2599 6.87957C7.55877 5.32577 8.13092 3.83455 8.95086 2.47236C8.96768 2.44531 8.99067 2.42244 9.01803 2.40554C9.04539 2.38865 9.07637 2.37819 9.10855 2.37498C9.15139 2.36951 9.19494 2.37327 9.23614 2.38599C9.27735 2.3987 9.31522 2.42007 9.34711 2.44861C10.0135 3.04156 10.6677 3.58623 11.292 4.10398C13.8709 6.24782 15.574 7.66648 15.574 10.1887C15.5773 11.1693 15.3503 12.1374 14.9105 13.0184C14.4708 13.8994 13.8301 14.6696 13.0379 15.2697V15.2681Z" fill="#F1514A" />
                                    </svg>
                                    Цена снижена
                                </button>
                                <button class="metka-button">
                                    <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="9.5" cy="9.5" r="9.5" fill="#00AE5D" />
                                    </svg>
                                    В наличии
                                </button>
                            </div>
                            <div class="filter-controls-right">
                                <button class="filter-clear-button button">
                                    <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.41421 1.29285L12.4142 12.2928M12 1.29285L1 12.2928" stroke="#989AAB" stroke-width="2" />
                                    </svg>
                                    Сбросить фильтр
                                </button>
                                <button class="filter-more-button button button--blue">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.833333 3.72544H3.11333C3.2922 4.34479 3.68264 4.89155 4.22444 5.28135C4.76623 5.67116 5.42927 5.88235 6.11125 5.88235C6.79323 5.88235 7.45627 5.67116 7.99806 5.28135C8.53986 4.89155 8.9303 4.34479 9.10917 3.72544H19.1667C19.3877 3.72544 19.5996 3.64281 19.7559 3.49573C19.9122 3.34865 20 3.14917 20 2.94118C20 2.73318 19.9122 2.5337 19.7559 2.38662C19.5996 2.23954 19.3877 2.15692 19.1667 2.15692H9.10917C8.9303 1.53756 8.53986 0.990806 7.99806 0.601C7.45627 0.211194 6.79323 0 6.11125 0C5.42927 0 4.76623 0.211194 4.22444 0.601C3.68264 0.990806 3.2922 1.53756 3.11333 2.15692H0.833333C0.61232 2.15692 0.400358 2.23954 0.244078 2.38662C0.0877974 2.5337 0 2.73318 0 2.94118C0 3.14917 0.0877974 3.34865 0.244078 3.49573C0.400358 3.64281 0.61232 3.72544 0.833333 3.72544ZM6.11083 1.56872C6.39926 1.56872 6.68122 1.64921 6.92104 1.80002C7.16086 1.95083 7.34778 2.16518 7.45816 2.41596C7.56854 2.66674 7.59742 2.9427 7.54115 3.20893C7.48488 3.47516 7.34598 3.71971 7.14203 3.91165C6.93808 4.10359 6.67823 4.2343 6.39534 4.28726C6.11245 4.34022 5.81923 4.31304 5.55275 4.20916C5.28628 4.10528 5.05852 3.92937 4.89827 3.70367C4.73803 3.47797 4.6525 3.21262 4.6525 2.94118C4.65294 2.57731 4.80673 2.22846 5.08012 1.97116C5.35352 1.71387 5.72419 1.56914 6.11083 1.56872Z" fill="white" />
                                        <path d="M19.1667 9.21596H16.8867C16.7081 8.59662 16.3178 8.04981 15.7761 7.65994C15.2343 7.27008 14.5712 7.05884 13.8892 7.05884C13.2071 7.05884 12.544 7.27008 12.0023 7.65994C11.4605 8.04981 11.0702 8.59662 10.8917 9.21596H0.833333C0.61232 9.21596 0.400358 9.29856 0.244078 9.4456C0.0877974 9.59264 0 9.79207 0 10C0 10.208 0.0877974 10.4074 0.244078 10.5544C0.400358 10.7015 0.61232 10.7841 0.833333 10.7841H10.8917C11.0702 11.4034 11.4605 11.9502 12.0023 12.3401C12.544 12.73 13.2071 12.9412 13.8892 12.9412C14.5712 12.9412 15.2343 12.73 15.7761 12.3401C16.3178 11.9502 16.7081 11.4034 16.8867 10.7841H19.1667C19.3877 10.7841 19.5996 10.7015 19.7559 10.5544C19.9122 10.4074 20 10.208 20 10C20 9.79207 19.9122 9.59264 19.7559 9.4456C19.5996 9.29856 19.3877 9.21596 19.1667 9.21596ZM13.8892 11.3721C13.6007 11.3721 13.3188 11.2916 13.079 11.1409C12.8391 10.9901 12.6522 10.7758 12.5418 10.5251C12.4315 10.2744 12.4026 9.99849 12.4589 9.73233C12.5151 9.46617 12.654 9.22169 12.858 9.02979C13.0619 8.8379 13.3218 8.70722 13.6047 8.65428C13.8875 8.60134 14.1808 8.62851 14.4472 8.73236C14.7137 8.83621 14.9415 9.01208 15.1017 9.23772C15.262 9.46336 15.3475 9.72864 15.3475 10C15.3471 10.3638 15.1933 10.7125 14.9199 10.9698C14.6465 11.227 14.2758 11.3717 13.8892 11.3721Z" fill="white" />
                                        <path d="M19.1667 16.2746H9.10917C8.9303 15.6552 8.53986 15.1085 7.99806 14.7187C7.45627 14.3289 6.79323 14.1177 6.11125 14.1177C5.42927 14.1177 4.76623 14.3289 4.22444 14.7187C3.68264 15.1085 3.2922 15.6552 3.11333 16.2746H0.833333C0.61232 16.2746 0.400358 16.3572 0.244078 16.5043C0.0877974 16.6514 0 16.8509 0 17.0589C0 17.2669 0.0877974 17.4663 0.244078 17.6134C0.400358 17.7605 0.61232 17.8431 0.833333 17.8431H3.11333C3.2922 18.4625 3.68264 19.0092 4.22444 19.399C4.76623 19.7888 5.42927 20 6.11125 20C6.79323 20 7.45627 19.7888 7.99806 19.399C8.53986 19.0092 8.9303 18.4625 9.10917 17.8431H19.1667C19.3877 17.8431 19.5996 17.7605 19.7559 17.6134C19.9122 17.4663 20 17.2669 20 17.0589C20 16.8509 19.9122 16.6514 19.7559 16.5043C19.5996 16.3572 19.3877 16.2746 19.1667 16.2746ZM6.11083 18.4313C5.8224 18.4313 5.54045 18.3508 5.30063 18.2C5.0608 18.0492 4.87389 17.8349 4.76351 17.5841C4.65313 17.3333 4.62425 17.0573 4.68052 16.7911C4.73679 16.5249 4.87568 16.2803 5.07964 16.0884C5.28359 15.8964 5.54344 15.7657 5.82633 15.7128C6.10922 15.6598 6.40244 15.687 6.66891 15.7909C6.93539 15.8947 7.16315 16.0707 7.32339 16.2964C7.48364 16.5221 7.56917 16.7874 7.56917 17.0589C7.56851 17.4227 7.41465 17.7714 7.1413 18.0286C6.86795 18.2859 6.4974 18.4307 6.11083 18.4313Z" fill="white" />
                                    </svg>
                                    <span>Все параметры</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="open-filters">
                        <i class="fa fa-filter"></i>
                        <i class="ion-close"></i>
                    </div>
                </div>
                <div class="list-product-right">
                    <div class="group-menu clearfix" style="margin-bottom: 20px; margin-top: 0; display: flex;">
                        <!-- <div class="col-md-4">
                            <div class="filter colproduct" style="display: inline-block;">
                                <p>
                                    @if(get_languages_from_cookie() == 'RUS')
                                        Показано {{ $products->firstItem() ? $products->firstItem()!=null : '0' }} - {{ $products->lastItem()!=null ? $products->lastItem() : '0' }} из {{ $products->total() }} товаров
                                    @else
                                        Көрсетілген {{ $products->firstItem() ? $products->firstItem()!=null : '0' }} - {{ $products->lastItem()!=null ? $products->lastItem() : '0' }} тауардың {{ $products->total() }}
                                    @endif
                                </p>
                            </div>

                        </div> -->
                        <!-- <div class="col-md-8 ordering">
                            <div class="new">
                                <p>{{get_languages_from_cookie()=="RUS" ? 'Сортировка' : 'Сұрыптау'}}</p>
                                <select title="Pick a number" class="selectpicker">
                                    <option>{{get_languages_from_cookie()=="RUS" ? 'Нет' : 'Сұрыптау'}}</option>
                                    <option>{{get_languages_from_cookie()=="RUS" ? 'Популярные' : 'Танымал'}}</option>
                                    <option>{{get_languages_from_cookie()=="RUS" ? 'Новинки' : 'Жаңа өнімдер'}}</option>
                                    <option>{{get_languages_from_cookie()=="RUS" ? 'Цена от' : 'Бағасынан начинаючы'}}</option>
                                    <option>{{get_languages_from_cookie()=="RUS" ? 'Цена до' : 'Бағасына дейін'}}</option>
                                </select>
                            </div>
                            <ul style="float: right;" class="clearfix">
                                <li class="icon-right list">
                                    <img class="img-ic" src="{{asset('assetsSite/images/list.png')}}" alt="">
                                    <img class="act-img" src="{{asset('assetsSite/images/list_box_active.png')}}" alt="">
                                </li>
                                <li class="icon-right col active">
                                    <img class="img-ic" src="{{asset('assetsSite/images/list_box.png')}}" alt="">
                                    <img class="act-img" src="{{asset('assetsSite/images/list_active.png')}}" alt="">
                                </li>
                            </ul>
                        </div> -->
                        <div class="sorting">
                            <span class="sorting-text">Сортировать по</span>
                            <span class="sorting-value">дате поступления</span>
                            <ul class="sorting-list">
                                <li class="sorting-item" data-id="date">дате поступления</li>
                                <li class="sorting-item" data-id="price">цене</li>
                                <li class="sorting-item" data-id="year">году выпуска</li>
                            </ul>
                        </div>
                    </div>
                    <div id="product-partial">
    <div class="products products-sidebar">
        <div class="catalog-list">
            @if($products->isNotEmpty())
                <div class="item product-first">
                    <div class="product-first-wrapper">
                        <h4>
                            Оставьте заявку <br>
                            <span>и мы вам перезвоним</span>
                        </h4>
                        <form action="#" class="d-flex flex-column product-first-form">
                            <label style="position: relative;">
                                <input class="catalog-request-input" id="catalog-request-input" type="text" name="phone" placeholder="Номер телефона"/>
                                <span class="feedback-error feedback-error-phone d-none"></span>
                            </label>
                            <button type="submit" class="button button--blue" id="catalog-request-send">Получить предложение</button>
                            <label class="product-first-checkbox-label" style="position: relative; padding-bottom: 20px;">
                                <input id="catalog-request-confirm" type="checkbox" name="confirm" />
                                <span>
                                    Я подтверждаю, что ознакомлен(а) с
                                    <a href="#">Условиями <br> обработки персональных данных</a>
                                    и даю своё согласие на их обработку.
                                </span>
                                <span class="feedback-error feedback-error-confirm d-none"></span>
                            </label>
                        </form>
                    </div>
                </div>

                @foreach($products as $product)
                    <div class="item">
                        @include('site.product.cart_product_category', ['product' => $product])
                    </div>
                @endforeach
            @else
                <div class="item">
                    <p>Ничего не найдено</p>
                </div>
            @endif
        </div>
    </div>
</div>

                        <!-- Пагинация -->
                        {{$products->render('pagination.default') }}
                        <!-- <div class="pagination-prd">
                            <div class="pagination-container">
                                <nav class="pagination">
                                    <span class="prev"><a href="#" title=""><i class="fa fa-angle-left"></i></a></span>
                                    <span class="page"><a href="#" title="">1</a></span>
                                    <span class="page"><a href="#" title="">2</a></span>
                                    <span class="next"><a href="#" title=""><i class="fa fa-angle-right"></i></a></span>
                                </nav>
                            </div>
                        </div> -->
                    </div>

                    <div class="loader_block">
                        <div class="loader"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end/content-slidebar -->

@endsection

@push('scripts')

<!-- Отправка формы Оставьте заявку -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalOverlay = document.getElementById('modal-overlay') // Оверлей всех модалок
        const modalServiceConfirm = document.querySelector('.modal-service-check') // Модалка успеха
        const modalFail = document.querySelector('.modal-service-fail') // Модалка провала

        const requestCatalogForm = document.querySelector('.product-first-form') // Форма заявки
        const phoneInput = requestCatalogForm.querySelector('#catalog-request-input') // Инпут телефона
        const confirmInput = requestCatalogForm.querySelector('#catalog-request-confirm') // Инпут согласия
        const phoneError = requestCatalogForm.querySelector('.feedback-error-phone') // Ошибка телефона
        const confirmError = requestCatalogForm.querySelector('.feedback-error-confirm') // Ошибка согласия
        const catalogRequestSubmitButton = requestCatalogForm.querySelector('#catalog-request-send')


        Inputmask({
            mask: "+375 (99) 999-99-99",
            placeholder: "_",
            showMaskOnHover: false,
            showMaskOnFocus: true,
            greedy: false
        }).mask(phoneInput);

        requestCatalogForm && requestCatalogForm.addEventListener('submit', async (e) => {
            e.preventDefault()
            const phone = phoneInput.inputmask.unmaskedvalue()

            phoneError.textContent = ''
            phoneError.classList.add('d-none')

            confirmError.textContent = ''
            confirmError.classList.add('d-none')

            let hasError = false;

            if (!phone || phone.length !== 9) {
                phoneError.textContent = 'Пожалуйста, введите номер телефона полностью.'
                phoneError.classList.remove('d-none')
                hasError = true
            } else {
                const code = phone.substring(0, 2)
                const validCodes = ['29', '25', '33', '44']

                if (!validCodes.includes(code)) {
                    phoneError.textContent = 'Неверный код оператора. Допустимы: 29, 25, 33, 44.'
                    phoneError.classList.remove('d-none')
                    hasError = true
                }
            }

            if (!confirmInput.checked) {
                confirmError.textContent = 'Обязательное поле'
                confirmError.classList.remove('d-none')
                hasError = true
            }

            if (hasError) return;

            // без запроса (удалить когда будет готов запрос)

            console.log('phone:', phoneInput.value)
            console.log('confirm:', confirmInput.checked)

            // запрос
            try {
                catalogRequestSubmitButton.disabled = true
                catalogRequestSubmitButton.textContent = 'Отправка...'

                const res = await fetch('', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        phone: phoneInput.value,
                        // если вообще нужна эта проверка
                        // confirm: confirmInput.checked
                    })
                })

                const data = await res.json()

                if (data.success) {
                    modalOverlay.classList.remove('d-none')
                    modalServiceConfirm.classList.remove('d-none')
                } else {
                    modalOverlay.classList.remove('d-none')
                    modalFail.classList.remove('d-none')
                }

            } catch (e) {
                modalOverlay.classList.remove('d-none')
                modalFail.classList.remove('d-none')
            } finally {
                catalogRequestSubmitButton.disabled = false
                catalogRequestSubmitButton.textContent = 'Получить предложение'
            }
        })
    })
</script>

<!-- Активный элемент фильтра -->

<script>
    // фильтрация по slug и id
    document.addEventListener('DOMContentLoaded', () => {
        let eventType = 'click'
        if ('ontouchstart' in window) {
            eventType = 'touchstart'
        }

        const filters = document.querySelectorAll('.attribute-item-wrapper')

        // Скрытие и показ доп опций
        if (filters.length > 6) {
            filters.forEach((filter, id) => {
                if (id >= 6) {
                    filter.style.display = 'none'
                }
            })

            const moreButton = document.querySelector('.filter-more-button')
            moreButton.style.display = 'flex'
            moreButton.addEventListener(eventType, (e) => {
                e.preventDefault()

                const text = moreButton.querySelector('span')


                if (text.textContent === 'Все параметры') {
                    text.textContent = 'Скрыть параметры'
                    moreButton.classList.remove('button--blue')
                    moreButton.classList.add('button--black')

                    filters.forEach((filter, id) => {
                        if (id >= 6) {
                            filter.style.display = 'flex'
                        }
                    })
                } else {
                    text.textContent = 'Все параметры'
                    moreButton.classList.remove('button--black')
                    moreButton.classList.add('button--blue')

                    filters.forEach((filter, id) => {
                        if (id >= 6) {
                            filter.style.display = 'none'
                        }
                    })
                }
            })

        }

        // устанавливаем фильтры исходя из значений в строке браузера
        const setActiveFilters = () => {
            const urlParams = new URLSearchParams(window.location.search)

            filters.forEach((filter) => {
                const list = filter.querySelectorAll('.attribute-item')
                const current = filter.querySelector('.attribute-item--current')

                list.forEach((item) => {
                    const link = item.querySelector('a')
                    const dataId = link.dataset.id
                    const dataSlug = link.dataset.slug

                    const param = urlParams.get(`${dataSlug}Ids`)

                    if (!param) return

                    if (param === dataId) {
                        list.forEach((el) => el.classList.remove('attribute-item--active'));
                        item.classList.add('attribute-item--active')
                        current.textContent = item.textContent
                    }
                })
            })

        }

        setActiveFilters()


        filters.forEach((filter) => {
            // открытие выпадающего списка конкретного фильтра
            filter.addEventListener(eventType, () => {
                document.querySelectorAll('.attribute-item-wrapper--active').forEach((openList) => {
                    if (openList !== filter) {
                        openList.classList.remove('attribute-item-wrapper--active')
                    }
                })

                filter.classList.toggle('attribute-item-wrapper--active')
            })

            const list = filter.querySelectorAll('.attribute-item')
            const current = filter.querySelector('.attribute-item--current')

            list.forEach((item) => {
                // устанавливаем текущий фильтр
                item.addEventListener(eventType, () => {
                    event.stopPropagation();

                    list.forEach((el) => el.classList.remove('attribute-item--active'))

                    item.classList.add('attribute-item--active')

                    const link = item.querySelector('a')

                    link.addEventListener(eventType, (e) => {
                        e.preventDefault()
                    })

                    const dataId = link.dataset.id
                    const dataSlug = link.dataset.slug
                    const url = new URL(window.location);

                    // если пустой dataId - убираем из searchParams текущий фильтр
                    if (dataId) {
                        url.searchParams.set(`${dataSlug}Ids`, dataId);
                    } else {
                        url.searchParams.delete(`${dataSlug}Ids`)
                    }

                    window.history.replaceState({}, '', url);

                    current.textContent = item.textContent

                    filter.classList.remove('attribute-item-wrapper--active');

                    // обновляем страницу, чтобы применились фильтры
                    location.reload();
                })
            })
        })


        // Фильтрация по меткам - только натажие на кнопку
        const filtersButtons = document.querySelectorAll('.metka-button')

        filtersButtons.forEach((button) => {
            button.addEventListener(eventType, (e) => {
                e.preventDefault()
                button.classList.toggle('metka-button--active')
            })
        })

        // Очистка фильтров

        const clearFilters = document.querySelector('.filter-clear-button')

        clearFilters.addEventListener(eventType, (e) => {
            e.preventDefault()

            filtersButtons.forEach((button) => {
                button.classList.remove('metka-button--active')
            })

            const url = new URL(window.location);

            url.search = '';

            window.history.replaceState({}, '', url);

            location.reload();
        })

        // Сортировка
        const sorting = document.querySelector('.sorting')
        const value = sorting.querySelector('.sorting-value')

        sorting.addEventListener(eventType, () => {
            sorting.classList.toggle('sorting--open')
        })

        const sortItems = sorting.querySelectorAll('.sorting-item')
        sortItems.forEach((el) => {
            el.addEventListener(eventType, (e) => {
                e.stopPropagation()

                const dataId = el.dataset.id

                const url = new URL(window.location)

                url.searchParams.set('sort', dataId)

                window.history.replaceState({}, '', url)

                value.textContent = el.textContent
                location.reload();

                sorting.classList.remove('sorting--open')
            })
        })

        // Закрытие всех селектов при клике в другом месте
        document.addEventListener(eventType, (e) => {
            if (!e.target.closest('.attribute-item-wrapper')) {
                document.querySelectorAll('.attribute-item-wrapper--active').forEach((openList) => {
                    openList.classList.remove('attribute-item-wrapper--active');
                });
            }

            if (!e.target.closest('.sorting')) {
                document.querySelector('.sorting').classList.remove('sorting--open')
            }
        });
    })
</script>

@endpush
