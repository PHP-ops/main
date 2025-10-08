<x-layout>
        <div class="flex max-lg:flex-col justify-center
        items-center w-full h-[75px]
        bg-cyan-700 max-lg:h-[100vh] max-lg:items-center">
        <div class=" flex w-full justify-center max-lg:hidden gap-12 ml-[210px]">
        <a href="/" class="text-white text-xl font-mono">homepage</a>
        <a class="text-white text-xl font-mono">forum</a>
        <a class="text-white text-xl font-mono">market</a>
        <a class="text-white text-xl font-mono">store</a>
        <a class="text-white text-xl font-mono">about</a>
        <a href="/login" class="text-white text-xl font-mono">login</a>
        </div>
        <a href='/'>
        <img class=" aspect-4/4  blur-[0.5px] brightness-75 lg:hidden max-lg:h-[300px] max-lg:w-[350px]" src="{{Vite::asset('resources/img/pepefrog1.png')}}" alt="PepeFrog" ></img>
        </a>  
        {{-- small screen size form --}}
        <form action="/signup/create"method="post" class="lg:hidden"> 
        @method('post')
        @csrf
        </br><label class="text-white mt-5" for="login[username]" >Username:</label></br>
        <input class="bg-white rounded-sm w-72"type="text" name="login[username]" value=""> </br>
        <label class="text-white mt-5" for="login[password]" >Password:</label></br>
        <input class="bg-white rounded-sm w-72"type="password" name="login[password]" value=""> </br>
        <button class="bg-cyan-400 rounded-xs font-mono font-thin p-1 lg:hidden">Submit</button>
        </form> 
        <p class='text-white relative font-mono text-4xl top-[-200px]'>PepeForms</p>
        
</div>
<div class='flex flex-col  items-center ml-auto mr-[auto] mt-32 bg-cyan-700 w-[30vw]  rounded-sm max-lg:hidden'>
    <img class="aspect-square w-40 h-32 brightness-50 rounder-sm" src="{{Vite::asset('resources/img/pepefrog1.png')}}"></img>
    {{-- big screen size form --}}
    <form action="/signup/create"method="post">
        @method('post')
        @csrf
        </br><label class="text-white mt-5" for="login[username]" >Username:</label></br>
        <input class="bg-white rounded-sm w-72"type="text" name="login[username]" value=""> </br>
        <label class="text-white mt-5" for="login[password]" >Password:</label></br>
        <input class="bg-white rounded-sm w-72"type="password" name="login[password]" value=""> </br>
        <label class="text-white mt-5" for="login[code]" > Ref:</label></br>
        <input class="bg-white rounded-sm w-72"type="text" name="login[code]" value=""> </br>
        <button class="bg-cyan-400 rounded-xs font-mono font-thin p-1">Submit</button>
        </form>
            
        <p class='text-white relative font-mono text-xl top-[-218px]'>PepeForms</p>
                <p class='text-white relative font-mono text-sm'>{{ $errors->first() }}</p>
</div>
    
</x-layout>