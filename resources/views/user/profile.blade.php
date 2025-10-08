<x-layout2>
<div class="grid bg-cyan-900  justify-center h-50 w-50 mr-auto ml-auto mt-50">
    <img class="w-20 h-20 rounded-xl mt-5"src="{{ Vite::asset('resources/img/pepefrog.avif') }}" alt="pepe">
</br>
    <div>
    <p class="text-white">Name: {{ $data['userName'] }}</p>
    <p class="text-white">Id: {{ $data['userId'] }}</p>
    <p class="text-white">Role: {{ $data['userRole'] }}</p>
    </div>
</div>
</x-layout2>