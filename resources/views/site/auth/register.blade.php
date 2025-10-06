@extends('site.master')

@section('styles')
<style>
    .form-details {
        max-width: 900px !important;
    }

    .error-border {
        border: 1px solid red;
    }

    .error-registration {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        font-size: 12px;
        color: #fa0909;
        z-index: 1001;
        margin-left: 15px;
    }

    .product label {
        flex-shrink: 10;
    }
</style>
@endsection

@section('content')

<section class="form-checkout">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-12 form-details m-auto" id="registrationElement" style="display:flex; justify-content: center;">
                <form id="registrationForm">
                @csrf
                    <div class="">
                        <h2 style="text-align: center;">Регистрация</h2>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="first-name">Ваше имя *</label>
                            <input style="border-radius: 8px;" type="text" id="first-name" name="first-name" placeholder="Введите имя">
                            <span class="error-registration d-none error-first-name"></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="middle-name">Ваше отчество</label>
                            <input style="border-radius: 8px;" type="text" id="middle-name" name="middle-name" placeholder="Введите отчество">
                            <span class="error-registration d-none error-middle-name"></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="last-name">Ваша фамилия *</label>
                            <input style="border-radius: 8px;" type="text" id="last-name" name="last-name" placeholder="Введите фамилию">
                            <span class="error-registration d-none error-last-name"></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="phone">Ваш номер телефона *</label>
                            <input style="border-radius: 8px;" type="text" id="phone" name="phone" placeholder="Введите номер телефона">
                            <span class="error-registration d-none error-phone"></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="birth-date">Дата рождения *</label>
                            <input style="border-radius: 8px;" type="date" id="birth-date" name="birth-date">
                            <span class="error-registration d-none error-birth-date"></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="email">Ваш email</label>
                            <input style="border-radius: 8px;" type="email" id="email" name="email" placeholder="Введите Email">
                            <span class="error-registration d-none error-email"></span>
                        </div>
                        <div class="product">
                            <div class="col-12 item-ip d-flex align-items-center">
                                <input type="checkbox" name="consent_1" id="consent_1" style="height: 15px;width: 15px;margin: 0;">
                                <label for="consent_1" style="margin: 0;margin-left: 10px;">
                                    Получать рассылку о важных изменениях на сайте.
                                </label>
                            </div>

                            <div class="col-12 item-ip d-flex align-items-center">
                                <input type="checkbox" name="consent_2" id="consent_2" style="height: 15px;width: 15px;margin: 0;">
                                <label for="consent_2" style="margin: 0;margin-left: 10px;">
                                    Я даю свое согласие <span style="font-weight: 700;">ООО «ГродноАвтоСервис»</span> на обработку моих персональных данных для создания, администрирования аккаунта и формирования базы с предоставлением.
                                </label>
                                <span class="error-registration d-none error-consent_2">Обязательное поле</span>
                            </div>

                            <div class="col-12 item-ip d-flex align-items-center">
                                <input type="checkbox" name="consent_3" id="consent_3" style="height: 15px;width: 15px;margin: 0;">
                                <label for="consent_3" style="margin: 0;margin-left: 10px;">
                                    Мне разъяснены <a href="#" style="font-weight: 700; color: inherit; text-decoration: underline;">Порядок обработки персональных данных</a> посредством <span style="font-weight: 700;">ООО «ГродноАвтоСервис»</span>, права, связанные с обработкой персональных данных, механизм их реализации, а также последствия дачи мной согласия или отказа в даче такого.
                                </label>
                                <span class="error-registration d-none error-consent_3">Обязательное поле</span>
                            </div>
                        </div>

                    </div>
                    <div class="btn-pay">
                        <button  type="submit" id="registerButton" class="button button--black" style="margin: 0 auto; font-size: 16px; width: 240px; min-height: 40px; font-size: 16px;">Зарегистрироваться</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalOverlay = document.getElementById('modal-overlay') // Оверлей всех модалок
        const modalServiceConfirm = document.querySelector('.modal-service-check') // Модалка успеха
        const modalFail = document.querySelector('.modal-service-fail') // Модалка провала

        const registrationForm = document.querySelector('#registrationForm') // Форма регистрации
        const submitButton = registrationForm.querySelector('#registerButton') 

        const firstNameInput = registrationForm.querySelector('#first-name')
        const firstNameError = registrationForm.querySelector('.error-first-name')

        const middleNameInput = registrationForm.querySelector('#middle-name')
        const middleNameError = registrationForm.querySelector('.error-middle-name')

        const lastNameInput = registrationForm.querySelector('#last-name')
        const lastNameError = registrationForm.querySelector('.error-last-name')

        const phoneInput = registrationForm.querySelector('#phone')
        const phoneError = registrationForm.querySelector('.error-phone')

        const birthDateInput = registrationForm.querySelector('#birth-date')
        const birthDateError = registrationForm.querySelector('.error-birth-date')

        const emailInput = registrationForm.querySelector('#email')
        const emailError = registrationForm.querySelector('.error-email')

        const consent1 = registrationForm.querySelector('#consent_1')

        const consent2 = registrationForm.querySelector('#consent_2')
        const consent2Error = registrationForm.querySelector('.error-consent_2')

        const consent3 = registrationForm.querySelector('#consent_3')
        const consent3Error = registrationForm.querySelector('.error-consent_3')

        Inputmask({
            mask: "+375 (99) 999-99-99",
            placeholder: "_",
            showMaskOnHover: false,
            showMaskOnFocus: true,
            greedy: false
        }).mask(phoneInput);

        registrationForm.addEventListener('submit', async (e) => {
            e.preventDefault()

            document.querySelectorAll('.error-registration').forEach(error => {
                error.classList.add('d-none')
            })

            let hasError = false

            const firstName = firstNameInput.value.trim()

            if (!firstName || firstName.length < 3) {
                firstNameError.textContent = 'Имя не может быть короче 3 символов' 
                firstNameError.classList.remove('d-none')
                hasError = true
            } else if (firstName.length > 50) {
                firstNameError.textContent = 'Имя не может быть длиннее 50 символов' 
                firstNameError.classList.remove('d-none')
                hasError = true
            }

            const middleName = middleNameInput.value.trim()

            if (middleName.length > 50) {
                middleNameError.textContent = 'Отчество не может быть длиннее 50 символов' 
                middleNameError.classList.remove('d-none')
                hasError = true
            }
            
            const lastName = lastNameInput.value.trim()

            if (!lastName || lastName.length < 3) {
                lastNameError.textContent = 'Фамилия не может быть короче 3 символов' 
                lastNameError.classList.remove('d-none')
                hasError = true
            } else if (lastName.length > 50) {
                lastNameError.textContent = 'Фамилия не может быть длиннее 50 символов' 
                lastNameError.classList.remove('d-none')
                hasError = true
            }

            const phone = phoneInput.inputmask.unmaskedvalue()

            if (!phone || phone.length !== 9) {
                phoneError.textContent = 'Пожалуйста, введите номер телефона полностью.'
                phoneError.classList.remove('d-none')
                hasError = true
            } else {
                const code = phone.substring(0, 2)
                const validCodes = ['29', '25', '33', '44']

                if (!validCodes.includes(code)) {
                    phoneError.textContent = 'Неверный код оператора. Допустимы: 29, 25, 33, 44.'
                    phoneError.classList.remove('d-none')
                    hasError = true
                }
            }

            const email = emailInput.value.trim()
            const emailRegex = /^[a-z0-9]+([._%+-]?[a-z0-9]+)*@[a-z0-9-]+(\.[a-z]{2,})+$/i

            if (email && !emailRegex.test(email)) {
                emailError.textContent = 'Введите корректный email'
                emailError.classList.remove('d-none')
                hasError = true
            }


            const birthDateValue = birthDateInput.value;
            const today = new Date();
            const birthDate = new Date(birthDateValue);

            if (!birthDateValue) {
                birthDateError.textContent = 'Укажите дату рождения';
                birthDateError.classList.remove('d-none');
                hasError = true;
            } else if (birthDateValue.length !== 10) {
                birthDateError.textContent = 'Введите корректную дату рождения';
                birthDateError.classList.remove('d-none');
                hasError = true;
            } else if (birthDate > today) {
                birthDateError.textContent = 'Дата рождения не может быть в будущем';
                birthDateError.classList.remove('d-none');
                hasError = true;
            }

            if (!consent2.checked) {
                consent2Error.textContent = 'Обязательное поле';
                consent2Error.classList.remove('d-none');
                hasError = true;
            }

            if (!consent3.checked) {
                consent3Error.textContent = 'Обязательное поле';
                consent3Error.classList.remove('d-none');
                hasError = true;
            }

            if (hasError) return

            // удалить когда будет запрос
            console.log({
                firstName,
                middleName,
                lastName,
                phone,
                email,
                birthDate: birthDateValue,
                consent1: consent1.checked,
                consent2: consent2.checked,
                consent3: consent3.checked
            })

            // запрос
            try {
                submitButton.disabled = true
                submitButton.textContent = 'Отправка...'

                const res = await fetch('{{ route("registrationUser") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        firstName,
                        middleName,
                        lastName,
                        phone,
                        email,
                        birthDate: birthDateValue,
                        consent1: consent1.checked,
                        consent2: consent2.checked,
                        consent3: consent3.checked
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
                submitButton.disabled = false
                submitButton.textContent = 'Зарегистрироваться'
            }
        })
    })
</script>

@endpush
