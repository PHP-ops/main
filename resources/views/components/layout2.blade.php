@use('Illuminate\Support\Facades\Auth')
@if(Auth::check())
@props([
'userRole'=>Auth::user()->roles()?->select('role_id')->get()[0]['role_id'],
'userBalance'=>Auth::user()->balance,
'userId'=>Auth::user()->id,
'userName'=>Auth::user()->name]
)
@endif
<x-layout>     
    <div class="flex justify-start
        items-center w-full h-[75px]
        bg-cyan-700 
        max-lg:flex max-lg:justify-center max-lg:items-center max-lg:w-full max-lg:h-[75px] max-lg:bg-cyan-700">

        <img class=" ml-[15px]  brightness-75 h-[75px] w-[95px] max-lg:hidden"src="{{Vite::asset('resources/img/pepefrog1.png')}}" alt="Pepefrog" ></img>
        <div class="flex flex-nowrap gap-[15px] max-lg:gap-5 max-lg:w-full max-lg:justify-center"> 
        <a href="/forum" class="text-white text-xl font-mono">forum</a>
        <a href="/market"class="text-white text-xl font-mono">market</a>
        <a href="/store"class="text-white text-xl font-mono">store</a>
        <a href="/aboutUs"class="text-white text-xl font-mono">about</a>
        </div>  
        <div class="flex  h-full text-nowrap w-full justify-end  items-center gap-5 max-lg:hidden">
            @guest
            <a href="/login" class="text-white text-xl font-mono">Login</a>
            <a href="/signup" class="text-white text-xl text-nowrap font-mono">Sign up</a>
            @endguest
            @auth
            @if( $userRole == 1)
            <div class="flex gap-5 mr-6">
        <p class='text-mono text-white'>${{ $userBalance }}</p>   
          <a href="/profile/{{{$userId}}}"class='text-white text-mono'>{{$userName}}</a>   
          </div>
            @endif
            @if( $userRole == 2)
        <p class='text-mono text-white'>{{ $userBalance }}</p>   
          <a href="/profile/{{{$userId}}}" class='text-white text-mono mr-10'>{{$userName}}</a>   
            @endif
            @endauth
        </div>
          
        </div>   
</div>
{{$slot}}
</x-layout>