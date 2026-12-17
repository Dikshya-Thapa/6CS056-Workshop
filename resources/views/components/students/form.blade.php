@props(['student' => null])

<x-form-input
    name="name"
    label="Full Name"
    :value="$student->name ?? ''"
    required
/>

<x-form-input
    name="email"
    label="Email Address"
    type="email"
    :value="$student->email ?? ''"
    required
/>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <x-form-input
        name="phone"
        label="Phone Number"
        type="tel"
        maxlength="10"
        :value="$student->phone ?? ''"
        required
    />

    <x-form-input
        name="date_of_birth"
        label="Date of Birth"
        type="date"
        :value="!empty($student?->date_of_birth)
            ? \Illuminate\Support\Carbon::parse(
                $student->date_of_birth
              )->format('Y-m-d')
            : ''"
    />

</div>

<x-form-textarea
    name="address"
    label="Address"
    maxlength="500"
    :value="$student->address ?? ''"
/>