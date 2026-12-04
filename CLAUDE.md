# CLAUDE.md — دستورالعمل کار روی این پروژه

## پروژه چیست
سیستم مدیریت مکتب برای مکاتب دولتی و خصوصی افغانستان (کوچک و متوسط).
برنامه‌ی وب در شبکه‌ی داخلی (LAN) است، نه سرویس اینترنتی: یک کامپیوتر در مکتب سرور است و بقیه با مرورگر از طریق Wi-Fi داخلی وصل می‌شوند.

اسناد اصلی (قبل از هر کار بخوان):
- [ARCHITECTURE.md](ARCHITECTURE.md) — معماری، ماژول‌ها، نقش‌ها، منوها و صفحات
- [DATABASE.md](DATABASE.md) — جدول‌ها، روابط، قواعد داده
- [ROADMAP.md](ROADMAP.md) — مراحل، وضعیت فعلی، تصمیم‌های باز
- [DEVELOPMENT.md](DEVELOPMENT.md) — محیط، نصب، اجرا، تست، پشتیبان‌گیری
- [API.md](API.md) — مسیرهای داخلی JSON و خروجی CSV
- [DEPLOYMENT.md](DEPLOYMENT.md) — نصب برای مکتب تازه، لایسنس، به‌روزرسانی و برگشت

## وضعیت فعلی
مرحله‌های ۰ تا ۶ آزمایش شده (بهبودهای خواسته‌شده‌ی صاحب پروژه هم انجام شد). مرحله‌های ۷ و ۷+ (مالی، مشروطی، درجه‌ی حرفی) تأیید شد. مرحله‌ی ۸ (کورس‌ها) تأیید شد. مرحله‌ی ۹ (داشبورد و گزارش‌ها) تأیید شد. مرحله‌ی ۱۰ (پشتیبان ماهانه، پوشه‌ی `tools`، دکمه‌ی دسکتاپ) ساخته، آزمایش و push شده و منتظر آزمایش صاحب پروژه است. مرحله‌ی ۱۱ (پایه‌ی محصول برای چند مکتب: نصب، سربرگ، لایسنس، به‌روزرسانی؛ نسخه‌ی 1.1.0) پذیرفته شد. مرحله‌ی ۱۲ (اعلان‌ها و مکاتیب رسمی؛ نسخه‌ی 1.2.0) تأیید شد. مرحله‌ی ۱۳ (پرونده‌ی دانش‌آموز؛ نسخه‌ی 1.3.0) تأیید شد. مرحله‌ی ۱۴ (کارنامه، ترانسکریپت، مرور پایان سال، فارغ‌های قبل؛ نسخه‌ی 1.4.0) تأیید شد. مرحله‌ی ۱۵ (تقسیم اوقات؛ نسخه‌ی 1.5.0) تأیید شد. مرحله‌ی ۱۶ (پلان تدریس و گزارش معلمان؛ نسخه‌ی 1.6.0) منتظر آزمایش است. مرحله‌ی ۱۷ (کتابخانه؛ نسخه‌ی 1.7.0) تأیید شد. مرحله‌ی ۱۸ (لابراتوار؛ نسخه‌ی 1.8.0) ساخته شده و منتظر آزمایش است؛ بهبودهای 1.8.1 (کتاب درسی صنف، امانت با نام کتاب، جستجو، وقت مکتب و نوبت صنف‌ها، صفحه‌بندی، موبایل، نقش سرمعلم، واژه‌های دری) ساخته شده و منتظر آزمایش است؛ مرحله‌ی ۱۹ (بازبینی نهایی امنیت، آزمایش نصب و به‌روزرسانی؛ نسخه‌ی 2.0.0) و بهبودهای 2.1.0 (فورم رسمی ترانسکریپت وزارت، لوگوها، وقت ۱۲ ساعته، فیس کورس) ساخته شده و منتظر آزمایش است؛ نسخه‌ی 2.1.1 (سربرگ منظم) و 2.2.0 (کورس با روز، وقت و اتاق؛ بی تداخل با تقسیم اوقات) و 2.2.1 (آیکن موبایل با لوگوی مکتب) و 2.3.0/2.3.1 (نمبر اساس با سال شمولیت، کد کارمند؛ فهرست انتقال‌ها) ساخته شده و منتظر آزمایش است؛ برنامه‌ی مرحله‌های ۱۲ تا ۱۹ در ROADMAP بخش ۸. باقی‌مانده فقط کارهای نصب در مکتب است (پاک کردن داده‌ی آزمایشی، شبکه، رمز MariaDB) که هر کدام تأیید صاحب پروژه می‌خواهد. راهنمای نصب از صفر: README.md.
وضعیت دقیق همیشه در ROADMAP.md است؛ تغییرات در CHANGELOG.md.

## قواعد سخت (استثنا ندارد)
1. **کاملاً محلی:** هیچ CDN، Google Fonts، API آنلاین یا ارسال داده به بیرون. همه‌ی CSS، JS، فونت و تصویر داخل `public/assets` است.
2. **زبان رابط:** فارسی دری، راست‌به‌چپ. همه‌ی متن‌ها در `lang/fa` باشد، نه داخل Blade یا کنترلر. واژگان مکاتب افغانستان: صنف، بخش، مضمون، حاضری، فیس، کارنامه، نمبر اساس، اوسط، کامیاب، ناکام.
3. **تاریخ:** در پایگاه داده میلادی (`DATE`)، در رابط هجری شمسی با نام ماه‌های افغانستان (حمل، ثور، …، حوت). تبدیل فقط از راه `App\Support\JalaliDate`. منطقه‌ی زمانی `Asia/Kabul`.
4. **پول:** افغانی (AFN)، نوع `DECIMAL(12,2)`. هرگز `float`.
5. **حذف:** پرداخت، نمره، تراکنش مالی و پرونده‌ی دانش‌آموز حذف فیزیکی نمی‌شود. تراکنش مالی «باطل» می‌شود (با دلیل و نام کاربر)، پرونده غیرفعال می‌شود. هر تغییر حساس در `activity_logs` ثبت می‌شود.
6. **محیط:** بدون تأیید صاحب پروژه، تنظیمات XAMPP، PHP، Apache، MySQL یا Windows را تغییر نده.
7. **مرحله‌به‌مرحله:** هر مرحله‌ی ROADMAP: طرح فنی ← کد ← migration ← تست ← به‌روزرسانی اسناد. تا مرحله‌ی جاری درست کار نکرده و تأیید نشده، سراغ بعدی نرو.
8. **داده‌ی واقعی:** هیچ اطلاعات واقعی دانش‌آموز، فایل `.env`، نسخه‌ی پشتیبان یا فایل آپلودشده وارد git نشود. داده‌ی Seed فقط ساختگی.
9. **فایل zip کنار پروژه را باز نکن.**
10. **RosarioSIS** (`references/rosariosis/`، خارج از git): فقط برای شناخت گردش‌کار. کد یا ساختار جدولش را کپی نکن (مجوز آن GPL v2 است). هیچ ابزاری (Pint، جست‌وجو و جایگزینی) روی این پوشه اجرا نشود؛ `pint.json` آن را مستثنا کرده است.
11. **پایگاه داده:** روی `maktab` هرگز `migrate:fresh`، `db:wipe`، `migrate:reset` یا truncate اجرا نشود. تست‌ها فقط روی `maktab_test`.

## فناوری
- Laravel 13، PHP 8.4، MariaDB 10.4 (XAMPP)، Apache 2.4
- Blade + Bootstrap 5.3 RTL + Font Awesome 6 + فونت وزیرمتن + JavaScript ساده
- بدون Node/npm/Vite (روی این دستگاه Node نصب نیست و لازم هم نیست). بدون React/Vue/Livewire/Docker.
- بسته‌ی اضافی Composer فقط با دلیل روشن. موارد زیر عمداً بدون بسته ساخته می‌شوند:
  - تاریخ شمسی: افزونه‌ی `intl` خود PHP
  - نقش و مجوز: Gate و Policy خود Laravel با جدول‌های ساده
  - چاپ: صفحه‌ی چاپ مرورگر با CSS چاپ (PDF ساز نداریم)
  - خروجی: CSV با BOM (در Excel درست باز می‌شود)

## قراردادهای کد
- کد، نام جدول‌ها، ستون‌ها و کلاس‌ها انگلیسی؛ متن‌های کاربر فارسی در `lang/fa`.
- کنترلر نازک؛ اعتبارسنجی در Form Request؛ منطق چندمرحله‌ای (ارتقای صنف، محاسبه‌ی نتیجه، فیس، دفتر مالی کورس، پشتیبان) در `app/Services`.
- مقدارهای ثابت (وضعیت‌ها، نوع‌ها) با PHP Enum در `app/Enums`.
- کنترل دسترسی: `can:` روی مسیرها + Policy برای محدوده‌ی معلم (فقط صنف و مضمون خودش).
- هر نوشتن چندجدولی داخل `DB::transaction`.
- ارقام فارسی/عربی ورودی به لاتین تبدیل می‌شوند؛ نمایش با ارقام فارسی.
- JavaScript داخل صفحه (inline) ننویس؛ فایل جدا در `public/assets/js`.
- هر ماژول تست Feature دارد؛ محاسبات (نتیجه، مانده‌ی مالی، تبدیل تاریخ) تست Unit.

## دستورها
```
php artisan migrate             # جدول‌های تازه
php artisan db:seed             # نقش‌ها، تنظیمات، مدیر اول؛ کاربران demo.* فقط در local (اجرای دوباره امن)
php artisan test                # تست‌ها روی maktab_test
php artisan serve               # اجرای توسعه (یا Apache: http://localhost/High%20school%20management%20system/)
vendor\bin\pint                 # قالب‌بندی کد (با pint.json)
php artisan school:backup       # پشتیبان (--to=<پوشه>، --if-due = فقط اگر ماهانه وقتش است)
php artisan school:check        # بررسی حالت سیستم (--fix رفع خودکار)
php artisan school:restore      # بازیابی (فقط با درخواست صاحب پروژه)
php artisan school:reset        # پاک کردن داده (هرگز روی maktab بدون تأیید صاحب پروژه)
php artisan school:install      # نصب برای مکتب تازه (کد راه‌اندازی /setup)؛ اجرای دوباره امن
php artisan school:update       # به‌روزرسانی امن (پشتیبان ← migration ← بررسی)
php artisan school:license      # وضعیت لایسنس (--install=<فایل>)
```

## نکته‌های پیاده‌سازی مرحله‌ی ۲
- مجوز تازه: کلید در `config/permissions.php` + برچسب در `lang/fa/permissions.php` + `php artisan db:seed --class=RolePermissionSeeder`.
- منو: `config/menu.php`؛ `route => null` یعنی «به‌زودی».
- `User::hasPermission()` مدیر سیستم را همیشه مجاز می‌داند؛ Gate::before نداریم تا Policyها (مثلاً «خودت را غیرفعال نکن») برای مدیر هم کار کنند.
- `app.css` و `app.js` از پروژه‌ی قبلی بدون تغییر‌اند؛ سبک تازه در `school.css`، JS تازه در `school.js`. انتخاب‌گر تاریخ: `input[data-jdate]`.

## نکته‌های پیاده‌سازی مرحله‌ی ۳
- تغییر پرونده‌ها فقط از راه `StudentService` / `StaffService` (transaction + ثبت رویداد با `ModelChanges::capture` پس از fill و پیش از save).
- فرم‌ها با `x-form.input/select/textarea` و `x-jalali-date`؛ چند فرم هم‌نام در یک صفحه (پنجره‌ها) با `x-modal-form` و `:use-old="old('_modal') === '<id>'"`.
- فایل خصوصی: `PrivateFiles::store/inline/download` روی دیسک `local` (`storage/app/private`). هرگز `storage:link`.
- در تست‌ها رکورد را با نام پیدا نکنید وقتی factory نام تصادفی می‌دهد (`latest('id')`)؛ پیام موفقیت flash در درخواست بعدی دیده می‌شود.

## نکته‌های پیاده‌سازی مرحله‌ی ۴
- صنف/بخش دانش‌آموز فقط در `enrollments` (یک سطر برای هر سال). حاضری و نمرات به `enrollment_id` وصل شوند، نه `student_id`.
- تغییر شمولیت فقط از راه `EnrollmentService` (enroll، changeSection، leave، promote، renumber). سطر سال‌های قبل ویرایش نمی‌شود.
- سال جاری: `AcademicYear::current()` (cache در static؛ پس از تغییر `forgetCurrent()`؛ در TestCase خودکار).
- محدوده‌ی معلم: `$user->taughtSectionIds()` (نگران صنف + معلم مضمون در سال جاری). دیدن همه‌ی دانش‌آموزان: `students.view_all` یا `students.manage`.
- `Section::ordered()` ستون‌ها را فقط اگر خالی باشد `sections.*` می‌گذارد (تا `withCount` از بین نرود).
- Form Requestی که مسیرش با middleware مجوز بسته نیست، باید `authorize()` داشته باشد (مجوز پیش از اعتبارسنجی).
- تست‌ها: `makeYear()` و `makeSection()` در `Tests\TestCase`.

## نکته‌های پیاده‌سازی مرحله‌ی ۵
- ثبت و اصلاح حاضری فقط از راه `AttendanceService::saveSection` / `saveStaff` (transaction، `createOrFirst` روی کلید یکتا، ثبت رویداد).
- مجوز: `Gate::authorize('viewSection'|'record'|'manageStaff', [AttendanceSession::class, …])` (`AttendancePolicy`، ثبت‌شده در `AppServiceProvider`). محدوده‌ی همه یا بخش‌های خود: `AttendanceService::scopedSectionIds()`.
- «امروز» همیشه `AttendanceService::today()` (کابل). تاریخ در آدرس: `?date=Y-m-d` یا شمسی؛ ماه: `?month=1405-08` (`ResolvesDates`).
- گزارش چاپی: همان view با `?print=1` (`@extends($print ? 'layouts.print' : 'layouts.app')`). CSV: `App\Support\Csv::download`.
- در تست‌ها تاریخ را با `Carbon::setTestNow` و `CarbonImmutable::setTestNow` ثابت کنید.

## نکته‌های پیاده‌سازی مرحله‌ی ۶
- فورمول فقط در `ResultCalculator` (بدون پایگاه داده). نمره و نتیجه فقط از راه `MarkService` و `ResultService`.
- نمایش نتیجه‌ی نهایی و کارنامه همیشه از `ResultService::reportCards()`: نهایی‌شده ← `final_snapshot`، در غیر آن زنده با `provisional`. ستون‌های `final_*` فقط با `finalize()`/`unfinalize()` نوشته می‌شوند.
- مجوز: `Gate::authorize('enterMarks', [$exam, $section, $subject])`، `viewMarks`/`viewResults` با `[Exam::class, …]`، `manage` با `Exam::class`.
- در یک فایل Blade، `@php(...)` یک‌خطی را پیش از بلوک `@php … @endphp` ننویسید (Blade کل متن میان آن دو را یک بلوک می‌خواند).
- تست‌های امتحانات از `Tests\Feature\Exams\ExamTestCase` (بخش، دو مضمون، معلم، سه دانش‌آموز، دو امتحان).

## نکته‌های پیاده‌سازی مرحله‌ی ۷
- هر عملیات مالی فقط از راه `FinanceService` (transaction + قفل + ثبت رویداد). حساب داخلی به پول (سنت، int) با `Money::toCents/fromCents`؛ هرگز float.
- مبلغ ورودی کاربر: قاعده‌ی `ValidAmount` + `FinanceService::parseAmount`. نمایش: `Money::format`.
- `NormalizeInput` ارقام فارسی ورودی را لاتین می‌کند؛ متنی که با ارقام فارسی ذخیره می‌شود (مثل `period_label`) را پیش از مقایسه با `Digits::toPersian` برگردانید.
- مسیرهای اختیاری با `->middleware('feature:fees')` / `feature:ledger`؛ زیرمنو با `'feature' => 'fees'`.
- مانده‌ی بل ذخیره نمی‌شود: `StudentInvoice::withPaid()` (رسید باطل حساب نمی‌شود).

## نکته‌های پیاده‌سازی مرحله‌ی ۸
- کورس، گروه، اشتراک‌کننده و حاضری فقط از راه `CourseService`؛ دفتر مالی فقط از راه `CourseLedgerService` (قفل کورس، بررسی مانده). جمع‌ها فقط `CourseLedgerCalculator` (پول به سنت).
- مجوز: `Gate::authorize('view'|'manage'|'ledger', …)` و `viewAttendance`/`recordAttendance` با `[Course::class, $group, $date]` (`CoursePolicy`؛ `attendanceBlock()` دلیل بسته بودن را می‌دهد).
- حاضری و نمره‌ی مکتب به `enrollment_id` وصل است؛ حاضری کورس به `course_participant_id` (کورس وابسته به سال تحصیلی نیست).
- نام مسیرها: `courses.list.*`، `courses.attendance.*`، `courses.ledger.*` (زیرمنوی جدا).

## نکته‌های پیاده‌سازی مرحله‌ی ۹
- داشبورد فقط از `DashboardService::for($user)`؛ هر کارت null یعنی برای این کاربر نیست. گزارش‌ها فقط خواندن، از `ReportService`؛ محدوده‌ی بخش‌ها همیشه `ResultService::visibleSections`.
- گزارش تازه: متد در `ReportService` + دو مسیر `reports.<name>.index`/`export` + زیرمنو در `config/menu.php` + view با `reports._filters` و `?print=1`.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۰
- پشتیبان فقط از راه `BackupService` (zip: `database.sql` + `files/private` + `files/public` + `manifest.json`)؛ پاک کردن داده فقط `ResetService` (همیشه اول پشتیبان)؛ بررسی سلامت `SystemCheckService`.
- **در MySQL `CHECK TABLE`، `TRUNCATE` و هر DDL transaction باز را commit می‌کند** ← داده‌ی تست در `maktab_test` می‌ماند. چنین دستوری را روی اتصال جدا (`DB::build(...)`) یا فقط بیرون از transaction اجرا کنید.
- تست‌های پشتیبان: `Tests\Feature\System\SystemTestCase` (پوشه‌ی موقت، `Storage::fake`، `fakeImport()` به جای اجرای واقعی SQL).
- `tools/*.ps1` باید UTF-8 **با BOM** ذخیره شوند (PowerShell 5.1)؛ `tools/*.bat` با CRLF و کامنت انگلیسی.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۱ (محصول برای چند مکتب)
- یک نصب = یک مکتب (پوشه، `.env`، پایگاه داده، `storage`، `backups` جدا). هیچ جدولی `school_id` نمی‌گیرد. چیز مخصوص مکتب فقط در `settings`؛ کلید تازه در `config/school.php` ← `defaults` (SettingsSeeder فقط کلید نبوده را می‌نویسد).
- سربرگ هر چاپ تازه: `@include('layouts.partials.letterhead')` (یا `layouts.print` که خودش دارد). متن رسمی وزارت را در کد ننویسید؛ از تنظیمات یا قالب قابل تنظیم.
- نسخه در `config/app.php` ← `version`؛ با هر انتشار بالا برود و در CHANGELOG ثبت شود (DEPLOYMENT.md بخش ۶).
- نصب: `SetupService` (کد یک‌بار مصرف در `settings.setup_token` به‌صورت هش). لایسنس: `LicenseService` فقط وضعیت می‌دهد؛ **هرگز** بر اساس لایسنس مسیری را نبندید.
- migration تازه همیشه با نام بعد از همه‌ی فایل‌های موجود؛ migration اجراشده در مکتب‌ها را ویرایش نکنید. `MigrationOrderTest` ترتیب را بررسی می‌کند. برگشت فقط از پشتیبان، نه `migrate:rollback`.
- دستور تازه‌ی نگه‌داری: `school:install`، `school:update`، `school:license`؛ ابزار صاحب نرم‌افزار: `license:keygen`، `license:issue` (کلید خصوصی هرگز در مخزن).

## نکته‌های پیاده‌سازی مرحله‌ی ۱۲ (اعلان‌ها و مکاتیب)
- مکتوب فقط از راه `LetterService` (createOutgoing، update، issue، cancel، registerIncoming، add/removeAttachment، saveTemplate). شماره فقط هنگام صدور (صادره) یا ثبت (وارده): `assignNumber` با قفل و کلید یکتای (`direction`, `year`, `serial`). مکتوب هرگز حذف نمی‌شود.
- متن مکتوب و اعلان متن ساده است (`{{ }}` + CSS `.letter-body { white-space: pre-line }`)؛ HTML کاربر هرگز `{!! !!}` نشود.
- جای‌نشان تازه: کلید در `LetterService::PLACEHOLDERS` + مقدار در `context()` + برچسب در `lang/fa/letters.php` ← `placeholders`.
- مکتوب تازه از ماژول‌های بعدی (انتقال، سند فراغت): `route('letters.outgoing.create', ['template' => …, 'student' => <نمبر اساس>])` یا مستقیم `LetterService::createOutgoing`.
- دیدن اعلان: `Announcement::active()->visibleTo($user)`؛ مدیر اعلان‌ها همه را می‌بیند.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۳ (پرونده‌ی دانش‌آموز)
- انتقال میان مکاتب فقط از راه `TransferService` (transferOut، transferIn، cancel، saveCertificate)؛ بستن شمولیت از راه `EnrollmentService::leave`. ارتقا و تکرار صنف همان `EnrollmentService::promote` است و ربطی به انتقال ندارد.
- سوابق تحصیلی برای چاپ، بایگانی و فایل خروجی فقط از `StudentRecordService::history()` (نتیجه‌ی نهایی از `final_snapshot`). فایل سوابق رسیده داده‌ی بیرونی است: فقط از `parsePackage()` (کلیدهای مجاز، طول محدود) و فقط با `{{ }}` نمایش.
- آدرس‌های تازه بیرون از `/students` است (`/student-transfers`، `/student-archive`، `/student-cards`) تا با `/students/{student}` قاطی نشود؛ نام مسیرها هم `student-*` تا زیرمنوی «فهرست دانش‌آموزان» (`students.*`) فعال نماند.
- دسته‌ی سند: `App\Enums\DocumentCategory`؛ پیش‌نمایش فقط برای `mime_type` ذخیره‌شده‌ی PDF و عکس.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۴ (کارنامه، ترانسکریپت، سال‌های قبل)
- قالب چاپ کارنامه و ترانسکریپت فقط از `App\Support\ExamTemplate` (کلیدهای `reportcard_*`/`transcript_*` در `settings`)؛ پیش‌نمایش با `ExamTemplateSample` (مدل‌های حافظه‌ای، بدون پایگاه داده).
- ترانسکریپت فقط از `TranscriptService::build()`: منبع هر ستون به ترتیب نتیجه‌ی نهایی‌شده (`final_snapshot`) ← `student_past_results` ← «در جریان»/«ثبت نیست». صنف‌ها `transcript_grade_ids`، خالی = سه صنف آخر.
- نتیجه‌ی سال‌های قبل و ثبت دانش‌آموز سابق فقط از راه `PastResultService` (create/update/cancel/createFormerStudent)؛ حذف نیست، باطل با دلیل. مجموع/اوسط/نتیجه/درجه‌ی خالی از نمره‌ی مضامین با `ResultCalculator`.
- مرور پایان سال: `YearReviewService::review()` (فقط خواندن).
- ورود Excel نوع سوم `graduates` (ستون‌ها در `lang/fa/import.php`؛ اوسط صنف با `sort_order` ۱۰/۱۱/۱۲ و سال از «سال فراغت»).
- در Form Request، قاعده‌های مشترک را با `array_merge` ترکیب کنید نه `+` (در `+` کلید سمت چپ می‌ماند و قاعده‌ی تازه گم می‌شود).
- داده‌ی نمونه‌ی هر ماژول تازه در یک Demo seeder (فقط local، اجرای دوباره امن) تا صاحب پروژه بخش خالی نبیند؛ هر فرم تازه placeholder و توضیح زیر خانه داشته باشد (خواست صاحب پروژه).

## نکته‌های پیاده‌سازی مرحله‌ی ۱۵ (تقسیم اوقات)
- خانه‌ها فقط از راه `TimetableService` (saveCell، clearCell، copySubjects)؛ تداخل معلم/اتاق هم در سرویس (پیام) و هم با کلید یکتای `tt_teacher_slot`/`tt_room_slot` (`UniqueConstraintViolationException` ← پیام).
- روزها `SchoolCalendar::schoolDays()` (بدون رخصتی هفتگی)؛ ساعت‌ها برای هر `Shift` جدا (`periods`)، تفریح `is_break`.
- دیدن: `timetable.manage` یا `academics.view` (معلم فقط `taughtSectionIds`)؛ جدول معلم برای معلم فقط خودش (`staff_id`). تغییر: `can:timetable.manage`.
- پنجره‌ی خانه یکی است و `school.js` (`[data-tt-cell]`) آن را پر می‌کند؛ چاپ با `.print-landscape`.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۶ (پلان تدریس)
- پلان و موضوع‌ها فقط از راه `TeachingPlanService` (open، addTopics، updateItem، removeItem، setProgress، submit، approve، returnPlan، copyFrom)؛ پلان حذف نمی‌شود. موضوع‌ها فقط در `PlanStatus::editable()` (پیش‌نویس/برگشت)؛ پیشرفت همیشه.
- مجوز: `TeachingPlanPolicy` (کشف خودکار): `review` = `teaching.manage`؛ معلم با `teaching.plan` فقط پلانی که `staff_id` آن خودش است و فقط برای «معلمان مضامین» خودش `open` می‌کند.
- پیشرفت `TeachingPlan::progress()` (نیمه = نیم، رها شمرده نمی‌شود؛ عقب‌مانده = `planned_to` گذشته و planned/partial).
- گزارش کار معلمان فقط خواندن از `TeacherReportService` (ساعت از تقسیم اوقات، حاضری کارکنان، نمره‌ها، پلان)؛ «نمره‌ی ارزیابی» ساخته نمی‌شود.

## نکته‌های پیاده‌سازی مرحله‌ی ۱۷ (کتابخانه)
- کتاب، جلد و امانت فقط از راه `LibraryService` (createBook، addCopies، updateCopy، setCopyStatus، issue، renew، returnLoan، markLost، distributeTextbooks، collect)؛ قفل روی جلد (`lockForUpdate`) و ثبت رویداد. جلد و امانت حذف نمی‌شوند؛ کتاب فقط وقتی هیچ جلدی ندارد.
- نمبر ثبت (`accession_no`) یکتا؛ پیشنهاد بعدی `nextAccession()` (بزرگ‌ترین عدد + ۱)؛ چند جلد با `accessionRange` (پیشوند و صفر اول حفظ می‌شود). ورودی با ارقام فارسی ← `Digits::toLatin`.
- قاعده‌ها فقط `LibraryService::rules()` (کلیدهای `library_*` در `config/school.php`). کتاب درسی (`LoanKind::Textbook`) در حد امانت و منع دیرکرده حساب نمی‌شود. دیرکرد ذخیره نمی‌شود: `BookLoan::overdue()` / `isOverdue()` با `AttendanceService::today()`.
- مجوز: `library.view` (فهرست و صفحه‌ی کتاب، بی دکمه‌های تغییر) و `library.manage` (بقیه، با `can:` روی مسیرها). نقش `librarian` هفتمین نقش است.
- ورود Excel نوع `books` (`checkBook`، `enumByLabel` برای نام فارسی کامل یا کوتاه).

## نکته‌های پیاده‌سازی مرحله‌ی ۱۸ (لابراتوار)
- لابراتوار، قلم، رویداد دفتر و فعالیت فقط از راه `LabService` (saveLab، createItem، updateItem، move، planActivity، updateActivity، recordResult، cancelActivity، useMaterial). مقدار قلم فقط با `move` (قفل قلم + رویداد)؛ رویداد ویرایش/حذف نمی‌شود، اشتباه با «شمارش» (`adjusted`، مقدار = شمرده‌شده) اصلاح می‌شود.
- مقدار با `App\Support\Quantity` (صدم، عدد صحیح؛ parse/fromHundredths/format) — هرگز float. `quantity` = قابل استفاده، `damaged_quantity` = خراب؛ `lab_item_events.quantity` = اندازه‌ی رویداد (شمارش با علامت).
- هشدارها ذخیره نمی‌شوند: `LabItem::scopeAlert('low'|'expired'|'expiring'|'damaged')` و `isLow/isExpired/isExpiring`.
- مجوز: `labs.view` / `labs.manage` روی مسیرها؛ فعالیت با `PracticalActivityPolicy` (معلم `labs.activity` فقط مضمون و بخش خودش از «معلمان مضامین»). تداخل لابراتوار/روز/ساعت در سرویس (`ensureFree`، لغوشده حساب نمی‌شود).
- منبع قلم از `CopySource` (خرید، اهدایی، وزارت معارف، دیگر). ورود Excel نوع `lab_items`. نقش `lab_manager` هشتمین نقش است.

## نکته‌های پیاده‌سازی 1.8.1 (بهبودهای پیش از مرحله‌ی ۱۹)
- **جستجو** فقط با `PersianText::whereMatches($query, [ستون‌ها], $term, exact: [...], extra: fn)` (یا scope `search` مدل‌ها که همین را صدا می‌زند): هر واژه در یکی از ستون‌ها، بی توجه به نیم‌فاصله (`REPLACE(col, ZWNJ, '')`)، ي/ك و ارقام. جستجوی تازه را با `LIKE` دستی ننویسید.
- **صفحه‌بندی** همیشه `->paginate(Paging::size())` (۲۰، `config/school.php` ← `per_page`)؛ فهرست ساخته‌شده در حافظه `Paging::collection($rows)`. چاپ (`?print=1`) و CSV صفحه‌بندی نمی‌شوند.
- فیلتر خودکار: `<select data-submit-on-change data-reset="#id">` (`school.js`). منوی موبایل: `[data-side-toggle]` + `.side-backdrop` در `layouts/app` (کمتر از ۹۰۰ پیکسل).
- تقسیم اوقات: `TimetableService::periodPlan()` (بی پایگاه داده) + `applyPeriodPlan()` (ساعت k-ام همان رکورد می‌ماند؛ اضافه غیرفعال)؛ `setGradeShifts()` بخش دارای خانه را عوض نمی‌کند.
- کتاب درسی: `LibraryService::gradeTextbooks($section)`، `distributeAllTextbooks`، `collectSectionTextbooks`. امانت با `book_id` (اولین جلد موجود) یا `accession_no`.
- نقش نهم `head_teacher` (سرمعلم): کار درسی؛ `office` دیگر `timetable.manage` و `teaching.manage` ندارد؛ `principal` ← `activity_logs.view`.
- واژه‌های دری: آرشیف (نه بایگانی)، مسوده (نه پیش‌نویس)، کارنامه‌ی سالانه / کارنامه‌ی تحصیلی (نه «کارنامه» تنها)، احصائیه، فیصدی، رمز، وظیفه، تاریخ تقرر، شیت، الماری، فورم، فولدر، نوبت (قبل از ظهر / بعد از ظهر)، جستجو. سربرگ قدیمی Excel در `import.header_aliases`.

## نکته‌های 2.1.0 (فورم‌های رسمی وزارت معارف)
- نمونه‌های رسمی وزارت در `resources/documents` (PDF و لوگو؛ در `.gitignore`، هرگز push نشود). فورم تازه از روی همین PDFها ساخته شود، نه حدسی.
- ترانسکریپت رسمی: `exams/transcripts/moe.blade.php` + `TranscriptService::officialRows()` (سطرها و نام‌های هر سطر در `config/moe.php`؛ متن فورم در `lang/fa/moe_transcript.php`). شکل چاپ: تنظیم `transcript_layout` (moe | simple)، `?layout=` برای یک بار.
- نمره یا مبلغ به حروف فقط `App\Support\NumberWords::fa()`؛ وقت فقط `App\Support\Clock` (۱۲ ساعته؛ `short`، `range`، `withPeriod`). هرگز `format('H:i')` در نمایش.
- نشان دولت و لوگوی وزارت: `public/assets/images/moe/{emblem.png,moe-logo.jpg}`؛ در سربرگ با تنظیم `official_logos`.
- `Period::ordered()` اول قبل از ظهر. نوع تازه‌ی دفتر کورس `CourseEntryType::Fee` (عاید صندوق، `isIncome()`).

## نکته‌های 2.2.0 (کورس و تقسیم اوقات)
- تداخل کورس با تقسیم اوقات فقط از `CourseScheduleService` (`ensureFree` پیش از ذخیره‌ی گروه یا تغییر مدت/وضعیت کورس در `CourseService`؛ `blockingGroup` در `TimetableService::saveCell` و `copySubjects`؛ `groupsUsing` برای جدول اتاق و معلم).
- گروهی می‌بندد که `CourseGroup::occupying()` (فعال، روز و وقت دارد، کورس planned/active) و مدت کورس با مدت سال تحصیلی هم‌پوشانی دارد. هم‌پوشانی وقت: `start < end` دیگری در هر دو سو (پایان = شروع تداخل نیست).
- وقت گروه در پایگاه داده `H:i:s`؛ نمایش `$group->schedule_label` یا `Clock::range`.

## نکته‌های 2.2.1 (آیکن موبایل)
- `WebAppController` (manifest و `/app-icon-{size}.png`، عمومی و در `OPEN_TO_ANY_USER`/`PUBLIC` جاروب امنیتی)؛ آیکن از `App\Support\AppIcon` (لوگوی مکتب مربع‌شده با GD، در غیر آن `public/assets/icons/app-*.png`). پیوندها در `layouts/partials/head`.

## نکته‌های 2.3.0 (نمبر اساس و کد کارمند)
- نمبر خودکار فقط از `NumberingService` (`nextAdmissionNo($admissionDate)`، `nextStaffNo($hireDate)`؛ شکل در `App\Support\SchoolNumber`، تنظیم `number_format`). در transaction صدا شود (قفل). پرونده‌های حذف‌شده هم حساب می‌شوند.
- سال دانش‌آموز = سال شروع سال تحصیلی‌ای که تاریخ شمولیت در آن است (`admissionYear`)؛ سال کارمند = سال شمسی تاریخ تقرر.
- (2.3.1) «خروج از صنف» فقط ترک تحصیل (`dropped`)؛ انتقال صادره فقط `TransferService::transferOut`. منتقل‌شده‌ی بی انتقال ثبت‌شده: `missingOutRecord` / `studentsMissingRecord` (همان فورم، فقط معلومات؛ صنف و وضعیت دست نمی‌خورد).
- نمبر داده‌شده هرگز خودکار عوض نمی‌شود (روی کارنامه و مکاتیب است)؛ فقط `DemoNumberingSeeder` (local) داده‌ی نمونه‌ی قدیمی را می‌برد. قاعده‌ی شکل: `StudentRequest::NUMBER_REGEX`.

## نکته‌های مرحله‌ی ۱۹ (بازبینی نهایی، 2.0.0)
- `tests/Feature/Security/RouteSweepTest`: هر مسیر تازه خودکار آزموده می‌شود (بی‌نقش ← ۴۰۳/۴۰۴، مهمان ← ورود، هر نقش بی ۵۰۰). مسیری که برای همه‌ی کاربران باز است باید در `OPEN_TO_ANY_USER` بیاید.
- **مجوز همیشه پیش از اعتبارسنجی:** `authorize()` در Form Request یا `Gate`/`abort_unless` پیش از `$request->validate()`.
- پیش از هر انتشار: `php artisan test`، `composer audit`، بعد DEPLOYMENT.md بخش ۶. بسته‌ی نصب در `releases/` (بیرون از git).
- گزارش‌های چندسطری (مثل `TeacherReportService`) داده را با query گروهی بار کنند، نه query برای هر سطر.

## نکته‌های امتحان مشروطی و درجه‌ی حرفی
- درجه فقط `ResultCalculator::grade()` (a/b/c/d؛ برچسب در `exams.grades`). حدها `grade_a_min`/`grade_b_min`/`grade_c_min` در تنظیمات و در `final_snapshot.settings`. نسخه‌ی ثابت قدیمی بدون `grade` ← `ResultService::reportCards` آن را حساب می‌کند. `class_rank` دیگر نوشته نمی‌شود.
- مشروطی فقط از راه `ReexamService` (sheet، save، finalize، unfinalize)؛ محاسبه `ResultCalculator::reexamResult` با قاعده‌های نسخه‌ی ثابت (`fromSnapshot`). نتیجه‌ی اصلی در `final_snapshot.reexam.original`. `ResultService::unfinalize` تا مشروطی نهایی است خطا می‌دهد.

## نکته‌های رابط (پس از مرحله‌ی ۶)
- پیام کاربر فقط با `->with('success'|'error'|'warning', …)`؛ `layouts/partials/alerts` آن را toast می‌کند (خطای اعتبارسنجی هم خودکار toast سرخ می‌شود). alert تازه‌ی Bootstrap برای flash ننویسید.
- منو: هر ماژول چندصفحه‌ای در `config/menu.php` با `children`؛ نام مسیرها `module.page.index` تا فقط همان زیرمنو فعال شود (`Menu::routePattern`).
- ورود گروهی: ستون‌ها در `lang/fa/import.php` (کلید ← [سربرگ، اجباری، مثال، توضیح])؛ بررسی و ذخیره در `ImportService`؛ فایل xlsx با `App\Support\Xlsx` (بدون بسته).

## ویدیوی تغییرها (خواست صاحب پروژه)
- بعد از هر مرحله یا بهبود، سطر تازه به `resources/Ai video Editor/CHANGES-VIDEO.md` اضافه شود (تغییر، صفحه‌ای که نشان داده می‌شود، نکته‌ی گفتار). در آخر از همین فهرست یک ویدیوی «فقط تغییرها» برای مدیر مکتب ساخته می‌شود. مبنا: ویدیوی معرفی (commit `296ed50`).

## Git و GitHub
- بعد از تمام شدن هر مرحله: commit و push به `origin main` (صاحب پروژه این را خواسته است).
- commitها فقط به نام صاحب پروژه (`4466127 <4466127@users.noreply.github.com>`). **هیچ خط `Co-Authored-By` یا نام Claude/AI در پیام commit نباشد.**
- force-push و بازنویسی تاریخچه فقط با درخواست صریح صاحب پروژه.

## ارتباط با صاحب پروژه
به فارسی دری جواب بده. قبل از هر کار برگشت‌ناپذیر (حذف فایل، تغییر محیط) تأیید بگیر.
