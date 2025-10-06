@extends('site.master')
@php
$items = new \Illuminate\Database\Eloquent\Collection();
$items = $items->merge($discounts)->merge($news)->sortBy('created_at')->reverse();
@endphp

@section('styles')
<style>
    .news {
        background-color: #fff;
    }

    .news-wrapper {
        width: 90dvw;
        margin: 0 auto 20px;
    }

    .news-title {
        font-weight: 800;
        font-size: 30px;
        color: #000;
        margin-top: 15px;
        margin-bottom: 20px;
    }

    .news-filter-list {
        display: flex;
        gap: 15px;

        margin-bottom: 30px;
    }

    .news-filter-button {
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

    .news-filter-button.active  {
        background-color: #1e1e1e;
        color: #fff;
    }

    .news-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(304px, 400px));

        gap: 20px;
        margin-bottom: 60px;
    }


    .news-item {
        border-radius: 8px;
        overflow: hidden;
        background-color: #f4f4f4;
        flex-shrink: 1;
        max-width: 815px;
    }

    .news-item a {
        height: 100%;
        width: 100%;

        display: flex;
        flex-direction: column;
    }

    .news-item img {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
    }

    .news-item div {
        padding: 5px 15px 10px;
    }

    .news-item h3 {
        font-weight: 400;
        font-size: 20px;
        margin-top: 0;
        margin-bottom: 3px;
        text-transform: none;
    }

    .news-item p {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
    }
</style>
@endsection

@section('content')

<div class="news">
    <div class="news-wrapper">
        <div class="breadcrumbs row" style="margin-left: 0;">
            <ul class="breadcrumbs-list">
                <li class="breadcrumbs-item"><a href="{{route('home')}}">Главная</a></li>
                <li class="breadcrumbs-item"><a href="#">Новости</a></li>
            </ul>
        </div>
        <h1 class="news-title">Новости</h1>
        <ul class="news-filter-list">
            <li class="news-filter-item">
                <button class="news-filter-button active" id="news-filter-all">Все</button>
            </li>
            <li class="news-filter-item">
                <button class="news-filter-button" id="news-filter-news">Новости</button>
            </li>
            <li class="news-filter-item">
                <button class="news-filter-button" id="news-filter-discounts">Акции</button>
            </li>
        </ul>
        <ul class="news-list">
            @if(count($items))
                @foreach($items as $item)
                    @include('site.include.news.news-item', ['item' => $item])
                @endforeach
            @endif
        </ul>
        <!-- $news->render('pagination.default') -->
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterNewsButtons = document.querySelectorAll('.news-filter-button')

            filterNewsButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const currentActiveButton = document.querySelector('.active');
                    currentActiveButton.classList.remove('active');
                    button.classList.add('active');

                    switch (button.id) {
                        case 'news-filter-all':
                            document.querySelectorAll('.news-item').forEach(item => item.classList.remove('d-none'))
                            break;
                        case 'news-filter-news':
                            document.querySelectorAll('.news-item-news').forEach(item => item.classList.remove('d-none'))
                            document.querySelectorAll('.news-item-discount').forEach(item => item.classList.add('d-none'))
                            break;
                        case 'news-filter-discounts':
                            document.querySelectorAll('.news-item-discount').forEach(item => item.classList.remove('d-none'))
                            document.querySelectorAll('.news-item-news').forEach(item => item.classList.add('d-none'))
                            break;
                    }
                })
            })

            const shortDescElems = document.querySelectorAll('.news-short-desc') 


            shortDescElems.forEach(el => {
                const text = el.textContent.trim()

                if (text.length > 75) {
                    let short = text.slice(0, 75);
                    const lastSpace = short.lastIndexOf(' ')
                    short = short.slice(0, lastSpace)
                    short = short.replace(/[\s.,;:!?]+$/, '');
                    el.textContent = short + '...'
                }
            })
        })
    </script>
@endpush
