<x-admin.layout :title="$price->exists ? $price->name : 'Add a price'">
  <x-admin.head :title="$price->exists ? $price->name : 'Add a price'" back="/admin/services" back-text="Services and prices" />
  <form method="post" action="{{ $price->exists ? "/admin/prices/$price->id" : "/admin/services/$service->id/prices" }}">
    @csrf
    @if ($price->exists)
      @method('put')
    @endif
    <x-admin.group title="The price" help="In {{ $service->title }}.">
      <x-admin.field name="name" label="Name" :value="$price->name" required />
      <x-admin.field name="amount" label="Price in naira" help="Numbers only, for example 150000" inputmode="numeric" before="₦" :value="$price->amount" required />
      <x-admin.check name="is_from" label="Show “From” before the price" :checked="$price->is_from" />
    </x-admin.group>
    <x-admin.group title="What the customer gets">
      <x-admin.field name="text" label="Description" :value="$price->text" rows="3" required />
      <x-admin.field name="position" label="Place in the list" help="1 comes first." type="number" min="0" max="999" :value="$price->position" required />
    </x-admin.group>
    <x-admin.save back="/admin/services" />
  </form>
  @if ($price->exists)
    <x-admin.delete action="/admin/prices/{{ $price->id }}" question="Delete this price?">Delete this price</x-admin.delete>
  @endif
</x-admin.layout>
