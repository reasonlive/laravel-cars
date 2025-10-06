<style>
    .garage-list {
        display: flex;
        flex-direction: column;
        gap: 20px;

        margin-bottom: 40px;
    }

    .garage-item {
        position: relative;
        width: 100%;
        border-radius: 8px;
        background: #f4f4f4;

        padding: 10px 15px 15px;

        @media (min-width: 1200px) {
            padding: 20px 30px 30px;
        }
    }

    .garage-item-desc {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;

        margin-bottom: 20px;
    }

    .garage-item-header {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .garage-item-info {
        width: 100%;
        display: flex;
    }

    .garage-item-top {
        margin-bottom: 10px;
    }

    .garage-item-top h3 {
        font-weight: 700;
        margin: 0;

        font-size: 16px;

        @media (min-width: 530px) {
            font-size: 25px;
        }
    }

    .garage-item-top p {
        font-weight: 400;
        font-size: 12px;
        color: #000;
        margin: 0;

        @media (min-width: 530px) {
            font-size: 16px;
        }
    }

    .garage-item-middle {
        margin-bottom: 15px;
    }

    .garage-item-middle p {
        margin: 0;
        font-weight: 400;
        font-size: 12px;
        color: #000;

        @media (min-width: 530px) {
            font-size: 16px;
        }
    }

    .garage-item-middle p span {
        font-weight: 700;
        margin-left: 20px;
    }

    .garage-item-controls {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .garage-item-controls .button {
        width: 100%;
        border: none;
        font-size: 16px;
        font-weight: 400;

        @media (min-width: 480px) {
            width: 220px;
        }
    }

    .garage-item-controls .button--white:nth-child(2) {
        @media (min-width: 480px) {
            width: 195px;
        }
    }

    .garage-item-controls .garage-parts {
        display: none;
        justify-content: center;
        align-items: center;
        width: 220px;
        border-radius: 8px;
        background-color:  #d3335a;
        font-weight: 400;
        font-size: 12px;
        color: #fff;

        @media (min-width: 530px) {
            display: flex;
        }

        @media (min-width: 992px) and (max-width: 992px) {
            display:none
        }

        @media (min-width: 1200px) {
            font-size: 16px;
            width: 290px;
        }

        @media (max-width: 1572px) {
            position: absolute;
            top: 20px;
            right: 30px;
        }
    }

    .garage-item-controls .button--black {
        margin-left: auto;
        font-weight: 700;

        @media (max-width: 1572px) {
            margin-left: 0;
        }
    }
</style>

<div>
    <ul class="garage-list">
        @foreach($myAutos as $myAuto)
            <li class="garage-item">
                <div class="garage-item-desc">
                    @if(!empty($myAuto->media))
                    <img src="{{asset($myAuto->media[0])}}" width="225" alt="" />
                    @endif
                    <div class="garage-item-header">
                        <div class="garage-item-info">
                            <div>
                                <div class="garage-item-top">
                                    <h3>{{$myAuto->brand}} {{$myAuto->model}}</h3>
                                    <p>{{$myAuto->getFullName()}}</p>
                                    <p>
                                        {{$myAuto->reg_number}}
                                        {{$myAuto->year}}
                                    </p>
                                </div>
                                <div class="garage-item-middle">
                                    <p>VIN-номер: <span>{{$myAuto->vin}}</span></p>
                                </div>
                            </div>
                            <!-- Сюда в data-title тоже надо передать название машины -->
                            <div class="garage-item-images swiper-gallery-wrapper" data-title="{{$myAuto->brand}} {{$myAuto->model}}">

                                @if(!empty($myAuto->media))
                                   @foreach($myAuto->media as $img)
                                        <div class="swiper-gallery-item">
                                            <img src="{{asset($img)}}" alt="">
                                        </div>
                                    @endforeach

                                @endif
                            </div>
                        </div>
                        <ul class="garage-item-bottom">
                            <li>
                                <h4>Пробег на 00.00.0000:</h4>
                                <p>{{$myAuto->car_mile}} км</p>
                            </li>
                            <li>
                                <h4>Последний визит на СТО:</h4>
                                <p>{{$myAuto->date_view}}</p>
                            </li>
                            <li>
                                <h4>Дата замены масла:</h4>
                                <p>{{$myAuto->date_update_oil}}</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="garage-item-controls">
                    <a href="{{route('profile.garage.car', $myAuto)}}" class="button button--white">Подробнее</a>
                    @if (0)
                        <div class="garage-parts">
                            Запчасти для вашего автомобиля <br/>
                            доставлены на СТО
                        </div>
                    @endif
                    <button class="button button--black order-for-service">Записаться на СТО</button>
                </div>
            </li>
        @endforeach
    </ul>
    @include('site.profile.pages.garage.garage-about-list')
</div>
