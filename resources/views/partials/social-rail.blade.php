@php
    $socialUrls = collect(config('site.socials'))->pluck('url', 'name');
    $rail = [
        ['name' => 'Facebook', 'icon' => 'facebook', 'url' => $socialUrls->get('Facebook', '#'), 'brand' => 'bg-[#1877F2] hover:bg-[#0f5fc4]'],
        ['name' => 'LinkedIn', 'icon' => 'linkedin', 'url' => $socialUrls->get('LinkedIn', '#'), 'brand' => 'bg-[#0A66C2] hover:bg-[#084d92]'],
        ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'url' => 'https://wa.me/'.config('site.whatsapp'), 'tooltip' => 'WhatsApp '.config('site.phone'), 'brand' => 'bg-[#25D366] hover:bg-[#1da851]'],
    ];
@endphp

<div id="social-rail" class="social-rail" aria-label="Social links">
    <div class="flex flex-col gap-2.5">
        @foreach ($rail as $item)
            <a
                href="{{ $item['url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="{{ $item['name'] }}"
                class="group relative grid h-11 w-11 place-items-center rounded-full text-white shadow-lg shadow-brand-950/25 ring-1 ring-white/20 transition duration-300 hover:scale-110 {{ $item['brand'] }}"
            >
                <x-icon :name="$item['icon']" class="h-5 w-5" />
                <span
                    class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-md bg-brand-950 px-2.5 py-1 text-[0.68rem] font-semibold text-white opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-focus-visible:opacity-100 sm:block">
                    {{ $item['tooltip'] ?? $item['name'] }}
                </span>
            </a>
        @endforeach
    </div>
</div>
