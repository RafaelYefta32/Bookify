@extends('layout/app')

@section('content')
    @php
        use App\Models\Buku;
        use App\Models\Keranjang;
        use App\Models\Keranjang_buku;

        $krj = Keranjang::where('ID_User', Auth::user()->id)->first();
        $idc = $krj->ID_Keranjang;

        $totalItems = Keranjang_buku::where('ID_Keranjang', $idc)->count();

        // $buku = Buku::paginate(10);

    @endphp

    <x-navbar></x-navbar>

    <section class="bg-white dark:bg-gray-900 py-2">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md sm:text-center">
                <h2 class="mb-4 text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl dark:text-white">Find Your
                    Book!</h2>
                <form action="#">
                    <div class="items-center mx-auto mb-3 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                        <div class="relative w-full">
                            <label for="search"
                                class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Email
                                address</label>
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                </svg>
                            </div>
                            <input
                                class="block p-3 px-5 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                placeholder="Enter book title, author, or category" type="text" id="search"
                                name="search" required="" autocomplete="off">
                        </div>
                        <div>
                            <button type="submit"
                                class="py-3 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="bg-white">
        <div class="mx-5 max-w-2xl px-4 py-4 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">

            <h2 class="text-2xl font-bold tracking-tight text-gray-900 mb-4">Here's your result</h2>

            {{-- kirim data buku di product dan modal, nanti x-product sama x-modal masuk ke foreach (loop) --}}
            {{ $buku->links() }}

            <div
                class="mt-8 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8 cursor-pointer mb-3">
                @foreach ($buku as $item)
                    @php
                        $checkPro = DB::table('tbkeranjang_buku')
                            ->where('ID_Keranjang', $idc)
                            ->where('ISBN', $item->ISBN)
                            ->exists();
                        // dd($checkPro);
                    @endphp
                    <!-- Produk -->
                    <div x-data="{ open{{ $item->ISBN }}: false }">
                        <x-product :item="$item"></x-product>
                        <!-- Modal -->
                        {{-- <x-modal.modal :item="$item"></x-modal.modal> --}}
                        <div class="fixed inset-0 z-10 w-screen overflow-y-auto" x-show="open{{ $item->ISBN }}">
                            <div
                                class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                                <div
                                    class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
                                    <div
                                        class="relative flex w-full items-center overflow-hidden bg-white px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
                                        <button type="button"
                                            class="absolute right-4 top-4 text-gray-400 hover:text-gray-500 sm:right-6 sm:top-8 md:right-6 md:top-6 lg:right-8 lg:top-8"
                                            @click="open{{ $item->ISBN }} = false">
                                            <span class="sr-only">Close</span>
                                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor" aria-hidden="true" data-slot="icon">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                        </button>

                                        <div
                                            class="grid w-full grid-cols-1 items-start gap-x-6 gap-y-8 sm:grid-cols-12 lg:gap-x-8">
                                            <img src="{{ app(\App\Support\MediaStorage::class)->url('bookCover', $item->Cover) }}" alt="Book Cover"
                                                class="aspect-[2/3] w-full rounded-lg bg-gray-100 object-cover sm:col-span-4 lg:col-span-5">
                                            <div class="sm:col-span-8 lg:col-span-7">
                                                <h2 class="text-2xl font-bold text-gray-900 sm:pr-12">{{ $item->Judul }}
                                                </h2>

                                                <section aria-labelledby="information-heading" class="mt-2">
                                                    <h3 id="information-heading" class="sr-only">Product information</h3>

                                                    <p class="text-2xl text-gray-900">{{ $item->Genre }}</p>

                                                </section>

                                                <!-- Nanti ganti jadi info2 bukunya -->
                                                <section aria-labelledby="options-heading" class="mt-10">
                                                    <h3 id="options-heading" class="sr-only">Product options</h3>

                                                    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">ISBN: </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->ISBN }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Author: </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->Author }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Tahun terbit: </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->Tahun_terbit }}</p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Nomor Rak Buku:
                                                            </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->No_rak }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Status Peminjaman:
                                                            </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->Status_loan }}</p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Stok Buku: </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ $item->Stok }}</p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Harga: </p>
                                                            <p class="text-md font-medium text-gray-600">
                                                                {{ 'Rp' . number_format($item->Harga, 0, ',', '.') }}</p>
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
                                                        @if ($item->Status_loan == 'Tidak tersedia' or $loans != null)
                                                            <button type="button" disabled
                                                                class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-gray-400 px-8 py-3 text-base font-medium text-white cursor-not-allowed">Not
                                                                Available</button>
                                                        @else
                                                            <button type="submit"
                                                                class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                                id="borrowButton"
                                                                data-modal-target="borrow{{ $item->ISBN }}"
                                                                data-modal-toggle="borrow{{ $item->ISBN }}">Borrow</button>
                                                        @endif
                                                        @if ($totalItems < 5)
                                                            @if ($item->Stok <= 0)
                                                                <button type="button" disabled
                                                                    class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-gray-400 px-8 py-3 text-base font-medium text-white cursor-not-allowed">Out
                                                                    of Stock</button>
                                                            @else
                                                                @if ($checkPro)
                                                                    <button type="button" disabled
                                                                        class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-gray-400 px-8 py-3 text-base font-medium text-white cursor-not-allowed">Added
                                                                        to Cart</button>
                                                                @else
                                                                    <button type="submit"
                                                                        class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                                        id="cartButton"
                                                                        data-modal-target="cart{{ $item->ISBN }}"
                                                                        data-modal-toggle="cart{{ $item->ISBN }}">Add
                                                                        to cart</button>
                                                                @endif
                                                            @endif
                                                        @else
                                                            <button type="button" disabled
                                                                class="mt-6 flex w-full items-center justify-center rounded-md border border-transparent bg-gray-400 px-8 py-3 text-base font-medium text-white cursor-not-allowed">Cart
                                                                Full!</button>
                                                        @endif
                                                    </div>
                                                </section>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <x-borrow-modal :item="$item"></x-borrow-modal>
                    <x-cart-modal :item="$item"></x-cart-modal>
                @endforeach
            </div>


        </div>
    </div>

    @include('Components/footer/footer')
@endsection
