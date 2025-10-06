@extends('site.master')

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
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
        margin-bottom: 60px;
    }
</style>
@endsection

@section('content')

<section class="promotions__section container py-5">
    <div class="row d-flex flex-wrap">
        @forelse($actions as $action)
            @include('site.include.news.news-item', ['action' => $action])
        @empty
            <div class="col-12">
                <h2 class="text-center pt-5">Текст</h2>
                <p class="text-center">Текст</p>
                <div class="d-flex">
                    <img src="{{asset('assetsSite/images/About_us/go_buy_perfume.jpg')}}" alt="" style="max-width: 600px; margin: auto;">
                </div>
            </div>
        @endforelse
        
        <!-- <div class="col-6">
            <div class="promotion__div">
                <a class="promotion_link" href="#">
                    <div class="promotion_card">
                        <div class="promotion_image mb-3">
                            <img src="{{asset('assetsSite/images/About_us/avt3.png')}}" alt="">
                        </div>
                        <div class="promotion_text text-center">
                            Lorem Ipsum is simply dummy text of the printing 
                            and typesetting industry. Lorem Ipsum has been the 
                            industry's standard dummy text ever since the 1500s
                        </div>
                    </div>
                </a>
            </div>
        </div> -->
    </div>
</section>
@endsection