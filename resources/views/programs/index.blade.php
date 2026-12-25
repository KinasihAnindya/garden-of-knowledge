@extends('layouts.public')

@section('title', 'Katalog Program · Garden of Knowledge')

@section('content')
    <div class="mx-auto flex w-full max-w-[1152px] flex-col gap-8 px-6 py-8 pb-16 xl:px-0">
        <section class="flex flex-col gap-2">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-[36px] sm:leading-[40px] text-brand">
                {{ $pageTitle }}
            </h1>
            @if ($pageSubtitle)
                <p class="text-[16px] font-normal leading-[24px] text-text-secondary">
                    {{ $pageSubtitle }}
                </p>
            @endif
        </section>

        <section class="flex flex-col gap-6">
            @forelse ($programs as $program)
                @php
                    $galleryPayload = $program->galleryItems->map(fn ($item) => [
                        'title' => $item->title,
                        'group_title' => $item->group_title,
                        'activity_date' => $item->activity_date ?: 'Tanggal kegiatan menyusul',
                        'image_url' => $item->image_url,
                        'card_bg' => $item->cardBgClass(),
                    ])->values();
                    $coverImageUrl = $program->image_url ?: $program->galleryItems->firstWhere('image_url', '!=', null)?->image_url;
                    $photoCount = $galleryPayload->count();
                    $hasDistinctDescription = $program->description && trim($program->description) !== trim((string) $program->summary);
                @endphp

                <button
                    id="program-{{ $program->slug }}"
                    type="button"
                    data-program-card
                    data-program-name="{{ $program->name }}"
                    data-program-summary="{{ $program->summary }}"
                    data-gallery="{{ $galleryPayload->toJson() }}"
                    aria-label="Buka galeri dokumentasi {{ $program->name }}"
                    class="group flex w-full cursor-pointer flex-col overflow-hidden rounded-[12px] text-left transition-all hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand md:flex-row {{ $program->cardBgClass() }}"
                >
                    <div class="p-4 md:w-[360px] md:shrink-0 lg:w-[420px]">
                        <div class="relative flex h-[220px] w-full items-center justify-center overflow-hidden rounded-[10px] bg-surface md:h-full md:min-h-[220px]">
                            @if ($coverImageUrl)
                                <img
                                    src="{{ $coverImageUrl }}"
                                    alt="{{ $program->name }}"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                >
                            @else
                                <span class="text-[14px] font-semibold leading-[20px] text-text-secondary">
                                    Foto program
                                </span>
                            @endif

                            @if ($photoCount > 0)
                                <span class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-[#1a2218]/75 px-3 py-1 text-[12px] font-semibold text-white backdrop-blur-xs">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <path d="m21 15-5-5L5 21" />
                                    </svg>
                                    {{ $photoCount }} dokumentasi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col justify-center gap-3 p-6 pt-2 md:p-8">
                        @if ($program->age_range || $program->schedule_label || ($program->quota_confirmed && $program->quota_label))
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($program->age_range)
                                    <span class="inline-flex items-center rounded-full bg-surface/80 px-3 py-1 text-[12px] font-semibold text-brand">
                                        Usia {{ $program->age_range }}
                                    </span>
                                @endif
                                @if ($program->schedule_label)
                                    <span class="inline-flex items-center rounded-full bg-surface/80 px-3 py-1 text-[12px] font-semibold text-text-secondary">
                                        {{ $program->schedule_label }}
                                    </span>
                                @endif
                                @if ($program->quota_confirmed && $program->quota_label)
                                    <span class="inline-flex items-center rounded-full bg-surface/80 px-3 py-1 text-[12px] font-semibold text-text-secondary">
                                        Kuota: {{ $program->quota_label }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        <h2 class="text-[22px] sm:text-[24px] font-semibold leading-[30px] text-brand">
                            {{ $program->name }}
                        </h2>

                        @if ($program->summary)
                            <p class="text-[15px] font-normal leading-[24px] text-text-primary">
                                {{ $program->summary }}
                            </p>
                        @endif

                        @if ($hasDistinctDescription)
                            <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                                {{ $program->description }}
                            </p>
                        @endif

                        @if ($program->learning_methods)
                            <p class="text-[13px] font-normal leading-[20px] text-text-secondary">
                                <span class="font-semibold text-text-primary">Metode belajar:</span>
                                {{ $program->learning_methods }}
                            </p>
                        @endif

                        <div class="pt-1 flex items-center gap-1.5 text-[13px] font-semibold text-warm">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="m21 15-5-5L5 21" />
                            </svg>
                            <span>
                                {{ $photoCount > 0 ? 'Klik kartu untuk geser galeri dokumentasi' : 'Klik kartu untuk membuka galeri dokumentasi' }}
                            </span>
                        </div>
                    </div>
                </button>
            @empty
                <div class="rounded-[12px] bg-brand-soft px-6 py-12 text-center">
                    <p class="text-[18px] font-semibold text-brand">Belum ada program tersedia</p>
                    <p class="mt-1 text-[14px] text-text-secondary">Program kegiatan akan segera ditambahkan.</p>
                </div>
            @endforelse
        </section>
    </div>

    {{-- Sliding Gallery Modal --}}
    <div
        id="program-gallery-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-[#1a2218]/75 p-4 backdrop-blur-xs sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="gallery-modal-title"
    >
        <div
            class="relative flex max-h-[90vh] w-full max-w-[920px] flex-col overflow-hidden rounded-[16px] bg-surface shadow-2xl"
            data-modal-panel
        >
            <div class="flex items-start justify-between gap-4 border-b border-border-default px-6 py-4">
                <div class="min-w-0">
                    <h2 id="gallery-modal-title" class="truncate text-[20px] font-semibold leading-[28px] text-brand">
                        Galeri Kegiatan
                    </h2>
                    <p id="gallery-modal-subtitle" class="mt-0.5 line-clamp-2 text-[14px] leading-[20px] text-text-secondary"></p>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <span id="gallery-modal-counter" class="hidden rounded-full bg-brand-soft px-3 py-1 text-[12px] font-semibold text-brand"></span>
                    <button
                        type="button"
                        id="gallery-modal-close"
                        aria-label="Tutup galeri"
                        class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-border-default text-text-primary transition-colors hover:bg-brand-soft"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex flex-1 flex-col gap-4 overflow-y-auto p-6">
                <div id="gallery-empty-state" class="hidden flex-col items-center justify-center gap-2 rounded-[12px] bg-brand-soft px-6 py-16 text-center">
                    <p class="text-[20px] font-semibold leading-[28px] text-brand">
                        Belum ada foto untuk ditampilkan
                    </p>
                    <p class="text-[14px] font-normal leading-[22px] text-text-secondary">
                        Dokumentasi akan ditampilkan saat tersedia.
                    </p>
                </div>

                <div id="gallery-slider-wrapper" class="hidden flex-col gap-4">
                    <div class="relative overflow-hidden rounded-[12px] bg-[#f4f5f3]">
                        <div
                            id="gallery-slider-track"
                            class="flex transition-transform duration-300 ease-out"
                        ></div>

                        <button
                            type="button"
                            id="gallery-prev"
                            aria-label="Foto sebelumnya"
                            class="absolute top-1/2 left-3 inline-flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-surface/90 text-brand shadow-md transition-colors hover:bg-surface"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>

                        <button
                            type="button"
                            id="gallery-next"
                            aria-label="Foto berikutnya"
                            class="absolute top-1/2 right-3 inline-flex h-11 w-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-surface/90 text-brand shadow-md transition-colors hover:bg-surface"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
                        <div class="text-center sm:text-left">
                            <p id="gallery-caption-title" class="text-[16px] font-semibold leading-[24px] text-brand"></p>
                            <p id="gallery-caption-meta" class="text-[13px] font-normal leading-[20px] text-text-secondary"></p>
                        </div>

                        <div id="gallery-dots" class="flex flex-wrap items-center justify-center gap-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('program-gallery-modal');
            const closeBtn = document.getElementById('gallery-modal-close');
            const titleEl = document.getElementById('gallery-modal-title');
            const subtitleEl = document.getElementById('gallery-modal-subtitle');
            const counterEl = document.getElementById('gallery-modal-counter');
            const emptyState = document.getElementById('gallery-empty-state');
            const sliderWrapper = document.getElementById('gallery-slider-wrapper');
            const sliderTrack = document.getElementById('gallery-slider-track');
            const prevBtn = document.getElementById('gallery-prev');
            const nextBtn = document.getElementById('gallery-next');
            const captionTitleEl = document.getElementById('gallery-caption-title');
            const captionMetaEl = document.getElementById('gallery-caption-meta');
            const dotsEl = document.getElementById('gallery-dots');

            if (!modal || !sliderTrack) {
                return;
            }

            let items = [];
            let currentIndex = 0;
            let lastFocusedElement = null;
            let touchStartX = null;

            const updateSlide = () => {
                if (items.length === 0) {
                    return;
                }

                sliderTrack.style.transform = `translateX(-${currentIndex * 100}%)`;
                counterEl.textContent = `${currentIndex + 1} / ${items.length}`;

                const activeItem = items[currentIndex];
                captionTitleEl.textContent = activeItem.title || 'Dokumentasi kegiatan';
                const metaParts = [activeItem.group_title, activeItem.activity_date].filter(Boolean);
                captionMetaEl.textContent = metaParts.join(' · ');

                dotsEl.querySelectorAll('button').forEach((dot, index) => {
                    const isActive = index === currentIndex;
                    dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                    dot.className = isActive
                        ? 'h-2.5 w-6 cursor-pointer rounded-full bg-brand transition-all'
                        : 'h-2.5 w-2.5 cursor-pointer rounded-full bg-border-strong/50 transition-all hover:bg-brand/60';
                });
            };

            const goToSlide = (nextIndex) => {
                if (items.length === 0) {
                    return;
                }

                currentIndex = (nextIndex + items.length) % items.length;
                updateSlide();
            };

            const buildSlides = () => {
                sliderTrack.innerHTML = '';
                dotsEl.innerHTML = '';

                items.forEach((item, index) => {
                    const slide = document.createElement('div');
                    slide.className = `flex h-[280px] w-full shrink-0 items-center justify-center sm:h-[400px] ${item.card_bg || 'bg-brand-soft'}`;

                    if (item.image_url) {
                        const img = document.createElement('img');
                        img.src = item.image_url;
                        img.alt = item.title || 'Foto kegiatan';
                        img.className = 'h-full w-full object-contain bg-[#1a2218]/5';
                        slide.appendChild(img);
                    } else {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'flex flex-col items-center gap-1 px-6 text-center';
                        const label = document.createElement('span');
                        label.className = 'text-[16px] font-semibold text-brand';
                        label.textContent = item.title || 'Foto kegiatan';
                        const hint = document.createElement('span');
                        hint.className = 'text-[13px] text-text-secondary';
                        hint.textContent = 'Foto dokumentasi menyusul';
                        placeholder.appendChild(label);
                        placeholder.appendChild(hint);
                        slide.appendChild(placeholder);
                    }

                    sliderTrack.appendChild(slide);

                    if (items.length > 1) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.setAttribute('aria-label', `Tampilkan foto ${index + 1}`);
                        dot.addEventListener('click', () => goToSlide(index));
                        dotsEl.appendChild(dot);
                    }
                });

                const showControls = items.length > 1;
                prevBtn.classList.toggle('hidden', !showControls);
                nextBtn.classList.toggle('hidden', !showControls);
            };

            const openModal = (card) => {
                lastFocusedElement = document.activeElement;
                titleEl.textContent = card.dataset.programName || 'Galeri Kegiatan';
                subtitleEl.textContent = card.dataset.programSummary || '';

                try {
                    items = JSON.parse(card.dataset.gallery || '[]');
                } catch {
                    items = [];
                }

                currentIndex = 0;

                if (items.length === 0) {
                    emptyState.classList.remove('hidden');
                    emptyState.classList.add('flex');
                    sliderWrapper.classList.add('hidden');
                    sliderWrapper.classList.remove('flex');
                    counterEl.classList.add('hidden');
                } else {
                    emptyState.classList.add('hidden');
                    emptyState.classList.remove('flex');
                    sliderWrapper.classList.remove('hidden');
                    sliderWrapper.classList.add('flex');
                    counterEl.classList.remove('hidden');
                    buildSlides();
                    updateSlide();
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                closeBtn.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
            };

            document.querySelectorAll('[data-program-card]').forEach((card) => {
                card.addEventListener('click', () => openModal(card));
            });

            closeBtn.addEventListener('click', closeModal);
            prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
            nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            sliderTrack.addEventListener('touchstart', (event) => {
                touchStartX = event.changedTouches[0]?.clientX ?? null;
            }, { passive: true });

            sliderTrack.addEventListener('touchend', (event) => {
                if (touchStartX === null || items.length <= 1) {
                    return;
                }

                const touchEndX = event.changedTouches[0]?.clientX ?? touchStartX;
                const deltaX = touchEndX - touchStartX;
                touchStartX = null;

                if (Math.abs(deltaX) >= 40) {
                    goToSlide(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
                }
            }, { passive: true });

            document.addEventListener('keydown', (event) => {
                if (modal.classList.contains('hidden')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeModal();
                } else if (event.key === 'ArrowLeft') {
                    goToSlide(currentIndex - 1);
                } else if (event.key === 'ArrowRight') {
                    goToSlide(currentIndex + 1);
                }
            });
        })();
    </script>
@endsection
