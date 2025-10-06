@extends('site.master')
@section('styles')
    <style>
        .points-top {
            @media (min-width: 1200px) {
                display: grid;
                grid-template-columns: 360px auto;
                align-items: start;
                gap: 20px;
            }
        }

        .points-conditions {
            display: flex;
            flex-direction: column;
            align-items: flex-start;

            margin-bottom: 20px;

            @media (min-width: 1200px) {
                margin-bottom: 0;
            }
        }


        .points-conditions-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .points-conditions-header span:first-child {
            font-weight: 800;
            font-size: 61px;
            color: #295eff;
        }

        .points-conditions-header span:last-child {
            font-weight: 400;
            font-size: 16px;
        }

        .points-conditions-wrapper {
            width: 100%;
        }

        .points-conditions-text {
            font-weight: 700;
            font-size: 16px;
            color: #000;
            margin-bottom: 20px;
        }

        .points-conditions-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 0;
            max-width: 360px;
            width: 100%;
        }

        .points-conditions-item {
            width: 100%;
        }

        .points-conditions-item a {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .points-conditions-item a:hover {
            color: #fff;
        }

        .points-programm {
            padding: 20px;
            background-color: #f4f4f4;
            border-radius: 8px;
        }

        .points-programm-list {
            margin-bottom: 0;
        }

        .points-programm-item {
            margin-bottom: 10px;
        }

        .points-programm-item:last-child {
            margin-bottom: 0;
        }

        .points-programm-item h4 {
            margin-top: 0;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 16px;
            color: #000;
        }

        .points-programm-item p {
            margin: 0;
            font-weight: 400;
            font-size: 16px;
            color: #000;
        }

        .points-programm-item a {
            color: inherit;
            text-decoration: underline;
        }

        .points-bottom {
            margin-top: 40px;
        }

        .points-bottom h3 {
            font-weight: 700;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 20px;
            text-transform: none;
        }

        .points-bottom .points-table tr {
            display: grid;
            grid-template-columns: 81px 100px 98px 80px;
            gap: 20px;
        }

        .points-bottom .points-table th {
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .points-bottom .points-table td {
            font-weight: 400;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .points-bottom .points-table .points-rest {
            font-weight: 700;
            text-decoration: underline;
        }

        .points-bottom .points-table .points-plus,
        .points-bottom .points-table .points-minus,
        .points-bottom .points-table .points-none {
            font-weight: 700;
        }

        .points-bottom .points-table .points-plus {
            color: #00ae5d;
        }

        .points-bottom .points-table .points-minus {
            color:  #f04840;
        }

        @media (max-width: 470px) {
            .points-bottom .points-table tr {
                display: grid;
                grid-template-columns: 61px 75px 78px 64px;
                gap: 20px;
            }

            .points-bottom .points-table th {
                font-size: 16px;
            }

            .points-bottom .points-table td {
                font-size: 12px;
            }
        }
    </style>
@endsection

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'points'])
                </div>
                <div class="tabs-page">

                    <div>
                        <h1 class="tabs-page-title">Мои баллы</h1>

                        <div class="points-top">
                            <div class="points-conditions">
                                <div class="points-conditions-header">
                                    <span>34</span>
                                    <span>
                    балла доступно <br/>
                    для списания
                </span>
                                </div>
                                <div class="points-conditions-wrapper">
                                    <p class="points-conditions-text">Получите больше бонусных баллов:</p>
                                    <ul class="points-conditions-list">
                                        <li class="points-conditions-item">
                                            <a class="button button--black" href="#">
                                                Текст с условием
                                            </a>
                                        </li>
                                        <li class="points-conditions-item">
                                            <a class="button button--black" href="#">
                                                Текст с условием
                                            </a>
                                        </li>
                                        <li class="points-conditions-item">
                                            <a class="button button--black" href="#">
                                                Текст с условием
                                            </a>
                                        </li>
                                        <li class="points-conditions-item">
                                            <a class="button button--black" href="#">
                                                Текст с условием
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="points-programm">
                                <ul class="points-programm-list">
                                    <li class="points-programm-item">
                                        <h4>Программа бонусных баллов</h4>
                                        <p>Накапливайте бонусные баллы с каждой покупкой и экономьте на услугах для вашего автомобиля!</p>
                                    </li>
                                    <li class="points-programm-item">
                                        <h4>Как накапливать бонусные баллы:</h4>
                                        <p>Каждая покупка в нашем автосервисе приносит вам бонусы. За каждый потраченный рубль вы получаете
                                            5% в виде бонусных баллов на свой счет. Бонусные баллы автоматически начисляются на вашу учетную
                                            запись сразу после завершения оплаты.
                                        </p>
                                    </li>
                                    <li class="points-programm-item">
                                        <h4>Используйте накопленные бонусы для оплаты различных услуг:</h4>
                                        <p>
                                            Прохождение техобслуживания (ТО): Регулировка, диагностика и прочие работы с вашей машиной. <br/>
                                            Ремонт: Мелкий и крупный ремонт всех систем автомобиля. <br/>
                                            Дополнительные услуги: Замена шин, мойка автомобиля, диагностика и другие.
                                        </p>
                                    </li>
                                    <li class="points-programm-item">
                                        <p>Бонусная программа <a href="#">ГродноАвтоСервис.pdf</a></p>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="points-bottom">
                            <h3>История за последний месяц</h3>
                            <table class="points-table">
                                <thead>
                                <tr>
                                    <th>Дата</th>
                                    <th>Заказ</th>
                                    <th>Списания</th>
                                    <th>Остаток</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-plus">+10</td>
                                    <td class="points-rest">89</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-minus">-10</td>
                                    <td class="points-rest">79</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-none">0</td>
                                    <td class="points-rest">89</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-plus">+10</td>
                                    <td class="points-rest">89</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-minus">-10</td>
                                    <td class="points-rest">79</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-none">0</td>
                                    <td class="points-rest">64</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-plus">+10</td>
                                    <td class="points-rest">89</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-minus">-10</td>
                                    <td class="points-rest">79</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-none">0</td>
                                    <td class="points-rest">64</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-plus">+10</td>
                                    <td class="points-rest">89</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-minus">-10</td>
                                    <td class="points-rest">79</td>
                                </tr>
                                <tr>
                                    <td class="points-date">00.00.0000</td>
                                    <td class="points-number-order">номер заказа</td>
                                    <td class="points-none">0</td>
                                    <td class="points-rest">64</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
