<x-admin.layout title="Log in">
  <main class="login">
    <div class="login-side">
      <a class="home" href="/"><x-brand /></a>
      <p>Your shop closes. <em>Your website stays in your hands.</em></p>
      <x-mark class="login-lines" />
    </div>
    <div class="login-form">
      <h1>Log in</h1>
      <p class="help">The private page of Scalar’s owner.</p>
      <form method="post" action="/login">
        @csrf
        <x-admin.field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-admin.field name="password" label="Password" type="password" required autocomplete="current-password" />
        <x-admin.check name="remember" label="Keep me logged in on this computer" />
        <button class="button">Log in</button>
      </form>
    </div>
  </main>
</x-admin.layout>
