<div class="prdHsId" data-product-id="{{$product->id}}"  data-product-name="{{$product->name}}">
    <div class="product-item">
        <div class="img-product">
            <div class="slider">
                <a href="{{route('site.product',['slug'=>$product->slug])}}">
                    @foreach($product->gallery as $src)
                        <img class="img-responsive slider-img col-md-12" src="{{$src}}" alt="">
                    @endforeach
                    <div class="slider-toggle"></div>
                </a>
            </div>
            <!-- @auth('web')
                <div class="favourite-btn {{$product->isFavoritedByUser() ? 'active' : ''}}">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 412.735 412.735" style="enable-background:new 0 0 512 512" xml:space="preserve" class="heart_favourite"><g>
                        <path class="icon__fill {{$product->isFavoritedByUser() ? 'active' : ''}}" d="M295.706 46.058c58.744.286 106.294 47.836 106.58 106.58 0 107.624-195.918 214.204-195.918 214.204S10.449 258.695 10.449 152.638c0-58.862 47.717-106.58 106.58-106.58a105.534 105.534 0 0 1 89.339 48.065 106.578 106.578 0 0 1 89.338-48.065z" style="" fill="" data-original=""></path>
                        <path class="icon__fill_stroke {{$product->isFavoritedByUser() ? 'active' : ''}}" d="M206.367 377.291a9.918 9.918 0 0 1-5.224-1.567C193.306 371.544 0 263.397 0 152.638 0 88.005 52.395 35.609 117.029 35.609a114.42 114.42 0 0 1 89.339 41.273C248.117 27.541 321.959 21.387 371.3 63.136a117.028 117.028 0 0 1 41.436 89.501c0 112.327-193.306 218.906-201.143 223.086a9.94 9.94 0 0 1-5.226 1.568zM117.029 56.507c-53.091 0-96.131 43.039-96.131 96.131 0 89.861 155.167 184.424 185.469 202.188 30.302-17.241 185.469-111.282 185.469-202.188.087-53.091-42.881-96.201-95.972-96.289a96.13 96.13 0 0 0-80.615 43.521c-3.557 4.905-10.418 5.998-15.323 2.44a10.968 10.968 0 0 1-2.44-2.44 94.041 94.041 0 0 0-80.457-43.363z" style="" fill="#000000" data-original="#083863" class="" opacity="1"></path></g>
                    </svg>
                </div>
            @endauth -->
            <div class="metka-product position-absolute">
                <ul>
                    @foreach($product->metkas as $metka)
                        <li>{{$metka->name_ru}}</li>

                    @endforeach
                    <li class="item-metka item-metka--in-stock">в наличии</li>
                    <!-- <li class="item-metka item-metka--low-cost">цена снижена</li>
                    <li class="item-metka item-metka--reserved">зарезервирован</li>
                    <li class="item-metka item-metka--order">под заказ</li> -->
                </ul>
            </div>
        </div>
        <div class="product-desc">
            <h4 class="product-name">
                <a href="{{route('site.product',['slug'=>$product->slug])}}">
                    {{$product->name_ru}}
                </a>
            </h4>
            <p class="product-brand"><a href="#">{{$product->brand->name_ru}}</a></p>
            <ul class="col-xs-12 p-0">
                <li class="product-desc-item col-xs-6">
                    1.5л., 150 л.с.
                </li>
                <li class="product-desc-item col-xs-6">
                    АКПП
                </li>
            </ul>
            <ul class="col-xs-12 p-0" style="margin-bottom: 20px;">
                <li class="product-desc-item col-xs-6">
                    Бензин
                </li>
                <li class="product-desc-item col-xs-6">
                    передний привод
                </li>
            </ul>
            <div class="d-flex justify-content-between align-items-center w-100" style="margin-bottom: 20px;">
                <p class="product-price">{{get_price_range($product)}}</p>
                <div class="product-credit d-flex align-items-center">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.6965 0.0234137C9.26783 -0.0765521 7.83432 0.131535 6.49301 0.633595C5.1517 1.13565 3.93388 1.91997 2.92195 2.93348C1.91003 3.94698 1.12761 5.16602 0.627648 6.50812C0.127682 7.85021 -0.0781683 9.28404 0.0240268 10.7126C0.391527 16.0067 5.06819 20.0001 10.9024 20.0001H15.8332C16.9379 19.9988 17.9969 19.5593 18.778 18.7782C19.5591 17.9971 19.9985 16.9381 19.9999 15.8334V10.2834C20.0309 7.71462 19.0891 5.22916 17.3635 3.32606C15.6378 1.42295 13.2561 0.243112 10.6965 0.0234137ZM9.99986 4.16675C10.3314 4.16675 10.6493 4.29844 10.8837 4.53286C11.1182 4.76728 11.2499 5.08523 11.2499 5.41675C11.2499 5.74827 11.1182 6.06621 10.8837 6.30063C10.6493 6.53505 10.3314 6.66675 9.99986 6.66675C9.66834 6.66675 9.3504 6.53505 9.11598 6.30063C8.88156 6.06621 8.74986 5.74827 8.74986 5.41675C8.74986 5.08523 8.88156 4.76728 9.11598 4.53286C9.3504 4.29844 9.66834 4.16675 9.99986 4.16675ZM11.6665 15.0001C11.6665 15.2211 11.5787 15.4331 11.4224 15.5893C11.2662 15.7456 11.0542 15.8334 10.8332 15.8334C10.6122 15.8334 10.4002 15.7456 10.2439 15.5893C10.0877 15.4331 9.99986 15.2211 9.99986 15.0001V10.0001H9.16653C8.94551 10.0001 8.73355 9.91228 8.57727 9.756C8.42099 9.59972 8.33319 9.38776 8.33319 9.16675C8.33319 8.94573 8.42099 8.73377 8.57727 8.57749C8.73355 8.42121 8.94551 8.33341 9.16653 8.33341H9.99986C10.4419 8.33341 10.8658 8.50901 11.1784 8.82157C11.4909 9.13413 11.6665 9.55805 11.6665 10.0001V15.0001Z" fill="#295EFF" />
                    </svg>
                    <p>в кредит от <br>
                    587 руб./мес.</p>
                </div>
            </div>

            <div class="product-controls d-flex justify-content-between align-items-center">
                <button class="button button--black reserve-button" data-product-id="{{$product->id}}">
                    Зарезервировать
                </button>

                <a href="{{route('site.product',['slug'=>$product->slug])}}">
                    Подробности
                    <svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.70711 8.70711C9.09763 8.31658 9.09763 7.68342 8.70711 7.29289L2.34315 0.928932C1.95262 0.538408 1.31946 0.538408 0.928932 0.928932C0.538408 1.31946 0.538408 1.95262 0.928932 2.34315L6.58579 8L0.928932 13.6569C0.538408 14.0474 0.538408 14.6805 0.928932 15.0711C1.31946 15.4616 1.95262 15.4616 2.34315 15.0711L8.70711 8.70711ZM7 9H8V7H7V9Z" fill="#989AAB" />
                    </svg>
                </a>
            </div>
            <!-- <ul>
                <li>
                    <span class="pe-7s-star"></span>
                    <span class="pe-7s-star"></span>
                    <span class="pe-7s-star"></span>
                    <span class="pe-7s-star"></span>
                    <span class="pe-7s-star"></span>
                </li>
                <li>5 reviews</li>
                <li>Add your rating</li>
            </ul> -->
            <!-- <span class="prosuct-price">
                <b>Цена: {{get_price_range($product)}}</b> -->
                <!-- <b>300 {{get_valuta()}}</b>
                <del>250 {{get_valuta()}}</del> -->
            <!-- </span> -->
            <!-- <span class="sk">Артикул: {{$product->article}}</span> -->
            <!-- @php
                $description = $product->description;
                $processedDescription = get_new_replase_text($description, 100);
            @endphp

            <p class="title-list">
                <span>{{str_replace('<br />', '', nl2br(e($processedDescription))) }}</span>
            </p>
         -->
            <!-- <div class="share-product">
                <h4>share: </h4>
                <ul>
                    <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    </li>
                    <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                    <li><a href="#"><i class="fa fa-tumblr" aria-hidden="true"></i></a></li>
                </ul>
            </div> -->
            <!-- <div class="icon-prd">
                <div class="add-to-bag">
                    <button type="button" class="add">
                        <span class="icon icon-ecommerce-basket"></span>
                        <small class="line1"> </small>
                        <span class="txt-bag" style="right: -15%;">add to bag</span>
                    </button>
                    <button type="button"><span class="pe-7s-like"></span></button>
                </div>
            </div> -->
        </div>
    </div>
</div>
