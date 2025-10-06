@extends('site.master')

@section('styles')
    <style>
        .tehosmotr-top {
            position: relative;
            margin-bottom: 30px;
        }

        .tehosmotr-top .tehosmotr-block {
            width: 100%;
            position: absolute;
            bottom: 100px;
        }

        .tehosmotr-top .tehosmotr-block h1 {
            color: #fff;
            font-size: 30px;
            text-align: center;
            line-height: 103%;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .tehosmotr-top .tehosmotr-block p {
            color: #fff;
            text-align: center;
            font-size: 16px;
            line-height: 125%;
            margin-bottom: 0;
        }

        .tehosmotr-top img {
            object-fit: cover;
            width: 100%;
            height: auto;
            min-height: 530px;
        }

        .tehosmotr-main-text {
            font-weight: 700;
            font-size: 21px;
            line-height: 167%;
            text-align: center;
            margin-bottom: 30px;
        }

        .tehosmotr-main-desc,
        .what-service-desc {
            font-size: 16px;
            line-height: 156%;
            margin-bottom: 30px;
        }

        .tehosmotr-title {
            font-size: 25px;
            line-height: 140%;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 30px;
            text-transform: none;
            text-align: center;
        }

        .why-us {
            margin-bottom: 30px;
        }

        .why-us-list {
            display: grid;
            grid-template-columns: repeat(1, minmax(320px, 1fr));
            justify-content: center;
            gap: 15px;

            @media (min-width: 773px) {
                grid-template-columns: repeat(2, minmax(320px, 1fr));
            }

            @media (min-width: 1473px) {
                grid-template-columns: repeat(4, minmax(320px, 1fr));
            }
        }

        .why-us-item {
            border-radius: 8px;
            padding: 15px;
            background-color: rgba(243, 209, 4, 0.2);
        }

        .why-us-item h4 {
            margin-top: 0;
            margin-bottom: 15px;

            font-weight: 700;
            font-size: 16px;
            color: #1e1e1e;
        }

        .why-us-item p {
            font-size: 14px;
            line-height: 186%;
            color: #1e1e1e;

            margin-top: 0;
            margin-bottom: 0;
        }

        .what-service {
            margin-bottom: 30px;
        }

        .what-service-list {
            display: grid;
            grid-template-columns: repeat(1, minmax(320px, 450px));
            grid-auto-rows: 270px;
            gap: 15px;
            justify-content: center;

            @media (min-width: 789px) {
                grid-template-columns: repeat(2, minmax(320px, 450px));
            }

            @media (min-width: 1473px) {
               grid-template-columns: repeat(4, minmax(320px, 1fr));
            }
        }

        .what-service-item {
            width: 100%;
            background-repeat: no-repeat;
            background-position: center bottom;

            border-radius: 8px;
            padding: 20px 20px 0px 20px;
            background-color: #f4f4f4
        }

        .what-service-item:hover {
            background-color: #f3d104;
        }

        .what-service-item span {
            font-weight: 700;
            font-size: 16px;
        }

        .documents {
            margin-bottom: 30px;
            
            display: flex;
            flex-direction: column;
            gap: 30px;

            @media (min-width: 1100px) {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        .documents img {
            @media (min-width: 1100px) {
                height: 100%;
                width: 100%;
                object-fit: cover;
                border-radius: 8px;
            }
        }

        .documents-wrapper {
            @media (min-width: 1100px) {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
        }

        .documents-title {
            font-weight: 700;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .documents-desc {
            font-size: 16px;
        }

        .documents-list {
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;

            margin-bottom: 20px;

            @media (min-width: 789px) {
                display: grid;
                grid-template-columns: repeat(3, auto);
            }
        }

        .documents-item {
            border-radius: 8px;
            padding: 15px;
            background-color: rgba(243, 209, 4, 0.2);
        }

        .documents-item p {
            font-size: 16px;
            color: #1e1e1e; 
            margin: 0;
        }

        .documents-footer {
            display: flex;
            gap: 20px;
            align-items: center;

            border-radius: 8px;
            padding: 15px;
            background-color: rgba(240, 72, 64, 0.2);
        }

        .documents-footer span {
            font-size: 16px;
        }

        .documents-footer span:first-child {
            color: #f04840;
        }

        .allowance {
            margin-bottom: 30px;
        }

        .allowance-list {
            counter-reset: item;
            margin: 0 0 20px;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;

            margin-bottom: 30px;

            @media (max-width: 1677px) {
                max-width: 830px;
                margin: 0 auto 30px;
            }
        }

        .allowance-item {
            width: 270px;
            height: 110px;
            counter-increment: item;
            background-color: rgba(243, 209, 4, 0.2);
            border-radius: 8px;
            padding: 10px 10px 30px;

            color: #000;

            position: relative;
        }

        .allowance-item:after {
            content: counter(item);
            font-weight: 700;
            font-size: 50px;
            line-height: 100%;
            color:  rgba(243, 209, 4, 0.2);

            position: absolute;
            right: 10px;
            bottom: 10px;
        }
        .allowance-item p {
            margin-top: 0;
            margin-bottom: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .allowance-desc {
            font-size: 16px;
            margin: 0;
            text-align: center;
        }

        .how-pay {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;

            margin-bottom: 30px;
        }

        .how-pay img {
            margin-bottom: 30px;
        }

        .how-pay-list {
            display: flex;
            flex-direction: column;
            gap: 20px;

            @media (min-width: 789px) {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        .how-pay-item {
            @media (min-width: 789px) {
                display: flex;
                gap: 20px;
                align-items: center;
            }
        }

        .how-pay-item p {
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            padding: 15px;
            font-size: 14px;
            margin: 0;
        }

        .how-pay-item:last-child p {
            background-color: #f3d104;
        }

        .how-pay-item svg {
            display: none;

            @media (min-width: 789px) {
                display: block;
                flex-direction: row;
                flex-wrap: wrap;
            }
        }

        .tehosmotr-contacts {
            display: flex;
            flex-direction: column;
        
            @media (min-width: 1100px) {
                flex-direction: row;
            }
        }

        .tehosmotr-contacts-wrapper {
            border-radius: 8px;
            padding: 15px;
            background-color: #fafafa;

            margin-bottom: 30px;

             @media (min-width: 1100px) {
                max-width: 510px;
                min-height: 400px;

                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
        }

        .tehosmotr-contacts-head {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 15px;
        }

        .tehosmotr-contacts-head p {
            font-weight: 700;
            font-size: 20px;
            margin: 0;
        }

        .tehosmotr-contacts-head h3 {
            font-weight: 600;
            font-size: 18px;
            margin: 0;
            text-transform: none;
        }

        .tehosmotr-contacts-middle {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .tehosmotr-contacts-item {
            display: flex;
            gap: 10px;
        }

        .tehosmotr-contacts-item p {
            font-size: 14px;
            line-height: 147%;
            margin: 0;
            padding-top: 5px;
        }

        .viber-br {
            @media (min-width: 600px) {
                display: none;
            }
        }

        .tehosmotr-contacts-footer p {
            font-weight: 400;
            font-size: 12px;
            line-height: 125%;
            margin-bottom: 15px;
        }

        .tehosmotr-contacts-footer .button {
            font-size: 14px;
            width: 100%;
            background-color: #f3d104;
        }

        .tehosmotr-contacts-map {
            flex-grow: 1;
        }

        .tehosmotr-contacts-map .mobile {
             @media (min-width: 789px) {
                display: none;
            }
        }

        .tehosmotr-contacts-map .desktop {
            display: none;

             @media (min-width: 789px) {
                display: block;
            }
        }
    </style>
@endsection

@section('content')

<section class="tehosmotr">
    <div class="tehosmotr-top">
        <div class="tehosmotr-block">
            <h1>
                {{ $pageconstruct->name_ru }}
            </h1>
            <p>в ГродноАвтоСервис</p>
        </div>
        <img src="{{ asset('assetsSite/images/tehosmotr-bg.webp') }}" alt="">
    </div>
</section>

<div class="container tehosmotr-main">
    <p class="tehosmotr-main-text">Техосмотр в Гродно без&nbsp;очередей — Диагностическая станция №53</p>
    <p class="tehosmotr-main-desc">Проходите техосмотр в Гродно быстро и официально на диагностической станции №53 ОАО «Гродноавтосервис». Сертифицированное оборудование, профессиональная проверка и минимальное время ожидания. Возможна запись онлайн!</p>

    <section class="why-us">
        <h3 class="tehosmotr-title">Почему выбирают нашу станцию техосмотра в Гродно?</h3>
        <ul class="why-us-list">
            <li class="why-us-item">
                <h4>Не надо ждать</h4>
                <p>Прохождение техосмотра без очереди!</p>
            </li>
            <li class="why-us-item">
                <h4>Всё откалибровано</h4>
                <p>Только современное оборудование и опытные специалисты.</p>
            </li>
            <li class="why-us-item">
                <h4>Всё официально</h4>
                <p>Выдаём полный пакет документов.</p>
            </li>
            <li class="why-us-item">
                <h4>Удобное расположение</h4>
                <p>Нас легко найти по адресу пр. Космонавтов, 68, Гродно.</p>
            </li>
        </ul>
    </section>

    <section class="what-service">
        <h3 class="tehosmotr-title">Какие ТС обслуживаем?</h3>
        <p class="what-service-desc">В «ГродноАвтоСервис» вы можете пройти техосмотр для разных видов транспорта — от легковых авто до грузовиков и мототехники! Проводим технический осмотр для следующих категорий транспортных средств:</p>
        <ul class="what-service-list">
            <li class="what-service-item fs__img1">
                <span>Легковые автомобили (M1)</span>
            </li>
            <li class="what-service-item fs__img2">
                <span>Микроавтобусы, автобусы (M2, M3)</span>
            </li>
            <li class="what-service-item fs__img3">
                <span>Грузовые автомобили (N1, N2)</span>
            </li>
            <li class="what-service-item fs__img4">
                <span>Прицепы, мотоциклы и мопеды (O1, O2, L-категории)</span>
            </li>
        </ul>
    </section>

    <section class="fast-service tehosmotr-list">
        <div class="container">
            <h3 class="tehosmotr-title">Услуги</h3>
            <p class="what-service-desc">Если ваш автомобиль или мототехника нуждается в замене расходных материалов, мелком ремонте или регулировке — всё можно оперативно сделать на месте.</p>
            <ul class="fast-service__list">
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img1">
                        <span class="fast-service__text">Замена ремня генератора</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img2">
                        <span class="fast-service__text">Замена ремня гидроусилителя</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img3">
                        <span class="fast-service__text">Замена ремня ГРМ</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img4">
                        <span class="fast-service__text">Замена масла</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img5">
                        <span class="fast-service__text">Замена топливного фильтра</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img6">
                        <span class="fast-service__text">Замена воздушного фильтра</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img7">
                        <span class="fast-service__text">Замена охлаждающей жидкости</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img8">
                        <span class="fast-service__text">Замена жидкости гидроусилителя руля</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img9">
                        <span class="fast-service__text">Замена свечей зажигания</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img10">
                        <span class="fast-service__text">Замена шин</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img11">
                        <span class="fast-service__text">Чистка дроссельной заслонки</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="fast-service__link fs__img12">
                        <span class="fast-service__text">Чистка топливных форсунок</span>    
                    </button>
                </li>
            </ul>
        </div>
    </section>

    <section class="documents">
        <img src="{{ asset('assetsSite/images/documents-bg.webp') }}" alt="" />
        <div class="documents-wrapper">
            <h3 class="documents-title">ДОКУМЕНТЫ ДЛЯ ТЕХОСМОТРА</h3>
            <p class="documents-desc">Для прохождения техосмотра вам необходимо иметь с собой следующие документы:</p>
            <ul class="documents-list">
                <li class="documents-item">
                    <p>Водительское удостоверение</p>
                </li>
                <li class="documents-item">
                    <p>Техпаспорт (свидетельство о регистрации ТС)</p>
                </li>
                <li class="documents-item">
                    <p>Квитанция об оплате за техосмотр</p>
                </li>
            </ul>
            <div class="documents-footer">
                <span>Важно!</span>
                <span>Перед визитом подготовьте аптечку, огнетушитель и знак аварийной остановки.</span>
            </div>
        </div>
    </section>

    <section class="allowance">
        <h3 class="tehosmotr-title">Документы для получения разрешения на допуск</h3>
        <ul class="allowance-list">
            <li class="allowance-item">
                <p>Водительское удостоверение</p>
            </li>
            <li class="allowance-item">
                <p>Свидетельство о регистрации</p>
            </li>
            <li class="allowance-item">
                <p>Действующий полис ОСАГО</p>
            </li>
            <li class="allowance-item">
                <p>Диагностическая карта</p>
            </li>
            <li class="allowance-item">
                <p>Оплата госпошлины (ЕРИП)</p>
            </li>
        </ul>
        <p class="allowance-desc">Стоимость разрешения на 2025 год: 0,3 базовой величины ≈ 12,6 руб. (по курсу на 01.01.2025)</p>
    </section>

    <section class="how-pay">
        <h3 class="tehosmotr-title">Как оплатить через ЕРИП:</h3>
        <img src="{{ asset('assetsSite/images/erip.png') }}" alt="" />
        <ul class="how-pay-list">
            <li class="how-pay-item">
                <p>Войдите в ЕРИП</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Раздел Прочие платежи → Белтехосмотр</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Выберите «Разрешение (физ. лица)»</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Введите серию и номер техпаспорта</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Укажите ФИО владельца</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Оплатите по коду 4437301</p>
                <svg width="10" height="21" viewBox="0 0 10 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.33426 20.8572C1.22459 20.8578 1.11587 20.8368 1.01434 20.7953C0.912806 20.7538 0.820459 20.6927 0.742592 20.6155C0.664485 20.538 0.60249 20.4459 0.560183 20.3443C0.517876 20.2428 0.496094 20.1338 0.496094 20.0238C0.496094 19.9138 0.517876 19.8049 0.560183 19.7034C0.60249 19.6018 0.664485 19.5096 0.742592 19.4322L7.55093 12.6238C8.01909 12.1551 8.28206 11.5197 8.28206 10.8572C8.28206 10.1947 8.01909 9.55925 7.55093 9.0905L0.742592 2.28217C0.585673 2.12525 0.497516 1.91242 0.497516 1.6905C0.497516 1.46858 0.585673 1.25576 0.742592 1.09884C0.899512 0.941916 1.11234 0.85376 1.33426 0.85376C1.55618 0.85376 1.76901 0.941916 1.92593 1.09884L8.73426 7.90717C9.12229 8.29422 9.43014 8.75401 9.6402 9.26022C9.85025 9.76643 9.95837 10.3091 9.95837 10.8572C9.95837 11.4052 9.85025 11.9479 9.6402 12.4541C9.43014 12.9603 9.12229 13.4201 8.73426 13.8072L1.92593 20.6155C1.84806 20.6927 1.75571 20.7538 1.65418 20.7953C1.55265 20.8368 1.44393 20.8578 1.33426 20.8572Z" fill="black" />
                </svg>
            </li>
            <li class="how-pay-item">
                <p>Готово!</p>
            </li>
        </ul>
    </section>

    <section class="tehosmotr-contacts">
        <div class="tehosmotr-contacts-wrapper">
            <div class="tehosmotr-contacts-head">
                <svg width="50" height="52" viewBox="0 0 50 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.2029 15.578C9.31242 15.5689 9.51322 15.5233 9.66839 15.2768L18.8506 0.846867C18.8506 0.83774 18.8506 0.828613 18.8414 0.828613H5.44241C2.74982 0.828613 0.522738 2.78181 0.09375 5.35566V5.36479L8.7374 15.359C8.90169 15.5506 9.08424 15.5871 9.2029 15.578Z" fill="#F3D104" />
                    <path d="M48.3205 2.33606C48.3205 2.33606 48.3113 2.33606 48.3022 2.33606L32.6943 29.6717C31.4439 31.8531 29.1073 33.2131 26.5881 33.2131H0.00912796C5.56956e-07 33.2131 0 33.2131 0 33.2222V46.2831C0 49.2859 2.43702 51.7228 5.43993 51.7228H44.56C47.5629 51.7228 49.9999 49.2859 49.9999 46.2831V6.26984C50.009 4.71824 49.361 3.32179 48.3205 2.33606Z" fill="#F3D104" />
                    <path d="M23.4118 0.828613L12.9061 17.3304C12.1303 18.5443 10.889 19.3019 9.48337 19.4023C9.37384 19.4114 9.26431 19.4114 9.16391 19.4114C7.88607 19.4114 6.69038 18.8638 5.83241 17.8689L0.0182559 11.1422C0.00912851 11.1331 0 11.1422 0 11.1514V29.3691C0 29.3782 5.56956e-07 29.3782 0.00912796 29.3782H26.5881C27.729 29.3782 28.7969 28.7576 29.3628 27.7718L44.6512 1.00203C44.6056 0.929011 44.5965 0.910758 44.56 0.837741H23.4118V0.828613Z" fill="#F3D104" />
                </svg>
                <div>
                    <p>ГРОДНОАВТОСЕРВИС</p>
                    <h3>Техосмотр</h3>
                </div>
            </div>
            <ul class="tehosmotr-contacts-middle">
                <li class="tehosmotr-contacts-item">
                    <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                        <path d="M14.3672 20.8706C14.4688 21.0483 14.6465 21.1245 14.875 21.1245C15.0781 21.1245 15.2559 21.0483 15.3828 20.8706L17.084 18.4331C17.9219 17.2144 18.4805 16.4019 18.7598 15.9702C19.1406 15.3608 19.3945 14.853 19.5469 14.4468C19.6738 14.0405 19.75 13.5581 19.75 12.9995C19.75 12.1362 19.5215 11.3237 19.0898 10.562C18.6328 9.82568 18.0488 9.2417 17.3125 8.78467C16.5508 8.35303 15.7383 8.12451 14.875 8.12451C13.9863 8.12451 13.1738 8.35303 12.4375 8.78467C11.6758 9.2417 11.0918 9.82568 10.6602 10.562C10.2031 11.3237 10 12.1362 10 12.9995C10 13.5581 10.0508 14.0405 10.2031 14.4468C10.3301 14.853 10.584 15.3608 10.9902 15.9702C11.2441 16.4019 11.8027 17.2144 12.666 18.4331C13.3516 19.4233 13.9102 20.2358 14.3672 20.8706ZM14.875 15.0308C14.3164 15.0308 13.834 14.853 13.4277 14.4468C13.0215 14.0405 12.8438 13.5581 12.8438 12.9995C12.8438 12.4409 13.0215 11.9839 13.4277 11.5776C13.834 11.1714 14.3164 10.9683 14.875 10.9683C15.4336 10.9683 15.8906 11.1714 16.2969 11.5776C16.7031 11.9839 16.9062 12.4409 16.9062 12.9995C16.9062 13.5581 16.7031 14.0405 16.2969 14.4468C15.8906 14.853 15.4336 15.0308 14.875 15.0308Z" fill="white"/>
                    </svg>
                    <p>Пр-т Космонавтов, 68 (4 линия)</p>
                </li>
                <li class="tehosmotr-contacts-item">
                    <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                        <path d="M20 18.187C20 18.1323 20 18.0776 19.9766 18.0229C19.9219 17.8589 19.5391 17.687 19.3828 17.6089C18.9375 17.3589 18.4844 17.1167 18.0469 16.8589C17.8438 16.7339 17.5938 16.4995 17.3516 16.4995C16.875 16.4995 16.1797 17.9136 15.7578 17.9136C15.5469 17.9136 15.2734 17.7183 15.0859 17.6089C13.6641 16.8198 12.6797 15.8354 11.8906 14.4136C11.7813 14.2261 11.5859 13.9526 11.5859 13.7417C11.5859 13.3198 13 12.6245 13 12.1479C13 11.9058 12.7656 11.6558 12.6406 11.4526C12.3828 11.0151 12.1406 10.562 11.8906 10.1167C11.8125 9.96045 11.6406 9.57764 11.4766 9.52295C11.4219 9.49951 11.3672 9.49951 11.3125 9.49951C11.0313 9.49951 10.4844 9.62451 10.2266 9.7417C9.84375 9.90576 9.59375 10.3433 9.39844 10.6948C9.14844 11.1558 9 11.6245 9 12.1479C9 12.8745 9.29688 13.5308 9.53906 14.1948C9.71094 14.6714 9.92188 15.1323 10.1875 15.562C11.0078 16.8901 12.6094 18.4917 13.9375 19.312C14.3672 19.5776 14.8281 19.7886 15.3047 19.9604C15.9688 20.2026 16.625 20.4995 17.3516 20.4995C17.875 20.4995 18.3438 20.3511 18.8047 20.1011C19.1563 19.9058 19.5938 19.6558 19.7578 19.2729C19.875 19.0151 20 18.4683 20 18.187Z" fill="white"/>
                    </svg>
                    <p>+375 (29) 288-84-18</p>
                </li>
                <li class="tehosmotr-contacts-item">
                    <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                        <path d="M20.7461 12.9741C20.8477 12.8979 21 12.9741 21 13.1011V18.2808C21 18.9663 20.4414 19.4995 19.7812 19.4995H9.21875C8.5332 19.4995 8 18.9663 8 18.2808V13.1011C8 12.9741 8.12695 12.8979 8.22852 12.9741C8.8125 13.4312 9.54883 13.9897 12.1387 15.8687C12.6719 16.2495 13.5859 17.0874 14.5 17.0874C15.3887 17.0874 16.3281 16.2495 16.8359 15.8687C19.4258 13.9897 20.1621 13.4312 20.7461 12.9741ZM14.5 16.2495C13.8906 16.2749 13.0527 15.5132 12.6211 15.2085C9.24414 12.771 8.99023 12.5425 8.22852 11.9331C8.07617 11.8315 8 11.6538 8 11.4507V10.9683C8 10.3081 8.5332 9.74951 9.21875 9.74951H19.7812C20.4414 9.74951 21 10.3081 21 10.9683V11.4507C21 11.6538 20.8984 11.8315 20.7461 11.9331C19.9844 12.5425 19.7305 12.771 16.3535 15.2085C15.9219 15.5132 15.084 16.2749 14.5 16.2495Z" fill="white"/>
                    </svg>
                    <p>m.lobanov@grodnoauto.by</p>
                </li>
                <li class="tehosmotr-contacts-item">
                    <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                        <path d="M14.5 8.32764C17.9785 8.32764 20.7969 11.146 20.7969 14.6245C20.7969 18.103 17.9785 20.9214 14.5 20.9214C11.0215 20.9214 8.20312 18.103 8.20312 14.6245C8.20312 11.146 11.0215 8.32764 14.5 8.32764ZM16.8359 16.2749C16.8867 16.2241 16.9375 16.1226 16.9375 16.021C16.9375 15.894 16.8613 15.7925 16.7852 15.7163L15.3125 14.6245V10.9683C15.3125 10.7651 15.1094 10.562 14.9062 10.562H14.0938C13.8652 10.562 13.6875 10.7651 13.6875 10.9683V14.9292C13.6875 15.2593 13.8145 15.5386 14.0684 15.7163L15.7695 16.9858C15.8203 17.0366 15.9219 17.0874 15.998 17.0874C16.1504 17.0874 16.252 17.0112 16.3281 16.9097L16.8359 16.2749Z" fill="white"/>
                    </svg>
                    <p>Пн - Пт: 08:00 - 19:00 (обед 13:00-14:00) <br /> 
                        СБ: 08:00 - 16:00 (обед 12:00-13:00) </p>
                </li>
            </ul>
            <div class="tehosmotr-contacts-footer">
                <p>Запишитесь на техосмотр онлайн!.</p>
                <button class="button order-for-service">Записаться</button>
            </div>
        </div>
        <div class="tehosmotr-contacts-map">
            <div class="mobile">
                <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Afa2eda1785060f3930f0ee205b592c9376f2112a960d7fc568aeacf6746d2131&amp;width=100%25&amp;height=240&amp;lang=ru_RU&amp;scroll=true"></script>
            </div>
            <div class="desktop">
                <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Afa2eda1785060f3930f0ee205b592c9376f2112a960d7fc568aeacf6746d2131&amp;width=100%25&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
            </div>
        </div>
    </section>
</div>



@endsection