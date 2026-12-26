<div class="group relative cursor-pointer trigger" @click="open{{$item->ISBN}} = true">
    <img src="{{ app(\App\Support\MediaStorage::class)->url('bookCover', $item->Cover) }}"
        alt="Front of men&#039;s Basic Tee in black."
        class="aspect-square w-full rounded-md bg-gray-700 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80 bg-blend-multiply">
    <div class="mt-4 flex justify-between">
        <div>
            <h3 class="text-sm text-gray-700">
                <a>
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    {{ $item->Judul }}
                    {{-- Title --}}
                </a>
            </h3>
            <p class="mt-1 text-sm text-gray-500">{{ $item->Author }}</p> {{-- Author --}}
        </div>
        <p class="text-sm font-medium text-gray-900">{{ "Rp" . number_format($item->Harga, 0, ",", ".") }}</p> {{-- Price --}}
    </div>
</div>
