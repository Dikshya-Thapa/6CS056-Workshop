@props(['action'])

<form action="{{ $action }}"
      method="POST"
      class="inline-flex"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="bg-red-600 text-white px-3 py-2
                   rounded-md text-sm font-medium
                   hover:bg-red-700 cursor-pointer transition">

        Delete

    </button>

</form>