@props(['href' => route('home')])

<a href="{{ $href }}" class="inline-flex shrink-0 items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/80 rounded-lg">
    <img src="{{ asset('images/logo-mark.svg') }}" alt="Logo Garden of Knowledge" width="38" height="40" class="block h-[40px] w-[37.5px] shrink-0">
    <span class="text-[16px] font-semibold leading-[18px] text-white whitespace-nowrap">
        Garden of<br>Knowledge
    </span>
</a>
