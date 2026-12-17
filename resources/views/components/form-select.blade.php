@props([
    'name',
    'label',
    'options' => [],
    'value' => '',
    'selected' => null,
])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block mb-2 text-sm font-semibold text-gray-700">

        {{ $label }}

    </label>

    <select
        name="{{ $name }}"
        id="{{ $name }}"

        {{ $attributes->class([
            'block w-full rounded-lg border border-gray-300',
            'bg-white px-4 py-2.5 text-sm text-gray-900',
            'focus:border-blue-500 focus:ring-2',
            'focus:ring-blue-200 focus:outline-none',
        ]) }}
    >

        @foreach($options as $optionValue => $optionLabel)

            <option value="{{ $optionValue }}"
                @selected(
                    (string) old($name, $selected ?? $value)
                    === (string) $optionValue
                )>

                {{ $optionLabel }}

            </option>

        @endforeach

        {{ $slot }}

    </select>

    @error($name)

        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>

    @enderror

</div>