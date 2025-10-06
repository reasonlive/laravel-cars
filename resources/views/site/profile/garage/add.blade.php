@extends('site.master')
<style>
    .repair-form .button {
        width: 355px;
        margin-top: 20px;
    }

    .repair-form-auto {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;

        margin-bottom: 20px;
    }

    .repair-form-auto a {
        font-weight: 400;
        font-size: 20px;
        text-decoration: underline;
        color: #000;
    }

    .repair-edit-footer {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;

        @media (min-width: 1687px) {
            flex-direction: row;
        }
    }

    .repair-edit-photo-wrapper {
        padding: 20px;
        border-radius: 8px;
        background-color: #f4f4f4;

        flex-grow: 2;
        width: 100%;

        @media (min-width: 1687px) {
            max-width: 700px;
        }
    }

    .repair-edit-photo {
        display: grid;
        grid-template-columns: repeat(auto-fit, 140px);
        gap: 20px;
        padding-bottom: 20px;

        @media (min-width: 740px) {
            grid-template-columns: repeat(auto-fit, 150px);
        }
    }

    .repair-edit-photo .repair-edit-input {
        cursor: pointer;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        border: 1px dashed #989aab;
        background-color: transparent;
        background-image: url('assets/images/profile/add-image-bg.svg');
        background-repeat: no-repeat;
        background-position: center;
        margin: 0;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .repair-edit-input input {
        display: none;
    }

    .repair-edit-photo-item {
        position: relative;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .repair-edit-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .repair-edit-photo-delete {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: rgba(30, 30, 30, 0.6);
    }

    .repair-edit-photo-delete span {
        position: absolute;
        bottom: 8px;
        right: 8px;
        border-radius: 8px;
        width: 76px;
        height: 19px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        background-color: #fff;
        font-weight: 400;
        font-size: 12px;
        line-height: 100%;
    }

    .repair-edit-photo-item:hover > .repair-edit-photo-delete {
        display: block;
    }

    .repair-edit-photo-text {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .repair-edit-desc {
        width: 100%;
        flex-grow: 1;

        display: flex;
        flex-direction: column;

        @media (min-width: 1687px) {
            width: auto;
            max-width: 590px;
        }
    }

    .repair-edit-desc label {
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;

        min-height: 100px;

        border: 1px solid #989aab;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 0;
    }

    .repair-edit-desc span,
    .repair-edit-desc textarea {
        font-weight: 400;
        font-size: 20px;
        color: #000;
    }

    .repair-edit-desc span {
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .repair-edit-desc span:after {
        content: '';
        width: 100px;
        height: 1px;
        background-color: #989aab;

        position: absolute;
        bottom: 0;
        left: 0;
    }

    .repair-edit-desc textarea {
        width: 100%;

        max-height: 132px;
        min-height: 132px;

        border: none;
        resize: none;

        @media (min-width: 1687px) {
            max-width: 555px;
        }
    }

    .repair-edit-desc .button {
        width: 260px;
        align-self: flex-end;
        margin-top: auto;
    }
</style>
@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'garage'])
                </div>
                <div class="tabs-page">
                    <div class="repair-form">
                        <p class="repair-form-text">Контактное лицо</p>
                        <div class="repair-form-contacts">
                            <div class="repair-form-contacts-no-edit" style="margin-bottom: 20px">
                                <p class="repair-form-contacts-service">
                                    <span class="repair-form-contacts-name">Имя Фамилия</span>, <span class="repair-form-contacts-phone">+375 (29) 202-93-58</span>
                                </p>
                                <button class="repair-edit-button">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_131_157)">
                                            <path d="M15.5465 0.774979L5.38652 10.935C4.99847 11.3209 4.69084 11.78 4.48142 12.2857C4.27201 12.7913 4.16498 13.3335 4.16652 13.8808V15C4.16652 15.221 4.25432 15.433 4.4106 15.5892C4.56688 15.7455 4.77884 15.8333 4.99985 15.8333H6.11902C6.66632 15.8349 7.2085 15.7278 7.71415 15.5184C8.21981 15.309 8.6789 15.0014 9.06486 14.6133L19.2249 4.45331C19.7119 3.96512 19.9853 3.30371 19.9853 2.61415C19.9853 1.92458 19.7119 1.26317 19.2249 0.774979C18.7296 0.301557 18.0708 0.0373535 17.3857 0.0373535C16.7006 0.0373535 16.0418 0.301557 15.5465 0.774979ZM18.0465 3.27498L7.88652 13.435C7.41663 13.902 6.78153 14.1649 6.11902 14.1666H5.83319V13.8808C5.83492 13.2183 6.09783 12.5832 6.56485 12.1133L16.7249 1.95331C16.9029 1.78327 17.1395 1.68839 17.3857 1.68839C17.6319 1.68839 17.8685 1.78327 18.0465 1.95331C18.2215 2.12874 18.3197 2.36639 18.3197 2.61415C18.3197 2.8619 18.2215 3.09955 18.0465 3.27498Z" fill="black" />
                                            <path d="M19.1667 7.4825C18.9457 7.4825 18.7337 7.5703 18.5774 7.72658C18.4211 7.88286 18.3333 8.09482 18.3333 8.31583V12.5H15C14.337 12.5 13.7011 12.7634 13.2322 13.2322C12.7634 13.7011 12.5 14.337 12.5 15V18.3333H4.16667C3.50363 18.3333 2.86774 18.0699 2.3989 17.6011C1.93006 17.1323 1.66667 16.4964 1.66667 15.8333V4.16667C1.66667 3.50363 1.93006 2.86774 2.3989 2.3989C2.86774 1.93006 3.50363 1.66667 4.16667 1.66667H11.7017C11.9227 1.66667 12.1346 1.57887 12.2909 1.42259C12.4472 1.26631 12.535 1.05435 12.535 0.833333C12.535 0.61232 12.4472 0.400358 12.2909 0.244078C12.1346 0.0877974 11.9227 0 11.7017 0L4.16667 0C3.06201 0.00132321 2.00297 0.440735 1.22185 1.22185C0.440735 2.00296 0.00132322 3.062 0 4.16667L0 15.8333C0.00132322 16.938 0.440735 17.997 1.22185 18.7782C2.00297 19.5593 3.06201 19.9987 4.16667 20H13.6192C14.1666 20.0016 14.7089 19.8945 15.2147 19.6851C15.7205 19.4757 16.1797 19.1681 16.5658 18.78L18.7792 16.565C19.1673 16.1791 19.475 15.72 19.6846 15.2143C19.8941 14.7087 20.0014 14.1665 20 13.6192V8.31583C20 8.09482 19.9122 7.88286 19.7559 7.72658C19.5997 7.5703 19.3877 7.4825 19.1667 7.4825ZM15.3875 17.6017C15.0525 17.9358 14.6289 18.1672 14.1667 18.2683V15C14.1667 14.779 14.2545 14.567 14.4107 14.4107C14.567 14.2545 14.779 14.1667 15 14.1667H18.2708C18.1678 14.6279 17.9367 15.0508 17.6042 15.3867L15.3875 17.6017Z" fill="black" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_131_157">
                                                <rect width="20" height="20" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                            </div>
                            <div  class="repair-form-contacts-edit d-none" style="max-width: 600px; margin-bottom: 20px;">
                                <div class="repair-form-input-wrapper">
                                    <input class="repair-form-name" id="repair-form-name" type="text" placeholder="Ваше имя" value="">
                                    <input class="repair-form-phone" id="repair-form-phone" type="text" placeholder="Ваш телефон" value="">
                                </div>
                                <button class="repair-edit-confirm">
                                    <svg width="19" height="15" viewBox="0 0 19 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6.13478 14.3579C5.59544 14.3582 5.0782 14.1438 4.69716 13.7621L0.350756 9.41732C-0.116919 8.94949 -0.116919 8.19115 0.350756 7.72332C0.818581 7.25565 1.57693 7.25565 2.04475 7.72332L6.13478 11.8133L16.9553 0.992877C17.4231 0.525202 18.1814 0.525202 18.6492 0.992877C19.1169 1.4607 19.1169 2.21905 18.6492 2.68687L7.57239 13.7621C7.19135 14.1438 6.67411 14.3582 6.13478 14.3579Z" fill="black" />
                                    </svg>
                                </button>
                                <span class="repair-edit-error d-none"></span>
                            </div>
                        </div>

                        <p class="repair-form-text">Выберите автомобиль</p>
                        <div class="repair-form-auto">
                            <div class="modal-service-car-wrapper" style="max-width: 540px;">
                                <img src="https://avatars.mds.yandex.net/i?id=3904a90821cbf898781c4cf1ca87184079f05c1d-5515133-images-thumbs&n=13" alt="">
                                <div class="modal-service-car-middle">
                                    <h4>HAVAL F7 1.5 GDIT 4WD</h4>
                                    <p>1 499 см.куб. бензин, 150 л.с. GW4B15A, 2024</p>
                                </div>
                                <div class="modal-service-car-last">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_131_160)">
                                            <path d="M11.6238 30.994C10.6019 30.9944 9.62185 30.5882 8.89987 29.865L0.664591 21.6328C-0.22153 20.7464 -0.22153 19.3095 0.664591 18.4231C1.551 17.537 2.98786 17.537 3.87426 18.4231L11.6238 26.1726L32.1257 5.67069C33.0121 4.78457 34.449 4.78457 35.3354 5.67069C36.2215 6.5571 36.2215 7.99396 35.3354 8.88037L14.3477 29.865C13.6257 30.5882 12.6457 30.9944 11.6238 30.994Z" fill="black" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_131_160">
                                                <rect width="36" height="36" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                            <a href="#">
                                Другой автомобиль
                            </a>
                        </div>
                        <div class="repair-edit-footer">
                            <div class="repair-edit-desc">
                                <label>
                                    <span>Описание:</span>
                                    <textarea id="" placeholder=" Добавьте информацию о возникшей проблеме."></textarea>
                                </label>
                            </div>
                            <div class="repair-edit-photo-wrapper">
                                <div class="repair-edit-photo">
                                    <label class="repair-edit-input" title="Добавить фото">
                                        <input type="file" id="add-media" name="media[]" multiple accept="image/*,video/*" />
                                    </label>

                                    @if (false)
                                        <div class="repair-edit-photo-item">
                                            <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" width="150" height="150" alt="">
                                            <div class="repair-edit-photo-delete">
                            <span>
                                Удалить
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                                </svg>
                            </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="repair-edit-photo-text">
                                    Добавьте фото и/или видео повреждений.
                                </div>
                            </div>
                        </div>
                        <button class="button button--black">
                            Отправить на оценку
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="galleryModal" class="gallery-modal">
        <div class="gallery-modal-wrapper">
            <div class="gallery-modal-header">
                <h3 id="gallery-modal-title"></h3>
                <button id="closeGallery" class="close-gallery-btn">
                    <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.70718 1.29297L13.7072 13.293M13.293 1.29297L1.29297 13.293" stroke="#989AAB" stroke-width="2" />
                    </svg>
                </button>
            </div>
            <div class="swiper-container">
                <div class="swiper-wrapper"></div>

                <div class="swiper-button swiper-button-next"></div>
                <div class="swiper-button swiper-button-prev"></div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Блок с данными пользователя
            const modalNoEditContacts = document.querySelector('.repair-form-contacts-no-edit')
            const currentName = modalNoEditContacts.querySelector('.repair-form-contacts-name')
            const currentPhone = modalNoEditContacts.querySelector('.repair-form-contacts-phone')
            const openEdit = modalNoEditContacts.querySelector('.repair-edit-button')

            // Блок для изменения данных пользователя
            const modalEditContacts = document.querySelector('.repair-form-contacts-edit')
            const confirmEdit = modalEditContacts.querySelector('.repair-edit-confirm')
            const inputName = modalEditContacts.querySelector('#repair-form-name')
            const inputPhone = modalEditContacts.querySelector('#repair-form-phone')
            const editError = modalEditContacts.querySelector('.repair-edit-error')

            inputName.value = currentName.textContent
            inputPhone.value = currentPhone.textContent

            const removeError = () => {
                editError.classList.add('d-none')
            }

            inputName.addEventListener('input', removeError)
            inputPhone.addEventListener('input', removeError)

            // Изменение контактных данных в модальном окне
            openEdit.addEventListener('click', () => {
                modalNoEditContacts.classList.add('d-none')
                modalEditContacts.classList.remove('d-none')
                serviceSubmit.disabled = true
            })

            // Подтверждение контактных данных
            confirmEdit.addEventListener('click', () => {
                const newName = inputName.value
                const newPhone = inputPhone.value

                if(!newName || !newPhone) {
                    editError.textContent = 'Заполните пустые поля'
                    editError.classList.remove('d-none')
                } else {
                    removeError()
                    currentName.textContent = newName
                    currentPhone.textContent = newPhone
                    modalEditContacts.classList.add('d-none')
                    modalNoEditContacts.classList.remove('d-none')
                    serviceSubmit.disabled = false
                }
            })
        })
    </script>
@endpush


