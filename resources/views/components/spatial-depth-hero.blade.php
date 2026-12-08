@props(['hero'])

<section id="hero-spatial" class="relative h-[400vh] w-full bg-white">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-orange-100/75 via-white to-white"></div>

    <div
        class="sticky top-0 flex h-[100svh] w-full items-center justify-center overflow-hidden"
        style="perspective: 1000px;"
    >
        <div
            id="spatial-scene"
            class="absolute inset-0 z-10"
            style="transform-style: preserve-3d;"
        >
            @foreach ($hero['cards'] as $index => $card)
                <div
                    data-spatial-card
                    class="pointer-events-none absolute left-1/2 top-1/2 aspect-[4/5] w-[28vw] sm:w-[21vw] md:w-[15vw]"
                    style="opacity: 0; z-index: {{ $index * 2 }}; transform: translate3d(-50%, -50%, {{ $index * 2 }}px) scale(0);"
                >
                    <div
                        data-spatial-card-inner
                        tabindex="0"
                        role="group"
                        aria-label="{{ $card['label'] }}: {{ $card['alt'] }}"
                        class="pointer-events-auto h-full w-full cursor-pointer rounded-2xl shadow-xl shadow-stone-900/10 ring-1 ring-stone-900/10 transition-all duration-500 will-change-transform hover:shadow-orange-500/20 hover:ring-orange-400 md:rounded-[1.5vw]"
                    >
                        <div class="relative h-full w-full overflow-hidden rounded-2xl bg-stone-100 md:rounded-[1.5vw]">
                            <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-tr from-black/15 via-transparent to-white/20"></div>
                            <img
                                src="{{ asset($card['src']) }}"
                                alt="{{ $card['alt'] }}"
                                width="860"
                                height="1024"
                                draggable="false"
                                @if ($index === 0) fetchpriority="high" @endif
                                class="absolute inset-0 h-full w-full object-cover object-top transition-transform duration-700 hover:scale-105"
                            />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div
            id="spatial-typography"
            class="absolute z-[5] flex max-w-3xl flex-col items-center px-6 text-center"
            style="transform: translateZ(0px);"
        >
            {{-- Eyebrow capsule badge dipertahankan sesuai konfirmasi eksplisit user (R-37 override) --}}
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50/90 px-3.5 py-1 backdrop-blur-md">
                <div class="spatial-pulse-dot h-2 w-2 animate-pulse rounded-full bg-orange-600"></div>
                <span class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                    {{ $hero['eyebrow'] }}
                </span>
            </div>

            <h1 class="text-4xl font-semibold tracking-tight text-stone-900 sm:text-6xl lg:text-[4.5vw] lg:leading-[1.05]">
                {{ $hero['headline'] }}
            </h1>

            <p class="mt-4 max-w-[44ch] text-base font-normal leading-relaxed text-stone-600 sm:text-lg">
                {{ $hero['subheadline'] }}
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a
                    href="#jurusan"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm shadow-orange-950/10 transition-colors hover:bg-orange-800"
                >
                    {{ $hero['cta_label'] }}
                </a>
                <a
                    href="#karya"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-6 py-2.5 text-sm font-medium text-stone-800 transition-colors hover:border-orange-500 hover:text-orange-700"
                >
                    Buka Etalase Karya
                </a>
            </div>
        </div>

        <div
            id="spatial-scroll-hint"
            class="pointer-events-none absolute bottom-8 left-1/2 z-20 -translate-x-1/2 text-center transition-opacity duration-300"
        >
        </div>
    </div>
</section>
