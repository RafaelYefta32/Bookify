@php
    use App\Models\User;
    use App\Models\Buku;
    use App\Models\Pesan;
    use App\Models\Pembayaran;

    $user = User::count();
    $userU = User::where('user_type', 'user')->count();
    $userA = User::where('user_type', 'admin')->count();

    $buku = Buku::count();
    $bukuG = Buku::query()->distinct()->count('Genre');
    $author = Buku::query()->distinct()->count('Author');

    $sales = Pembayaran::where('Status', 'completed')->sum('Total_harga');

    $msg = Pesan::count();
    $msgR = Pesan::where('Reply', null)->count();
@endphp
<div class="relative isolate overflow-hidden bg-gray-900 py-24 sm:py-32 bg-center bg-no-repeat bg-gray-700 bg-blend-multiply"
    style="background-image: url('{{ asset('img/openbook.jpg') }}')">
    <div class="hidden sm:absolute sm:-top-10 sm:right-1/2 sm:-z-10 sm:mr-10 sm:block sm:transform-gpu sm:blur-3xl"
        aria-hidden="true">
        <div class="aspect-[1097/845] w-[68.5625rem] bg-gradient-to-tr from-[#ff4694] to-[#776fff] opacity-20"
            style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)">
        </div>
    </div>
    <div class="absolute -top-52 left-1/2 -z-10 -translate-x-1/2 transform-gpu blur-3xl sm:top-[-28rem] sm:ml-16 sm:translate-x-0 sm:transform-gpu"
        aria-hidden="true">
        <div class="aspect-[1097/845] w-[68.5625rem] bg-gradient-to-tr from-[#ff4694] to-[#776fff] opacity-20"
            style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)">
        </div>
    </div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:mx-0">
            <h2 class="text-5xl font-semibold tracking-tight text-white sm:text-7xl">About us</h2>
            <p class="mt-8 text-pretty text-lg font-medium text-gray-300 sm:text-xl/8">At Bookify, we’re passionate
                about making books accessible to everyone. By blending technology with the love for reading, we’ve
                created a digital library where knowledge and stories are just a click away. Our platform offers an
                easy, seamless experience for readers of all kinds to explore, learn, and enjoy. Join us in discovering
                a world of books, anytime, anywhere.
            </p>
        </div>
        <div class="mx-auto mt-10 max-w-2xl lg:mx-0 lg:max-w-none">
            <div
                class="grid grid-cols-1 gap-x-8 gap-y-6 text-base/7 font-semibold text-white sm:grid-cols-2 md:flex lg:gap-x-10">
                <a href="/Shop/shop">Shop <span aria-hidden="true">&rarr;</span></a>
                <a href="/About/aboutPage">About <span aria-hidden="true">&rarr;</span></a>
                <a href="/Contact/contact">Contact <span aria-hidden="true">&rarr;</span></a>
                <a href="#">Meet our leadership <span aria-hidden="true">&rarr;</span></a>
            </div>
            <dl class="mt-16 grid grid-cols-1 gap-8 sm:mt-20 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Categories</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">{{$bukuG}}+</dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Books</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">{{$buku}}+</dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Authors</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">{{$author}}+</dd>
                </div>
                <div class="flex flex-col-reverse gap-1">
                    <dt class="text-base/7 text-gray-300">Users</dt>
                    <dd class="text-4xl font-semibold tracking-tight text-white">{{$user}}+</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
