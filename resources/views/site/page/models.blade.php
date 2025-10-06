@extends('site.master')

@section('styles')
<style>
    .models {
        background-color: #fff;
    }

    .models-wrapper {
        width: 90dvw;
        margin: 0 auto 40px;
    }

    .models-title {
        font-weight: 800;
        font-size: 30px;
        color: #000;
        margin-top: 15px;
        margin-bottom: 20px;
    }
    
    .models-filter-list {
        display: flex;
        gap: 15px;

        margin-bottom: 30px;
    }

    .models-filter-button {
        padding: 12px 30px;
        border-radius: 8px;
        background-color: #f4f4f4;
        font-size: 16px;
        color: #000;

        @media (max-width: 992px) {
            font-size: 12px;
            padding: 6px 20px;
        }
    }

    .models-filter-button.active  {
        background-color: #1e1e1e;
        color: #fff;
    }

    .models-main-desc {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .models-list {
        display: flex;
        flex-direction: column;
        gap: 50px;
        margin-bottom: 40px;
    }

    .models-item {
        width: 100%;
        padding-top: 30px;
        display: grid;
        gap: 20px;

        @media (min-width: 1000px) {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .models-item-title {
        font-weight: 700;
        font-size: 25px;
        color: #000;
        margin-top: 0;
        margin-bottom: 10px;
    }

    .models-item-desc {
        margin-top: 0;
        margin-bottom: 20px;
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .models-item-table {
        border-collapse: separate;
        border-spacing: 20px 0;
        margin-left: -20px;
        margin-bottom: 30px;

        @media (max-width: 999px) {
            align-self: center;
        }
    }

    .models-item-table tr td:not(:first-child),
    .models-item-table tr th:not(:first-child) {
        text-align: center;
    }

    .models-item-table th {
        padding-bottom: 10px;
    }

    .models-item-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .models-item-left-controls {
        display: flex;
        gap: 20px;
        margin-top: auto;

        @media (max-width: 999px) {
            align-self: center;
        }
        
        @media (max-width: 494px) {
            flex-direction: column;
        }
    }  
    
    .models-item-left-controls .button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 225px;
        font-weight: 700;
        font-size: 16px;
    }

    .models-item-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .models-item-right img {
        width: 90%;
        max-width: 540px;
        height: 230px;
        object-fit: cover;

        @media (min-width: 1000px) {
            max-width: none;
            width: 90%;
        }

        @media (min-width: 1200px) {
            width: 70%;
        }

        @media (max-width: 494px) {
            object-fit: contain;
            max-height: 200px;
        }
    }

    .models-item-right-controls {
        display: flex;
        gap: 20px;
    }

    .models-item-control-color {
        position: relative;

        width: 55px;
        height: 55px;
        border-radius: 8px;
        border: 1px solid rgba(0, 0, 0, .2);
        cursor: pointer;
    }

    .models-item-control-color.active {
        top: -4px;
        left: -4px; 
        box-shadow: 4px 4px 0 0 rgba(0, 0, 0, 0.25);
    }
</style>
@endsection

@section('content')
    <div class="models">
        <div class="models-wrapper">
            <div class="breadcrumbs row" style="margin-left: 0;">
                <ul class="breadcrumbs-list">
                    <li class="breadcrumbs-item"><a href="{{route('home')}}">Главная</a></li>
                    <li class="breadcrumbs-item"><a href="#">Автомобили в наличии</a></li>
                    <li class="breadcrumbs-item"><a href="#">Haval</a></li>
                    <li class="breadcrumbs-item"><a href="#">Haval F7 Elite</a></li>
                </ul>
            </div>
            <h1 class="models-title">Модельный ряд Haval в Гродно</h1>
            <p class="models-main-desc">Автомобили марки Haval выделяются своим актуальным дизайном, высокой степенью надежности и комфортом. Этот китайский бренд сосредоточен на выпуске кроссоверов и внедорожников, предлагая разнообразный модельный ряд, в котором каждый сможет найти что-то по своему вкусу.</p>
    
            <ul class="models-list">
                @include('site.include.models-item')
                @include('site.include.models-item')
                @include('site.include.models-item')
            </ul>            
    
            <div class="form-order">
                <div class="form-order-head">
                    <h3>Новый HAVAL</h3>
                    <p>c официальной гарантией 5 лет</p>
                </div>
                <form action="#">
                    <div class="form-wrapper">
                        <input type="text" name="phone" placeholder="Номер телефона" />
                        <button class="button button--blue">Получить предложение</button>
                    </div>
                    <label class="form-confirm">
                        <input type="checkbox" name="confirm">
                        <span class="checkbox-view">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg>
                        </span>
                        <span class="confirm-text">Я подтверждаю, что ознакомлен(а) с <a href="https://avto.mediakit.by/politika-obrabotki-personalnyh-dannyh" target="_blank">Условиями обработки персональных данных</a> и даю своё
                        согласие на их обработку.</span>
                    </label>
                </form>
            </div>
            <h2 class="models-title">О Haval</h2>
            <p class="models-main-desc">Автомобили марки Haval выделяются своим актуальным дизайном, высокой степенью надежности и комфортом. Этот китайский бренд сосредоточен на выпуске кроссоверов и внедорожников, предлагая разнообразный модельный ряд, в котором каждый сможет найти что-то по своему вкусу.</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
           const colorControlLists = document.querySelectorAll('.models-item-right-controls')

           colorControlLists.forEach(list => {
                const colorTextElement = list.previousElementSibling

                const controlList = list.querySelectorAll('.models-item-control-color')

                controlList.forEach(item => {
                    const colorValue = item.getAttribute('data-color')
                    item.style.backgroundColor = colorValue

                    if (item.classList.contains('active')) {
                        const colorText = 
                    
                        colorTextElement.textContent = item.getAttribute('data-color-text')
                    }

                    item.addEventListener('click', () => {
                        controlList.forEach(i => i.classList.remove('active'))

                        item.classList.add('active')

                        colorTextElement.textContent = item.getAttribute('data-color-text')
                    })
                })
           })
        })
    </script>
@endpush





