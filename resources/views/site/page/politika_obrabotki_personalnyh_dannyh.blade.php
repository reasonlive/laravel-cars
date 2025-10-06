@extends('site.master')

@section('styles')
    <style>
        .tehosmotr h1 {
            color: #000;
            font-size: 30px;
            text-align: center;
            margin-bottom: 30px;
        }

        .tehosmotr-top {
            position: relative;
            margin-bottom: 60px;
        }

        .tehosmotr-top h1 {
            margin-top: 0;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 30px;
            text-align: center;
            line-height: 150%;

            @media (max-width: 992px) {
                font-size: 20px;
            }
        }

        .tehosmotr-top img {
            object-fit: cover;
            width: 100%;
            height: 400px;
        }

        .tehosmotr h2,
        .tehosmotr h3,
        .tehosmotr h4,
        .tehosmotr h5,
        .tehosmotr h6 {
            font-size: 25px;
            text-transform: none;
        }


        .tehosmotr p {
            color: #000;
        }

        .tehosmotr p span {
            font-size: inherit !important;
        }

        .tehosmotr ul {
            display: flex;
            flex-direction: column;
            gap: 10px;
            color: #000;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('content')

<section class="tehosmotr">
    <div class="container" style="margin: 20px auto;">
        {!! $pageconstruct->content  !!}
    </div>
</section>

@endsection
