@extends('site.master')

@section('content')
    <!--  banner -->
    <section style="display: flex;justify-content: center;flex-wrap: wrap;">
        <div class="col-md-12" style="display: flex;align-items: center; flex-direction: column;">
            <h3 style="text-align: center; font-size: 25px; margin-bottom: 40px;">{{$action->name}}</h3>
            <div class="prd-about">
                <img class="img-responsive" src="{{asset($action->image)}}" alt="">
            </div>
        </div>
    </section>
        <!-- <p>Lorem Ipsum is not simply random text.</p> -->
    </section>
    <!-- end/ banner -->
    <!--out -->
    <section class="out-mission">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="item-text"><span>{!! $action->description !!}</span></div>
                </div>
            </div>
        </div>
    </section>
    <!--end/out -->
@endsection
