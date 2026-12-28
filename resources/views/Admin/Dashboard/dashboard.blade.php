@extends('Admin/Layout/layout')

@section('content')
    @php
        use App\Models\Pembayaran;
        use Illuminate\Support\Facades\DB;

        $userStats = DB::table('tbuser')
            ->selectRaw("COUNT(*) AS total, SUM(CASE WHEN user_type = 'user' THEN 1 ELSE 0 END) AS users, SUM(CASE WHEN user_type = 'admin' THEN 1 ELSE 0 END) AS admins")
            ->first();
        $user = (int) ($userStats->total ?? 0);
        $userU = (int) ($userStats->users ?? 0);
        $userA = (int) ($userStats->admins ?? 0);

        $bookStats = DB::table('tbbuku')
            ->selectRaw('COUNT(*) AS total, COUNT(DISTINCT "Genre") AS genres')
            ->first();
        $buku = (int) ($bookStats->total ?? 0);
        $bukuG = (int) ($bookStats->genres ?? 0);

        $sales = (float) (Pembayaran::where('Status', 'completed')->sum('Total_harga') ?? 0);

        $msgStats = DB::table('tbpesan')
            ->selectRaw('COUNT(*) AS total, SUM(CASE WHEN "Reply" IS NULL THEN 1 ELSE 0 END) AS unreplied')
            ->first();
        $msg = (int) ($msgStats->total ?? 0);
        $msgR = (int) ($msgStats->unreplied ?? 0);
    @endphp

    <main class="p-8 md:ml-64 h-auto pt-20">
        <h1 class="text-3xl font-bold mb-3">Dashboard</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div
                class="h-32 md:h-64 bg-gradient-to-r from-cyan-500 to-blue-500 dark:bg-gray-800 rounded-lg p-2.5 pt-3 flex flex-col justify-center items-center shadow-md">
                <svg class="mb-2 h-12 w-12 text-white dark:text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd"
                        d="M12 20a7.966 7.966 0 0 1-5.002-1.756l.002.001v-.683c0-1.794 1.492-3.25 3.333-3.25h3.334c1.84 0 3.333 1.456 3.333 3.25v.683A7.966 7.966 0 0 1 12 20ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10c0 5.5-4.44 9.963-9.932 10h-.138C6.438 21.962 2 17.5 2 12Zm10-5c-1.84 0-3.333 1.455-3.333 3.25S10.159 13.5 12 13.5c1.84 0 3.333-1.455 3.333-3.25S13.841 7 12 7Z"
                        clip-rule="evenodd" />
                </svg>
                <span class="flex items-center text-2xl font-bold text-black dark:text-white mb-2">{{ $user }}
                </span>
                <h3 class="mb-2 text-gray-800 dark:text-gray-400">Total Users</h3>
                <div class="mt-2 flex items-center text-sm text-gray-600 dark:text-gray-400 sm:text-base">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="text-gray-600">{{ $userU }} Users</p>
                    <p class="mx-2">&#x2022;</p>
                    <svg class="w-6 h-6 text-gray-700 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M17 10v1.126c.367.095.714.24 1.032.428l.796-.797 1.415 1.415-.797.796c.188.318.333.665.428 1.032H21v2h-1.126c-.095.367-.24.714-.428 1.032l.797.796-1.415 1.415-.796-.797a3.979 3.979 0 0 1-1.032.428V20h-2v-1.126a3.977 3.977 0 0 1-1.032-.428l-.796.797-1.415-1.415.797-.796A3.975 3.975 0 0 1 12.126 16H11v-2h1.126c.095-.367.24-.714.428-1.032l-.797-.796 1.415-1.415.796.797A3.977 3.977 0 0 1 15 11.126V10h2Zm.406 3.578.016.016c.354.358.574.85.578 1.392v.028a2 2 0 0 1-3.409 1.406l-.01-.012a2 2 0 0 1 2.826-2.83ZM5 8a4 4 0 1 1 7.938.703 7.029 7.029 0 0 0-3.235 3.235A4 4 0 0 1 5 8Zm4.29 5H7a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h6.101A6.979 6.979 0 0 1 9 15c0-.695.101-1.366.29-2Z"
                            clip-rule="evenodd" />
                    </svg>
                    <p> {{ $userA }} Admin</p>
                </div>
            </div>
            <div
                class="h-32 md:h-64 bg-gradient-to-r from-cyan-500 to-blue-500 dark:bg-gray-800 rounded-lg p-4 pt-3 flex flex-col justify-center items-center shadow-md">
                <svg class="mb-2 h-12 w-12 text-white dark:text-gray-500" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                    viewBox="0 0 24 24">
                    <path fill-rule="evenodd"
                        d="M6 2a2 2 0 0 0-2 2v15a3 3 0 0 0 3 3h12a1 1 0 1 0 0-2h-2v-2h2a1 1 0 0 0 1-1V4a2 2 0 0 0-2-2h-8v16h5v2H7a1 1 0 1 1 0-2h1V2H6Z"
                        clip-rule="evenodd" />
                </svg>
                <span class="flex items-center text-2xl font-bold text-black dark:text-white mb-2">{{ $buku }}
                </span>
                <h3 class="mb-2 text-gray-800 dark:text-gray-400">Total Books</h3>
                <div class="mt-2 flex items-center text-sm text-gray-600 dark:text-gray-400 sm:text-base">
                    <p class="text-gray-600">{{ $bukuG }}+ Categories</p>
                </div>
            </div>
            <div
                class="h-32 md:h-64 bg-gradient-to-r from-cyan-500 to-blue-500 dark:bg-gray-800 rounded-lg p-4 pt-3 flex flex-col justify-center items-center shadow-md">
                <svg class="mb-2 h-12 w-12 text-white dark:text-gray-500" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 17.345a4.76 4.76 0 0 0 2.558 1.618c2.274.589 4.512-.446 4.999-2.31.487-1.866-1.273-3.9-3.546-4.49-2.273-.59-4.034-2.623-3.547-4.488.486-1.865 2.724-2.899 4.998-2.31.982.236 1.87.793 2.538 1.592m-3.879 12.171V21m0-18v2.2" />
                </svg>
                <span class="flex items-center text-2xl font-bold text-black dark:text-white mb-2">{{ "Rp" . number_format($sales, 0, ",", ".") }}
                </span>
                <h3 class="mb-2 text-gray-800 dark:text-gray-400">Total Sales</h3>
            </div>
            <div
                class="h-32 md:h-64 bg-gradient-to-r from-cyan-500 to-blue-500 dark:bg-gray-800 rounded-lg p-4 pt-3 flex flex-col justify-center items-center shadow-md">
                <svg class="flex-shrink-0 h-12 w-12 text-white dark:text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                    viewBox="0 0 24 24">
                    <path fill-rule="evenodd"
                        d="M4 3a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h1v2a1 1 0 0 0 1.707.707L9.414 13H15a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H4Z"
                        clip-rule="evenodd" />
                    <path fill-rule="evenodd"
                        d="M8.023 17.215c.033-.03.066-.062.098-.094L10.243 15H15a3 3 0 0 0 3-3V8h2a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1h-1v2a1 1 0 0 1-1.707.707L14.586 18H9a1 1 0 0 1-.977-.785Z"
                        clip-rule="evenodd" />
                </svg>
                <span class="flex items-center text-2xl font-bold text-black dark:text-white mb-2">{{ $msg }}
                </span>
                <h3 class="mb-2 text-gray-800 dark:text-gray-400">Message from Users</h3>
                <div class="mt-2 flex items-center text-sm text-gray-600 dark:text-gray-400 sm:text-base">
                    <p class="text-gray-600">{{ $msgR }} not replied yet</p>
                </div>
            </div>
        </div>
        {{-- <div class="border-2 border-dashed rounded-lg border-gray-300 dark:border-gray-600 h-96 mb-4"></div> --}}
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="relative overflow-y-auto border-2 rounded-lg dark:border-gray-600 h-48 md:h-72 col-span-2">
                <h1 class="text-2xl font-bold p-4">Pending Orders</h1>
                <table class="min-w-full h-48 divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Order Date</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Price</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($orders as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $item->Nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $item->Email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $item->Tanggal }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ "Rp" . number_format($item->Total_harga, 0, ",", ".") }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div
                class="relative overflow-y-auto border-2 border-dashed rounded-lg border-gray-300 dark:border-gray-600 h-48 md:h-72">
                <h1 class="text-2xl font-bold p-4">Recent Users</h1>
                <table class="min-w-full h-48 divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($users as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{$item->name}}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{$item->email}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
