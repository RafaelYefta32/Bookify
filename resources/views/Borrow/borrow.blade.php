@extends('layout/app')


@section('content')
    <x-navbar></x-navbar>
    @php
        use App\Models\Denda;

        $loanIds = $loans->pluck('ID_Pinjaman')->unique()->values();
        $finesByLoan = $loanIds->isEmpty()
            ? collect()
            : Denda::whereIn('ID_Pinjaman', $loanIds)->get()->keyBy('ID_Pinjaman');
    @endphp
    <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <div class="mx-auto max-w-5xl">
                <div class="gap-4 sm:flex sm:items-center sm:justify-between">
                    <h2 class="text-xl pt-4 font-semibold text-gray-900 dark:text-white sm:text-2xl">Book lending</h2>

                </div>

                <div class="mt-6 mb-8 pb-8 flow-root sm:mt-8">
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($loans as $item)
                            @php
                                $fine = $finesByLoan->get($item->ID_Pinjaman);
                            @endphp
                            <div class="flex flex-wrap items-center gap-y-4 py-6">
                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Book Title:</dt>
                                    <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">
                                        <a href="#" class="hover:underline">{{ $item->Judul }}</a>
                                    </dd>
                                </dl>

                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Borrow date: </dt>
                                    <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($item->Tanggal_pinjam)->format('d-m-Y') }}</dd>
                                </dl>

                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Max return date:</dt>
                                    <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($item->Tanggal_max_kembali)->format('d-m-Y') }}</dd>
                                </dl>

                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Returned date:</dt>
                                    <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">
                                        {{ $item->Tanggal_kembali ?? '-' }}</dd>
                                </dl>

                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Status:</dt>
                                    <dd
                                        class="me-2 mt-1.5 inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium 
                                      @if ($item->Status == 'Done') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                      @else 
                                        bg-yellow-100 text-black-800 dark:bg-yellow-900 dark:text-black-300 @endif">
                                        @if ($item->Status == 'Done')
                                            <svg class="me-1 h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                            </svg>
                                        @else
                                            <svg class="me-1 h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M18.5 4h-13m13 16h-13M8 20v-3.333a2 2 0 0 1 .4-1.2L10 12.6a1 1 0 0 0 0-1.2L8.4 8.533a2 2 0 0 1-.4-1.2V4h8v3.333a2 2 0 0 1-.4 1.2L13.957 11.4a1 1 0 0 0 0 1.2l1.643 2.867a2 2 0 0 1 .4 1.2V20H8Z" />
                                            </svg>
                                        @endif

                                        </svg>
                                        {{ $item->Status }}
                                    </dd>
                                </dl>

                                <dl class="w-1/2 sm:w-1/4 lg:w-auto lg:flex-1">
                                    <dt class="text-base font-medium text-gray-500 dark:text-gray-400">Fine</dt>
                                    @if ($fine == null)
                                        <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">-</dd>
                                    @else
                                        <dd class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">{{ "Rp" . number_format($fine->Jumlah, 0, ",", ".") }}</dd>
                                    @endif
                                </dl>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
    @include('components/footer/footer')
@endsection
