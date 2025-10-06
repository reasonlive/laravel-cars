<style>
    .profile-wrapper {
        position: relative;
        padding-bottom: 50px;
    }

    .profile-wrapper .profile-user-data {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
        margin-bottom: 40px;

        @media (min-width: 475px) {
            flex-direction: row;
            justify-content: center;
            align-items: flex-start;
        }

        @media (min-width: 993px) {
            justify-content: flex-start;
        }
    }

    .profile-wrapper .profile-user-data .user-image {
        display: flex;
        flex-direction: column;
        align-items: center;

        margin-bottom: 0;
        cursor: pointer;
    }

    .profile-wrapper .profile-user-data .user-image div {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
    }

    .profile-wrapper .profile-user-data .user-image span {
        font-weight: 400;
        font-size: 15px;
    }

    .profile-wrapper .profile-user-data .user-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-wrapper .profile-user-data .user-image input {
        display: none;
    }

    .profile-wrapper .profile-user-data .user-data {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .profile-wrapper .profile-user-data .user-data .user-data-item {
        margin-bottom: 10px;

        @media (min-width: 1200px) {
            display: grid;
            grid-template-columns: 100px auto auto;
            gap: 20px;
        }
    }

    .profile-wrapper .profile-user-data .user-data p {
        margin: 0;
        font-weight: 400;
        font-size: 20px;

        color: #000;
    }

    .profile-wrapper .profile-user-data .user-data-item-change button {
        background-color: transparent;
        font-weight: 700;
        font-size: 15px;
        color: #295eff;
    }

    .profile-wrapper .profile-checks {
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .profile-wrapper .profile-checks .profile-checks-item label {
        display: flex;
        align-items: center;
        gap: 20px;
        cursor: pointer;
    }

    .profile-wrapper .profile-checks .profile-checks-item label input {
        display: none;
    }

    .profile-wrapper .profile-checks .profile-checks-item .profile-check-mark {
        min-width: 20px;
        min-height: 20px;
        border-radius: 3px;
        outline: 1px solid #989aab;
    }

    .profile-wrapper .profile-checks .profile-checks-item .profile-check-mark svg {
        display: none;
    }

    .profile-wrapper .profile-checks .profile-checks-item .profile-check-text {
        max-width: 685px;
        margin-bottom: 0;
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .profile-wrapper .profile-checks .profile-checks-item label input:checked + .profile-check-mark svg {
        display: block;
    }

    .profile-wrapper .profile-checks .profile-checks-item label input:checked + .profile-check-mark {
        outline: none;
    }

    .profile-wrapper .profile-checks .profile-checks-item .profile-check-text a {
        color: inherit;
        font-weight: 700;
        text-decoration: underline;
    }

    .delete-profile-block {
        position: absolute;
        right: 0;
        bottom: 0;
    }

    .delete-profile-button {
        background-color: transparent;
        font-weight: 700;
        font-size: 16px;
        text-decoration: underline;
        color: #f04840
    }
</style>

<div>
    <h1 class="tabs-page-title">Профиль</h1>

    <div class="profile-wrapper">
        <div class="profile-user-data">
            <label class="user-image">
                <div>
                    @if (false)
                        <img src="https://avatars.mds.yandex.net/i?id=eeaf22011f8c07976795a01b40f431b092ecd574-5440433-images-thumbs&n=13" alt="">
                    @else
                        <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M60.1052 120C26.9101 120 0 93.3004 0 60.1052C0 26.9101 26.9101 0 60.1052 0C93.3004 0 120 26.9101 120 60.1052C120 93.3004 93.3004 120 60.1052 120ZM60.3976 18.4759C49.6446 18.4759 40.9277 27.1928 40.9277 37.9458C40.9277 48.6988 49.6446 57.4157 60.3976 57.4157C71.1506 57.4157 79.8675 48.6988 79.8675 37.9458C79.8675 27.1928 71.1506 18.4759 60.3976 18.4759ZM91.9119 86.0885C91.9119 76.3533 83.8494 68.0803 73.6932 68.0803H45.6051C35.6595 68.0803 27.597 76.3533 27.597 86.0885V86.5328C27.597 96.4785 47.8209 104.541 57.556 104.541H62.6778C72.6235 104.541 91.9119 96.4785 91.9119 86.5328V86.0885Z" fill="#1E1E1E" />
                        </svg>
                    @endif
                </div>
                <span>изменить</span>
                <input type="file" accept="image/*">
            </label>
            <ul class="user-data">
                <li class="user-data-item">
                    <p class="user-data-item-key">Ваше имя:</p>
                    <p class="user-data-item-value">{{Auth::guard('web')->user()->name}} {{Auth::guard('web')->user()->first_name}}</p>
                </li>
                <li class="user-data-item">
                    <p class="user-data-item-key">Телефон:</p>                 
                    @if (true)
                        <p class="user-data-item-value">+375 (29) 202-93-58</p>
                        <p class="user-data-item-change">
                            <button>изменить</button>
                        </p>
                    @else
                        <p class="user-data-item-change">
                            <button>привязать</button>
                        </p>
                    @endif
                </li>
                <li class="user-data-item">
                    <p class="user-data-item-key">Почта:</p>
                    @if (false)
                        <p class="user-data-item-value">test@mail.ru</p>
                        <p class="user-data-item-change">
                            <button>изменить</button>
                        </p>
                    @else
                        <p class="user-data-item-change">
                            <button>привязать</button>
                        </p>
                    @endif
                </li>
            </ul>
        </div>
        <ul class="profile-checks">
            <li class="profile-checks-item">
                <label>
                    <input type="checkbox" />
                    <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z" fill="black" />
                        </svg>
                    </span>
                    <p class="profile-check-text">
                        Получать рассылку о важных изменениях на сайте.
                    </p>
                </label>
            </li>
            <li class="profile-checks-item">
                <label>
                    <input type="checkbox" />
                    <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z" fill="black" />
                        </svg>
                    </span>
                    <p class="profile-check-text">
                        Я даю свое согласие <b>ООО&nbsp;«ГродноАвтоСервис»</b> на обработку моих персональных данных для создания, администрирования аккаунта и формирования базы с предоставлением.
                    </p>
                </label>
            </li>
            <li class="profile-checks-item">
                <label>
                    <input type="checkbox" />
                    <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z" fill="black" />
                        </svg>
                    </span>
                    <p class="profile-check-text">
                        Мне разъяснены <a href="#">Порядок обработки персональных данных</a> посредством <b>ООО&nbsp;«ГродноАвтоСервис»</b>, права, связанные с обработкой персональных данных, механизм их реализации, а также последствия дачи мной согласия или отказа в даче такого.
                    </p>
                </label>
            </li>
        </ul>
        <div class="delete-profile-block">
            <button class="delete-profile-button">
                Удалить профиль
            </button>
        </div>
    </div>
</div>