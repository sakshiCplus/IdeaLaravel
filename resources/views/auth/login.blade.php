<x-layout>
  <x-form title="Log in" description="Glad to have you back.">
    <form action="/login" method="POST" class="mt-10 space-y-4">
      @csrf
      <label for="email" class="label">Email</label>
      <input type="email" class="input" id="email" name="email"
             value="{{old('password')}}">

      <label for="password" class="label">Password</label>
      <input type="password" class="input" id="password" name="password"
             value="{{old('password')}}">
      <button type="submit" class="btn mt-2 h-10 w-full" data-test="test-button">Sign In</button>
    </form>
  </x-form>
</x-layout>
