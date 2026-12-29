<x-admin.layout title="Log in">
  <h1>Log in</h1>
  <form class="narrow" method="post" action="/login">
    @csrf
    <x-admin.field name="email" label="Email" type="email" required autofocus autocomplete="username" />
    <x-admin.field name="password" label="Password" type="password" required autocomplete="current-password" />
    <x-admin.check name="remember" label="Keep me logged in on this computer" />
    <button class="button">Log in</button>
  </form>
</x-admin.layout>
