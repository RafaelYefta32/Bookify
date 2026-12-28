@extends('Admin/Layout/layout')


@section('content')
    @php
        use App\Models\Keranjang;
        use App\Models\User;
        use App\Models\Pemesanan;
        use App\Models\Pembayaran;
        use App\Models\Buku;
        use Illuminate\Support\Facades\DB;

        $cartIds = $orders->pluck('ID_Keranjang')->unique()->values();
        $orderIds = $orders->pluck('ID_Pemesanan')->unique()->values();

        $cartsById = $cartIds->isEmpty()
            ? collect()
            : Keranjang::whereIn('ID_Keranjang', $cartIds)->get()->keyBy('ID_Keranjang');
        $usersById = $cartsById->isEmpty()
            ? collect()
            : User::whereIn('id', $cartsById->pluck('ID_User')->unique())->get()->keyBy('id');
        $ordersById = $orderIds->isEmpty()
            ? collect()
            : Pemesanan::whereIn('ID_Pemesanan', $orderIds)->get()->keyBy('ID_Pemesanan');
        $paymentsByOrderId = $orderIds->isEmpty()
            ? collect()
            : Pembayaran::whereIn('ID_Pemesanan', $orderIds)->get()->keyBy('ID_Pemesanan');
        $detailsByOrderId = $orderIds->isEmpty()
            ? collect()
            : DB::table('tbpemesanan_detail')->whereIn('ID_Pemesanan', $orderIds)->get()->groupBy('ID_Pemesanan');
        $bookIsbns = $detailsByOrderId->flatten(1)->pluck('ISBN')->unique()->values();
        $booksByIsbn = $bookIsbns->isEmpty()
            ? collect()
            : Buku::whereIn('ISBN', $bookIsbns)->get()->keyBy('ISBN');
    @endphp
    <section class="bg-gray-50 dark:bg-gray-900 sm:p-5 p-8 md:ml-64 h-auto pt-20">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <!-- Start coding here -->
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden pt-10 mb-3">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full mr-8">
                        <form class="flex items-center">
                            <label for="simple-search" class="sr-only">Search</label>
                            <div class="relative w-full flex flex-row">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400"
                                        fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" id="simple-search"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Search by name or email" autocomplete="off" name="search" required="">
                                <div>
                                    <button type="submit"
                                        class="py-2 px-4 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                        autocomplete="off">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @if ($orders->isEmpty())
                    <div class="text-center font-bold text-xl mb-4">
                        No results found.
                    </div>
                @else
                    <div class="flex items-center right-0 left-0 justify-center p-4">
                        <h1 class="text-xl font-bold">Placed Orders</h1>
                    </div>
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Name</th>
                                    <th scope="col" class="px-4 py-3">Email</th>
                                    <th scope="col" class="px-4 py-3">Date</th>
                                    <th scope="col" class="px-4 py-3">Payment Status</th>
                                    <th scope="col" class="px-4 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $item)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3">{{ $item->Nama }}</td>
                                        <td class="px-4 py-3">{{ $item->Email }}</td>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->Tanggal)->format('d-m-Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <dd
                                                class="me-2 mt-1.5 inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium 
                                      @if ($item->Status == 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                      @else 
                                        bg-yellow-100 text-black-800 dark:bg-yellow-900 dark:text-black-300 @endif">
                                                @if ($item->Status == 'completed')
                                                    <svg class="me-1 h-3 w-3" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M5 11.917 9.724 16.5 19 7.5" />
                                                    </svg>
                                                @else
                                                    <svg class="me-1 h-3 w-3" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M18.5 4h-13m13 16h-13M8 20v-3.333a2 2 0 0 1 .4-1.2L10 12.6a1 1 0 0 0 0-1.2L8.4 8.533a2 2 0 0 1-.4-1.2V4h8v3.333a2 2 0 0 1-.4 1.2L13.957 11.4a1 1 0 0 0 0 1.2l1.643 2.867a2 2 0 0 1 .4 1.2V20H8Z" />
                                                    </svg>
                                                @endif

                                                </svg>
                                                {{ $item->Status }}
                                            </dd>
                                        </td>
                                        <td class="px-4 py-3 flex items-center justify-end">
                                            <button type="button"
                                                class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-800 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700"
                                                id="detailButton" data-modal-target="detail{{ $item->ID_Pemesanan }}"
                                                data-modal-toggle="detail{{ $item->ID_Pemesanan }}">Detail</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            {{ $orders->links() }}

            @foreach ($orders as $item)
                @php
                    $krj = $cartsById->get($item->ID_Keranjang);
                    $user = $krj ? $usersById->get($krj->ID_User) : null;
                    $pe = $ordersById->get($item->ID_Pemesanan);
                    $pa = $paymentsByOrderId->get($item->ID_Pemesanan);
                    $ord = $detailsByOrderId->get($item->ID_Pemesanan, collect());
                @endphp
                <div id="detail{{ $item->ID_Pemesanan }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                    <div class="relative p-4 w-full max-w-4xl h-full md:h-auto">
                        <!-- Modal content -->
                        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                            <!-- Modal header -->
                            <div
                                class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Add Product
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-toggle="detail{{ $item->ID_Pemesanan }}">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div class="gap-4 mb-4">
                                    <h1 class="font-bold text-xl mb-3">Customer Detail</h1>
                                    <div>
                                        <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                        </div>
                                        <p
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 mb-3">
                                            {{ $user->name }}
                                        </p>
                                    </div>
                                    <div>
                                        <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor
                                            Telepon</div>
                                        <p
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 mb-3">
                                            {{ $user->phone_number }}
                                        </p>
                                    </div>
                                    <div>
                                        <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat
                                        </div>
                                        <p type="text" name="title" id="title" readonly
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 mb-3"
                                            placeholder="Atomic Habits..." required="">
                                            {{ $item->Alamat }}
                                        </p>
                                    </div>
                                    <div>
                                        <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Metode
                                            Pengiriman
                                        </div>
                                        <p type="text" name="title" id="title" readonly
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 mb-3"
                                            placeholder="Atomic Habits..." required="">
                                            {{ $pe->Metode_kirim }}
                                        </p>
                                    </div>
                                    <div>
                                        <div class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Metode
                                            Pembayaran
                                        </div>
                                        <p type="text" name="title" id="title" readonly
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 mb-3"
                                            placeholder="Atomic Habits..." required="">
                                            {{ $pa->Metode_bayar }}
                                        </p>
                                    </div>

                                </div>
                                <div>
                                    <h1 class="font-bold text-xl mb-3">Order Detail</h1>

                                    <div class="overflow-x-auto">

                                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                            <thead class="bg-gray-50 dark:bg-gray-700">
                                                <tr>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Product</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Quantity</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Price</th>
                                                </tr>
                                            </thead>
                                            <tbody
                                                class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                                @foreach ($ord as $item1)
                                                    @php
                                                        $buku = $booksByIsbn->get($item1->ISBN);
                                                    @endphp
                                                    <tr>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                                            {{ $buku->Judul }}</td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $item1->Jumlah_buku }}</td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                            {{ "Rp" . number_format($item1->Total_harga, 0, ",", ".") }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <h1 class="font-bold text-xl mb-3">Total Price</h1>
                                    <div>
                                        <p
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                            {{ "Rp" . number_format($item->Total_harga, 0, ",", ".") }}
                                        </p>
                                        <form action="/order/updateOrder" method="POST">
                                            @csrf
                                            <input type="text" hidden name="id_pemesanan"
                                                value="{{ $item->ID_Pemesanan }}">
                                            <div class="mb-4">
                                                <label for="status"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                                                <select type="text" name="status" id="status" readonly
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                    required="">
                                                    <option value="pending">Pending</option>
                                                    <option value="completed"
                                                        @if ($item->Status == 'completed') selecte @endif>
                                                        Completed</option>
                                                </select>
                                            </div>
                                            <button type="submit"
                                                class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                Update status
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

    </section>
@endsection
