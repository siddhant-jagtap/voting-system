@props(['name'])

@error($name)
<p class="text-sm text-red-600 font-bold mt-2">{{ $message }}</p>
@enderror
