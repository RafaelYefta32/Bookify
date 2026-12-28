@extends('layout/app')

@section('content')
    @php
        use App\Models\Keranjang;
        use App\Models\Keranjang_buku;
        use App\Models\Buku;
        use Illuminate\Support\Facades\DB;

        $krj = Keranjang::where('ID_User', Auth::user()->id)->first();
        $idc = $krj?->ID_Keranjang;

        $carts = $idc
            ? DB::table('tbkeranjang_buku')->where('ID_Keranjang', $idc)->where('Status', 'unchecked')->get()
            : collect();
        $booksByIsbn = $carts->isEmpty()
            ? collect()
            : Buku::whereIn('ISBN', $carts->pluck('ISBN')->unique())->get()->keyBy('ISBN');

    @endphp

    <x-navbar></x-navbar>

    <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <h2 class="text-xl py-4 font-semibold text-gray-900 dark:text-white sm:text-2xl">Shopping Cart</h2>

            <d class="mt-6 sm:mt-8 md:gap-6 lg:flex lg:items-start xl:gap-8">
                <div class="mx-auto w-full flex-none lg:max-w-2xl xl:max-w-4xl">
                    @include('components/alerts/alert')
                    <div class="space-y-6">
                        <form method="POST" action="/cart/updateCart">
                            <input type="text" hidden name="id_keranjang" value="{{ $idc }}">
                            @csrf
                            @foreach ($carts as $item)
                                @php
                                    $buku = $booksByIsbn->get($item->ISBN);
                                @endphp
                                <div
                                    class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 md:p-6">
                                    <div class="space-y-4 md:flex md:items-center md:justify-between md:gap-6 md:space-y-0">
                                        <input type="checkbox" name="books[]" value="{{ $item->ISBN }}"
                                            class="shrink-0 md:order-1 item-checkbox" data-price="{{ $item->Total_harga }}"
                                            data-quantity="{{ $item->Jumlah_buku }}">
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const checkboxes = document.querySelectorAll('.item-checkbox');
                                                const totalPriceElement = document.querySelector('dd[data-total="price"]');
                                                const totalQuantityElement = document.querySelector('dd[data-total="quantity"]');
                                                const taxElement = document.querySelector('dd[data-total="tax"]');
                                                const totalElement = document.querySelector('dd[data-total="total"]');

                                                function updateSummary() {
                                                    let totalPrice = 0;
                                                    let totalQuantity = 0;

                                                    checkboxes.forEach(checkbox => {
                                                        if (checkbox.checked) {
                                                            totalPrice += parseFloat(checkbox.dataset.price);
                                                            totalQuantity += parseInt(checkbox.dataset.quantity);
                                                        }
                                                    });

                                                    const tax = totalPrice * 0.10;
                                                    const total = totalPrice + tax;

                                                    totalPriceElement.textContent = `Rp${totalPrice.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;
                                                    totalQuantityElement.textContent = totalQuantity;
                                                    taxElement.textContent = `Rp${tax.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;
                                                    totalElement.textContent = `Rp${total.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;
                                                }

                                                checkboxes.forEach(checkbox => {
                                                    checkbox.addEventListener('change', updateSummary);
                                                });

                                                updateSummary(); // Initial call to set the summary
                                            });
                                        </script>
                                        <a href="#" class="shrink-0 md:order-1">
                                            <img class="h-20 w-20 object-contain dark:hidden"
                                                src="{{ app(\App\Support\MediaStorage::class)->url('bookCover', $buku->Cover) }}" alt="book cover image" />
                                            <img class="hidden h-20 w-20 dark:block"
                                                src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg"
                                                alt="imac image" />
                                        </a>
                                        <div class="flex items-center justify-between md:order-3 md:justify-end">
                                            <div class="text-end md:order-4 md:w-32">
                                                <p class="text-base font-bold text-gray-900 dark:text-white">
                                                    {{ 'Rp' . number_format($item->Total_harga, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        <div class="w-full min-w-0 flex-1 space-y-4 md:order-2 md:max-w-md">
                                            <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $buku->Judul }}
                                            </p>
                                            <p class="text-gray-600">
                                                Genre : {{ $buku->Genre }}
                                            </p>
                                            <p class="text-gray-600">
                                                Quantity : {{ $item->Jumlah_buku }}
                                            </p>
                                            <div class="flex items-center gap-4">
                                                <button type="button"
                                                    class="inline-flex items-center text-sm font-medium text-red-600 hover:underline dark:text-red-500"
                                                    id="deleteButton" data-modal-target="delete{{ $item->ISBN }}"
                                                    data-modal-toggle="delete{{ $item->ISBN }}">
                                                    <svg class="me-1.5 h-5 w-5" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <button type="submit" id="checkout-button"
                                class="mt-4 w-full inline-flex items-center justify-center rounded-md border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:bg-gray-400 disabled:cursor-not-allowed"
                                disabled>
                                Proceed to Checkout
                            </button>
                        </form>
                        <script>
                            // Select all checkboxes and the button
                            const checkboxes = document.querySelectorAll('.item-checkbox');
                            const checkoutButton = document.getElementById('checkout-button');

                            // Add event listeners to all checkboxes
                            checkboxes.forEach(checkbox => {
                                checkbox.addEventListener('change', () => {
                                    // Check if any checkbox is checked
                                    const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

                                    // Enable or disable the button based on selection
                                    checkoutButton.disabled = !anyChecked;
                                });
                            });
                        </script>
                    </div>
                </div>

                {{-- Delete confirmation --}}
                @foreach ($carts as $item)
                    <div id="delete{{ $item->ISBN }}" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <!-- Modal content -->
                            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <button type="button"
                                    class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-toggle="delete{{ $item->ISBN }}">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <svg class="text-gray-400 dark:text-gray-500 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true"
                                    fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <p class="mb-4 text-gray-500 dark:text-gray-300">Are you sure you want to
                                    delete this item?</p>
                                <div class="flex justify-center items-center space-x-4">
                                    <button data-modal-toggle="delete{{ $item->ISBN }}" type="button"
                                        class="py-2 px-3 text-sm font-medium text-gray-500 bg-white rounded-lg border border-gray-200 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                        No, cancel
                                    </button>
                                    <form action="/cart/deleteCart" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="text" hidden name="id_keranjang" value="{{ $idc }}">
                                        <input type="text" hidden name="isbn" value="{{ $item->ISBN }}">
                                        <button type="submit"
                                            class="py-2 px-3 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                                            Yes, I'm sure
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mx-auto mt-6 max-w-4xl flex-1 space-y-6 lg:mt-0 lg:w-full">
                    <div
                        class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6">
                        <p class="text-xl font-semibold text-gray-900 dark:text-white">Order summary</p>

                        <div class="space-y-4">
                            <div class="space-y-2">
                                <dl class="flex items-center justify-between gap-4">
                                    <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Original price</dt>
                                    <dd class="text-base font-medium text-gray-900 dark:text-white" data-total="price">
                                        Rp.0.00</dd>
                                </dl>

                                <dl class="flex items-center justify-between gap-4">
                                    <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Total Quantity</dt>
                                    <dd class="text-base font-medium text-gray-900 dark:text-white" data-total="quantity">
                                        0
                                    </dd>
                                </dl>

                                <dl class="flex items-center justify-between gap-4">
                                    <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Tax</dt>
                                    <dd class="text-base font-medium text-gray-900 dark:text-white" data-total="tax">
                                        Rp.0.00
                                    </dd>
                                </dl>
                            </div>

                            <dl
                                class="flex items-center justify-between gap-4 border-t border-gray-200 pt-2 dark:border-gray-700">
                                <dt class="text-base font-bold text-gray-900 dark:text-white">Total</dt>
                                <dd class="text-base font-bold text-gray-900 dark:text-white" data-total="total">Rp.0.00
                                </dd>
                            </dl>
                        </div>

                        <div class="flex items-center justify-center gap-2">
                            <a href="/Shop/shop" title=""
                                class="inline-flex items-center gap-2 text-sm font-medium text-primary-700 underline hover:no-underline dark:text-primary-500">
                                Continue Shopping
                                <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
        </div>
        </div>
    </section>

    @include('components/footer/footer')
@endsection
