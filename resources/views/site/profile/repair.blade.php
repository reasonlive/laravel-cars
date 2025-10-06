@extends('site.master')
@section('styles')
    <style>
        .repair-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
    </style>
@endsection

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'repair'])
                </div>
                <div class="tabs-page">

                    <div>
                        <h1 class="tabs-page-title">Запросить оценку ремонта</h1>
                        <p class="repair-info">Заполните форму, чтобы получить профессиональную оценку стоимости ремонта
                            вашего автомобиля. Опишите проблему, с которой вы столкнулись, приложите фото и видео
                            повреждений или неисправностей. Это поможет нам увидеть суть проблемы и дать наиболее точную
                            оценку.</p>
                        @if (true)
                            <div class="repair-list">
                                @include('site.profile.pages.repair.repair-item', ['status' => 'await'])
                                @include('site.profile.pages.repair.repair-item', ['status' => 'done'])
                            </div>
                            <h2 class="tabs-page-title">Создать новую заявку</h2>
                        @endif
                        @include('site.profile.pages.repair.repair-form')

                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    <!-- Показ причины обращения -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reason-control').forEach(control => {
                control.addEventListener('click', () => {
                    const text = control.nextElementSibling

                    if (text) {
                        if (text.style.maxHeight !== '0px') {
                            control.classList.remove('open')
                            text.style.maxHeight = '0px'
                        } else {
                            control.classList.add('open')
                            text.style.maxHeight = text.scrollHeight + "px";
                        }
                    }
                })
            })

        })
    </script>
@endpush
