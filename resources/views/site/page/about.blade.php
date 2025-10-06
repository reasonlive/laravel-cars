@extends('site.master')
@section('styles')
    <style>
        .about-us-title {
            font-weight: 700;
            font-size: 40px;
            text-align: center;
            margin: 20px 0;
        }
        
        .about-us-desc {
            max-width: 80dvw;
            margin: 0 auto 20px;
            font-weight: 400;
            font-size: 16px;
            text-align: center;
            color: #000;
        }

        .about-us-banner {
            margin: 0 auto 20px;
            width: 90dvw;
            height: 25dvw;
            max-height: 500px;
        }

        .about-us-banner img {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            object-fit: cover;
            object-position: bottom;
        }

        .about-us-list {
            width: 90dvw;
            margin: 0 auto;
        }

        .about-us-item {
            display: flex;
            flex-direction: column;
            gap: 2dvw;
            margin-bottom: 20px;

            @media (min-width: 993px) {
                flex-direction: row;
            }
        }

        .about-us-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            object-position: bottom;
            margin-bottom: 10px;

            @media (min-width: 993px) {
                width: 44dvw;
                margin-bottom: 0;
            }
        }

        .about-us-item div {
            width: 100%;

            @media (min-width: 993px) {
                width: 44dvw;
            }
        }

        .about-us-item div h3 {
            font-weight: 700;
            font-size: 20px;
            color: #000;
            margin-top: 0;
            margin-bottom: 20px;
            line-height: 150%;
        }
        
        .about-us-item div p {
            font-weight: 400;
            font-size: 16px;
            color: #000;
            margin: 0;
        }

        .about-us-item:nth-child(even) img {
            order: 0;

            @media (min-width: 993px) {
                order: 1;
            }
        }

        .about-us .form-order {
            width: 95dvw;
            margin-top: 50px;

            @media (min-width: 992px) {
                width: 90dvw;
            }
        }

        .about-us-bottom {
            width: 90dvw;
            margin: 0 auto 50px;
        }

        .about-us-list-bottom {
            display: flex;
            gap: 10px;
            flex-direction: column;
            align-items: center;

            @media (min-width: 992px) {
                flex-direction: row;
            }
        }

        .about-us-item-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;

            @media (min-width: 992px) {
                align-items: flex-start;
            }
        }

        .about-us-item-bottom img {
            max-height: 320px;

            @media (min-width: 992px) {
                max-height: none;
            }
        }

        .about-us-item-bottom div {
            max-width: 480px;

            @media (min-width: 992px) {
                max-width: none;
            }
        }

        .about-us-item-bottom div h3 {
            font-weight: 700;
            font-size: 20px;
            color: #000;
            line-height: 150%;
        }

        .about-us-item-bottom div p {
            font-weight: 400;
            font-size: 16px;
            color: #000;
        }

        .about-us-new-car {
            background-color: #f4f4f4;
            padding-bottom: 40px;
            margin-bottom: 80px;
        }

        .about-us-new-car-inner {
            width: 90dvw;
            margin: 0 auto;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;

            @media (min-width: 992px) {
                flex-direction: row;
            }
        }

        .about-us-new-car-inner img {
            width: 100%;
            max-width: 540px;

            @media (min-width: 992px) {
                width: 60dvw;
                max-width: none;
            }
        }

        .about-us-new-car-block {
            max-width: 540px;
        }

        .about-us-new-car-block h3 {
            font-weight: 700;
            font-size: 30px;
            text-transform: none;
        }

        .about-us-new-car-block p {
            font-size: 16px;
            color: #000;
        }

        .about-us-new-car-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .about-us-new-car-list li {
            min-height: 40px;
            min-width: 100px;
            border: 1px solid #989aab;
            border-radius: 8px;
            background-color: #fff;
        }

        
        .about-us-new-car-list li a {
            font-weight: 700;
            font-size: 20px;
            color: #000;
            width: 100%;
            height: 100%;

            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection

@section('content')

<section class="about-us">
    <h1 class="about-us-title">ГродноАвто Сервис</h1>
    <p class="about-us-desc">HAVAL F7 получил новый эффектный дизайн, который выделяет его в городском трафике. Плавные линии кузова, светодиодная полоса между передними фарами, выдвижные ручки открытия дверей, двухцветные диски и антенна в форме плавника придают автомобилю футуристичности, а также воплощают в себе дизайнерские решения, присущие моделям высокого класса. Кузов нового HAVAL F7 доступен в 4-х цветах.</p>
    <div class="about-us-banner">
        <img src="https://haval.by/storage/news/november%202023/photo_2023-11-03_16-11-12.jpg" alt="">
    </div>
    <ul class="about-us-list">
        <li class="about-us-item">
            <img src="https://avatars.mds.yandex.net/get-altay/12800836/2a0000018f99a72cf6d11d7b27bd111bfd00/XXXL" alt="">
            <div>
                <h3>ГОЛОСОВОЙ ПОМОЩНИК HAVAL - ВЗАИМОДЕЙСТВИЕ С АВТОМОБИЛЕМ НА НОВОМ УРОВНЕ</h3>
                <p>
                    Впервые модель бренда HAVAL оснащена голосовым помощником, выполняющим различные функции, чтобы водитель не отвлекался от дороги. Система способна реагировать на голосовые команды и осуществлять управление функциями автомобиля: открывать и закрывать окна или дверь багажника, регулировать микроклимат в салоне, управлять приводом панорамной крыши и многое другое. 
                    Уникальностью системы является возможность аудио распознавания двух зон (водительской и пассажирской), наличие «быстрых» команд для удобства пользователей. Для того, чтобы голосовое управление работало в оффлайн-режиме, все популярные функции реализованы без использования интернета.
                </p>
            </div>
        </li>
        <li class="about-us-item">
            <img src="https://avatars.mds.yandex.net/get-altay/12800836/2a0000018f99a72cf6d11d7b27bd111bfd00/XXXL" alt="">
            <div>
                <h3>ГОЛОСОВОЙ ПОМОЩНИК HAVAL - ВЗАИМОДЕЙСТВИЕ С АВТОМОБИЛЕМ НА НОВОМ УРОВНЕ</h3>
                <p>
                    Впервые модель бренда HAVAL оснащена голосовым помощником, выполняющим различные функции, чтобы водитель не отвлекался от дороги. Система способна реагировать на голосовые команды и осуществлять управление функциями автомобиля: открывать и закрывать окна или дверь багажника, регулировать микроклимат в салоне, управлять приводом панорамной крыши и многое другое. 
                    Уникальностью системы является возможность аудио распознавания двух зон (водительской и пассажирской), наличие «быстрых» команд для удобства пользователей. Для того, чтобы голосовое управление работало в оффлайн-режиме, все популярные функции реализованы без использования интернета.
                </p>
            </div>
        </li>
    </ul>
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

    <div class="about-us-bottom">
        <h2 class="about-us-title">Новый уровень безопасности в городе и путешествии</h2>
        <p class="about-us-desc">HAVAL F7 получил новый эффектный дизайн, который выделяет его в городском трафике. Плавные линии кузова, светодиодная полоса между передними фарами, выдвижные ручки открытия дверей, двухцветные диски и антенна в форме плавника придают автомобилю футуристичности, а также воплощают в себе дизайнерские решения, присущие моделям высокого класса. Кузов нового HAVAL F7 доступен в 4-х цветах.</p>
        <ul class="about-us-list-bottom">
            <li class="about-us-item-bottom">
                <img src="https://avatars.mds.yandex.net/get-altay/12800836/2a0000018f99a72cf6d11d7b27bd111bfd00/XXXL" alt="">
                <div>
                    <h3>Адаптивный круиз-контроль</h3>
                    <p>Позволяет поддерживать скорость и дистанцию, оптимальные для безопасного движения.</p>
                </div>
            </li>
            <li class="about-us-item-bottom">
                <img src="https://avatars.mds.yandex.net/get-altay/12800836/2a0000018f99a72cf6d11d7b27bd111bfd00/XXXL" alt="">
                <div>
                    <h3>Адаптивный круиз-контроль</h3>
                    <p>Позволяет поддерживать скорость и дистанцию, оптимальные для безопасного движения.</p>
                </div>
            </li>
            <li class="about-us-item-bottom">
                <img src="https://avatars.mds.yandex.net/get-altay/12800836/2a0000018f99a72cf6d11d7b27bd111bfd00/XXXL" alt="">
                <div>
                    <h3>Адаптивный круиз-контроль</h3>
                    <p>Позволяет поддерживать скорость и дистанцию, оптимальны для безопасного движения.</p>
                </div>
            </li>
        </ul>
    </div>

    <div class="about-us-new-car">
        <div class="about-us-new-car-inner">
            <img src="assets/images/about-us/about-us-new-car-bg.png" alt="">
            <div class="about-us-new-car-block">
                <h3>Марки новых авто</h3>
                <p>Вы можете приобрести новые автомобили следующих марок:</p>
                <ul class="about-us-new-car-list">
                    <li>
                        <a href="#">HAVAL</a>
                    </li>
                    <li>
                        <a href="#">HAVAL</a>
                    </li>
                    <li>
                        <a href="#">HAVAL</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>


@endsection