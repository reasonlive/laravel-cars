@php
    /** @var \App\Models\UserAuto $userAuto */
@endphp
@extends('site.master')

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'garage', 'count' => 1])
                </div>
                <div class="tabs-page">
                    <div>
                        <h1 class="tabs-page-title title-card">{{$userAuto->getFullName()}}</h1>
                        @include('site.profile.pages.garage.garage-card')
                    </div>

                </div>
            </div>
        </div>
    </section>
    <div id="galleryModal" class="gallery-modal">
        <div class="gallery-modal-wrapper">
            <div class="gallery-modal-header">
                <h3 id="gallery-modal-title"></h3>
                <button id="closeGallery" class="close-gallery-btn">
                    <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.70718 1.29297L13.7072 13.293M13.293 1.29297L1.29297 13.293" stroke="#989AAB" stroke-width="2" />
                    </svg>
                </button>
            </div>
            <div class="swiper-container">
                <div class="swiper-wrapper"></div>

                <div class="swiper-button swiper-button-next"></div>
                <div class="swiper-button swiper-button-prev"></div>
            </div>
        </div>
    </div>

@endsection
