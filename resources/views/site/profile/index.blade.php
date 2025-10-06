@extends('site.master')

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'profile'])
                </div>
                <div class="tabs-page">
                    <div>
                        <h1 class="tabs-page-title">Профиль</h1>

                        <div class="profile-wrapper">
                            <div class="profile-user-data">
                                <label class="user-image">
                                    <div>
                                        @if (Auth::guard('web')->user()->image)
                                            <img src="/storage/{{Auth::guard('web')->user()->image}}" alt="" loading="lazy">
                                        @else
                                            <div id="preview-image">
                                            <svg width="120" height="120" viewBox="0 0 120 120" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M60.1052 120C26.9101 120 0 93.3004 0 60.1052C0 26.9101 26.9101 0 60.1052 0C93.3004 0 120 26.9101 120 60.1052C120 93.3004 93.3004 120 60.1052 120ZM60.3976 18.4759C49.6446 18.4759 40.9277 27.1928 40.9277 37.9458C40.9277 48.6988 49.6446 57.4157 60.3976 57.4157C71.1506 57.4157 79.8675 48.6988 79.8675 37.9458C79.8675 27.1928 71.1506 18.4759 60.3976 18.4759ZM91.9119 86.0885C91.9119 76.3533 83.8494 68.0803 73.6932 68.0803H45.6051C35.6595 68.0803 27.597 76.3533 27.597 86.0885V86.5328C27.597 96.4785 47.8209 104.541 57.556 104.541H62.6778C72.6235 104.541 91.9119 96.4785 91.9119 86.5328V86.0885Z"
                                                      fill="#1E1E1E"/>
                                            </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <span>изменить</span>
                                    <input type="file" accept="image/*"  id="upload-image" name="image">
                                </label>
                                <ul class="user-data">
                                    <li class="user-data-item">
                                        <p class="user-data-item-key">Ваше имя:</p>
                                        <div class="user-data-name">
                                            <p class="user-data-item-value">
                                                <span id="user-data-first-name">{{Auth::guard('web')->user()->name}}</span>
                                                <span id="user-data-middle-name">{{Auth::guard('web')->user()->middle_name}}</span>
                                                <span id="user-data-last-name">{{Auth::guard('web')->user()->first_name}}</span>
                                            </p>
                                            <p class="user-data-item-change">
                                                <button id="change-name">изменить</button>
                                            </p>
                                        </div>
                                        <form class="change-name-form d-none">
                                            <input
                                                    type="text"
                                                    minlength="2"
                                                    maxlength="20"
                                                    id="user-input-first-name"
                                                    name="first_name"
                                                    placeholder="Имя*"
                                                    required
                                            />
                                            <input
                                                    type="text"
                                                    minlength="2"
                                                    maxlength="20"
                                                    id="user-input-middle-name"
                                                    name="middle_name"
                                                    placeholder="Отчество"
                                            />
                                            <input
                                                    type="text"
                                                    minlength="2"
                                                    maxlength="20"
                                                    id="user-input-last-name"
                                                    name="last_name"
                                                    placeholder="Фамилия*"
                                                    required
                                            />
                                            <p class="user-data-item-change">
                                                <button type="submit" id="post-name">сохранить</button>
                                            </p>
                                        </form>

                                    </li>
                                    <li class="user-data-item">
                                        <p class="user-data-item-key">Телефон:</p>
                                        <div class="user-data-phone">
                                            @if(Auth::guard('web')->user()->phone)
                                                <p class="user-data-item-value user-phone">{{Auth::guard('web')->user()->phone}}</p>
                                            @endif

                                            <p class="user-data-item-change">
                                                <button id="edit-phone-change">изменить</button>
                                            </p>
                                        </div>
                                        <form class="edit-phone d-none">
                                            <label>
                                                <input
                                                        required
                                                        type="text"
                                                        class="edit-phone-input"
                                                        name="phone"
                                                        placeholder="+375 (__) ___-__-__"
                                                />
                                                <span class="error-phone d-none"></span>
                                            </label>
                                            <p class="user-data-item-change">
                                                <button type="submit">сохранить</button>
                                            </p>
                                        </form>
                                    </li>
                                    <li class="user-data-item">
                                        <p class="user-data-item-key">Почта:</p>
                                        <div class="user-data-email">
                                            @if(Auth::guard('web')->user()->phone)
                                                <p class="user-data-item-value user-email d-none">{{Auth::guard('web')->user()->email}}</p>
                                            @endif
                                            <p class="user-data-item-change">
                                                <button id="edit-email-change"></button>
                                            </p>
                                        </div>
                                        <form class="edit-email d-none">
                                            <label>
                                                <input
                                                        type="text"
                                                        class="edit-email-input"
                                                        name="email"
                                                        placeholder="example@mail.com"
                                                />
                                                <span class="error-email d-none"></span>
                                            </label>
                                            <p class="user-data-item-change">
                                                <button type="submit">сохранить</button>
                                            </p>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            <ul class="profile-checks">
                                <li class="profile-checks-item">
                                    <label>
                                        <input type="checkbox" id="checkbox1"/>
                                        <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z"
                                  fill="black"/>
                        </svg>
                    </span>
                                        <p class="profile-check-text">
                                            Получать рассылку о важных изменениях на сайте.
                                        </p>
                                    </label>
                                </li>
                                <li class="profile-checks-item">
                                    <label>
                                        <input type="checkbox" id="checkbox2"/>
                                        <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z"
                                  fill="black"/>
                        </svg>
                    </span>
                                        <p class="profile-check-text">
                                            Я даю свое согласие <b>ООО&nbsp;«ГродноАвтоСервис»</b> на обработку моих
                                            персональных данных для создания, администрирования аккаунта и формирования
                                            базы с предоставлением.
                                        </p>
                                    </label>
                                </li>
                                <li class="profile-checks-item">
                                    <label>
                                        <input type="checkbox" id="checkbox3"/>
                                        <span class="profile-check-mark">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.8333 0H4.16668C1.86664 0.00277344 0.00277344 1.86664 0 4.16668V15.8334C0.00277344 18.1334 1.86664 19.9973 4.16668 20H15.8334C18.1334 19.9973 19.9973 18.1334 20 15.8333V4.16668C19.9973 1.86664 18.1334 0.00277344 15.8333 0ZM16.6667 6.7325L8.955 14.4442C8.30426 15.0952 7.24898 15.0954 6.59797 14.4446C6.59781 14.4445 6.59766 14.4443 6.5975 14.4442L3.33332 11.1809C3.00723 10.8548 3.00723 10.3261 3.33332 10C3.65941 9.67398 4.18809 9.67395 4.51414 10L7.77746 13.2634L15.49 5.55168C15.8161 5.22676 16.3438 5.22769 16.6687 5.55375C16.9937 5.87984 16.9927 6.40758 16.6667 6.7325Z"
                                  fill="black"/>
                        </svg>
                    </span>
                                        <p class="profile-check-text">
                                            Мне разъяснены <a href="#">Порядок обработки персональных данных</a>
                                            посредством <b>ООО&nbsp;«ГродноАвтоСервис»</b>, права, связанные с
                                            обработкой персональных данных, механизм их реализации, а также последствия
                                            дачи мной согласия или отказа в даче такого.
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
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <!-- Изменение имени -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const blockName = document.querySelector('.user-data-name')
            const firstNameContent = blockName.querySelector('#user-data-first-name')
            const middleNameContent = blockName.querySelector('#user-data-middle-name')
            const lastNameContent = blockName.querySelector('#user-data-last-name')
            const openEditButton = blockName.querySelector('#change-name')

            const editBlock = document.querySelector('.change-name-form')
            const inputName = editBlock.querySelector('#user-input-first-name')
            const inputMiddle = editBlock.querySelector('#user-input-middle-name')
            const inputLast = editBlock.querySelector('#user-input-last-name')
            const closeEditButton = editBlock.querySelector('#post-name')

            openEditButton.addEventListener('click', () => {
                blockName.classList.add('d-none')
                editBlock.classList.remove('d-none')

                inputName.value = firstNameContent.textContent
                inputMiddle.value = middleNameContent.textContent
                inputLast.value = lastNameContent.textContent
            })

            editBlock.addEventListener('submit', async (e) => {
                e.preventDefault()

                const firstName = inputName.value.trim()
                const middleName = inputMiddle.value.trim()
                const lastName = inputLast.value.trim()

                try {
                    const res = await fetch('/profile/change-profile', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            name: firstName,
                            first_name: lastName,
                            middle_name: middleName,
                            type: 'yes'
                        })
                    })

                    const data = await res.json()

                    if (data.success) {
                        firstNameContent.textContent = firstName
                        middleNameContent.textContent = middleName
                        lastNameContent.textContent = lastName

                        editBlock.classList.add('d-none')
                        blockName.classList.remove('d-none')
                    } else {
                        console.log('Error data')
                    }

                } catch (e) {
                    console.log('Error', e.message)
                }

            })

        })
    </script>

    <!-- Изменение телефона -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editPhoneForm = document.querySelector('.edit-phone')
            const inputPhone = editPhoneForm.querySelector('.edit-phone-input')
            const openEditPhoneButton = document.querySelector('#edit-phone-change')
            const errorPhone = document.querySelector('.error-phone')

            const blockPhone = document.querySelector('.user-data-phone')
            const phoneContext = document.querySelector('.user-phone')

            Inputmask({
                mask: "+375 (99) 999-99-99",
                placeholder: "_",
                showMaskOnHover: false,
                showMaskOnFocus: true,
                greedy: false
            }).mask(inputPhone);

            openEditPhoneButton.addEventListener('click', () => {
                blockPhone.classList.add('d-none')
                editPhoneForm.classList.remove('d-none')

                inputPhone.value = phoneContext.textContent
            })

            editPhoneForm.addEventListener('submit', async (e) => {
                e.preventDefault()
                const phone = inputPhone.inputmask.unmaskedvalue()

                errorPhone.textContent = ''
                errorPhone.classList.add('d-none')

                if (!phone || phone.length !== 9) {
                    errorPhone.textContent = 'Пожалуйста, введите номер телефона полностью.'
                    errorPhone.classList.remove('d-none')
                    return
                }

                const code = phone.substring(0, 2)
                const validCodes = ['29', '25', '33', '44']

                if (!validCodes.includes(code)) {
                    errorPhone.textContent = 'Неверный код оператора. Допустимы: 29, 25, 33, 44.'
                    errorPhone.classList.remove('d-none')
                    return
                }

                // запрос
                try {
                    const res = await fetch('/profile/change-profile', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: inputPhone.value,
                            type: 'phone'
                        })
                    })

                    const data = await res.json()

                    if (data.success) {
                        phoneContext.textContent = inputPhone.value
                        editPhoneForm.classList.add('d-none')
                        blockPhone.classList.remove('d-none')
                    } else {
                        console.log('Error data')
                    }

                } catch (e) {
                    console.log('Error', e.message)
                }
            })
        })
    </script>

    <!-- Изменение email -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const emailBlock = document.querySelector('.user-data-email')
            const emailContent = emailBlock.querySelector('.user-email')
            const editOpenEmailButton = document.querySelector('#edit-email-change')

            const editEmailForm = document.querySelector('.edit-email')
            const emailInput = editEmailForm.querySelector('.edit-email-input')
            const emailError = document.querySelector('.error-email')

            const checkButton = () => {
                if (emailContent.textContent) {
                    emailContent.classList.remove('d-none')
                    editOpenEmailButton.textContent = 'изменить'
                } else {
                    emailContent.classList.add('d-none')
                    editOpenEmailButton.textContent = 'привязать'
                }
            }

            checkButton()

            editOpenEmailButton.addEventListener('click', () => {
                emailBlock.classList.add('d-none')
                editEmailForm.classList.remove('d-none')

                emailInput.value = emailContent.textContent
            })

            editEmailForm.addEventListener('submit', async (e) => {
                e.preventDefault()

                emailError.textContent = ''
                emailError.classList.add('d-none')

                const emailValue = emailInput.value.trim()
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                if (emailValue && !emailRegex.test(emailValue)) {
                    emailError.textContent = 'Пожалуйста, введите корректный email.'
                    emailError.classList.remove('d-none')
                    return
                }

                // запрос
                try {
                    const res = await fetch('/profile/change-profile', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            email: emailValue,
                            type: 'email'
                        })
                    })

                    const data = await res.json()

                    if (data.success) {
                        emailContent.textContent = emailValue
                        editEmailForm.classList.add('d-none')
                        emailBlock.classList.remove('d-none')

                        checkButton()
                    } else {
                        console.log('Error data')
                    }

                } catch (e) {
                    console.log('Error', e.message)
                }
            })
        })

        document.addEventListener('DOMContentLoaded', function () {

            const checkboxes = document.querySelectorAll('.profile-checks input[type="checkbox"]');

            checkboxes.forEach(checkbox => {
                const checkboxId = checkbox.id;
                const savedState = localStorage.getItem(checkboxId);

                if (savedState !== null) {
                    checkbox.checked = savedState === 'true';
                }

                checkbox.addEventListener('change', function () {
                    localStorage.setItem(checkboxId, checkbox.checked);
                });
            });
        });

        //если будет много чекбоксов можно одной кнопкой будет потом удкалить!!
        //document.getElementById('reset-checkboxes').addEventListener('click', function () {
        //    const checkboxes = document.querySelectorAll('.profile-checks input[type="checkbox"]');
        //    checkboxes.forEach(checkbox => {
        //        localStorage.removeItem(checkbox.id);
        //        checkbox.checked = false;
        //    });
        //});

        document.addEventListener('DOMContentLoaded', function () {
            const uploadInput = document.getElementById('upload-image');
            const previewImage = document.getElementById('preview-image');


            uploadInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {

                        previewImage.innerHTML = '';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '120px';
                        img.style.height = '120px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '50%';
                        previewImage.appendChild(img);
                    };
                    reader.readAsDataURL(file);

                    uploadProfileImage(file);
                }
            });

            function uploadProfileImage(file) {
                const formData = new FormData();
                formData.append('image', file);

                fetch('/profile/upload-profile-image', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        //'Content-Type': 'multipart/form-data'
                    },
                    body: formData,
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            console.log('Изображение успешно загружено:', data.url);
                        } else {
                            console.error('Ошибка при загрузке изображения:', data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка сети:', error);
                    });
            }
        });
    </script>
@endpush