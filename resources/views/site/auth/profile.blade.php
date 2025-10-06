@extends('site.master')

@section('content')
    <section class="form-checkout">
        <div class="container">
            <div class="tabs-wrapper">
                <div class="tabs-container">
                    <!-- @include('site.auth.profile-tabs', ['current' => 'profile']) -->
                    <!-- @include('site.auth.profile-tabs', ['current' => 'notifications']) -->
                    <!-- @include('site.auth.profile-tabs', ['current' => 'points']) -->
                    @include('site.auth.profile-tabs', ['current' => 'garage'])
                    <!-- @include('site.auth.profile-tabs', ['current' => 'requests']) -->
                    <!-- @include('site.auth.profile-tabs', ['current' => 'repair']) -->
                    <!-- @include('site.auth.profile-tabs', ['current' => 'support']) -->
                </div>
                <div class="tabs-page">
                    <!-- @include('site.profile.pages.profile') -->
                    <!-- @include('site.profile.pages.notifications.notifications') -->
                    <!-- @include('site.profile.pages.points') -->
                    @include('site.profile.pages.garage.garage')
                    <!-- @include('site.profile.pages.requests.requests') -->
                    <!-- @include('site.profile.pages.repair.repair') -->
                    <!-- @include('site.profile.pages.support.support') -->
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
                        <path d="M1.70718 1.29297L13.7072 13.293M13.293 1.29297L1.29297 13.293" stroke="#989AAB"
                              stroke-width="2"/>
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
@push('scripts')
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>


    <!-- Слайдер для фото-->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modalGallery = document.getElementById('galleryModal')

            const swipperWrapper = modalGallery.querySelector('.swiper-wrapper')
            const closeGalleryButton = document.getElementById('closeGallery')

            const galleryElems = document.querySelectorAll('.swiper-gallery-wrapper')

            const galleryTitle = document.getElementById('gallery-modal-title')

            let swiper

            const openGallery = (gallery) => {
                swipperWrapper.innerHTML = ''

                swiper = ''

                const sliderTitle = gallery.dataset.title

                galleryTitle.innerHTML = sliderTitle

                const slides = gallery.querySelectorAll('.swiper-gallery-item')
                slides.forEach(slide => {
                    const cloneSlide = slide.cloneNode(true)
                    cloneSlide.classList.add('swiper-slide')
                    swipperWrapper.append(cloneSlide)
                })

                swiper = new Swiper('.swiper-container', {
                    loop: true,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });

                modalGallery.classList.add('active')
            }

            const closeGallery = () => {
                modalGallery.classList.remove('active')
            }

            galleryElems.forEach(gallery => {
                gallery.addEventListener('click', () => {
                    openGallery(gallery)
                })
            })

            closeGalleryButton.addEventListener('click', closeGallery)

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeGallery();
                }
            });
        });
    </script>

    <!-- Ограничение показа фото для в item -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const galleryElems = document.querySelectorAll('.garage-item-images')

            galleryElems.forEach(elem => {
                const items = elem.querySelectorAll('.swiper-gallery-item')

                if (window.innerWidth < 1200) {
                    items.forEach((item, id) => {
                        if (id === 0) {
                            if (item.offsetWidth === 50) {
                                item.setAttribute('data-value', `+ ${items.length}`)
                            } else {
                                item.setAttribute('data-value', `+ ${items.length} фото`)
                            }
                            item.classList.add('last-visible')
                        } else {
                            item.classList.add('d-none')
                        }
                    })
                } else {
                    if (items.length <= 3) {
                        return
                    } else {
                        items.forEach((item, id) => {
                            if (id <= 1) {
                                return
                            } else if (id === 2) {
                                if (item.offsetWidth === 50) {
                                    item.setAttribute('data-value', `+ ${items.length - 2}`)
                                } else {
                                    item.setAttribute('data-value', `+ ${items.length - 2} фото`)
                                }
                                item.classList.add('last-visible')
                            } else {
                                item.classList.add('d-none')
                            }
                        })
                    }
                }
            })
        });
    </script>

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


