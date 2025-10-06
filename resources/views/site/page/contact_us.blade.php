@extends('site.master')

@section('styles')
<style>
    .error-border {
        border: 1px solid red;
    }

    .error-text {
        color: red;
        font-size: 10px;
        margin-top: 5px;
        display: block;
    }

    .shops-map-desktop {
        width: 100%;
        height: 100%;
        display: none;

        @media (min-width: 993px) {
            display: block;
            margin-bottom: 40px;
        }
    }

    .shops-map-mobile {
        width: 100%;
        height: 100%;
        margin-bottom: 30px;

        @media (min-width: 993px) {
            display: none;
        }
    }

    .contact-top-block {
        background-color: #fafafa;
        border-radius: 8px;
        padding: 20px;
        height: 100%;
    }

    .contact-top-title {
        font-weight: 700;
        font-size: 20px;
        line-height: 100%;
        color: #000;
        margin-top: 0;
        margin-bottom: 20px;

        @media (max-width: 767px) {
            font-size: 16px;
        }
    }

    .contact-top-feedback-text {
        max-width: 380px;
        font-weight: 400;
        font-size: 14px;
        color: #7b7b7b;
        margin-bottom: 24px;
    }

    .contact-top-input {
        height: 40px;
        padding-left: 40px;
        border: 1px solid #989aab;
        border-radius: 8px;
    }

    .flex-wrapper {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .input-wrapper {
        position: relative;
        flex-grow: 1;
    }

    .input-wrapper .svg-wrapper {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        left: 10px;
    }

    .input-wrapper-textarea {
        margin-bottom: 20px;
    }

    .input-wrapper-textarea .svg-wrapper {
        top: 20px;
    }

    .input-wrapper-textarea textarea {
        height: 140px;
        padding-left: 40px;
        border: 1px solid #989aab;
        border-radius: 8px;
        padding-top: 7px;
        padding-bottom: 7px;
        resize: none;
    }

    .svg-wrapper {
        width: 23px;
        height: 20px;
        margin: 0;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .input-wrapper-textarea textarea::placeholder,
    .input-wrapper input::placeholder {
        color: #7b7b7b;
    }

    .feedback-button {
        width: 280px;
        font-size: 16px;
    }

    .contact-info-middle {
        display: flex;
        justify-content: space-between;
    }

    .contact-info-middle ul {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin: 0;
        max-width: 360px;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .contact-info-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #1e1e1e;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact-info-icon svg {
        fill: #fff;
        max-width: 16px;
        max-height: 16px;
    }

    .contact-info-item {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .contact-info-item div {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .contact-info-item div span {
        font-weight: 400;
        font-size: 14px;
        color: #000;
    }

    .contact-logo-wrapper {
        display: none;
        @media (min-width: 1200px) {
            display: block;
        }
    }

    .contact-info-bottom {
        max-width: 460px;
        font-weight: 400;
        font-size: 12px;
        line-height: 125%;
        color: #000;
        margin-top: 20px;
    }

    .contact-shops {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .contact-shops-item {
        position: relative;
        height: 270px;
        display: flex;
        align-items: flex-end;
        background-color: rgba(30, 30, 30, 0.5);
    }

    .contact-shops-item .contact-shop-img {
        position: absolute;
        width: 100%;
        height: 100%;
        z-index: -1;
    }

    .contact-shops-item .contact-shop-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: bottom;
    }

    .contact-shop-info {
        color: #fff;
        padding: 25px;
    }

    .contact-shop-info h4 {
        font-weight: 700;
        font-size: 25px;
        margin-top: 0;
        margin-bottom: 10px;
    }

    .contact-shop-info p {
        color: inherit;
        font-size: 16px;
        line-height: 0;

        display: flex;
        align-items: center;
        gap: 5px;

        margin-top: 0;
        margin-bottom: 10px;
    }

    .contact-shop-info span {
        font-size: 16px;
        line-height: 0;
    }

    .contact-shop-info span:nth-child(2) {
        margin: 0 10px;
    }

    .contact-feedback-error {
        position: absolute;
        top: 100%;
        left: 0;
        color: #fa0909;
        z-index: 1001;
        width: 100%;
    }
</style>
@endsection

@section('content')
    <div>
        <div class="container" style="margin-top: 40px;">
            <div class="row d-flex justify-content-center" style="margin-bottom: 60px;">
                <div class="col-md-12 clearfix m-auto d-flex" style="flex-wrap: wrap; row-gap: 20px;">
                    <div class="col-md-6 col-xs-12 for-padding-contact-us">
                        <div class="contact-top-block contact-info">
                            <h3 class="contact-top-title">Как с нами связаться</h3>
                            <div class="contact-info-middle">
                                <ul>
                                    <li class="contact-info-item">
                                        <div>
                                            <div class="contact-info-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/></svg>
                                            </div>
                                            <span>+375 (15) 255-00-00</span>
                                        </div>
                                    </li>
                                    <li class="contact-info-item">
                                        <div>
                                            <div class="contact-info-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
                                            </div>
                                            <span>
                                                Приемная<br/>
                                                autoservis@grodnoauto.by
                                            </span>
                                        </div>
                                        <div>
                                            <div class="contact-info-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
                                            </div>
                                            <span>
                                                Отдел Маркетинга<br/>
                                                market@grodnoauto.by
                                            </span>
                                        </div>
                                    </li>
                                    <li class="contact-info-item">
                                        <div>
                                            <div class="contact-info-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>
                                            </div>
                                            <span>г. Гродно, пр-т Космонавтов, 68</span>
                                        </div>
                                    </li>
                                    <li class="contact-info-item">
                                        <div>
                                            <div class="contact-info-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg>
                                            </div>
                                            <span>Пн - Вс: с 08:00 до 20:00</span>
                                        </div>
                                    </li>
                                </ul>
                                <div class="contact-logo-wrapper">
                                    <img src="assets/images/contact-us/contact-logo.png" width="200" height="200" alt="">
                                </div>
                            </div>
                            <div class="contact-info-bottom">
                                Если у вас возникли вопросы или вы хотите записаться на тест-драйв, пожалуйста, свяжитесь с нами! Мы всегда рады помочь вам в выборе автомобиля, предоставить консультации и ответить на все ваши вопросы.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xs-12 for-padding-contact-us">
                        <form class="contact-top-block clearfix" id="contact-feedback-form">
                            <h3 class="contact-top-title">Обратная связь</h3>
                            <p class="contact-top-feedback-text">Также Вы можете обратиться к нам через форму обратной связи</p>
                            <div class="flex-wrapper">
                                <div class="input-wrapper">
                                    <div class="svg-wrapper">
                                        <svg width="17" height="20" viewBox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_2129_363)">
                                                <path d="M16.6215 16.3182C16.6215 13.0894 15.8235 9.35721 12.607 9.35721C11.6126 10.3271 10.2621 10.9287 8.76437 10.9287C7.2666 10.9287 5.91616 10.3271 4.92174 9.35721C1.70522 9.35721 0.907227 13.0894 0.907227 16.3182C0.907228 18.1106 2.0858 19.5715 3.52219 19.5715H14.0066C15.4429 19.5715 16.6215 18.1106 16.6215 16.3182ZM13.4787 5.42864C13.4787 2.82596 11.367 0.714354 8.76437 0.714355C6.16169 0.714355 4.05008 2.82596 4.05009 5.42864C4.05009 8.03132 6.16169 10.143 8.76437 10.143C11.3671 10.143 13.4787 8.03132 13.4787 5.42864Z" fill="#1E1E1E" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_2129_363">
                                                <rect width="17" height="20" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <input class="contact-top-input" id="contact-feedback-name" type="text" name="name" placeholder="Ваше имя *">
                                    <span class="contact-feedback-error contact-feedback-error--name d-none"></span>
                                </div>
                                <div class="input-wrapper">
                                    <div class="svg-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/></svg>
                                    </div>
                                    <input class="contact-top-input" id="contact-feedback-phone" type="text" name="phone" placeholder="Ваш телефон *">
                                    <span class="contact-feedback-error contact-feedback-error--phone d-none"></span>
                                </div>
                            </div>
                            <div class="col-md-12 frm-txt p-0 input-wrapper input-wrapper-textarea">
                                <div class="svg-wrapper">
                                    <svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_2129_359)">
                                            <path d="M22.9072 8.14278C22.9072 3.7968 17.9842 0.285644 11.9072 0.285645C5.83022 0.285646 0.907226 3.80908 0.907227 8.14279C0.907227 10.6349 2.52777 12.857 5.05678 14.2934C4.47978 16.3436 3.59585 17.0803 2.82241 17.9519C2.63826 18.1729 2.42955 18.357 2.49094 18.664C2.49094 18.664 2.49094 18.664 2.49094 18.6762C2.55232 18.9709 2.81013 19.1673 3.08022 19.1428C3.55902 19.0814 4.03781 18.9954 4.47978 18.8727C6.60366 18.3325 8.51884 17.3258 10.1271 15.9017C10.7041 15.9631 11.3057 15.9999 11.9072 15.9999C17.9842 15.9999 22.9072 12.4887 22.9072 8.14278Z" fill="#1E1E1E" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_2129_359">
                                            <rect width="23" height="20" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                                <textarea placeholder="Сообщение *" id="contact-feedback-message" class="form-control" name="message"></textarea>
                                <span class="contact-feedback-error contact-feedback-error--message d-none"></span>
                            </div>
                            <div class="col-md-12 d-flex justify-content-center">
                                <button class="clearfix feedback-button button button--black" type="submit">
                                    Отправить
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="contact-shops">
                @foreach($shops as $shop)
                    <div class="contact-shops-item">
                        <div class="contact-shop-img">
                            <img src="{{$shop->image ?: 'https://avatars.mds.yandex.net/get-altay/10869107/2a0000018b449d33ad0d3e4a3869b6e5e714/orig'}}" alt="сто">
                        </div>
                        <div class="contact-shop-info">
                            <div>
                                <h4>
                                    {{$shop->name}}
                                </h4>
                            </div>
                            <div>
                                <p>
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_192_1236)">
                                            <path d="M5.99978 0.0209961C4.67675 0.0224516 3.40832 0.548634 2.47275 1.48411C1.53717 2.41959 1.01087 3.68797 1.00928 5.011C1.00928 6.296 2.00428 8.307 3.96678 10.988C4.20041 11.3081 4.50631 11.5684 4.85958 11.7479C5.21285 11.9275 5.60351 12.021 5.99978 12.021C6.39604 12.021 6.7867 11.9275 7.13998 11.7479C7.49325 11.5684 7.79915 11.3081 8.03278 10.988C9.99528 8.307 10.9903 6.296 10.9903 5.011C10.9887 3.68797 10.4624 2.41959 9.52681 1.48411C8.59124 0.548634 7.32281 0.0224516 5.99978 0.0209961ZM5.99978 7C5.60421 7 5.21754 6.8827 4.88864 6.66294C4.55974 6.44317 4.30339 6.13082 4.15202 5.76536C4.00064 5.39991 3.96104 4.99778 4.03821 4.60982C4.11538 4.22185 4.30586 3.86549 4.58556 3.58578C4.86527 3.30608 5.22163 3.1156 5.6096 3.03843C5.99756 2.96126 6.39969 3.00086 6.76514 3.15224C7.1306 3.30361 7.44295 3.55996 7.66272 3.88886C7.88248 4.21775 7.99978 4.60443 7.99978 5C7.99978 5.53043 7.78906 6.03914 7.41399 6.41421C7.03892 6.78928 6.53021 7 5.99978 7Z" fill="#295EFF" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_192_1236">
                                            <rect width="12" height="12" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    {{$shop->address}}
                                </p>
                            </div>
                            <div>
                                <span>{{$shop->phone}}</span>
                                <span>•</span>
                                <span>{{$shop->email}}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 30px;" class="karta-magazinov">
                <div class="shops-map-desktop">
                    <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A29fc9dedbf3dfe25bbb1cdb0ff0322fcd2f62d301da521dab5a608a60fa9109d&amp;width=100%25&amp;height=540&amp;lang=ru_RU&amp;scroll=true"></script>
                </div>
                <div class="shops-map-mobile">
                    <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A29fc9dedbf3dfe25bbb1cdb0ff0322fcd2f62d301da521dab5a608a60fa9109d&amp;width=100%25&amp;height=300&amp;lang=ru_RU&amp;scroll=true"></script>
                </div>
            </div>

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
    </div>
@endsection

@push('scripts')
<!-- Отправка обратной связи -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const feedbackForm = document.querySelector('#contact-feedback-form')
        const feedbackSubmitButton = feedbackForm.querySelector('.feedback-button')

        const inputName = feedbackForm.querySelector('#contact-feedback-name')
        const errorName = feedbackForm.querySelector('.contact-feedback-error--name')

        const inputPhone = feedbackForm.querySelector('#contact-feedback-phone')
        const errorPhone = feedbackForm.querySelector('.contact-feedback-error--phone')

        const inputMessage = feedbackForm.querySelector('#contact-feedback-message')
        const errorMessage = feedbackForm.querySelector('.contact-feedback-error--message')

        const modalOverlay = document.getElementById('modal-overlay') // Оверлей всех модалок
        const modalServiceConfirm = document.querySelector('.modal-service-check') // Модалка успеха
        const modalFail = document.querySelector('.modal-service-fail') // Модалка провала

        Inputmask({
            mask: "+375 (99) 999-99-99",
            placeholder: "_",
            showMaskOnHover: false,
            showMaskOnFocus: true,
            greedy: false
        }).mask(inputPhone);

        feedbackForm && feedbackForm.addEventListener('submit', async (e) => {
            e.preventDefault()

            const name = inputName.value.trim()
            const phone = inputPhone.inputmask.unmaskedvalue()
            const message = inputMessage.value.trim()

            errorName.textContent = ''
            errorName.classList.add('d-none')

            errorPhone.textContent = ''
            errorPhone.classList.add('d-none')

            errorMessage.textContent = ''
            errorMessage.classList.add('d-none')

            let hasError = false;

            if (!name || name.length < 3) {
                errorName.textContent = 'Имя не может быть короче 3 символов'
                errorName.classList.remove('d-none')
                hasError = true
            } else if (name.length > 50) {
                errorName.textContent = 'Имя не может быть длиннее 50 символов'
                errorName.classList.remove('d-none')
                hasError = true
            }

            if (!phone || phone.length !== 9) {
                errorPhone.textContent = 'Пожалуйста, введите номер телефона полностью.'
                errorPhone.classList.remove('d-none')
                hasError = true
            } else {
                const code = phone.substring(0, 2)
                const validCodes = ['29', '25', '33', '44']

                if (!validCodes.includes(code)) {
                    errorPhone.textContent = 'Неверный код оператора. Допустимы: 29, 25, 33, 44.'
                    errorPhone.classList.remove('d-none')
                    hasError = true
                }
            }

            if (message.length < 10) {
                errorMessage.textContent = 'Минимальное количество символов 10'
                errorMessage.classList.remove('d-none')
                hasError = true
            } else if (message.length > 1000) {
                errorMessage.textContent = 'Максимальное количество символов 1000'
                errorMessage.classList.remove('d-none')
                hasError = true
            }

            if (hasError) return;

            // без запроса (удалить когда будет готов запрос)

            console.log('name:', name)
            console.log('phone:', inputPhone.value)
            console.log('message:', message)

            // запрос
            try {
                feedbackSubmitButton.disabled = true
                feedbackSubmitButton.textContent = 'Отправка...'

                const res = await fetch('', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        phone: inputPhone.value,
                    })
                })

                const data = await res.json()

                if (data.success) {
                    modalOverlay.classList.remove('d-none')
                    modalServiceConfirm.classList.remove('d-none')
                } else {
                    modalOverlay.classList.remove('d-none')
                    modalFail.classList.remove('d-none')
                }

            } catch (e) {
                modalOverlay.classList.remove('d-none')
                modalFail.classList.remove('d-none')
            } finally {
                feedbackSubmitButton.disabled = false
                feedbackSubmitButton.textContent = 'Получить предложение'
            }
        })
    })
</script>
@endpush






