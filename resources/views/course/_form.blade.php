<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name ?? ''"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description ?? ''"
/>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <x-form-input
        name="duration"
        label="Duration"
        type="number"
        min="1"
        :value="$course->duration ?? ''"
        required
    />

    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        min="0"
        step="0.01"
        :value="$course->fee ?? ''"
        required
    />

</div>

<x-form-select
    name="difficulty"
    label="Difficulty"
    :options="[
        'Easy' => 'Easy',
        'Medium' => 'Medium',
        'Hard' => 'Hard'
    ]"
    :value="$course->difficulty ?? 'Easy'"
    required
/>

<x-form-select
    name="is_active"
    label="Status"
    :options="[
        1 => 'Active',
        0 => 'Inactive'
    ]"
    :value="$course->is_active ?? 1"
/>