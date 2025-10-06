<style>
    .requests-buy-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;

        @media (max-width: 1572px) {
            gap: 10px;
        } 
    }

    .requests-buy-title {
        @media (min-width: 1573px) {
            margin-right: 12px;
        }
    }

    .requests-buy-title h3 {
        font-weight: 700;
        font-size: 20px;
        margin: 0;
    }

    .requests-buy-title p {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
    }

    .request-buy-img {
        width: 171px;
        height: 75px;
        object-fit: cover;
        margin-left: auto;

        @media (min-width: 1573px) {
            margin-left: 0;
            margin-right: 20px;
        }
    }

    .request-buy-desc {
        flex-basis: 100%;
        width: 300px;

        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        

        @media (min-width: 1200px) {
            gap: 0;   
        }
        
        @media (min-width: 1573px) {
            flex-basis: auto;
            margin-right: 10px;
            flex-direction: column;
            gap: 20px;
        } 
    }

    .request-buy-coast {
        font-weight: 700;
        font-size: 25px;
        color: #000;
        margin: 0;
    }

    .request-buy-status {

        @media (min-width: 433px) {
            margin-left: auto;            
        }
    }

    .request-buy-status .button {
        width: 226px;
        font-weight: 700;
        font-size: 20px;
    }

    .request-buy-status p {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
    }

    .request-buy-bottom {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 10px;

        @media (min-width: 1573px) {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        } 
    }

    .request-buy-date {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
    }

    .request-buy-date span {
        font-weight: 700;
    }

    .request-buy-reserved p {
        margin: 0;
        font-weight: 400;
        font-size: 16px;
        color: #1e1e1e;

        @media (min-width: 1573px) {
            text-align: right;
        } 
    }

    .request-buy-reserved p span {
        font-weight: 700;
        font-size: 23px;
    }

    .request-buy-reserved p svg {
        margin-right: 5px;
    }
</style>

<div class="requests-item requests-buy-item {{ $status === 'done' ? 'requests-disabled-item' : '' }}">
    <div class="requests-buy-top">
        <div class="requests-buy-title">
            <h3>HAVAL F7</h3>
            <p>ELITE</p>
        </div>
        <img class="request-buy-img" src="https://avatars.mds.yandex.net/i?id=522e308c08d2529d610118e8a1baa135_l-5350544-images-thumbs&n=13" width="171" height="75" alt="">
        <div class="request-buy-desc">
            <ul class="col-xs-12 p-0" style="margin-bottom: 0px;">
                <li class="product-desc-item col-xs-6">
                    1.5л., 150 л.с.
                </li>
                <li class="product-desc-item col-xs-6">
                    АКПП
                </li>
            </ul>
            <ul class="col-xs-12 p-0" style="margin-bottom: 0px;">
                <li class="product-desc-item col-xs-6">
                    Бензин
                </li>
                <li class="product-desc-item col-xs-6">
                    передний привод
                </li>
            </ul>
        </div>
        <p class="request-buy-coast">82 610 руб.</p>
        <div class="request-buy-status">
            @if ($status === 'await')
                <button class="button button--black">
                    Обработка заказа
                </button>
            @elseif ($status === 'reserved')
                <button class="button button--blue">
                    Зарезервирован
                </button>
            @elseif ($status === 'done')
                <p>Дата оформления: 00.00.0000 г.</p>
                <p>Заказ выполнен: 00.00.0000 г.</p>
            @endif
        </div>
    </div>
    @if ($status !== 'done')
        <div class="request-buy-bottom">
            <p class="request-buy-date">Дата оформления: <span>00.00.0000 г.</span></p>
            @if ($status === 'reserved')
                <div class="request-buy-reserved">
                    <p>Ждем вас в <span>Haval центр</span></p>
                    <p>
                        <svg width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.00027 0.0209961C3.67724 0.0224516 2.4088 0.548634 1.47323 1.48411C0.537663 2.41959 0.0113537 3.68797 0.00976562 5.011C0.00976562 6.296 1.00477 8.307 2.96727 10.988C3.2009 11.3081 3.50679 11.5684 3.86007 11.7479C4.21334 11.9275 4.604 12.021 5.00027 12.021C5.39653 12.021 5.78719 11.9275 6.14046 11.7479C6.49374 11.5684 6.79964 11.3081 7.03327 10.988C8.99577 8.307 9.99077 6.296 9.99077 5.011C9.98918 3.68797 9.46287 2.41959 8.5273 1.48411C7.59173 0.548634 6.3233 0.0224516 5.00027 0.0209961ZM5.00027 7C4.6047 7 4.21802 6.8827 3.88913 6.66294C3.56023 6.44317 3.30388 6.13082 3.15251 5.76536C3.00113 5.39991 2.96152 4.99778 3.03869 4.60982C3.11587 4.22185 3.30635 3.86549 3.58605 3.58578C3.86576 3.30608 4.22212 3.1156 4.61009 3.03843C4.99805 2.96126 5.40018 3.00086 5.76563 3.15224C6.13108 3.30361 6.44344 3.55996 6.6632 3.88886C6.88297 4.21775 7.00027 4.60443 7.00027 5C7.00027 5.53043 6.78955 6.03914 6.41448 6.41421C6.03941 6.78928 5.5307 7 5.00027 7Z" fill="#295EFF" />
                        </svg>    
                        г. Гродно, пр-кт. Космонавтов, 68
                    </p>
                    <p>+375 (29) 202-93-58</p>
                </div>
            @endif
        </div>
    @endif
</div>