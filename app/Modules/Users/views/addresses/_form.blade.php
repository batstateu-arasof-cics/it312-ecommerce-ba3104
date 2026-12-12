<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm mb-1">Recipient name</label>
        <input type="text" name="recipient" value="{{ old('recipient', $address->recipient) }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $address->phone) }}" required maxlength="20" class="w-full border rounded px-3 py-2">
    </div>
</div>

<div>
    <label class="block text-sm mb-1">Street / House No.</label>
    <input type="text" name="street" value="{{ old('street', $address->street) }}" required class="w-full border rounded px-3 py-2">
</div>

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm mb-1">Barangay <span class="text-gray-400">(optional)</span></label>
        <input type="text" name="barangay" value="{{ old('barangay', $address->barangay) }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">City / Municipality</label>
        <input type="text" name="city" value="{{ old('city', $address->city) }}" required class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="grid md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm mb-1">Province</label>
        <input type="text" name="province" value="{{ old('province', $address->province) }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Region <span class="text-gray-400">(optional)</span></label>
        <input type="text" name="region" value="{{ old('region', $address->region) }}" placeholder="e.g. Region IV-A" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Postal code <span class="text-gray-400">(optional)</span></label>
        <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" maxlength="10" class="w-full border rounded px-3 py-2">
    </div>
</div>

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))>
    Set as default shipping address
</label>
