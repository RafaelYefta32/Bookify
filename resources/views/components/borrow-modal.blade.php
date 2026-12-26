<div id="borrow{{ $item->ISBN }}" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
        <!-- Modal content -->
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <!-- Modal header -->
            <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                    <h3 class="font-bold ">
                        {{ $item->Judul }}
                    </h3>
                    <p class="font-semibold">
                        {{ $item->Author }}
                    </p>
                </div>
                <div>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="borrow{{ $item->ISBN }}">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
            </div>
            <dl>
                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Borrow Date</dt>
                <dd class="mb-4 text-gray-500 sm:mb-5 dark:text-gray-400">{{ \Carbon\Carbon::now()->format('d-m-Y') }}
                </dd>

                <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Max Return Date:</dt>
                <dd class="mb-4 text-gray-500 sm:mb-5 dark:text-gray-400">
                    {{ \Carbon\Carbon::now()->addDays(7)->format('d-m-Y') }}</dd>

                <dt class="mb-2 font-semibold leading-none text-red-900 dark:text-white">Fine:</dt>
                <dd class="mb-4 text-red-500 sm:mb-5 dark:text-gray-400">Rp.10.000 / days</dd>
            </dl>
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <form method="POST" action="/loan/addLoan">
                        @csrf
                        <input type="text" name="isbn" id="isbn" value="{{$item->ISBN}}" hidden>
                        <input type="text" name="id_user" id="isbn" value="{{Auth::user()->id}}" hidden>
                        <button type="submit"
                            class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                            <svg class="mr-1 -ml-1 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M7.833 2c-.507 0-.98.216-1.318.576A1.92 1.92 0 0 0 6 3.89V21a1 1 0 0 0 1.625.78L12 18.28l4.375 3.5A1 1 0 0 0 18 21V3.889c0-.481-.178-.954-.515-1.313A1.808 1.808 0 0 0 16.167 2H7.833Z" />
                            </svg>
                            Borrow
                        </button>
                    </form>
                </div>
                <button type="button"
                    class="inline-flex items-center text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900"
                    data-modal-toggle="borrow{{ $item->ISBN }}">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
