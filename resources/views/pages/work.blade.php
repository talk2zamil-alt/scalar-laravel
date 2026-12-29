<x-layout
  title="Our work"
  description="Open and test websites by Scalar, a website and automation agency in Nigeria: an online clothing store and a booking website."
>
  <section class="wide section page-top">
    <h1>Our work</h1>
    <p class="lead">
      Open a website, test it and picture it with your own business in it.
    </p>
    <div class="post-list">
      @foreach ($posts as $post)
        <x-post-row :post="$post" />
      @endforeach
    </div>
  </section>
</x-layout>
