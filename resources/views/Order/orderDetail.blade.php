@extends('layout/app')

@section('content')
    @php
        use App\Models\Pemesanan;
        use App\Models\Buku;
        use Illuminate\Support\Facades\DB;

        $ord = DB::table('tbpemesanan_detail')
            ->where('ID_Pemesanan', $orders->ID_Pemesanan)
            ->get();
        $booksByIsbn = $ord->isEmpty()
            ? collect()
            : Buku::whereIn('ISBN', $ord->pluck('ISBN')->unique())->get()->keyBy('ISBN');

    @endphp
    <x-navbar></x-navbar>

    <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
        <form action="#" class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-xl pt-6 font-semibold text-gray-900 dark:text-white sm:text-2xl">Order summary</h2>

                <div class="mt-6 space-y-4 border-b border-t border-gray-200 py-8 dark:border-gray-700 sm:mt-8">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Billing & Delivery information</h4>

                    <dl>
                        <dt class="text-base font-medium text-gray-900 dark:text-white">Individual</dt>
                        <dd class="mt-1 text-base font-normal text-gray-500 dark:text-gray-400">{{ Auth::user()->name }},
                            {{ Auth::user()->phone_number }}, {{ $orders->Alamat }}</dd>
                    </dl>

                </div>

                <div class="mt-6 sm:mt-8">
                    <div class="relative overflow-x-auto border-b border-gray-200 dark:border-gray-800">
                        <table class="w-full text-left font-medium text-gray-900 dark:text-white md:table-fixed">
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($ord as $item)
                                    @php
                                        $buku = $booksByIsbn->get($item->ISBN);
                                    @endphp
                                    <tr>
                                        <td class="whitespace-nowrap py-4 md:w-[384px]">
                                            <div class="flex items-center gap-4">
                                                <a href="#"
                                                    class="flex items-center aspect-square w-10 h-10 shrink-0">
                                                    <img class="h-auto w-full max-h-full dark:hidden object-contain"
                                                        src="{{ app(\App\Support\MediaStorage::class)->url('bookCover', $buku->Cover) }}"
                                                        alt="imac image" />
                                                </a>
                                                <a href="#" class="hover:underline">{{$buku->Judul}}</a>
                                            </div>
                                        </td>

                                        <td class="p-4 text-base font-normal text-gray-900 dark:text-white">x{{$item->Jumlah_buku}}</td>

                                        <td class="p-4 text-right text-base font-bold text-gray-900 dark:text-white">{{ "Rp" . number_format($item->Total_harga, 0, ",", ".") }}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 space-y-6">

                        <div class="gap-4 sm:flex sm:items-center">

                            <a href="/Shop/shop"
                                class="mt-4 flex w-full items-center justify-center rounded-lg bg-primary-700  px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300  dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 sm:mt-0">Return
                                to Shoping</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>

    @include('components/footer/footer')
@endsection
