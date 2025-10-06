@extends('site.master')
@section('styles')
    <style>
        .empty-notifications {
            font-weight: 400;
            font-size: 20px;
            color: #000;
        }

        .notifications-wrapper {
            padding: 20px;
            background-color: #fafafa;
            min-height: 530px;


            @media (min-width: 1550px) {
                display: grid;
                grid-template-columns: 360px auto;
            }
        }

        .notifications-list-wrapper {
            display: flex;
            flex-direction: column;

            @media (min-width: 1550px) {
                max-width: 350px;
                height: 100%;
                border-right: 1px solid #989aab;
            }
        }

        .notifications-list-wrapper .notifications-list {
            max-width: 350px;

            @media (min-width: 1550px) {
                min-height: 450px;
                max-height: 450px;

                overflow-y: auto;
                padding-right: 20px;
            }
        }

        .notifications-list-wrapper .clear-notifications {
            margin-top: 20px;
            margin-right: 20px;

            font-weight: 400;
            font-size: 16px;
            color: #989aab;
            background-color: transparent;
        }

        .notifications-list-wrapper .notifications-list .notifications-item {
            margin-bottom: 20px;
            width: 100%;
        }

        .notifications-list-wrapper .notifications-list .notifications-item a {
            font-weight: 400;
            font-size: 16px;
            color: #000;
            display: block;
            width: 100%;
            height: 100%;
        }

        .notifications-list-wrapper .notifications-list .notifications-item.unread a {
            font-weight: 700;
        }
    </style>
@endsection

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'notifications'])
                </div>
                <div class="tabs-page">


                    <div>
                        <h1 class="tabs-page-title">Уведомления</h1>

                        @if(false)
                            <p class="empty-notifications">У вас нет новых уведомлений.</p>
                        @else
                            <div class="notifications-wrapper">
                                <div class="notifications-list-wrapper">
                                    <ul class="notifications-list">
                                        <li class="notifications-item unread">
                                            <a href="#">Уведомление ещё не просмотрено.</a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                        <li class="notifications-item">
                                            <a href="#">
                                                Уведомление уже просмотрено, больше не требуется внимание.
                                            </a>
                                        </li>
                                    </ul>
                                    <button class="clear-notifications">
                                        Очистить историю уведомлений
                                    </button>
                                </div>
                                @include('site.profile.pages.notifications.notifications-item')
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="galleryModal" class="gallery-modal">

    </div>

@endsection
