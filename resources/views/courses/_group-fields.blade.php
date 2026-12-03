{{-- خانه‌های فرم گروه کورس ($group: null = گروه تازه؛ $teacherOptions و $roomOptions از صفحه‌ی کورس).
     روزها، وقت و اتاق با تقسیم اوقات مکتب بررسی می‌شود (CourseScheduleService): اتاق یا معلم مشغول پذیرفته نمی‌شود. --}}
@php
    $week = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
    $pickedDays = $useOld ? (array) old('days', []) : ($group?->days ?? []);
    $time = fn ($t) => $t ? substr((string) $t, 0, 5) : null;
    $fieldId = $group ? 'g'.$group->id : 'gnew';
@endphp
<div class="row">
    <x-form.input class="col-md-6 mb-3" name="name" :label="__('courses.group_name')" :value="$group?->name" :placeholder="__('courses.group_name_ph')" required maxlength="100" :use-old="$useOld" />
    <x-form.select class="col-md-6 mb-3" name="shift" :label="__('courses.shift')" :options="\App\Enums\Shift::options()" :value="$group?->shift" required />
    <x-form.select class="col-12 mb-3" name="staff_id" :label="__('courses.teacher')" :options="$teacherOptions" :value="$group?->staff_id" :placeholder="__('courses.no_teacher')" :help="__('courses.teacher_hint')" />

    <div class="col-12 mb-3">
        <div class="form-label">{{ __('courses.days') }}</div>
        <div class="d-flex flex-wrap gap-3 @error('days') is-invalid @enderror">
            @foreach ($week as $day)
                <label class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" name="days[]" value="{{ $day }}" @checked(in_array($day, $pickedDays, true))>
                    {{ __('school.weekdays.'.$day) }}
                </label>
            @endforeach
        </div>
        @error('days')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="start_time_{{ $fieldId }}">{{ __('courses.start_time') }}</label>
        <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time_{{ $fieldId }}" name="start_time" value="{{ $useOld ? old('start_time') : $time($group?->start_time) }}" step="300">
        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="end_time_{{ $fieldId }}">{{ __('courses.end_time') }}</label>
        <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time_{{ $fieldId }}" name="end_time" value="{{ $useOld ? old('end_time') : $time($group?->end_time) }}" step="300">
        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <x-form.select class="col-12 mb-3" name="room_id" :label="__('courses.room')" :options="$roomOptions" :value="$group?->room_id" :placeholder="__('courses.no_room')" :help="__('courses.room_hint')" />
    <x-form.input class="col-12 mb-3" name="schedule" :label="__('courses.schedule_note')" :value="$group?->schedule" :placeholder="__('courses.schedule_ph')" maxlength="150" :use-old="$useOld" />
    @if ($group)
        <div class="col-12">
            <input type="hidden" name="is_active" value="0">
            <label class="form-check"><input type="checkbox" class="form-check-input" name="is_active" value="1" @checked($group->is_active)> {{ __('courses.group_active') }}</label>
        </div>
    @endif
</div>
