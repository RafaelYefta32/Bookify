@extends('layout/app')

@section('content')
    @php
        use App\Models\Buku;
        use App\Models\Keranjang;
        use App\Models\Keranjang_buku;
        use Illuminate\Support\Facades\DB;

        $krj = Keranjang::where('ID_User', Auth::user()->id)->first();
        $idc = $krj->ID_Keranjang;

        $totalItems = Keranjang_buku::where('ID_Keranjang', $idc)->count();

        $buku = Buku::take(8)->get();

    @endphp

    <x-navbar></x-navbar>

    <section class="bg-center bg-no-repeat bg-gray-700 bg-blend-multiply"
        style="background-image: url('{{ asset('img/backhome4.jpg') }}')">
        <div class="px-4 mx-auto max-w-screen-xl text-center py-24 lg:py-56">
            <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl">Welcome
                to Bookify!</h1>
            <p class="mb-8 text-lg font-normal text-gray-300 lg:text-xl sm:px-16 lg:px-48">Here at Bookify we provide various
                types of books with complete and easy-to-use services to make it easier for everyone to gain knowledge.</p>
            <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
                <a href="/Shop/shop"
                    class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                    Get started
                    <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 5h12m0 0L9 1m4 4L9 9" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <div class="bg-white">
        <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Customers also purchased</h2>

            <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8 cursor-pointer">
                @foreach ($buku as $item)
                    @php
                        $checkPro = DB::table('tbkeranjang_buku')
                            ->where('ID_Keranjang', $idc)
                            ->where('ISBN', $item->ISBN)
                            ->exists();
                    @endphp
                    <!-- Produk -->
                    <div x-data="{ open{{ $item->ISBN }}: false }">
                        <x-product :item="$item"></x-product>
                        <!-- Modal -->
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
                                                            <p class="text-md font-medium text-gray-600">{{ $item->ISBN }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p class="text-md font-medium text-gray-900">Author: </p>
                                                            <p class="text-md font-medium text-gray-600">{{ $item->Author }}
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
                                                            <p class="text-md font-medium text-gray-600">{{ $item->No_rak }}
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
                                                                {{ "Rp" . number_format($item->Harga, 0, ",", ".") }}</p>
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

    @include('About/about')

    <div class="bg-white">
        <div class="mx-auto max-w-7xl py-24 sm:px-6 sm:py-32 lg:px-8">
            <div
                class="relative isolate overflow-hidden bg-gray-900 px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                <svg viewBox="0 0 1024 1024"
                    class="absolute left-1/2 top-1/2 -z-10 size-[64rem] -translate-y-1/2 [mask-image:radial-gradient(closest-side,white,transparent)] sm:left-full sm:-ml-80 lg:left-1/2 lg:ml-0 lg:-translate-x-1/2 lg:translate-y-0"
                    aria-hidden="true">
                    <circle cx="512" cy="512" r="512" fill="url(#759c1415-0410-454c-8f7c-9a820de03641)"
                        fill-opacity="0.7" />
                    <defs>
                        <radialGradient id="759c1415-0410-454c-8f7c-9a820de03641">
                            <stop stop-color="#7775D6" />
                            <stop offset="1" stop-color="#E935C1" />
                        </radialGradient>
                    </defs>
                </svg>
                <div class="mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                    <h2 class="text-balance text-3xl font-semibold tracking-tight text-white sm:text-4xl">Have any
                        questions?</h2>
                    <h4 class="text-balance text-3xl font-semibold tracking-tight text-white sm:text-4xl">Contact us.</h4>
                    <p class="mt-6 text-pretty text-lg/8 text-gray-300">We’d love to hear from you! Whether you have a
                        question, feedback, or need assistance, our team is here to help. Reach out to us through the
                        contact details below.</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-center">
                        <a href="/Contact/contact"
                            class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Contact
                            us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-footer></x-footer>
@endsection
