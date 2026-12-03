<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="hk-csrf" content="{{ csrf_token() }}">
<meta name="hk-base" content="{{ rtrim(url('/'), '/') }}">
<meta name="hk-today" content="{{ now(\App\Support\JalaliDate::TIMEZONE)->toDateString() }}">
<title>{{ trim(($title ?? '') !== '' ? $title.' — ' : '') }}{{ \App\Models\Setting::get('school_name') }}</title>
<link rel="icon" href="{{ asset('assets/icons/favicon.svg') }}" type="image/svg+xml">
{{-- موبایل: Add to Home screen (آیکن = لوگوی مکتب یا آیکن سیستم؛ WebAppController) --}}
<link rel="icon" href="{{ route('app.icon', 192) }}" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="{{ route('app.icon', 180) }}">
<link rel="manifest" href="{{ route('app.manifest') }}">
<meta name="theme-color" content="#1f6f5c">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="{{ __('app.short_name') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.rtl.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/school.css') }}">
