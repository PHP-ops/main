
        <div class="flex justify-start max-lg:hidden"  >
            <form action="{{ $action }}" method="get">
            @csrf
            <input class="text-white w-[20vw]  h-[100%] bg-cyan-900 text-center rounded-lg text-mono" type='text' name="search" placeholder="search in {{ $slot }}">
            <form>
        </div>