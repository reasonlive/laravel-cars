@extends('site.master')
@section('styles')
    <style>
        .support-list {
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
                    @include('site.auth.profile-tabs', ['current' => 'support'])
                </div>
                <div class="tabs-page">

                    <div>
                        <h1 class="tabs-page-title">Техническая поддержка</h1>
                        @if (true)
                            <div class="support-list">
                                @include('site.profile.pages.support.support-item', ['status' => 'await'])
                                @include('site.profile.pages.support.support-item', ['status' => 'answer'])
                                @include('site.profile.pages.support.support-item', ['status' => 'done'])
                            </div>
                        @endif
                        @include('site.profile.pages.support.support-form')
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
