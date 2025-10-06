@extends('site.master')

@section('content')
    <section class="form-checkout">
        <div class="container">
            {{--@include('site.profile.pages.request-card')--}}
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    @include('site.auth.profile-tabs', ['current' => 'requests'])
                </div>
                <div class="tabs-page">
                    <div class="requests-wrapper">
                        <h1 class="tabs-page-title">Мои заявки</h1>
                        <div class="requests-block">
                            <div class="requests-block-wrapper">
                                @if($tickets->count())
                                    @foreach($tickets as $ticket)
                                        @include('site.profile.pages.ticket-item', ['ticket' => $ticket])
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        @include('site.profile.pages.support.support-form')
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
