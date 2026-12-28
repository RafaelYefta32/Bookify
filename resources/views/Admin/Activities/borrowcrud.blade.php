@extends('Admin/Layout/layout')

@section('content')
    @php
        use App\Models\Denda;

        $loanIds = $loans->pluck('ID_Pinjaman')->unique()->values();
        $finesByLoan = $loanIds->isEmpty()
            ? collect()
            : Denda::whereIn('ID_Pinjaman', $loanIds)->get()->keyBy('ID_Pinjaman');
    @endphp
    <section class="bg-gray-50 dark:bg-gray-900 sm:p-5 p-8 md:ml-64 h-auto pt-20">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <!-- Start coding here -->
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden pt-10">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full">
                        <form class="flex items-center">
                            <label for="simple-search" class="sr-only">Search</label>
                            <div class="relative w-full">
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
                                    placeholder="Search by Title, name or email" name="search" autocomplete="off" required="">
                            </div>
                            <div>
                                <button type="submit"
                                    class="py-2 px-4 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
                @include('components/alerts/alert')
                @if ($loans->isEmpty())
                    <div class="text-center font-bold text-xl mb-4">
                        No results found.
                    </div>
                @else
                    <div class="flex items-center right-0 left-0 justify-center p-4">
                        <h1 class="text-xl font-bold">Lending Books</h1>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Title</th>
                                    <th scope="col" class="px-4 py-3">Nama</th>
                                    <th scope="col" class="px-4 py-3">Email</th>
                                    <th scope="col" class="px-4 py-3">Borrow Date</th>
                                    <th scope="col" class="px-4 py-3">Max return date:</th>
                                    <th scope="col" class="px-4 py-3">Return date:</th>
                                    <th scope="col" class="px-4 py-3">Fine:</th>
                                    <th scope="col" class="px-4 py-3">Status</th>
                                    <th scope="col" class="px-4 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($loans as $item)
                                    @php
                                        $fine = $finesByLoan->get($item->ID_Pinjaman);
                                    @endphp
                                    <tr class="border-b dark:border-gray-700">
                                        <th scope="row"
                                            class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $item->Judul }}
                                        </th>
                                        <td class="px-4 py-3">{{ $item->name }}</td>
                                        <td class="px-4 py-3">{{ $item->email }}</td>
                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::parse($item->Tanggal_pinjam)->format('d-m-Y') }}</td>
                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::parse($item->Tanggal_max_kembali)->format('d-m-Y') }}</td>
                                        <td class="px-4 py-3">
                                            {{ $item->Tanggal_kembali ? \Carbon\Carbon::parse($item->Tanggal_kembali)->format('d-m-Y') : '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($fine == null)
                                                <dd class="mt-1.5 text-base">-
                                                </dd>
                                            @else
                                                <dd class="mt-1.5 text-base">
                                                    {{ 'Rp' . number_format($fine->Jumlah, 0, ',', '.') }}</dd>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <dd
                                                class="me-2 mt-1.5 inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium 
                                      @if ($item->Status == 'Done') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                      @else 
                                        bg-yellow-100 text-black-800 dark:bg-yellow-900 dark:text-black-300 @endif">
                                                @if ($item->Status == 'Done')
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
                                            @if ($item->Status != 'Done')
                                                <button type="button"
                                                    class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                                                    id="doneButton" data-modal-target="done{{ $item->ID_Pinjaman }}"
                                                    data-modal-toggle="done{{ $item->ID_Pinjaman }}">Done</button>
                                            @else
                                                <button type="button" disabled
                                                    class="font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 border border-transparent bg-gray-400 text-base font-medium text-white cursor-not-allowed"
                                                    id="doneButton" data-modal-target="done{{ $item->ID_Pinjaman }}"
                                                    data-modal-toggle="done{{ $item->ID_Pinjaman }}">Done</button>
                                            @endif
                                        </td>
                                    </tr>
                                    <x-done-modal :item="$item"></x-done-modal>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

    </section>
@endsection
