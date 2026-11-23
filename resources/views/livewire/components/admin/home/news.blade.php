<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>


<div>
    <div class="swiper ws-news-dashboard-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="relative w-full h-[179.93px] overflow-hidden">
                    <img src="{{ asset('storage/img/news-1.png') }}" class="w-full h-full object-cover" alt="">
                </div>
            </div>
            <div class="swiper-slide">
                <div class="relative w-full h-[179.93px] overflow-hidden">
                    <img src="{{ asset('storage/img/news-2.png') }}" class="w-full h-full object-cover" alt="">
                </div>
            </div>
            <div class="swiper-slide">
                <div class="relative w-full h-[179.93px] overflow-hidden">
                    <img src="{{ asset('storage/img/news-3.png') }}" class="w-full h-full object-cover" alt="">
                </div>
            </div>
        </div>
    </div>
</div>


@script
    <script>
        const swiper = new Swiper(".ws-news-dashboard-slider", {
            modules: [SwiperModules.Autoplay],
            speed: 400,
            autoplay: {
                delay: 5000
            },
            loop: true,
        });
    </script>
@endscript
