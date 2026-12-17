@props([
    'name',
    'label',
    'value' => '',
    'rows' => 4,
])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block mb-2 text-sm font-semibold text-gray-700">

        {{ $label }}

    </label>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"

        {{ $attributes->class([
            'block w-full rounded-lg border border-gray-300',
            'bg-white px-4 py-2.5 text-sm text-gray-900',
            'focus:border-blue-500 focus:ring-2',
            'focus:ring-blue-200 focus:outline-none',
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)

        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

</div>