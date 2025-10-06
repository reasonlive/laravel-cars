@extends('site.master')

@section('content')
    <style>

        .request-card-head {
            font-weight: 400;
            font-size: 12px;
            color: #989aab;

            margin-bottom: 30px;
        }

        .request-card-head span {
            font-weight: 700;
        }

        .request-card-wrapper .button {
            width: 100%;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .request-card-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .request-card-item {
            padding: 15px;
            border-radius: 8px;
        }

        .request-card-item--admin {
            background-color: #f4f4f4;
        }

        .request-card-item {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .request-card-first-item {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .request-card-admin-name {
            font-weight: 700;
            font-size: 16px;
            color: #000;
            margin: 0;
        }

        .request-card-user-name {
            font-weight: 700;
            font-size: 16px;
            color: #000;
            text-align: right;
            margin: 0;
        }

        .request-card-time {
            font-weight: 400;
            font-size: 16px;
            text-align: right;
            color: #989aab;
            margin: 0;
        }

        .request-card-first-head {
            font-weight: 400;
            font-size: 16px;
            color: #000;
        }

        .request-card-first-head span {
            font-weight: 700;
        }

        .request-card-images {
            width: 100%;
            position: relative;
            height: 480px;

            display: grid;
        }

        .request-card-image-item {
            height: 100%;
        }

        .request-card-image-dots {
            position: relative;
            width: 100%;
            height: 100%;
            cursor: pointer;
            z-index: 100;
        }

        .request-card-image-dots::after {
            content: '';
            position: absolute;
            top: calc(100% + 10px);
            /* width: 100%; */
            width: calc(100% - 20px);
            height: 5px;
            border-radius: 2px;

            background-color: #d9d9d9;
        }

        .request-card-image-dots.active::after {
            background-color: #1e1e1e;
        }

        .request-card-image-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: absolute;
            top: 0;
            left: 0;

            opacity: 0;
        }

        .request-card-image-item.active img {
            opacity: 1;
        }
    </style>

    <section>
        <div class="tabs-wrapper">
            <div class="tabs-container">
                @include('site.auth.profile-tabs', ['current' => 'requests'])
            </div>
            <div class="tabs-page">
                <div class="request-card-wrapper">
                    <h1 class="tabs-page-title">История обращения</h1>

                    <p class="request-card-head">к заявке {{$ticket->getNumber()}} от <span>{{$ticket->getDate()}}</span></p>
                    <button
                        class="button button--blue"
                        id="request-open-modal"
                        data-ticket-number="{{$ticket->getNumber()}}"
                        data-ticket-date="{{$ticket->getDate()}}"
                        data-ticket-id="{{$ticket->id}}"
                    >
                        Задать вопрос
                    </button>
                    <ul class="request-card-list">
                        @php
                        $comments = \App\Models\TicketComment::query()->where('ticket_id', $ticket->id)->get();
                        @endphp
                        @if(count($comments))
                            @foreach($comments as $comment)
                                <li class="request-card-item @if($comment->type === 'ADMIN') request-card-item--admin @endif">
                                    <p class="@if($comment['type'] === 'admin') request-card-admin-name @else request-card-user-name @endif">{{$comment->title}}</p>
                                    {{$comment->message}}
                                    <p class="request-card-time">{{$comment->getDate()}}</p>
                                </li>
                            @endforeach
                        @endif
                        <li class="request-card-first-item">
                            <p class="request-card-first-head">{{$ticket->getNumber()}} от <span>{{$ticket->getDate()}}</span></p>
                            {{$ticket->description}}
                            <ul class="request-card-images">
                                @if($ticket->media)
                                    @foreach($ticket->media as $path)
                                        <li class="request-card-image-item active">
                                            <div class="request-card-image-dots active"></div>
                                            <img src="{{asset($path)}}" alt="">
                                        </li>
                                    @endforeach
                                @endif

                                {{--<li class="request-card-image-item">
                                    <div class="request-card-image-dots"></div>
                                    <img src="https://avatars.mds.yandex.net/i?id=5651bc62b5510c172120ae38c2b5a80a5a618be1-6202880-images-thumbs&n=13" alt="">
                                </li>
                                <li class="request-card-image-item">
                                    <div class="request-card-image-dots"></div>
                                    <img src="https://avtonovostidnya.ru/wp-content/uploads/2021/08/haval-h6s-2-e1630136061285-1456x767.jpg" alt="">
                                </li>
                                <li class="request-card-image-item">
                                    <div class="request-card-image-dots"></div>
                                    <img src="https://avatars.mds.yandex.net/i?id=5651bc62b5510c172120ae38c2b5a80a5a618be1-6202880-images-thumbs&n=13" alt="">
                                </li>
                                <li class="request-card-image-item">
                                    <div class="request-card-image-dots"></div>
                                    <img src="https://avtonovostidnya.ru/wp-content/uploads/2021/08/haval-h6s-2-e1630136061285-1456x767.jpg" alt="">
                                </li>--}}
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Показ причины обращения -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const imagesList = document.querySelector('.request-card-images')
            const imageItems = imagesList.querySelectorAll('.request-card-image-item')
            const imageDots = imagesList.querySelectorAll('.request-card-image-dots')

            if (imageItems.length) {
                imagesList.style.gridTemplateColumns = `repeat(${imageItems.length}, auto)`

                imageItems.forEach(item => {
                    item.addEventListener('mouseenter', () => {
                        imageItems.forEach(i => i.classList.remove('active'))
                        imageDots.forEach(i => i.classList.remove('active'))

                        item.classList.add('active')
                        item.querySelector('.request-card-image-dots').classList.add('active')
                    })
                })
            } else {
                imagesList.classList.add('d-none')
            }
        })
    </script>
@endsection
