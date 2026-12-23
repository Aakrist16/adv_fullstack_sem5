@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    label="Course Name"
    name="name"
    :value="$course->name"
/>

<x-form-textarea
    label="Description"
    name="description"
    :value="$course->description"
/>

<x-form-input
    label="Duration (Days)"
    name="duration"
    type="number"
    :value="$course->duration"
/>

<x-form-input
    label="Fee"
    name="fee"
    type="number"
    :value="$course->fee"
/>

<div class="mb-4">
    <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        required
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
    >
        <option value="">Select Difficulty</option>

        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) == $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<input type="hidden" name="is_active" value="0">

<div class="mb-4 flex items-center gap-2">
    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked(old('is_active', $course->is_active))
        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
    >

    <label for="is_active" class="text-sm font-medium text-gray-700">
        Active
    </label>
</div>
