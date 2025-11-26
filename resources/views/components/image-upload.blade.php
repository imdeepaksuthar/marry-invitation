<div class="mb-4">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @if(isset($value) && $value)
        <div class="mt-2">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($value) }}" alt="Current image" class="h-32 w-32 object-cover rounded">
        </div>
    @endif
    <input type="file" name="{{ $name }}" id="{{ $name }}" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

