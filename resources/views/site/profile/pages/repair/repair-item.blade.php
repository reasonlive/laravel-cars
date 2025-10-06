<style>
     .repair-item {
        padding: 20px;
        border: 1px solid #989aab;
        border-radius: 8px;
        background: #f4f4f4;
        
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .repair-item-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;

        @media (min-width: 1573px) {
            flex-wrap: nowrap;
            gap: 0;
        }
    }

    .repair-item-img {
        width: 100px;
        height: 50px;
        object-fit: cover;

        order: -2;

        @media (max-width: 510px) {
            order: -1;
        }

        @media (min-width: 1573px) {
            margin-right: 10px;
        }
    }

    .repair-item-title {
        order: -1;

        @media (max-width: 510px) {
            order: -2;
            width: 100%;
        }
        
        @media (min-width: 1573px) {
            margin-right: 25px;
        }
    }

    .repair-item-title h3 {
        font-weight: 700;
        font-size: 20px;
        color: #000;
        margin: 0;
    }

    .repair-item-title p {
        font-weight: 400;
        font-size: 12px;
        line-height: 144%;
        color: #000;
        margin: 0;
    }

    .repair-item-date {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
        display: flex;
        flex-wrap: wrap;

        @media (max-width: 510px) {
            width: 100%;
        }

        @media (min-width: 1573px) {
            margin-left: 20px;
        }
    }

    .repair-item-date span {
        font-weight: 700;
    }    

    .repair-item-images {
        display: flex;
        gap: 7px;
        cursor: pointer;
        width: 50px;
        flex-shrink: 0;
        overflow: hidden;
        margin-left: auto;

        @media (min-width: 1200px) {
            width: 165px;
        }

        @media (min-width: 1573px) {
            margin-left: 0;
        }
    }

    .repair-item-images div {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        min-width: 50px;
        max-width: 50px;
        height: 50px;
    }

    .repair-item-images div.last-visible::after {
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

    .repair-item-images img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .repair-item-control {
        margin-left: auto;

        @media (max-width: 510px) {
            width: 100%;
        }
    }

    .repair-item-control .button {
        width: 200px;
        font-weight: 700;
        font-size: 16px;

        @media (max-width: 510px) {
            width: 100%;
        }

        @media (min-width: 1200px) {
            width: 270px;
            font-size: 20px;
        }
    }

    .repair-item-bottom {
        display: flex;
        flex-direction: column;
        
        @media (min-width: 1573px) {
            flex-direction: row;
            justify-content: space-between;
        }
    }

    .repair-item-bottom .reason {
        order: 2;

        @media (min-width: 1573px) {
            order: 1;
        }
    }

    .repair-item-result {
        
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 10px;

        order: 1;

        @media (min-width: 1573px) {
            flex-direction: column;
            width: 270px;
            order: 2;
        }
    }

    .repair-item-result p {
        margin: 0;
        font-weight: 700;
        font-size: 12px;
        color: #000;

        @media (min-width: 1200px) {
            font-size: 16px;
        }
    }

    .repair-item-result button {
        background-color: transparent;
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 700;
        font-size: 12px;
        line-height: 100%;
        color: #989aab;

        @media (min-width: 1200px) {
            font-size: 16px;
        }
    }
</style>

<div class="repair-item">
    <div class="repair-item-top">
        <img class="repair-item-img" src="https://avatars.mds.yandex.net/i?id=522e308c08d2529d610118e8a1baa135_l-5350544-images-thumbs&n=13" width="100" height="50" alt="">
        <div class="repair-item-title">
            <h3>HAVAL JOLION 1.5T 4WD</h3>
            <p>1 499 см.куб. бензин, 150 л.с. GW4B15D, 2024</p>
        </div>
        <div class="repair-item-images garage-item-images swiper-gallery-wrapper" data-title="HAVAL JOLION 1.5T 4WD">
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" alt="">
            </div>
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=c64896fab0969b03f733b2d74ca1bc2c3eaf2f97-5086868-images-thumbs&n=13" alt="">
            </div>
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" alt="">
            </div>
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=c64896fab0969b03f733b2d74ca1bc2c3eaf2f97-5086868-images-thumbs&n=13" alt="">
            </div>
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" alt="">
            </div>
            <div class="swiper-gallery-item">
                <img src="https://avatars.mds.yandex.net/i?id=c64896fab0969b03f733b2d74ca1bc2c3eaf2f97-5086868-images-thumbs&n=13" alt="">
            </div>
        </div>
        <p class="repair-item-date">Дата обращения: <span>00.00.0000 г.</span></p>
        <div class="repair-item-control">
            @if ($status === 'await')
                <button class="button button--black">
                    На рассмотрении
                </button>
            @elseif($status === 'done')
                <button class="button button--blue order-for-service">
                    Записаться на СТО
                </button>
            @endif
        </div>
    </div>
    <div class="repair-item-bottom">
        <div class="reason">
            <p class="reason-control">
                Причина обращения
                <svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.70711 8.70711C9.09763 8.31658 9.09763 7.68342 8.70711 7.29289L2.34315 0.928932C1.95262 0.538408 1.31946 0.538408 0.928932 0.928932C0.538408 1.31946 0.538408 1.95262 0.928932 2.34315L6.58579 8L0.928932 13.6569C0.538408 14.0474 0.538408 14.6805 0.928932 15.0711C1.31946 15.4616 1.95262 15.4616 2.34315 15.0711L8.70711 8.70711ZM7 9H8V7H7V9Z" fill="black" />
                </svg>
            </p>
            <p class="reason-text" style="max-height: 0px;">
                <span>
                    В последнее время, когда я торможу, слышится неприятный скрипящий звук. Кроме того, я заметил, что тормоза стали работать хуже – нужно больше времени и усилий, чтобы остановить машину. Педаль тормоза стала мягче, и приходится нажимать на нее глубже, чем обычно. Хотел бы проверить тормозную систему, чтобы понять, в чем дело. Также хотелось бы проверить уровень тормозной жидкости и при необходимости заменить ее. Очень хочется быть уверенным, что тормоза работают как следует.
                </span>
            </p>
        </div>
        @if ($status === 'done')
            <div class="repair-item-result">
                <p>Оценка ремонта: 000 руб.</p>
                <button>
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_161_2174)">
                            <path d="M17.4993 3.33333H14.916C14.7226 2.39284 14.2109 1.54779 13.4671 0.940598C12.7233 0.333408 11.7929 0.0012121 10.8327 0L9.16602 0C8.20584 0.0012121 7.27545 0.333408 6.53164 0.940598C5.78783 1.54779 5.2761 2.39284 5.08268 3.33333H2.49935C2.27834 3.33333 2.06637 3.42113 1.91009 3.57741C1.75381 3.73369 1.66602 3.94565 1.66602 4.16667C1.66602 4.38768 1.75381 4.59964 1.91009 4.75592C2.06637 4.9122 2.27834 5 2.49935 5H3.33268V15.8333C3.33401 16.938 3.77342 17.997 4.55453 18.7782C5.33565 19.5593 6.39469 19.9987 7.49935 20H12.4993C13.604 19.9987 14.6631 19.5593 15.4442 18.7782C16.2253 17.997 16.6647 16.938 16.666 15.8333V5H17.4993C17.7204 5 17.9323 4.9122 18.0886 4.75592C18.2449 4.59964 18.3327 4.38768 18.3327 4.16667C18.3327 3.94565 18.2449 3.73369 18.0886 3.57741C17.9323 3.42113 17.7204 3.33333 17.4993 3.33333ZM9.16602 1.66667H10.8327C11.3496 1.6673 11.8536 1.82781 12.2757 2.1262C12.6978 2.42459 13.0172 2.84624 13.1902 3.33333H6.80852C6.9815 2.84624 7.30093 2.42459 7.723 2.1262C8.14508 1.82781 8.64912 1.6673 9.16602 1.66667ZM14.9993 15.8333C14.9993 16.4964 14.736 17.1323 14.2671 17.6011C13.7983 18.0699 13.1624 18.3333 12.4993 18.3333H7.49935C6.83631 18.3333 6.20042 18.0699 5.73158 17.6011C5.26274 17.1323 4.99935 16.4964 4.99935 15.8333V5H14.9993V15.8333Z" fill="#989AAB" />
                            <path d="M8.33333 14.9999C8.55435 14.9999 8.76631 14.9121 8.92259 14.7558C9.07887 14.5996 9.16667 14.3876 9.16667 14.1666V9.16659C9.16667 8.94557 9.07887 8.73361 8.92259 8.57733C8.76631 8.42105 8.55435 8.33325 8.33333 8.33325C8.11232 8.33325 7.90036 8.42105 7.74408 8.57733C7.5878 8.73361 7.5 8.94557 7.5 9.16659V14.1666C7.5 14.3876 7.5878 14.5996 7.74408 14.7558C7.90036 14.9121 8.11232 14.9999 8.33333 14.9999Z" fill="#989AAB" />
                            <path d="M11.6673 14.9999C11.8883 14.9999 12.1003 14.9121 12.2566 14.7558C12.4129 14.5996 12.5007 14.3876 12.5007 14.1666V9.16659C12.5007 8.94557 12.4129 8.73361 12.2566 8.57733C12.1003 8.42105 11.8883 8.33325 11.6673 8.33325C11.4463 8.33325 11.2343 8.42105 11.0781 8.57733C10.9218 8.73361 10.834 8.94557 10.834 9.16659V14.1666C10.834 14.3876 10.9218 14.5996 11.0781 14.7558C11.2343 14.9121 11.4463 14.9999 11.6673 14.9999Z" fill="#989AAB" />
                        </g>
                        <defs>
                            <clipPath id="clip0_161_2174">
                            <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    Удалить заявку
                </button>
            </div>
        @endif
    </div>
</div>