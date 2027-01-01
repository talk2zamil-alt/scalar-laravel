<x-admin.layout :title="$service->exists ? $service->title : 'Add a service'">
  <x-admin.head :title="$service->exists ? $service->title : 'Add a service'" back="/admin/services" back-text="Services and prices" />
  <form method="post" action="{{ $service->exists ? "/admin/services/$service->id" : '/admin/services' }}">
    @csrf
    @if ($service->exists)
      @method('put')
    @endif
    <x-admin.group title="What you offer" help="Visitors read this on Home and on the prices page.">
      <x-admin.field name="title" label="Name" :value="$service->title" required />
      <x-admin.field name="text" label="Description" :value="$service->text" rows="3" required />
      <x-admin.field name="points" label="What is included" help="One thing on each line." :value="implode(PHP_EOL, $service->points ?? [])" rows="5" required />
      <x-admin.field name="note" label="Note under the prices" help="You can leave this empty." :value="$service->note" rows="3" />
    </x-admin.group>
    <x-admin.group title="The WhatsApp message" help="What the customer’s message says when they tap “Ask about this”.">
      <x-admin.field name="message" label="Message" :value="$service->message" required />
    </x-admin.group>
    <x-admin.group title="A link to an example" help="You can leave both of these empty.">
      <x-admin.field name="proof_text" label="Words of the link" :value="$service->proof_text" />
      <x-admin.field name="proof_link" label="Address" help="For example /work/spice-route-kitchen" :value="$service->proof_link" />
    </x-admin.group>
    <x-admin.group title="Its place on the website">
      <x-admin.field name="position" label="Place in the list" help="1 comes first." type="number" min="0" max="999" :value="$service->position" required />
      <x-admin.check name="extra" label="Small service: leave it out of the list at the bottom of each page" :checked="$service->extra" />
    </x-admin.group>
    <x-admin.save back="/admin/services" />
  </form>
  @if ($service->exists)
    <x-admin.delete action="/admin/services/{{ $service->id }}" question="Delete this service and all its prices?">Delete this service</x-admin.delete>
  @endif
</x-admin.layout>
