@extends('layouts.guest')

@section('overlay')
    <x-absolute.overlay-guest-home />
@endsection

@section('main')
    <div class="flex flex-col gap-12 justify-center items-center h-[100dvh] w-full">
        <img class="w-5/8 max-w-full md:max-w-80" src="{{ asset('assets/img/guest/text-logo.png') }}" alt="">

        <div class="relative w-full overflow-hidden" id="carousel-wrapper">
            <div class="flex snap-x snap-mandatory overflow-x-auto no-scrollbar" id="carousel">
                <!-- Items -->
                @foreach ($pelukis as $p)
                    <div
                        class="flex-shrink-0 w-64 mx-2 flex flex-col items-center gap-3 snap-center bg-marun py-4 px-2 rounded-xl border-4 border-orange">
                        <img class="w-full h-36 lg:h-auto object-contain aspect-square rounded-lg"
                            src="{{ $p->profile_picture }}" alt="{{ $p->name }}">
                        <a href="{{ route('guest.pelukis.detail', $p->id) }}"
                            class="bg-white text-marun px-12 py-2 rounded-full text-center font-joti border-4 border-orange">
                            {{ $p->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <span class="font-joti text-xl text-marun mt-6">Pilih Pelukis</span>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            const $carousel = $('#carousel');
            const $items = $('.flex-shrink-0');
            const itemWidth = $items.first().outerWidth(true); // Get the width of a single item

            let isSnapping = false;
            let isScrolling;

            // Function to snap the carousel to the nearest item
            function snapCarousel() {
                if (isSnapping) return;

                isSnapping = true;
                const scrollLeft = $carousel.scrollLeft();
                const currentIndex = Math.round(scrollLeft / itemWidth);
                const offset = itemWidth * currentIndex;

                $carousel.animate({
                    scrollLeft: offset
                }, 300, function() {
                    isSnapping = false;
                });
            }

            // Trigger scrollstop event after user stops scrolling
            $carousel.on('scroll', function() {
                clearTimeout(isScrolling);

                // Set timeout for snapping
                isScrolling = setTimeout(function() {
                    if (!isSnapping) {
                        snapCarousel();
                    }
                }, 150);
            });
        });
    </script>
@endsection

@section('css')
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        #carousel {
            padding-left: calc(50% - 8.5rem);
            padding-right: calc(50% - 8.5rem);
        }

        /* Untuk layar kecil, kurangi padding */
        @media (max-width: 640px) {
            #carousel {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
@endsection
