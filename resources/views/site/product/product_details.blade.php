@extends('site.master')

@section('styles')
<style>
    .review_block,
    .empty_reviews {
        padding: 15px 20px;
        border: 1px solid #ededed;
        margin-bottom: 10px;
    }

    .review_block .row {
        padding: 0 15px;
    }

    .total_reviews {
        width: 90%;
        box-shadow: 0 2px 22px rgba(0, 0, 0, 0.1);
        display: flex;
        padding: 20px;
    }

    .empty_reviews_block .newReview,
    .comment-form__full .newReviewSubmit {
        background-color: var(--secondary-color);
        font-size: 14px;
        font-weight: 600;
        line-height: 24px;
        color: #000;
        padding: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        transition: all 0.4s ease 0s;
    }

    .empty_reviews_block .newReview:hover {
        background-color: var(--secondary-color-hover);
        color: #fff;
    }

    .empty_reviews_block .newReview[disabled] {
        background-color: #f8f8f8;
        color: #b7b7b7;
    }

    .tab-content .review_body p,
    .tab-content .review_header p {
        margin-top: 0;
        margin-bottom: 0;
    }

    .review_form {
        padding: 15px 32px 26px;
        border: 1px solid #ededed;
    }

    .label-required {
        color: red;
    }

    .form-group {
        margin-top: 20px;
    }

    .form-control-label {
        color: #555;
        color: var(--basic_text_black);
        margin-bottom: 5px;
        display: inline-block;
    }

    .form-control {
        color: #000;
        box-shadow: none;
        border: 1px solid #dadada;
        height: 47px;
        padding: 6px 14px;
        background-color: #fff;
        font-size: 16px;
        line-height: calc(1em + 4px);
        position: relative;
        width: 100%;
    }

    .form-control:disabled, .form-control[readonly] {
        background-color: #f7f7f7;
        opacity: 1;
    }

    textarea.form-control {
        min-height: 117px;
        resize: none;
    }

    .rating-area:not(:checked) > input {
        display: none;
    }
    .rating-area:not(:checked) > label {
        float: right;
        padding: 0;
        cursor: pointer;
        font-size: 24px;
        color: lightgrey;
        text-shadow: 1px 1px #bbb;
    }
    .rating-area:not(:checked) > label:before {
        content: '\2605';
    }
    .rating-area > input:checked ~ label {
        color: #ffa700;
    }
    .rating-area:not(:checked) > label:hover,
    .rating-area:not(:checked) > label:hover ~ label {
        color: #ffa700;
    }
    .rating-area > input:checked + label:hover,
    .rating-area > input:checked + label:hover ~ label,
    .rating-area > input:checked ~ label:hover,
    .rating-area > input:checked ~ label:hover ~ label,
    .rating-area > label:hover ~ input:checked ~ label {
        color: #ffa700;
    }
    .rate-area > label:active {
        position: relative;
    }

    #not-available {
        position: absolute;
        right: 0;
        z-index: 1;
        padding: 10px;
        background: red;
        color: #fff;
        display: none;
    }

    .quick-shop .prdHsId {
        position: relative;
    }


</style>
@endsection

@section('content')

<script>
    var product = @json($product);
    let shop = @json($product->shopProductsWeb()->get()[0]);
    var valutaJs = "{{ get_valuta() }}";
    var languagesJs = "{{ get_languages_from_cookie() }}";
</script>
<!-- banner -->
<!-- end/banner -->
<!-- content-details-product -->
<section class="content-details-product" data-product-slug="{{$product->slug}}">
    <div class="container" style="background-color: #fff; margin-bottom: 40px;">
        <div class="breadcrumbs row">
            <ul class="breadcrumbs-list">
                <li class="breadcrumbs-item"><a href="{{route('home')}}">Главная</a></li>
                <li class="breadcrumbs-item"><a href="{{route('catalog',['slug'=>$product->category->slug])}}">{{$product->category->name}}</a></li>
                <li class="breadcrumbs-item"><a>{{$product->name}} </a></li>
            </ul>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-1 scr-1"></div>
            <div class="col-md-12">
                <div class="right-content">
                    <div class="quick-shop clearfix mx-0">
                        <div class="product-info-wrapper">
                            <div class="prdHsId" data-product-id="{{$product->id}}" style="padding-right: 0; padding-left: 0">
                            @if($product->shopProductsWeb()->first()->variable == "false")
                                    <div id="not-available"style="display: {{ $product->shopProductsWeb()->first()->quantity > 0 ? 'none' : 'block' }};">
                                        Нет в наличии
                                    </div>
                            @else
                                    <div id="not-available"style="display: {{ !$product->shopProductsWeb()->first()->variations ? 'none' : 'block' }};">
                                        Нет в наличии
                                    </div>
                            @endif
                                <div class="slider-wrapper">
                                    <div class="img-product product-slider-vertical">
                                        @foreach($product->gallery as $img)
                                            <div class="item item-slide-image">
                                                <img class="img-responsive" width="200" height="125" src="{{$img}}" alt="">
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="img-product product-slider-for">
                                        @foreach($product->gallery as $img)
                                            <div class="item">
                                                <img class="img-responsive" src="{{$img}}" alt="">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                            <div class="details-prd-right">
                                <div class="quick-left">
                                    <div class="product-wrapper-head">
                                        <div>
                                            <h3>{{$product->name}}</h3>
                                            <p class="brand-name">{{$product->brand->name}}</p>

                                            <ul class="product-metka">

                                            </ul>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center w-100" style="margin-bottom: 30px;">
                                            <p class="product-price">{{get_price_range($product)}}</p>
                                            <div class="product-credit product-credit-currency  d-flex align-items-center">
                                                <div class="product-currency">$ 27 068</div>
                                                <div class="product-currency">€ 27 068</div>
                                            </div>
                                        </div>
                                    </div>

                                    <ul class="col-xs-12 p-0" style="margin-bottom: 20px;"s>
                                        <li class="product-desc-item col-xs-6">
                                            1.5л., 150 л.с.
                                        </li>
                                        <li class="product-desc-item col-xs-6">
                                            АКПП
                                        </li>
                                    </ul>
                                    <ul class="col-xs-12 p-0" style="margin-bottom: 50px;">
                                        <li class="product-desc-item col-xs-6">
                                            Бензин
                                        </li>
                                        <li class="product-desc-item col-xs-6">
                                            передний привод
                                        </li>
                                    </ul>

                                    <button class="test-drive" data-product-id="{{$product->id}}">
                                        <div class="test-drive-svg">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10 0C7.34872 0.00286757 4.80684 1.05736 2.9321 2.9321C1.05736 4.80684 0.00286757 7.34872 0 10C0.5 23.25 19.5 23.2442 20 10C19.9971 7.34872 18.9426 4.80684 17.0679 2.9321C15.1932 1.05736 12.6513 0.00286757 10 0ZM10 2.5C11.4799 2.50142 12.9264 2.94006 14.1579 3.76084C15.3893 4.58161 16.3509 5.74793 16.9217 7.11333L11.6867 8.16083C10.5341 8.39083 9.34753 8.39083 8.195 8.16083L3.06917 7.135C3.63734 5.76417 4.59886 4.59236 5.83236 3.76745C7.06587 2.94254 8.51608 2.50151 10 2.5ZM2.505 10.2558L5.13333 10.7817C5.61311 10.8776 6.06588 11.0781 6.45949 11.3687C6.8531 11.6593 7.1779 12.0331 7.41083 12.4633L7.93167 13.4242C8.19461 13.9105 8.33263 14.4546 8.33333 15.0075V17.31C6.72076 16.9399 5.27542 16.0479 4.22159 14.7724C3.16776 13.4969 2.56435 11.9093 2.505 10.2558ZM11.6667 17.3133V15.0108C11.6674 14.4579 11.8054 13.9139 12.0683 13.4275L12.5892 12.4667C12.8221 12.0364 13.1469 11.6627 13.5405 11.372C13.9341 11.0814 14.3869 10.881 14.8667 10.785L17.495 10.2592C17.4356 11.9126 16.8322 13.5002 15.7784 14.7757C14.7246 16.0512 13.2792 16.9432 11.6667 17.3133Z" fill="white" />
                                            </svg>
                                        </div>
                                        <div class="test-drive-text-wrapper">
                                            <p>Записаться на тест-драйв</p>
                                            <span>
                                                Оцените автомобиль в городе, <br/>
                                                прокатитесь перед покупкой
                                            </span>
                                        </div>

                                    </button>

                                    <div class="product-controls">
                                        <button class="button button--black reserve-button" data-product-id="{{$product->id}}">
                                            Зарезервировать
                                        </button>

                                        <button class="button button--white consultation-button" data-product-id="{{$product->id}}">
                                            Консультация
                                        </button>
                                    </div>


                                    <!-- <button type="button"><span class="pe-7s-like"></span></button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-details">
                        <h3>Описание</h3>
                        <p class="desc">{{ $product->description  }}</p>

                        <div >
                            <h4>Характеристики</h4>
                            <ul class="char-list">
                                <li class="char-item"><p>Бренд </p>{{$product->brand->name}}</li>
                                <li class="char-item"><p>Артикул </p>{{$product->article}}</li>

                                @foreach($product->attributes as $attribute)
                                    <li class="char-item">
                                        <p>{{$attribute['name']}} </p>
                                            <ul>
                                                @foreach($attribute['variants'] as $variant)
                                                    @if(!$loop->last)
                                                        <li class="mb-1">{{$variant['name']}}</li>
                                                    @else
                                                        <li class="mb-1">{{$variant['name']}}</li>
                                                    @endif
                                                @endforeach

                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="form-order">
            <div class="form-order-head">
                <h3>Подберем автомобиль</h3>
                <!-- <p>под ваш бюджет</p> -->
            </div>
            <form class="choose-auto-form">
                <div class="form-wrapper" style="position: relative;">
                    <input id="choose-auto-input" type="text" name="phone" placeholder="Номер телефона" />
                    <button class="button button--blue" id="choose-auto-send">Получить консультацию</button>
                    <span class="feedback-error feedback-error-phone d-none"></span>
                </div>
                <label class="form-confirm" style="position: relative;">
                    <input id="choose-auto-confirm" type="checkbox" name="confirm">
                    <span class="checkbox-view">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                    </span>
                    <span class="confirm-text">Я подтверждаю, что ознакомлен(а) с <a href="https://avto.mediakit.by/politika-obrabotki-personalnyh-dannyh" target="_blank">Условиями обработки персональных данных</a> и даю своё
                    согласие на их обработку.</span>
                    <span class="feedback-error feedback-error-confirm d-none"></span>
                </label>
            </form>
        </div>
    </div>
    <div class="container">
        <div class="similar-wrapper">
            <h3>Похожие автомобили</h3>
            <div class="slider-products-similar">
                <div class="slider-product">
                    @include('site.product.cart_product_category',['product'=>$product])
                </div>
                <div class="slider-product">
                    @include('site.product.cart_product_category',['product'=>$product])
                </div>
                <div class="slider-product">
                    @include('site.product.cart_product_category',['product'=>$product])
                </div>
                <div class="slider-product">
                    @include('site.product.cart_product_category',['product'=>$product])
                </div>
                <div class="slider-product">
                    @include('site.product.cart_product_category',['product'=>$product])
                </div>
            </div>
        </div>
    </div>
</section>
<!-- <section class="special related-product-v1">
    <div class="container">
        <h3>{{get_languages_from_cookie()=="RUS" ? 'С этим товаром часто покупают' :'Бұл тауармен бірге жиі сатып алады'}}</h3>
        <div class="home-2">
            @foreach($productsUnical as $product)
                @include('site.product.cart_product_often_buy',['product'=>$product])
            @endforeach
        </div>
    </div>
</section> -->
<!-- end/content-details-product -->

@endsection

@push('scripts')

<!-- отзывы -->
<script>
    $(document).ready(function() {
        const ratings = [
            'Отлично',
            'Хорошо',
            'Нормально',
            'Плохо',
            'Очень плохо'
        ];

        const radioRates = document.querySelectorAll('.radio-rate');
        const ratingText = document.getElementById('rating-text');

        radioRates.forEach((radio, index) => {
            radio.addEventListener('click', () => {
                ratingText.textContent = ratings[index];
            });
        });

        $('.newReview').on('click', function (e) {
            $('.review_form').removeClass('d-none');
        });

        $('.newReviewSubmit').on('click', function (e) {
            e.preventDefault();

            // first_name = $('.review_form #first_name').val();
            // email = $('.review_form #user_email').val();
            rating = $('.radio-rate:checked').val();
            comment = $('.review_form #comment').val();

            product_slug = $('.content-details-product').attr('data-product-slug');

            if (rating && comment) {
                $.ajax({
                    url: '/new_reviews_user',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'rating': rating,
                        'message': comment,
                        'product_slug': product_slug
                    },
                    success: function(data) {
                        if (data != 'unsuccess') {
                            console.log(data);
                            $('.comment-form__full .form-errors').text('')
                            $('.empty_reviews').remove();
                            $('.review_form').addClass('d-none');
                            $('.radio-rate:checked').prop('checked', false);
                            $('.review_form #comment').val('');

                            $('.user_reviews').prepend(`
                                <div class="review_block">
                                    <div class="row">
                                        <div class="review_header">
                                            <p class="mb-0">${data.review.user.first_name} <span class="f12l16 ms-2">Только что</span></p>
                                            <p class="d-flex align-items-center">${rating} <span class="star_rating"></span></p>
                                        </div>

                                        <div class="review_body mt-3">
                                            <div class="comment">
                                                <p style="color: #626262;"><strong style="color: #000">Комментарий: </strong> ${comment}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `);

                            $('.total_ratings').empty();
                            $('.total_ratings').append(`
                                <span class="product_rating f24l28 fw500">${data.product_rating}</span>
                                <span class="star_rating f28l28"></span>
                            `);

                            num_reviews = parseInt($('.count_reviews').text());
                            $('.count_reviews').text(num_reviews + 1);
                        }
                        else {
                        }
                    }
                });
            }
            else {
                $('.comment-form__full .form-errors').text('Пожалуйста, укажите обязательные поля!');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {

        //Выбор магазина
        $(document).on('change', '.selectpicker', function(){
            var selectedId = parseInt($(this).val(), 10);
            shop = product.shop_products_web.find(function(item) {
                return item.id === selectedId;
            });


            htmlVariant = ``;
            if(shop.variable=="true"){
                htmlVariant+=`<p>${languagesJs=="RUS" ? shop.variations[0].nameAttribute_ru : shop.variations[0].nameAttribute_kz}</p>`;
                htmlVariant+=`<ul>`;
                $.each(shop.variations, function( index, value ) {
                    if(index==0){
                        htmlVariant+=`<li class="active" data-key="${index}">${languagesJs=="RUS" ? value.name : value.name}</li>`;
                    }else{
                        htmlVariant+=`<li data-key="${index}">${languagesJs=="RUS" ? value.name : value.name}</li>`;
                    }
                });
                htmlVariant+=`</ul>`;
                $('.variants-product').html(htmlVariant);
                priceUpdateVariant(shop.variations[0]);
            }else{
                $('.variants-product').html('');
                priceUpdate(shop);
            }
            quantityProduct(shop);

        });

         //Выбор варианта
        $(document).on('click','.variants-product ul li',function(){
            $(this).closest('ul').find('li').each(function(index) {
                $(this).removeClass('active');
            });
            $(this).addClass('active');

            var keyVariant = $(this).data('key');
            var arrayData = shop.variations[keyVariant];

            priceUpdateVariant(arrayData);
            quantityProduct(shop,keyVariant);

        });

        function priceUpdateVariant(shopVariantData){
            var htmlPrice = ``;
            if(shopVariantData.priceDiscount>0){
                htmlPrice+=`
                    <li>
                        <div><del class="f12l16">${shopVariantData.price + ' ' + valutaJs}</del></div>
                        <div style="font-size: 16px;font-weight: 600;">${shopVariantData.priceDiscount + ' ' + valutaJs}</div>
                    </li>`;
                htmlPrice+=`<li>${languagesJs=="RUS" ? 'Артикул' : 'Артикул'}: ${product.article} </li>`;
            }else{
                htmlPrice+=`<li style="font-size: 16px;font-weight: 600;">${shopVariantData.price + ' ' + valutaJs}</li>`;
                htmlPrice+=`<li>${languagesJs=="RUS" ? 'Артикул' : 'Артикул'}: ${product.article} </li>`;
            }

            $('#priceProduct').html(htmlPrice);
        }

        function priceUpdate(shopData){
            var htmlPrice = ``;
            if(shopData.discounted_price>0){
                htmlPrice+=`
                    <li>
                        <div><del class="f12l16">${shopData.price + ' ' + valutaJs}</del></div>
                        <div style="font-size: 16px;font-weight: 600;">${shopData.discounted_price + ' ' + valutaJs}</div>
                    </li>`;
                htmlPrice+=`<li>${languagesJs=="RUS" ? 'Артикул' : 'Артикул'}: ${product.article} </li>`;
            }else{
                htmlPrice+=`<li style="font-size: 16px;font-weight: 600;">${shopData.price + ' ' + valutaJs}</li>`;
                htmlPrice+=`<li>${languagesJs=="RUS" ? 'Артикул' : 'Артикул'}: ${product.article} </li>`;
            }

            $('#priceProduct').html(htmlPrice);
        }

        //обновление количества
        function quantityProduct(shopData,key=null){
            var htmlQuantity = ``;
            var active = false;
            const notAvailable = $('#not-available');

            if(shopData.variable=="true"){
                if(key==null){
                    if(shopData.variations[0].quantity>0){
                        notAvailable.css('display', 'none');
                        active = true;
                        htmlQuantity = `<h4>Количество: </h4>
                                        <div class="quantity">
                                            <button type="button" class="quantity-right-plus btn btn-number js-plus" data-type="plus" data-field="">
                                                <span class="plus-icon"><i class="ion-ios-minus-empty"></i></span>
                                            </button>
                                            <input type="text" name="number" value="1" class="product_quantity_number js-number" disabled>
                                            <button type="button" class="quantity-left-minus btn btn-number js-minus" data-type="minus" data-field="" data-count="${shopData.variations[0].quantity}">
                                                <span class="minus-icon"><i class="ion-ios-plus-empty"></i></span>
                                            </button>
                                        </div>`;
                    }else{
                        htmlQuantity+=`<h4>Данный вариант товара отсутствует в данном магазине. </h4>`;
                        active = false;
                        notAvailable.css('display', 'block');
                    }
                }else{
                    if(shopData.variations[key].quantity>0){
                        notAvailable.css('display', 'none');
                        active = true;
                        htmlQuantity = `<h4>Количество: </h4>
                                        <div class="quantity">
                                            <button type="button" class="quantity-right-plus btn btn-number js-plus" data-type="plus" data-field="">
                                                <span class="plus-icon"><i class="ion-ios-minus-empty"></i></span>
                                            </button>
                                            <input type="text" name="number" value="1" class="product_quantity_number js-number" disabled>
                                            <button type="button" class="quantity-left-minus btn btn-number js-minus" data-type="minus" data-field="" data-count="${shopData.variations[key].quantity}">
                                                <span class="minus-icon"><i class="ion-ios-plus-empty"></i></span>
                                            </button>
                                        </div>`;
                    }else{
                        htmlQuantity+=`<h4>Данный вариант товара отсутствует в данном магазине. </h4>`;
                        active = false;
                        notAvailable.css('display', 'block');
                    }
                }
            }else{
                if(shopData.quantity>0){
                    notAvailable.css('display', 'none');
                    active = true;
                    htmlQuantity = `<h4>Количество: </h4>
                                        <div class="quantity">
                                            <button type="button" class="quantity-right-plus btn btn-number js-plus" data-type="plus" data-field="">
                                                <span class="plus-icon"><i class="ion-ios-minus-empty"></i></span>
                                            </button>
                                            <input type="text" name="number" value="1" class="product_quantity_number js-number" disabled>
                                            <button type="button" class="quantity-left-minus btn btn-number js-minus" data-type="minus" data-field="" data-count="${shopData.quantity}">
                                                <span class="minus-icon"><i class="ion-ios-plus-empty"></i></span>
                                            </button>
                                        </div>`;
                }else{
                    htmlQuantity+=`<h4>Данный товара отсутствует в данном магазине. </h4>`;
                    active = false;
                    notAvailable.css('display', 'block');
                }
            }

            $('#quantityProduct').html(htmlQuantity);

            var addToBag = `<button type="button" class="add">
                                <span class="icon icon-ecommerce-basket"></span>
                                <small class="line1"> </small>
                                <span style="right: -15%; width: 100%;">${languagesJs=="RUS" ? 'В корзину' : 'Себетке'}</span>
                            </button>
                            `;

            if(active){
                $('.add-to-bag').html(addToBag);
                $('#quantityProduct .quantity input').val(1);
            }else{
                $('.add-to-bag').html('');
            }
        }

        $(document).on('click','.add-to-bag .add',function(){

            var shopProductIdCart = shop.id;
            var variableCart = shop.variable;
            var variationsCart = null;
            var quantityCart = $('.product_quantity_number.js-number').val();
            if(variableCart=='true'){
                var keyVariant = $('.variants-product ul li.active').data('key');
                variationsCart = shop.variations[keyVariant];
            }

            // console.log(shopProductIdCart);
            addToCart(shopProductIdCart,variableCart,variationsCart,quantityCart);
        });

    });

</script>


@endpush
