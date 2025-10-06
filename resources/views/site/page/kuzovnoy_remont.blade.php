@extends('site.master')

@section('styles')
    <style>
        .kyzovnoy-top {
            position: relative;
            margin-bottom: 30px;
        }

        .kyzovnoy-top .kyzovnoy-block {
            width: 100%;
            position: absolute;
            bottom: 100px;
        }

        .kyzovnoy-top .kyzovnoy-block h1 {
            color: #fff;
            font-size: 30px;
            text-align: center;
            line-height: 103%;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .kyzovnoy-top .kyzovnoy-block p {
            color: #fff;
            text-align: center;
            font-size: 16px;
            line-height: 125%;
            margin-bottom: 0;
        }

        .kyzovnoy-top img {
            object-fit: cover;
            width: 100%;
            height: auto;
            min-height: 530px;
        }

        .kyzovnoy-main .garancy {
            font-weight: 700;
            font-size: 20px;
            line-height: 167%;
            text-align: center;
            margin-top: 0;
            margin-bottom: 40px;
        }

        .kyzovnoy-main .welcome {
            font-weight: 400;
            font-size: 16px;
            line-height: 156%;
            margin-top: 0;
            margin-bottom: 30px;
        }

        .kyzovnoy-title {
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
            background-color: rgba(41, 94, 255, 0.2);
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

        .services-list {
            display: grid;
            grid-template-columns: repeat(1, minmax(320px, 450px));
            grid-auto-rows: 255px;
            gap: 15px;
            justify-content: center;

            @media (min-width: 789px) {
                grid-template-columns: repeat(2, minmax(320px, 450px));
            }

            @media (min-width: 1473px) {
               grid-template-columns: repeat(4, minmax(320px, 1fr));
            }
        }

        .services-item span {
            font-weight: 700;
            font-size: 16px;
        }

        .services-item--last {
            border-radius: 8px;
            padding: 10px;
            background-color: #295eff;
            grid-column: 1 / -1;

            @media (min-width: 789px) {
                grid-template-columns: repeat(2, minmax(320px, 450px));

                background-image: url("{{ asset('assetsSite/images/kyzovnoy-last-service-bg.svg') }}");
                background-position: right -1px bottom -1px;
                background-repeat: no-repeat;
            }

            @media (min-width: 1473px) {
                grid-column: -3 / -1;
            }
        }

        .services-item--last p {
            color: #ffffff;
            max-width: 350px;
        }

        .services-item--last p:first-child {
            font-weight: 700;
            font-size: 16px;
        }

        .services-item--last p:last-child {
            font-weight: 400;
            font-size: 14px;
        }

        .new-service {
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            background-image: linear-gradient(90deg, #295eff 0%, #193899 100%);
            margin-bottom: 30px;

            @media (min-width: 789px) {
                padding: 30px 60px;
            }

            @media (min-width: 1473px) {
                padding: 20px 60px;
            }
        }

        .new-service-wrapper {
            width: 100%;
            padding-bottom: 160px;

            background-image: url("{{ asset('assetsSite/images/kyzovnoy-new-bg.webp') }}");
            background-repeat: no-repeat;
            background-size: auto 160px;
            background-position: center bottom;

             @media (min-width: 789px) {
                background-size: auto 290px;
                padding-bottom: 290px;
            }

            @media (min-width: 1473px) {
                padding: 30px 0;
                background-size: contain;
                background-position: center right;
            }
        }

        .new-service-title {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 20px;
            text-transform: none;
            color: #ffffff;

            @media (min-width: 789px) {
                font-size: 25px;
            }

            @media (min-width: 1473px) {
                max-width: 670px;
            }
        }

        .new-service-phone {
            font-size: 20px;
            line-height: 100%;
            color: #ffffff;
            margin-top: 0;
            margin-bottom: 25px;
            display: inline-block;

            border-radius: 8px;
            padding: 10px;
            background-color: rgba(30, 30, 30, 0.2);
        }

        .new-service-phone a {
            font-weight: 700;
            color: inherit;
        }

        .new-service-desc {
            font-size: 16px;
            line-height: 162%;
            color: #ffffff;

            @media (min-width: 1473px) {
                max-width: 670px;
            }
        }

        .how-work {
            margin-bottom: 30px;
        }

        .how-work-list {
            counter-reset: item;
            margin: 0 0 20px;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;

            @media (max-width: 1677px) {
                max-width: 830px;
                margin: 0 auto;
            }
        }

        .how-work-item {
            width: 270px;
            height: 160px;
            counter-increment: item;
            background-color: rgba(41, 94, 255, 0.2);
            border-radius: 8px;
            padding: 10px 10px 30px;

            color: #000;

            position: relative;
        }

        .how-work-item:after {
            content: counter(item);
            font-weight: 700;
            font-size: 50px;
            line-height: 100%;
            color: rgba(41, 94, 255, 0.2);

            position: absolute;
            right: 10px;
            bottom: 10px;
        }

        .how-work-item h5 {
            font-weight: 700;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 5px;
        }

        .how-work-item p {
            margin-bottom: 0;
            font-size: 14px;
        }

        .kyzovnoy-faq {
            margin-bottom: 30px;
        }

        .kyzovnoy-faq-list {
            max-width: 600px;
            width: 100%;
            margin: 0 auto;

            display: flex;
            flex-direction: column;
        }

        .kyzovnoy-faq-item {
            position: relative;
            margin-bottom: 15px;
        }

        .kyzovnoy-faq-question {
            position: relative;
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            padding: 15px 30px;
            margin-bottom: 0;
            cursor: pointer;
        }

        .kyzovnoy-faq-question::after {
            content: '+';
            position: absolute;
            line-height: 20px;
            font-size: 35px;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
        }

        .kyzovnoy-faq-item.active .kyzovnoy-faq-question::after {
            content: '';
            width: 20px;
            height: 4px;
            background-color: #000;
        }

        .kyzovnoy-faq-answer {
            position: relative;
            overflow: hidden;
            max-height: 0;

            transition: 0.3s;
        }

        .kyzovnoy-faq-answer p,
        .kyzovnoy-faq-answer ul {
            padding-left: 15px;
            margin: 15px 15px 0 30px;
            border-left: 2px solid #295eff;
        }

        .kyzovnoy-faq-what {
            display: flex;
            flex-direction: column;
        }

        .kyzovnoy-faq-what-item a {
            color: inherit;
            font-weight: 700;
        }

        .partners {
            margin-bottom: 70px;
        }

        .partners-list {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .kyzovnoy-contacts {
            display: flex;
            flex-direction: column;
        
            @media (min-width: 1100px) {
                flex-direction: row;
            }
        }

        .kyzovnoy-contacts-wrapper {
            border-radius: 8px;
            padding: 15px;
            background-color: #fafafa;

            margin-bottom: 30px;

             @media (min-width: 1100px) {
                max-width: 510px;
                min-height: 400px;
            }
        }

        .kyzovnoy-contacts-head {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 15px;
        }

        .kyzovnoy-contacts-head p {
            font-weight: 700;
            font-size: 20px;
            margin: 0;
        }

        .kyzovnoy-contacts-head h3 {
            font-weight: 600;
            font-size: 18px;
            margin: 0;
            text-transform: none;
        }

        .kyzovnoy-contacts-middle {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .kyzovnoy-contacts-item {
            display: flex;
            gap: 10px;
        }

        .kyzovnoy-contacts-item p {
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

        .kyzovnoy-contacts-footer p {
            font-weight: 400;
            font-size: 12px;
            line-height: 125%;
            margin-bottom: 15px;
        }

        .kyzovnoy-contacts-footer .button {
            font-size: 14px;
            width: 100%;
        }

        .kyzovnoy-contacts-map {
            flex-grow: 1;
        }

        .kyzovnoy-contacts-map .mobile {
             @media (min-width: 789px) {
                display: none;
            }
        }

        .kyzovnoy-contacts-map .desktop {
            display: none;

             @media (min-width: 789px) {
                display: block;
            }
        }
    </style>
@endsection

@section('content')

<section class="kyzovnoy">
    <div class="kyzovnoy-top">
        <div class="kyzovnoy-block">
            <h1>
                {{ $pageconstruct->name_ru }}
            </h1>
            <p>в ГродноАвтоСервис</p>
        </div>
        <img src="{{ asset('assetsSite/images/kyzovnoy-bg.webp') }}" alt="">
    </div>
    <div class="container kyzovnoy-main">
        <p class="garancy" >25 лет опыта. Современные технологии. Гарантия качества.</p>
        <p class="welcome">Добро пожаловать в Кузовной цех ОАО «Гродноавтосервис» — один из самых современных сервисов кузовного ремонта в Гродно. Мы профессионально чиним, красим и восстанавливаем автомобили любой марки.</p>

        <section class="why-us">
            <h3 class="kyzovnoy-title">Нас выбирают</h3>
            <ul class="why-us-list">
                <li class="why-us-item">
                    <h4>За опыт</h4>
                    <p>Более 25 лет работы, только опытные мастера.</p>
                </li>
                <li class="why-us-item">
                    <h4>За точность</h4>
                    <p>Современное стапельное и сварочное оборудование, сушильная камера из Италии</p>
                </li>
                <li class="why-us-item">
                    <h4>За качество</h4>
                    <p>Используем профессиональные материалы Standox.</p>
                </li>
                <li class="why-us-item">
                    <h4>За большой склад запчастей</h4>
                    <p>В наличии оригинальные детали, заказ по разумным ценам.</p>
                </li>
                <li class="why-us-item">
                    <h4>За гарантию</h4>
                    <p>Отвечаем за свою работу - гарантия на работы до 6 месяцев.</p>
                </li>
                <li class="why-us-item">
                    <h4>За удобство</h4>
                    <p>Охраняемая стоянка вместимостью 50 автомобилей.</p>
                </li>
                <li class="why-us-item">
                    <h4>За финансовую гибкость</h4>
                    <p>Действует рассрочка через банки-партнеры.</p>
                </li>
                <li class="why-us-item">
                    <h4>За скорость</h4>
                    <p>Оперативно выполняем работы без потери качества.</p>
                </li>
            </ul>
        </section>

        <section class="services">
            <h3 class="kyzovnoy-title">Услуги кузовного ремонта</h3>
            <ul class="services-list">
                <li class="services-item  fast-service__link fs__img1">
                    <span>
                        Покраска автомобилей
                    </span>
                </li>
                <li class="services-item  fast-service__link fs__img2">
                    <span>
                        Замена стекла
                    </span>
                </li>
                <li class="services-item  fast-service__link fs__img3">
                    <span>
                        Ремонт бамперов
                    </span>
                </li>
                <li class="services-item  fast-service__link fs__img4">
                    <span>
                        Сварка алюминиевых элементов
                    </span>
                </li>
                <li class="services-item  fast-service__link fs__img5">
                    <span>
                        Полировка кузова и фар
                    </span>
                </li>
                <li class="services-item  fast-service__link fs__img6">
                    <span>
                        Удаление вмятин
                    </span>
                </li>
                <li class="services-item services-item--last">
                    <p>Кузовной ремонт любой сложности</p>
                    <p>От царапин и вмятин до серьёзных деформаций после ДТП. Восстанавливаем геометрию кузова, устраняем коррозию, подбираем краску и полируем. Работаем с любыми авто, используем современное оборудование и материалы. Гарантия качества.</p>
                </li>
            </ul>
        </section>

        <section class="new-service">
            <div class="new-service-wrapper">
                <h3 class="new-service-title">Новинка! Программа «Аварийный менеджер» — помощь при ДТП</h3>
                <p class="new-service-phone">Короткий номер: <a href="tel:7792">7792</a></p>
                <p class="new-service-desc">Задели на парковке? Попали в ДТП? Аварийный менеджер — это бесплатная помощь при оформлении ДТП, оценке ущерба и последующем ремонте автомобиля. Услуга доступна всем автовладельцам в Беларуси, вне зависимости от марки автомобиля.</p>
            </div> 
        </section>

        <section class="how-work">
            <h3 class="kyzovnoy-title">Как работает программа «Аварийный менеджер»</h3>
            <ul class="how-work-list">
                <li class="how-work-item">
                    <h5>Консультация</h5>
                    <p>Вы приходите к нам в офис. Мы разбираем обстоятельства ДТП и подготавливаем документы для страховой.</p>
                </li>
                <li class="how-work-item">
                    <h5>Оценка повреждений</h5>
                    <p>На месте работает аттестованный эксперт, который составляет акт осмотра.</p>
                </li>
                <li class="how-work-item">
                    <h5>Подбор деталей</h5>
                    <p>Мы подбираем оригинальные запчасти и материалы для ремонта.</p>
                </li>
                <li class="how-work-item">
                    <h5>Ремонт в кузовном цехе</h5>
                    <p>Выполняем все работы по регламенту. Информируем вас на каждом этапе.</p>
                </li>
                <li class="how-work-item">
                    <h5>Выдача автомобиля</h5>
                    <p>Уведомляем вас о готовности автомобиля, можно забрать его в тот же день.</p>
                </li>
            </ul>
        </section>   

        <section class="kyzovnoy-faq">
            <h3 class="kyzovnoy-title">FAQ</h3>
            <ul class="kyzovnoy-faq-list">
                <li class="kyzovnoy-faq-item">
                    <p class="kyzovnoy-faq-question">Кто может воспользоваться услугой?</p>
                    <div class="kyzovnoy-faq-answer">
                        <p>Любой житель Беларуси, владелец автомобиля.</p>
                    </div>
                </li>
                <li class="kyzovnoy-faq-item">
                    <p class="kyzovnoy-faq-question">Сколько это стоит?</p>
                    <div class="kyzovnoy-faq-answer">
                        <p>Бесплатно при выполнении ремонта у нас.</p>
                    </div>
                </li>
                <li class="kyzovnoy-faq-item">
                    <p class="kyzovnoy-faq-question">Нужно ли обслуживаться у вас заранее?</p>
                    <div class="kyzovnoy-faq-answer">
                        <p>Нет, программа открыта для всех при ремонте в нашем кузовном цехе.</p>
                    </div>
                </li>
                <li class="kyzovnoy-faq-item">
                    <p class="kyzovnoy-faq-question">Что делать при ДТП?</p>
                    <div class="kyzovnoy-faq-answer">
                        <ul class="kyzovnoy-faq-what">
                            <li class="kyzovnoy-faq-what-item">
                                1. Остановиться, включить аварийку
                            </li>
                            <li class="kyzovnoy-faq-what-item">
                                2. Поставить знак
                            </li>
                            <li class="kyzovnoy-faq-what-item">
                                3. Вызвать ГАИ (и скорую при необходимости)
                            </li>
                            <li class="kyzovnoy-faq-what-item">
                                4. Позвонить на номер <a href="tel: 7792">7792</a> и передать информацию «Аварийному менеджеру»
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </section>

        <section class="partners">
            <h3 class="kyzovnoy-title">Наши страховые партнёры</h3>
            <ul class="partners-list">
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/evroins.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/imkliva.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/belneftestrah.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/asoba.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/task.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/belgosstrah.webp') }}" alt="" />
                </li>
                <li class="partners-item">
                    <img src="{{ asset('assetsSite/images/partners/promtrans.webp') }}" alt="" />
                </li>
            </ul>
        </section>

        <section class="kyzovnoy-contacts">
            <div class="kyzovnoy-contacts-wrapper">
                <div class="kyzovnoy-contacts-head">
                    <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M29.8471 15.7357L14.9785 50.8762C14.9785 50.8853 14.9785 50.8853 14.9877 50.8853H44.5514C47.5543 50.8853 49.9913 48.4483 49.9913 45.4454V44.0398C49.9913 44.0307 49.9913 44.0307 49.9822 44.0307H34.4838C32.8865 44.0307 31.4079 43.2457 30.6138 41.977C29.9384 40.8908 29.8562 39.5765 30.3674 38.4264L36.0537 21.7598L36.1085 21.6502C36.8204 20.2081 38.4086 19.268 40.1519 19.268H49.973C49.9822 19.268 49.9822 19.268 49.9822 19.2588V13.9649C49.9822 13.9558 49.9822 13.9558 49.973 13.9558H32.7131C31.4991 13.9558 30.3765 14.6586 29.8471 15.7357Z" fill="#295EFF" />
                        <path d="M32.7127 10.1223H49.9909C50 10.1223 50 10.1223 50 10.1132V5.43994C50 2.43702 47.563 0 44.5601 0H5.43994C2.43702 0 0 2.43702 0 5.43994V45.4454C0 48.4483 2.43702 50.8854 5.43994 50.8854H10.8069C10.8069 50.8854 10.816 50.8854 10.816 50.8762L26.3691 14.1019C27.5283 11.6922 30.0201 10.1223 32.7127 10.1223Z" fill="#295EFF" />
                        <path d="M39.5855 23.3021L33.9265 39.8775L33.8809 39.9688C33.9356 40.0509 34.1364 40.197 34.4833 40.197H49.9816C49.9907 40.197 49.9908 40.197 49.9908 40.1879V23.1104C49.9908 23.1013 49.9907 23.1013 49.9816 23.1013H40.1605C39.8776 23.1013 39.6676 23.22 39.5855 23.3021Z" fill="#295EFF" />
                    </svg>
                    <div>
                        <p>ГРОДНОАВТОСЕРВИС</p>
                        <h3>Кузовной ремонт</h3>
                    </div>
                </div>
                <ul class="kyzovnoy-contacts-middle">
                    <li class="kyzovnoy-contacts-item">
                        <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                            <path d="M14.3672 20.8706C14.4688 21.0483 14.6465 21.1245 14.875 21.1245C15.0781 21.1245 15.2559 21.0483 15.3828 20.8706L17.084 18.4331C17.9219 17.2144 18.4805 16.4019 18.7598 15.9702C19.1406 15.3608 19.3945 14.853 19.5469 14.4468C19.6738 14.0405 19.75 13.5581 19.75 12.9995C19.75 12.1362 19.5215 11.3237 19.0898 10.562C18.6328 9.82568 18.0488 9.2417 17.3125 8.78467C16.5508 8.35303 15.7383 8.12451 14.875 8.12451C13.9863 8.12451 13.1738 8.35303 12.4375 8.78467C11.6758 9.2417 11.0918 9.82568 10.6602 10.562C10.2031 11.3237 10 12.1362 10 12.9995C10 13.5581 10.0508 14.0405 10.2031 14.4468C10.3301 14.853 10.584 15.3608 10.9902 15.9702C11.2441 16.4019 11.8027 17.2144 12.666 18.4331C13.3516 19.4233 13.9102 20.2358 14.3672 20.8706ZM14.875 15.0308C14.3164 15.0308 13.834 14.853 13.4277 14.4468C13.0215 14.0405 12.8438 13.5581 12.8438 12.9995C12.8438 12.4409 13.0215 11.9839 13.4277 11.5776C13.834 11.1714 14.3164 10.9683 14.875 10.9683C15.4336 10.9683 15.8906 11.1714 16.2969 11.5776C16.7031 11.9839 16.9062 12.4409 16.9062 12.9995C16.9062 13.5581 16.7031 14.0405 16.2969 14.4468C15.8906 14.853 15.4336 15.0308 14.875 15.0308Z" fill="white"/>
                        </svg>
                        <p>Пр-т Космонавтов, 68/3 (2 линия)</p>
                    </li>
                    <li class="kyzovnoy-contacts-item">
                        <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                            <path d="M20 18.187C20 18.1323 20 18.0776 19.9766 18.0229C19.9219 17.8589 19.5391 17.687 19.3828 17.6089C18.9375 17.3589 18.4844 17.1167 18.0469 16.8589C17.8438 16.7339 17.5938 16.4995 17.3516 16.4995C16.875 16.4995 16.1797 17.9136 15.7578 17.9136C15.5469 17.9136 15.2734 17.7183 15.0859 17.6089C13.6641 16.8198 12.6797 15.8354 11.8906 14.4136C11.7813 14.2261 11.5859 13.9526 11.5859 13.7417C11.5859 13.3198 13 12.6245 13 12.1479C13 11.9058 12.7656 11.6558 12.6406 11.4526C12.3828 11.0151 12.1406 10.562 11.8906 10.1167C11.8125 9.96045 11.6406 9.57764 11.4766 9.52295C11.4219 9.49951 11.3672 9.49951 11.3125 9.49951C11.0313 9.49951 10.4844 9.62451 10.2266 9.7417C9.84375 9.90576 9.59375 10.3433 9.39844 10.6948C9.14844 11.1558 9 11.6245 9 12.1479C9 12.8745 9.29688 13.5308 9.53906 14.1948C9.71094 14.6714 9.92188 15.1323 10.1875 15.562C11.0078 16.8901 12.6094 18.4917 13.9375 19.312C14.3672 19.5776 14.8281 19.7886 15.3047 19.9604C15.9688 20.2026 16.625 20.4995 17.3516 20.4995C17.875 20.4995 18.3438 20.3511 18.8047 20.1011C19.1563 19.9058 19.5938 19.6558 19.7578 19.2729C19.875 19.0151 20 18.4683 20 18.187Z" fill="white"/>
                        </svg>
                        <p>Короткий номер: 7792</p>
                    </li>
                    <li class="kyzovnoy-contacts-item">
                        <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                            <path d="M20.7461 12.9741C20.8477 12.8979 21 12.9741 21 13.1011V18.2808C21 18.9663 20.4414 19.4995 19.7812 19.4995H9.21875C8.5332 19.4995 8 18.9663 8 18.2808V13.1011C8 12.9741 8.12695 12.8979 8.22852 12.9741C8.8125 13.4312 9.54883 13.9897 12.1387 15.8687C12.6719 16.2495 13.5859 17.0874 14.5 17.0874C15.3887 17.0874 16.3281 16.2495 16.8359 15.8687C19.4258 13.9897 20.1621 13.4312 20.7461 12.9741ZM14.5 16.2495C13.8906 16.2749 13.0527 15.5132 12.6211 15.2085C9.24414 12.771 8.99023 12.5425 8.22852 11.9331C8.07617 11.8315 8 11.6538 8 11.4507V10.9683C8 10.3081 8.5332 9.74951 9.21875 9.74951H19.7812C20.4414 9.74951 21 10.3081 21 10.9683V11.4507C21 11.6538 20.8984 11.8315 20.7461 11.9331C19.9844 12.5425 19.7305 12.771 16.3535 15.2085C15.9219 15.5132 15.084 16.2749 14.5 16.2495Z" fill="white"/>
                        </svg>
                        <p>kuzov@grodnoauto.by</p>
                    </li>
                    <li class="kyzovnoy-contacts-item">
                        <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                            <path d="M20 18.187C20 18.1323 20 18.0776 19.9766 18.0229C19.9219 17.8589 19.5391 17.687 19.3828 17.6089C18.9375 17.3589 18.4844 17.1167 18.0469 16.8589C17.8438 16.7339 17.5938 16.4995 17.3516 16.4995C16.875 16.4995 16.1797 17.9136 15.7578 17.9136C15.5469 17.9136 15.2734 17.7183 15.0859 17.6089C13.6641 16.8198 12.6797 15.8354 11.8906 14.4136C11.7813 14.2261 11.5859 13.9526 11.5859 13.7417C11.5859 13.3198 13 12.6245 13 12.1479C13 11.9058 12.7656 11.6558 12.6406 11.4526C12.3828 11.0151 12.1406 10.562 11.8906 10.1167C11.8125 9.96045 11.6406 9.57764 11.4766 9.52295C11.4219 9.49951 11.3672 9.49951 11.3125 9.49951C11.0313 9.49951 10.4844 9.62451 10.2266 9.7417C9.84375 9.90576 9.59375 10.3433 9.39844 10.6948C9.14844 11.1558 9 11.6245 9 12.1479C9 12.8745 9.29688 13.5308 9.53906 14.1948C9.71094 14.6714 9.92188 15.1323 10.1875 15.562C11.0078 16.8901 12.6094 18.4917 13.9375 19.312C14.3672 19.5776 14.8281 19.7886 15.3047 19.9604C15.9688 20.2026 16.625 20.4995 17.3516 20.4995C17.875 20.4995 18.3438 20.3511 18.8047 20.1011C19.1563 19.9058 19.5938 19.6558 19.7578 19.2729C19.875 19.0151 20 18.4683 20 18.187Z" fill="white"/>
                        </svg>
                        <p>Viber:  +375 (33) 689-90-40 / <br class="viber-br" /> 
                            +375 (33) 315-45-55</p>
                    </li>
                    <li class="kyzovnoy-contacts-item">
                        <svg width="29" height="30" viewBox="0 0 29 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect y="0.499512" width="29" height="29" rx="14.5" fill="#1E1E1E"/>
                            <path d="M14.5 8.32764C17.9785 8.32764 20.7969 11.146 20.7969 14.6245C20.7969 18.103 17.9785 20.9214 14.5 20.9214C11.0215 20.9214 8.20312 18.103 8.20312 14.6245C8.20312 11.146 11.0215 8.32764 14.5 8.32764ZM16.8359 16.2749C16.8867 16.2241 16.9375 16.1226 16.9375 16.021C16.9375 15.894 16.8613 15.7925 16.7852 15.7163L15.3125 14.6245V10.9683C15.3125 10.7651 15.1094 10.562 14.9062 10.562H14.0938C13.8652 10.562 13.6875 10.7651 13.6875 10.9683V14.9292C13.6875 15.2593 13.8145 15.5386 14.0684 15.7163L15.7695 16.9858C15.8203 17.0366 15.9219 17.0874 15.998 17.0874C16.1504 17.0874 16.252 17.0112 16.3281 16.9097L16.8359 16.2749Z" fill="white"/>
                        </svg>
                        <p>Пн - Вс: 08:00 - 20:00</p>
                    </li>
                </ul>
                <div class="kyzovnoy-contacts-footer">
                    <p>Если у вас возникли вопросы или вы хотите получить консультацию, пожалуйста, свяжитесь с нами! Мы всегда рады помочь вам в вопросе кузовного ремонта и обслуживании автомобиля.</p>
                    <button class="button button--blue open-request-modal">Запросить консультацию</button>
                </div>
            </div>
            <div class="kyzovnoy-contacts-map">
                <div class="mobile">
                    <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Afa2eda1785060f3930f0ee205b592c9376f2112a960d7fc568aeacf6746d2131&amp;width=100%25&amp;height=240&amp;lang=ru_RU&amp;scroll=true"></script>
                </div>
                <div class="desktop">
                    <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Afa2eda1785060f3930f0ee205b592c9376f2112a960d7fc568aeacf6746d2131&amp;width=100%25&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
                </div>
            </div>
        </section>
    </div>
</section>

<!-- <section class="advantages">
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
    </section> -->
<!-- 
    <section class="fast-service">
        <div class="container">
            <h2 class="kyzovnoy-title">Наши услуги</h2>
            <ul class="fast-service__list">
                <li class="fast-service__item">
                    <button class="kyzovnoy fast-service__link fs__img1" href="">
                        <span class="fast-service__text" >Ремонт бамперов</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="kyzovnoy fast-service__link fs__img2" href="">
                        <span class="fast-service__text">Удаление вмятин</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="kyzovnoy fast-service__link fs__img3" href="">
                        <span class="fast-service__text">Замена стекла</span>    
                    </button>
                </li>
                <li class="fast-service__item">
                    <button class="kyzovnoy fast-service__link fs__img4" href="">
                        <span class="fast-service__text">Покраска авто</span>    
                    </button>
                </li>
            </ul>
        </div>
    </section> -->

@endsection

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const accordionItems = document.querySelectorAll('.kyzovnoy-faq-item')

        accordionItems.forEach(item => {
            const question = item.querySelector('.kyzovnoy-faq-question')
            const answer = item.querySelector('.kyzovnoy-faq-answer')

            question.addEventListener('click', () => {
                item.classList.toggle('active')

                if (item.classList.contains('active')) {
                    answer.style.maxHeight = answer.scrollHeight + 'px'
                } else {
                    answer.style.maxHeight = 0
                }
            })
        })
    })
</script>