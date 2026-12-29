<x-layout
  title="Our work"
  description="Open and test Spice Route Kitchen, the demo booking website by Scalar, a website and automation agency in Nigeria."
>
  <section class="wide section page-top">
    <h1>Our work</h1>
    <p class="lead">
      Start with our demo. Open it, test it and picture it with your own
      business in it.
    </p>
    <div class="post-list">
      @foreach ($posts as $post)
        <x-post-row :post="$post" />
      @endforeach
    </div>
  </section>
</x-layout>
