@extends('site.master')

@section('styles')
    <style>
        .bordered-item {
            border: 1px solid #ddd;
            padding: 15px;
            height: 100%;
        }

        .header__title,
        .header__price {
            font-size: 16px;
            font-weight: 600;
        }

        .header__price .price {
            color: #d1b575;
        }
        .header__price .currency {
            color: #bbbbbb;
        }

        .number_ul, .disc_ul,
        .our_shops {
            display: flex;
            flex-direction: column;
        }

        ol.number_ul li{
            font-size: 12px !important;
            line-height: 16px !important;
            font-weight: 400 !important;
            color: #93999e !important;
        }
        .disc_ul li{
            font-size: 12px !important;
            line-height: 16px !important;
            font-weight: 400 !important;
            color: #93999e !important;
        }
    </style>
@endsection


@section('content')
        
<!--out -->
<section class="blog blog_about_us container">
    <div class="title-top">
        <p>Ntrcn</p>
    </div>
    <div class="row d-flex justify-content-between flex-wrap">
        <p>Текст</p>
    </div>
</section>

@endsection