<div class="relative mb-5" @click="open = true">
    <img src="{{ app(\App\Support\MediaStorage::class)->url('bookCover', $item->Cover) }}" alt="Front of men&#039;s Basic Tee in black."
        class="aspect-square w-full rounded-md bg-gray-700 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80 bg-blend-multiply cursor-pointer">
    <div class="mt-4 flex justify-between">
        <div>
            <h3 class="text-sm text-gray-700 cursor-pointer">
                <a>
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    {{ $item->Judul }}
                    {{-- Title --}}
                </a>
            </h3>
            <p class="mt-1 text-sm text-gray-500">{{ $item->Author }}</p> {{-- Author --}}
            <div class="flex justify-between mt-2 absolute">
                <button type="button"
                    class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800" id="updateModalButton" data-modal-target="update{{ $item->ISBN }}"
                    data-modal-toggle="update{{ $item->ISBN }}">Edit</button>
                <button type="button"
                    class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900" id="deleteButton" data-modal-target="delete{{ $item->ISBN }}" data-modal-toggle="delete{{ $item->ISBN }}">Delete</button>
            </div>
        </div>
        <p class="text-sm font-medium text-gray-900">{{ "Rp" . number_format($item->Harga, 0, ",", ".") }}</p> {{-- Price --}}
    </div>
</div>
