<x-admin.layout :title="$service->exists ? $service->title : 'Add a service'">
  <a class="back" href="/admin/services">All services</a>
  <h1>{{ $service->exists ? $service->title : 'Add a service' }}</h1>
  <form method="post" action="{{ $service->exists ? "/admin/services/$service->id" : '/admin/services' }}">
    @csrf
    @if ($service->exists)
      @method('put')
    @endif
    <x-admin.field name="title" label="Name" :value="$service->title" required />
    <x-admin.field name="text" label="Description" :value="$service->text" rows="4" required />
    <x-admin.field name="points" label="What is included" help="One thing on each line." :value="implode(PHP_EOL, $service->points ?? [])" rows="5" required />
    <x-admin.field name="message" label="WhatsApp message" help="What the customer's message says when they tap Ask about this." :value="$service->message" required />
    <x-admin.field name="note" label="Note beside the prices" help="You can leave this empty." :value="$service->note" rows="3" />
    <x-admin.field name="proof_text" label="Words of the example link" help="You can leave both of these empty." :value="$service->proof_text" />
    <x-admin.field name="proof_link" label="Address of the example link" help="For example /work/spice-route-kitchen" :value="$service->proof_link" />
    <x-admin.field name="position" label="Place in the list" help="1 comes first." type="number" min="0" max="999" :value="$service->position" required />
    <x-admin.check name="extra" label="Small service: show only one line on the home page" :checked="$service->extra" />
    <button class="button">Save</button>
  </form>
  @if ($service->exists)
    <x-admin.delete action="/admin/services/{{ $service->id }}" question="Delete this service and all its prices?">Delete this service</x-admin.delete>
  @endif
</x-admin.layout>
