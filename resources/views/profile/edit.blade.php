<x-layout.layout title="Editing {{ $user->name }} profile">
  <div class="flex flex-col min-h-[calc(100dvh-4rem)] space-y-8 mt-8">
    <div class="w-full max-w-md mx-auto text-center">
      <h1 class="text-3xl font-bold text-gray-300/80 tracking-tight">Editing your account</h1>
      <p class="text-muted-foreground mt-1">Here you can change your data</p>
    </div>
    <form action="{{route('profile.update')}}" method="POST">
      @csrf
      @method('PATCH')
      <div class="flex flex-col w-full items-center justify-center gap-4">
        <div class="inline-block space-y-2 ">
          <label class="label" for="name">Name</label>
          <input type="text" placeholder="Enter your name"
                 value="{{$user->name}}" name="name"
                 class="w-72 px-4 py-3 bg-white/5 border border-white/20 rounded-xl text-white/70 placeholder-white/40 backdrop-blur-lg focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:shadow-lg focus:shadow-blue-500/25 focus:border-blue-400/50 transition-all duration-300">
        </div>


        <div class="inline-block space-y-2 ">
          <label class="label" for="name">Email</label>
          <div class="relative w-64">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 xmlns="http://www.w3.org/2000/svg"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <input type="email" placeholder="you@example.com"
                   value="{{$user->email}}" name="email"
                   class="w-full pl-10 pr-3 py-2 text-white/70 border border-white/20 rounded-xl placeholder-gray-400 focus:outline-none focus:border-blue-500">
          </div>
        </div>
        <div class="inline-block space-y-2 ">
          <label class="label" for="name">Password</label>
          <div class="relative w-64">
            <input type="password" placeholder="Password" name="password"
                   class="border border-white/20 rounded-xl w-full px-3 py-2 pr-10 text-white/70 placeholder-gray-400 focus:outline-none focus:border-blue-500">
            <button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400">
              <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                   stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
        </div>
        <div class="flex gap-6 w-full items-center justify-center">
          <button
    type="submit"
    form="profile-cancel"
    class="px-6 py-3 bg-linear-to-r from-purple-600 to-blue-600 text-white rounded-xl shadow-lg hover:shadow-2xl hover:shadow-blue-500/50 transform hover:-translate-y-0.5 transition-all duration-300">
    Cancel
</button>
          <button
            class="px-6 py-3 bg-linear-to-r from-blue-600 to-purple-600 text-white rounded-xl shadow-lg hover:shadow-2xl hover:shadow-purple-500/50 transform hover:-translate-y-0.5 transition-all duration-300">
            Update Account
          </button>
        </div>
      </div>
    </form>
  </div>

 <form id="profile-cancel" action="{{ route('ideas.index') }}" method="GET"></form>
</x-layout.layout>
