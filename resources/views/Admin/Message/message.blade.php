@extends('Admin/Layout/layout')

@php
    use App\Models\Pesan;

    $messageIds = $pesan->pluck('ID_Pesan')->unique()->values();
    $messagesById = $messageIds->isEmpty()
        ? collect()
        : Pesan::whereIn('ID_Pesan', $messageIds)->get()->keyBy('ID_Pesan');
@endphp

@section('content')
    <section class="bg-gray-50 dark:bg-gray-900 sm:p-5 p-8 md:ml-64 h-auto pt-20">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <!-- Start coding here -->
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden pt-10">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full ">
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
                            </div>
                            <div>
                                <button type="submit"
                                    class="py-2 px-4 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-primary-700 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                    autocomplete="off">Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                @if ($pesan->isEmpty())
                    <div class="text-center font-bold text-xl mb-4">
                        No results found.
                    </div>
                @else
                    <div class="flex items-center right-0 left-0 justify-center p-4">
                        <h1 class="text-xl font-bold">Incoming Messages</h1>
                    </div>
                    <div class="overflow-x-auto">
                        @include('components/alerts/alert')
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-base text-gray-700 bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-4 py-3">From</th>
                                    <th scope="col" class="px-4 py-3">Email</th>
                                    <th scope="col" class="px-4 py-3">Date</th>
                                    <th scope="col" class="px-4 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                    @foreach ($pesan as $item)
                                        @php
                                            $msg = $messagesById->get($item->ID_Pesan);
                                        @endphp
                                <tr class="border-b dark:border-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $item->name }}
                                    </th>
                                    <td class="px-4 py-3">{{ $item->email }}</td>
                                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($item->Tanggal)->format('d-m-Y') }}</td>
                                    <td class="px-4 py-3 flex items-center justify-end">
                                        <button type="button"
                                            class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-800 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700"
                                            id="readModal" data-modal-target="read{{ $item->ID_Pesan }}"
                                            data-modal-toggle="read{{ $item->ID_Pesan }}">Detail</button>
                                        @if ($msg->Reply != null)
                                            <button type="button"
                                                class="font-medium rounded-lg text-sm px-3 py-2.5 me-2 mb-2 border border-transparent bg-gray-400 text-base font-medium text-white cursor-not-allowed"
                                                disabled>Replied</button>
                                        @else
                                            <button type="button"
                                                class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm rounded-lg text-sm px-3 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700"
                                                id="replyModal" data-modal-target="reply{{ $item->ID_Pesan }}"
                                                data-modal-toggle="reply{{ $item->ID_Pesan }}">
                                                Reply
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                <!-- Detail modal -->
                                <div id="read{{ $item->ID_Pesan }}" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                                    <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                                        <!-- Modal content -->
                                        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                            <!-- Modal header -->
                                            <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                                                <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                                                    <h3 class="font-semibold ">
                                                        From: {{ $item->name }}
                                                    </h3>
                                                </div>
                                                <div>
                                                    <button type="button"
                                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                                        data-modal-toggle="read{{ $item->ID_Pesan }}">
                                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd"
                                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <dl>
                                                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                                                    Subjek</dt>
                                                <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                                                    {{ $item->Subjek }}</dd>
                                                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                                                    Message</dt>
                                                <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                                                    {{ $item->Pesan }}</dd>
                                                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                                                    Date</dt>
                                                <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                                                    31-12-2024</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reply modal -->
                                <div id="reply{{ $item->ID_Pesan }}" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                                    <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                                        <!-- Modal content -->
                                        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                            <!-- Modal header -->
                                            <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                                                <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                                                    <h3 class="font-semibold ">
                                                        Reply Message
                                                    </h3>
                                                </div>
                                                <div>
                                                    <button type="button"
                                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                                        data-modal-toggle="reply{{ $item->ID_Pesan }}">
                                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd"
                                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <dl>
                                                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                                                    To</dt>
                                                <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                                                    {{ $item->name }}, ({{ $item->email }})</dd>
                                                <form method="POST" action="/contact/updateMessage">
                                                    @csrf
                                                    <input type="text" value="{{ $item->ID_Pesan }}" id="id_pesan"
                                                        name="id_pesan" hidden>
                                                    <label for="reply"
                                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Reply</label>
                                                    <textarea id="reply" name="reply" rows="4"
                                                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                                        placeholder="Write your reply here..."></textarea>
                                                    <button type="submit"
                                                        class="mt-4 text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">Send</button>
                                                </form>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                @endforeach
                </tbody>
                </table>
            </div>
            @endif
        </div>

        </div>

    </section>
@endsection
