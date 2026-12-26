@extends('layout/app')

@section('content')
    @php
        use App\Models\Keranjang;
        use App\Models\Keranjang_buku;
        use App\Models\Buku;
        use Illuminate\Support\Facades\DB;

        $krj = Keranjang::where('ID_User', Auth::user()->id)->first();
        $idc = $krj->ID_Keranjang;

        $carts = DB::table('tbkeranjang_buku')->where('ID_Keranjang', $idc)->where('Status', 'checked')->get();

        $t_harga = $carts->sum('Total_harga');
        $tax = 0.1 * $t_harga;
        $total = 0;
    @endphp
    <x-navbar></x-navbar>

    <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
        <form action="/order/addOrder" method="POST" class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            @csrf
            <input type="text" hidden name="id_keranjang" value="{{$idc}}">
            <div class="mt-6 sm:mt-8 lg:flex lg:items-start lg:gap-12 xl:gap-16">
                <div class="min-w-0 flex-1 space-y-8">
                    <div class="space-y-4">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Delivery Details</h2>
                        @include('Components/alerts/alert')
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select-city-input-3"
                                        class="block text-sm font-medium text-gray-900 dark:text-white">Address</label>
                                </div>
                                <input type="text" id="alamat" name="alamat"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                                    placeholder="Jl. Mawar No.15 ....." value="{{ Session::get('alamat') }}" />
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Payment</h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="credit-card" type="radio" value="Credit Card" name="payment"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    </div>
                                    <div class="ms-4 text-sm">
                                        <label for="credit-card"
                                            class="font-medium leading-none text-gray-900 dark:text-white"> Credit Card
                                        </label>
                                        <p id="credit-card-text"
                                            class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">Pay with your
                                            credit card</p>
                                    </div>
                                </div>

                            </div>
                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="credit-card" type="radio" value="Cash on Delivery" name="payment"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    </div>
                                    <div class="ms-4 text-sm">
                                        <label for="credit-card"
                                            class="font-medium leading-none text-gray-900 dark:text-white"> Cash on Delivery
                                        </label>
                                        <p id="credit-card-text"
                                            class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">Pay with cash
                                            upon delivery</p>
                                    </div>
                                </div>

                            </div>
                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="credit-card" type="radio" value="Bank Transfer" name="payment"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    </div>
                                    <div class="ms-4 text-sm">
                                        <label for="credit-card"
                                            class="font-medium leading-none text-gray-900 dark:text-white"> Bank Transfer
                                        </label>
                                        <p id="credit-card-text"
                                            class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">Connect to
                                            your bank account</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Delivery Methods</h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="dhl" type="radio" value="JNE Express" name="delivery"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 item-radio"
                                            data-fee="10000" onchange="updateDeliveryFee(this)">
                                    </div>

                                    <div class="ms-4 text-sm">
                                        <label for="dhl"
                                            class="font-medium leading-none text-gray-900 dark:text-white">JNE
                                            Express</label>
                                        <p id="dhl-text" class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">
                                            Rp.10.000, Get it by
                                            Tomorrow</p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="fedex" type="radio" value="Regular Delivery" name="delivery"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                            data-fee="0" onchange="updateDeliveryFee(this)">
                                    </div>

                                    <div class="ms-4 text-sm">
                                        <label for="fedex"
                                            class="font-medium leading-none text-gray-900 dark:text-white">Regular
                                            Delivery</label>
                                        <p id="fedex-text"
                                            class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">Free, Get it
                                            in 4-5
                                            days</p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="rounded-lg border border-gray-200 bg-gray-50 p-4 ps-4 dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex items-start">
                                    <div class="flex h-5 items-center">
                                        <input id="express" type="radio" value="Same Day Delivery" name="delivery"
                                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 item-radio"
                                            data-fee="15000" onchange="updateDeliveryFee(this)">
                                    </div>

                                    <div class="ms-4 text-sm">
                                        <label for="express"
                                            class="font-medium leading-none text-gray-900 dark:text-white"> Same Day
                                            Delivery </label>
                                        <p id="express-text"
                                            class="mt-1 text-xs font-normal text-gray-500 dark:text-gray-400">Rp.15.000,
                                            Get it today
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function updateDeliveryFee(element) {
                                    const fee = parseFloat(element.getAttribute('data-fee'));
                                    const deliveryFeeElement = document.querySelector('[data-total="fee"]');
                                    deliveryFeeElement.textContent = `Rp${fee.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;

                                    const subtotal = parseFloat({{ $t_harga }});
                                    const totalBeforeTax = subtotal + fee;
                                    const taxRate = 0.1;
                                    const tax = totalBeforeTax * taxRate;
                                    const totalElement = document.querySelector('[data-total="total"]');
                                    const total = totalBeforeTax + tax;

                                    const taxElement = document.querySelector('[data-total="tax"]');
                                    taxElement.textContent = `Rp${tax.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;

                                    totalElement.textContent = `Rp${total.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;
                                }
                            </script>
                        </div>
                    </div>
                </div>

                <div class="mt-6 w-full space-y-6 sm:mt-8 lg:mt-0 lg:max-w-xs xl:max-w-md">
                    <div class="flow-root">
                        <div class="-my-3 divide-y divide-gray-200 dark:divide-gray-800">
                            <dl class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Subtotal</dt>
                                <dd class="text-base font-medium text-gray-900 dark:text-white">{{ "Rp" . number_format($t_harga, 0, ",", ".") }}</dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Delivery fee</dt>
                                <dd class="text-base font-medium text-gray-900 dark:text-white" data-total="fee">Rp.0.00
                                </dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Tax</dt>
                                <dd class="text-base font-medium text-gray-900 dark:text-white" data-total="tax">Rp.0.00
                                </dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-base font-bold text-gray-900 dark:text-white">Total</dt>
                                <dd class="text-base font-bold text-gray-900 dark:text-white" data-total="total">Rp.0.00
                                </dd>
                            </dl>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button type="submit"
                            class="flex w-full items-center justify-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4  focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Place
                            your order
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    @include('Components/footer/footer')
@endsection
