<style>
    .garage-item-wrapper {
        position: relative;
    }

    .back-to-garage {
        font-weight: 400;
        font-size: 20px;
        color: #000;

        display: flex;
        align-items: center;
        gap: 10px;

        position: absolute;
        right: 0;
        top: -50px;
    }

    .back-to-garage:hover {
        color: #000;
    }

    .back-to-garage span {
        display: none;

        @media (min-width: 1200px) {
            display: block;
        }
    }

    .garage-card-wrapper .garage-parts {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 330px;
        border-radius: 8px;
        background-color:  #d3335a;
        font-weight: 400;
        font-size: 12px;
        color: #fff;
        min-height: 50px;

        @media (min-width: 1200px) {
            font-size: 16px;
            width: 440px;
        }
    }

    .garage-card-desc {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
    }

    .garage-card-desc .garage-item-images {
        order: 2;

        @media (min-width: 1701px) {
            order: 3;
        }
    }

    .garage-card-desc .garage-item-bottom {
        order: 3;

        @media (min-width: 1701px) {
            order: 2;
        }
    }

    .garage-card-desc .garage-item-bottom li:last-child {
        display: block;
    }

    .garage-card-details {
        width: 100%;
        border-radius: 8px;
        padding: 20px;
        background-color: #f4f4f4;

        margin-bottom: 20px;
    }

    .garage-card-details h3 {
        margin-top: 0;
        margin-bottom: 15px;
        font-weight: 700;
        font-size: 20px;
        text-transform: none;
    }

    .garage-card-details-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;

        @media (min-width: 1573px) {
            flex-wrap: nowrap;
        }
    }

    .garage-card-spec {
        margin-bottom: 0;
        display: flex;
        flex-direction: column;
        width: 100%;

        @media (min-width: 1573px) {
            max-width: 670px;
        }
    }

    .garage-card-spec-item {
        display: flex;
        justify-content: space-between;
        align-items: center;

        width: 100%;
        min-height: 50px;
        padding: 0 20px;
    }

    .garage-card-spec-item:nth-child(odd) {
        background-color: #fff;
    }

    .garage-card-spec-item p {
        color: #000;
        margin: 0;
        font-size: 16px;

        @media (min-width: 1200px) {
            font-size: 20px;
        }
    }

    .garage-card-spec-name {
        font-weight: 700;
        min-width: 30%;
    }

    .garage-card-spec-desc {
        font-weight: 400;
        min-width: 60%;
        text-align: right;
    }

    .garage-card-info {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 30px;

        @media (min-width: 1573px) {
            max-width: 590px;
        }
    }

    .garage-card-info-list {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .garage-card-info-item {
        display: flex;
        flex-wrap: wrap;
    }

    .garage-card-info-item p {
        font-weight: 400;
        font-size: 20px;
    }

    .garage-card-info-list .garage-card-info-name {
        color: #000;
        min-width: 140px;
    }

    .garage-card-info-list .garage-card-info-desc {
        color: #000;
        font-weight: 700;
    }

    .garage-card-info-desc.garage-card-info-desc-text {
        font-weight: 400;
    }

    .garage-card-controls {
        margin-top: auto;
        align-self: flex-end;

        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .garage-card-controls .button {
        font-size: 16px;
        font-weight: 400;
        border: 1px solid #989aab;
        padding: 0 15px;

        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .garage-card-history-head {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .garage-card-history h3 {
        margin-top: 0;
        text-transform: none;
        font-size: 20px;
        font-weight: 700;
    }

    .garage-card-history .order-for-service {
        width: 260px;
        font-size: 16px;
    }

    .garage-card-history ul {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
    }

    .garage-card-history-item {
        border-radius: 8px;
        padding: 20px;
        background-color: #f4f4f4;
    }

    .garage-card-history-item-head {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .garage-card-history-item-head p {
        font-weight: 700;
        font-size: 20px;
        color: #1e1e1e;
        margin: 0;
    }

    .garage-card-history-item-address {
        font-weight: 400;
        font-size: 20px;
        color: #1e1e1e;
    }

    .garage-card-history-item .button {
        width: 100%;
    }
</style>
<style>
    .garage-item-images {
        display: flex;
        gap: 7px;
        margin-left: auto;
        cursor: pointer;
    }

    .garage-item-images div {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        min-width: 96px;
        max-width: 96px;
        height: 96px;
    }

    .garage-item-images div.last-visible::after {
        content: attr(data-value);
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(30, 30, 30, 0.6);

        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 400;
        font-size: 16px;
        color: #fff;
    }

    .garage-item-images img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .garage-item-bottom {
        display: flex;
        gap: 30px;
    }

    .garage-item-bottom li:last-child {
        display: none;
        @media (min-width: 480px) {
            display: block;
        }
    }

    .garage-item-bottom h4 {
        font-weight: 700;
        font-size: 16px;
        margin-top: 0;
        margin-bottom: 5px;
    }

    .garage-item-bottom p {
        font-weight: 400;
        font-size: 16px;
        margin: 0;
        color: #000;
    }

    .title-card {
        padding-right: 40px;

        @media (min-width: 1200px) {
            padding-right: 220px;
        }
    }


    .garage-modal {
        position: fixed;
        z-index: 1000;
        top: 0;
        left: 0;
        width: 100dvw;
        height: 100dvh;
        background-color: rgba(30, 30, 30, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .garage-header-wrapper {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .garage-header-wrapper .button {
        height: 40px;
        width: 200px;
        font-size: 16px;
    }
</style>
<div class="garage-card-wrapper">
    <a class="back-to-garage" href="#">
        <span>Вернуться в гараж</span>
        <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.31325 10.3185L5.67782 5.95463C5.89004 5.7497 6.17426 5.6363 6.46928 5.63887C6.7643 5.64143 7.04651 5.75975 7.25512 5.96833C7.46374 6.17691 7.58208 6.45908 7.58464 6.75405C7.5872 7.04902 7.47379 7.3332 7.26883 7.54537L2.90425 11.9093C2.77458 12.0415 2.66126 12.1888 2.5667 12.348C2.58358 12.348 2.59708 12.339 2.61396 12.339L20.2613 12.375C20.5597 12.375 20.8459 12.4935 21.0569 12.7045C21.2679 12.9155 21.3865 13.2016 21.3865 13.5C21.3865 13.7984 21.2679 14.0845 21.0569 14.2955C20.8459 14.5065 20.5597 14.625 20.2613 14.625L2.62071 14.589C2.5892 14.589 2.56332 14.5732 2.53294 14.571C2.63275 14.7613 2.75931 14.9363 2.90876 15.0907L7.27333 19.4546C7.3808 19.5584 7.46652 19.6825 7.52549 19.8198C7.58446 19.9571 7.6155 20.1047 7.61679 20.254C7.61809 20.4034 7.58962 20.5516 7.53305 20.6898C7.47647 20.8281 7.39292 20.9537 7.28728 21.0593C7.18163 21.1649 7.056 21.2485 6.91772 21.3051C6.77944 21.3616 6.63128 21.3901 6.48188 21.3888C6.33248 21.3875 6.18483 21.3564 6.04755 21.2975C5.91028 21.2385 5.78612 21.1528 5.68233 21.0454L1.31775 16.6815C0.473994 15.8376 0 14.6932 0 13.5C0 12.3068 0.473994 11.1624 1.31775 10.3185H1.31325Z" fill="black" />
            <path d="M19.1237 24.75H21.3741C22.2693 24.75 23.1279 24.3944 23.761 23.7615C24.394 23.1286 24.7496 22.2701 24.7496 21.375V5.625C24.7496 4.72989 24.394 3.87145 23.761 3.23851C23.1279 2.60558 22.2693 2.25 21.3741 2.25H19.1237C18.8253 2.25 18.5391 2.13147 18.3281 1.9205C18.1171 1.70952 17.9986 1.42337 17.9986 1.125C17.9986 0.826631 18.1171 0.540483 18.3281 0.329505C18.5391 0.118526 18.8253 0 19.1237 0H21.3741C22.8656 0.00178634 24.2956 0.594992 25.3502 1.6495C26.4049 2.704 26.9982 4.13371 27 5.625V21.375C26.9982 22.8663 26.4049 24.296 25.3502 25.3505C24.2956 26.405 22.8656 26.9982 21.3741 27H19.1237C18.8253 27 18.5391 26.8815 18.3281 26.6705C18.1171 26.4595 17.9986 26.1734 17.9986 25.875C17.9986 25.5766 18.1171 25.2905 18.3281 25.0795C18.5391 24.8685 18.8253 24.75 19.1237 24.75Z" fill="black" />
        </svg>
    </a>

    <div class="garage-card">
        <div class="garage-card-desc">
            @if(!empty($userAuto->media))
                <img src="{{asset($userAuto->media[0])}}" width="225" alt="" />
            @endif
            <ul class="garage-item-bottom">
                <li>
                    <h4>Пробег на {{$userAuto->date_view}}:</h4>
                    <p>{{$userAuto->car_mile}} км</p>
                </li>
                <li>
                    <h4>Последний визит на СТО:</h4>
                    <p>{{$userAuto->updated_at}}</p>
                </li>
                <li>
                    <h4>Дата замены масла:</h4>
                    <p>{{$userAuto->date_update_oil}}</p>
                </li>
            </ul>
            <!-- Сюда в data-title тоже надо передать название машины -->
            <div class="garage-item-images swiper-gallery-wrapper" data-title="{{$userAuto->brand}} {{$userAuto->model}}">
                @if(!empty($userAuto->data['images']))
                    @foreach(json_decode($userAuto->data['images'], true) as $img)
                        <div class="swiper-gallery-item">
                            <img src="{{$img}}" alt="">
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
        <div style="margin-bottom: 30px;">

            <div class="garage-parts">
                Запчасти для вашего автомобиля доставлены на СТО
            </div>

        </div>
    </div>

    <div class="garage-card-details">
        <h3>Детали</h3>
        <div class="garage-card-details-wrapper d-flex">
            <ul class="garage-card-spec">
                @if ($userAuto->type_kuzov)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Тип кузова</p>
                        <p class="garage-card-spec-desc">{{$userAuto->getBodyType()}}</p>
                    </li>
                @endif

                @if ($userAuto->color)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Цвет</p>
                        <p class="garage-card-spec-desc">{{$userAuto->color}}</p>
                    </li>
                @endif

                @if ($userAuto->privod)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Привод</p>
                        <p class="garage-card-spec-desc">{{$userAuto->privod}}</p>
                    </li>
                @endif

                @if ($userAuto->kpp)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Коробка передач</p>
                        <p class="garage-card-spec-desc">{{$userAuto->getKpp()}}</p>
                    </li>
                @endif

                @if ($userAuto->engine_name)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Наименование двигателя</p>
                        <p class="garage-card-spec-desc">{{$userAuto->engine_name}}</p>
                    </li>
                @endif

                @if ($userAuto->engine_type)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Тип двигателя</p>
                        <p class="garage-card-spec-desc">{{$userAuto->getEngineType()}}</p>
                    </li>
                @endif

                @if ($userAuto->engine_power)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Мощность двигателя</p>
                        <p class="garage-card-spec-desc">{{$userAuto->engine_power}}л.с.</p>
                    </li>
                @endif

                @if ($userAuto->engine_vol)
                    <li class="garage-card-spec-item">
                        <p class="garage-card-spec-name">Объем двигателя</p>
                        <p class="garage-card-spec-desc">{{$userAuto->engine_vol}}L</p>
                    </li>
                @endif
            </ul>
            <div class="garage-card-info">
                <ul class="garage-card-info-list">
                    <li class="garage-card-info-item">
                        <p class="garage-card-info-name">VIN-номер:</p>
                        <p class="garage-card-info-desc">{{$userAuto->vin}}</p>
                    </li>
                    <li class="garage-card-info-item">
                        <p class="garage-card-info-name">Техосмотр:</p>
                        <p class="garage-card-info-desc">пройден, 00.00.0000</p>
                    </li>
                    <li class="garage-card-info-item">
                        <p class="garage-card-info-name">Описание:</p>
                        <p class="garage-card-info-desc garage-card-info-desc-text">
                            {{$userAuto->description}}
                        </p>
                    </li>
                </ul>
                <div class="garage-card-controls">
                    <button class="button button--white">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.5467 0.774999L5.38666 10.935C4.99862 11.3209 4.69098 11.78 4.48156 12.2857C4.27215 12.7913 4.16512 13.3335 4.16666 13.8808V15C4.16666 15.221 4.25446 15.433 4.41074 15.5892C4.56702 15.7455 4.77898 15.8333 5 15.8333H6.11916C6.66646 15.8349 7.20864 15.7278 7.71429 15.5184C8.21995 15.309 8.67904 15.0014 9.06499 14.6133L19.225 4.45333C19.712 3.96514 19.9855 3.30373 19.9855 2.61416C19.9855 1.9246 19.712 1.26319 19.225 0.774999C18.7297 0.301578 18.071 0.0373744 17.3858 0.0373744C16.7007 0.0373744 16.0419 0.301578 15.5467 0.774999ZM18.0467 3.275L7.88666 13.435C7.41677 13.902 6.78167 14.1649 6.11916 14.1667H5.83333V13.8808C5.83507 13.2183 6.09797 12.5832 6.565 12.1133L16.725 1.95333C16.903 1.78329 17.1397 1.68841 17.3858 1.68841C17.632 1.68841 17.8687 1.78329 18.0467 1.95333C18.2216 2.12876 18.3199 2.36641 18.3199 2.61416C18.3199 2.86192 18.2216 3.09957 18.0467 3.275Z" fill="black" />
                            <path d="M19.1667 7.48249C18.9456 7.48249 18.7337 7.57029 18.5774 7.72657C18.4211 7.88285 18.3333 8.09481 18.3333 8.31583V12.5H15C14.337 12.5 13.7011 12.7634 13.2322 13.2322C12.7634 13.7011 12.5 14.3369 12.5 15V18.3333H4.16666C3.50362 18.3333 2.86774 18.0699 2.3989 17.6011C1.93006 17.1322 1.66667 16.4964 1.66667 15.8333V4.16666C1.66667 3.50362 1.93006 2.86774 2.3989 2.3989C2.86774 1.93006 3.50362 1.66667 4.16666 1.66667H11.7017C11.9227 1.66667 12.1346 1.57887 12.2909 1.42259C12.4472 1.26631 12.535 1.05435 12.535 0.833333C12.535 0.612319 12.4472 0.400358 12.2909 0.244077C12.1346 0.0877973 11.9227 0 11.7017 0H4.16666C3.062 0.00132321 2.00296 0.440735 1.22185 1.22185C0.440735 2.00296 0.00132321 3.062 0 4.16666V15.8333C0.00132321 16.938 0.440735 17.997 1.22185 18.7781C2.00296 19.5592 3.062 19.9987 4.16666 20H13.6192C14.1666 20.0015 14.7089 19.8945 15.2147 19.6851C15.7205 19.4757 16.1797 19.1681 16.5658 18.78L18.7792 16.565C19.1673 16.179 19.475 15.72 19.6846 15.2143C19.8941 14.7087 20.0013 14.1665 20 13.6192V8.31583C20 8.09481 19.9122 7.88285 19.7559 7.72657C19.5996 7.57029 19.3877 7.48249 19.1667 7.48249ZM15.3875 17.6017C15.0525 17.9358 14.6289 18.1672 14.1667 18.2683V15C14.1667 14.779 14.2545 14.567 14.4107 14.4107C14.567 14.2545 14.779 14.1667 15 14.1667H18.2708C18.1677 14.6279 17.9367 15.0508 17.6042 15.3867L15.3875 17.6017Z" fill="black" />
                        </svg>
                        Редактировать описание
                    </button>
                    <button class="button button--white">
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.2 3.5999H12.72C12.5343 2.69703 12.0431 1.88578 11.329 1.30288C10.6149 0.719974 9.72176 0.401066 8.8 0.399902H7.2C6.27824 0.401066 5.38505 0.719974 4.671 1.30288C3.95694 1.88578 3.46568 2.69703 3.28 3.5999H0.8C0.587827 3.5999 0.384344 3.68419 0.234315 3.83422C0.0842854 3.98425 0 4.18773 0 4.3999C0 4.61208 0.0842854 4.81556 0.234315 4.96559C0.384344 5.11562 0.587827 5.1999 0.8 5.1999H1.6V15.5999C1.60127 16.6604 2.02311 17.6771 2.77298 18.4269C3.52285 19.1768 4.53952 19.5986 5.6 19.5999H10.4C11.4605 19.5986 12.4772 19.1768 13.227 18.4269C13.9769 17.6771 14.3987 16.6604 14.4 15.5999V5.1999H15.2C15.4122 5.1999 15.6157 5.11562 15.7657 4.96559C15.9157 4.81556 16 4.61208 16 4.3999C16 4.18773 15.9157 3.98425 15.7657 3.83422C15.6157 3.68419 15.4122 3.5999 15.2 3.5999ZM7.2 1.9999H8.8C9.29622 2.00051 9.7801 2.1546 10.1853 2.44106C10.5905 2.72751 10.8971 3.1323 11.0632 3.5999H4.9368C5.10287 3.1323 5.40952 2.72751 5.81471 2.44106C6.2199 2.1546 6.70378 2.00051 7.2 1.9999ZM12.8 15.5999C12.8 16.2364 12.5471 16.8469 12.0971 17.297C11.647 17.747 11.0365 17.9999 10.4 17.9999H5.6C4.96348 17.9999 4.35303 17.747 3.90294 17.297C3.45286 16.8469 3.2 16.2364 3.2 15.5999V5.1999H12.8V15.5999Z" fill="black" />
                            <path d="M6.4 14.7999C6.61217 14.7999 6.81566 14.7156 6.96569 14.5656C7.11571 14.4156 7.2 14.2121 7.2 13.9999V9.1999C7.2 8.98773 7.11571 8.78425 6.96569 8.63422C6.81566 8.48419 6.61217 8.3999 6.4 8.3999C6.18783 8.3999 5.98434 8.48419 5.83431 8.63422C5.68429 8.78425 5.6 8.98773 5.6 9.1999V13.9999C5.6 14.2121 5.68429 14.4156 5.83431 14.5656C5.98434 14.7156 6.18783 14.7999 6.4 14.7999Z" fill="black" />
                            <path d="M9.6 14.7999C9.81217 14.7999 10.0157 14.7156 10.1657 14.5656C10.3157 14.4156 10.4 14.2121 10.4 13.9999V9.1999C10.4 8.98773 10.3157 8.78425 10.1657 8.63422C10.0157 8.48419 9.81217 8.3999 9.6 8.3999C9.38783 8.3999 9.18434 8.48419 9.03431 8.63422C8.88429 8.78425 8.8 8.98773 8.8 9.1999V13.9999C8.8 14.2121 8.88429 14.4156 9.03431 14.5656C9.18434 14.7156 9.38783 14.7999 9.6 14.7999Z" fill="black" />
                        </svg>
                        Запрос на удаление
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="garage-card-history">
        <button class="button button--black order-for-service">Записаться на СТО</button>
        <div class="card mt-5">
            <h3 class="title-card">История ремонта</h3>
            <table class="table table-responsive">
                <thead>
                <tr>
                    <th>Дата</th>
                    <th>СТО</th>
                    <th>Причина обращения</th>
                    <th>Выполненные работы</th>
                    <th>Рекомендации</th>
                    <th>Заказ</th>
                    <th>Цена</th>
                </tr>
                </thead>
                <tbody id="repairHistory">

                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    (async () => {
       const response = await fetch('https://avto.mediakit.by/service/1c/car/history?vin=' + '{{$userAuto->vin}}');
       const  repairHistoryData = await response.json();

       if (repairHistoryData.data !== null) {
           let html = '';
            //data_order, type_order, request_order, completed/recommended_works, file, cost
            for (let item of repairHistoryData.data) {
                html += '<tr>';
                html += `<td>${item.date_order}</td>`;
                html += `<td>${item.type_order}</td>`;
                html += `<td>${item.request_order}</td>`;
                html += `<td>${item.completed_works}</td>`;
                html += `<td>${item.recommended_works}</td>`;
                html += `<td><a href='/uploads/import/${item.file}'>скачать</a></td>`;
                html += `<td>${item.cost} руб.</td>`;
                html += '</tr>';
            }

            document.getElementById('repairHistory').innerHTML = html;
       }
       else {
           document.getElementById('repairHistory').innerHTML = '';
       }

    })()
</script>
