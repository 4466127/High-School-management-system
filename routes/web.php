<?php

use App\Http\Controllers\Academics\AcademicYearController;
use App\Http\Controllers\Academics\GradeSubjectController;
use App\Http\Controllers\Academics\PromotionController;
use App\Http\Controllers\Academics\SectionController;
use App\Http\Controllers\Attendance\AttendanceReportController;
use App\Http\Controllers\Attendance\DailyAttendanceController;
use App\Http\Controllers\Attendance\StaffAttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\SetupController;
use App\Http\Controllers\Courses\CourseAttendanceController;
use App\Http\Controllers\Courses\CourseController;
use App\Http\Controllers\Courses\CourseLedgerController;
use App\Http\Controllers\Courses\ParticipantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Exams\ExamController;
use App\Http\Controllers\Exams\ExamTemplateController;
use App\Http\Controllers\Exams\MarkController;
use App\Http\Controllers\Exams\ReexamController;
use App\Http\Controllers\Exams\ReportCardController;
use App\Http\Controllers\Exams\ResultController;
use App\Http\Controllers\Exams\TranscriptController;
use App\Http\Controllers\Exams\YearReviewController;
use App\Http\Controllers\Finance\DebtorController;
use App\Http\Controllers\Finance\FeeSetupController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Finance\LedgerController;
use App\Http\Controllers\Finance\PaymentController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\Labs\ActivityController as LabActivityController;
use App\Http\Controllers\Labs\ItemController as LabItemController;
use App\Http\Controllers\Labs\LabController;
use App\Http\Controllers\Letters\AnnouncementController;
use App\Http\Controllers\Letters\LetterController;
use App\Http\Controllers\Letters\LetterTemplateController;
use App\Http\Controllers\Library\CatalogController;
use App\Http\Controllers\Library\CopyController;
use App\Http\Controllers\Library\LoanController;
use App\Http\Controllers\Library\ReportController as LibraryReportController;
use App\Http\Controllers\Library\TextbookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Settings\ActivityLogController;
use App\Http\Controllers\Settings\BackupController;
use App\Http\Controllers\Settings\LicenseController;
use App\Http\Controllers\Settings\SchoolSettingController;
use App\Http\Controllers\Settings\UserController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Staff\WorkHistoryController;
use App\Http\Controllers\Students\ArchiveController;
use App\Http\Controllers\Students\EnrollmentController;
use App\Http\Controllers\Students\GuardianController;
use App\Http\Controllers\Students\IdCardController;
use App\Http\Controllers\Students\PastResultController;
use App\Http\Controllers\Students\StudentController;
use App\Http\Controllers\Students\StudentDocumentController;
use App\Http\Controllers\Students\TransferController;
use App\Http\Controllers\Teaching\PlanController;
use App\Http\Controllers\Teaching\TeacherReportController;
use App\Http\Controllers\Timetable\SetupController as TimetableSetupController;
use App\Http\Controllers\Timetable\TimetableController;
use App\Http\Controllers\Timetable\WeeklyViewController;
use App\Http\Controllers\WebAppController;
use App\Services\ImportService;
use Illuminate\Support\Facades\Route;

// لوگوی مکتب: برای همه (صفحه‌ی ورود هم نشان می‌دهد)
Route::get('/school-logo', [SchoolSettingController::class, 'logo'])->name('school.logo');

// افزودن به صفحه‌ی موبایل (Add to Home screen): manifest و آیکن، برای همه
Route::get('/manifest.webmanifest', [WebAppController::class, 'manifest'])->name('app.manifest');
Route::get('/app-icon-{size}.png', [WebAppController::class, 'icon'])->whereNumber('size')->name('app.icon');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    // راه‌اندازی نصب تازه (فقط بعد از school:install و پیش از ساخت اولین مدیر سیستم؛ در غیر آن ۴۰۴)
    Route::get('/setup', [SetupController::class, 'create'])->name('setup.create');
    Route::post('/setup', [SetupController::class, 'store'])->middleware('throttle:10,1')->name('setup.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::middleware('password.changed')->group(function () {
        Route::get('/', DashboardController::class)->middleware('can:dashboard.view')->name('dashboard');

        // ---------- دانش‌آموزان (مجوز دقیق در StudentPolicy) ----------
        Route::middleware('can:students.view')->prefix('students')->name('students.')->group(function () {
            Route::get('/', [StudentController::class, 'index'])->name('index');
            Route::get('/create', [StudentController::class, 'create'])->name('create');
            Route::post('/', [StudentController::class, 'store'])->name('store');
            Route::get('/{student}', [StudentController::class, 'show'])->withTrashed()->name('show');
            Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
            Route::put('/{student}', [StudentController::class, 'update'])->name('update');
            Route::patch('/{student}/status', [StudentController::class, 'changeStatus'])->name('status');
            Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
            Route::patch('/{student}/restore', [StudentController::class, 'restore'])->withTrashed()->name('restore');
            Route::get('/{student}/photo', [StudentController::class, 'photo'])->withTrashed()->name('photo');

            Route::post('/{student}/guardians', [GuardianController::class, 'store'])->name('guardians.store');
            Route::put('/{student}/guardians/{guardian}', [GuardianController::class, 'update'])->name('guardians.update');
            Route::delete('/{student}/guardians/{guardian}', [GuardianController::class, 'destroy'])->name('guardians.destroy');

            Route::post('/{student}/enrollment', [EnrollmentController::class, 'store'])->name('enrollment.store');
            Route::patch('/{student}/enrollment/move', [EnrollmentController::class, 'move'])->name('enrollment.move');
            Route::patch('/{student}/enrollment/leave', [EnrollmentController::class, 'leave'])->name('enrollment.leave');

            Route::post('/{student}/documents', [StudentDocumentController::class, 'store'])->name('documents.store');
            Route::get('/{student}/documents/{document}', [StudentDocumentController::class, 'show'])->name('documents.show');
            Route::delete('/{student}/documents/{document}', [StudentDocumentController::class, 'destroy'])->name('documents.destroy');
        });

        // ---------- پرونده‌ی دانش‌آموز: انتقال، بایگانی، کارت هویت (مرحله‌ی ۱۳؛ students.manage) ----------
        // آدرس‌ها بیرون از /students تا با /students/{student} قاطی نشوند
        Route::middleware('can:students.manage')->group(function () {
            Route::prefix('student-transfers')->name('student-transfers.')->group(function () {
                Route::get('/', [TransferController::class, 'index'])->name('index');
                Route::get('/export', [TransferController::class, 'export'])->name('export');
                Route::get('/out/{student}', [TransferController::class, 'create'])->name('out.create');
                Route::post('/out/{student}', [TransferController::class, 'store'])->name('out.store');
                Route::get('/in/{student}', [TransferController::class, 'create'])->name('in.create');
                Route::post('/in/{student}', [TransferController::class, 'store'])->name('in.store');
                Route::get('/record/{student}', [TransferController::class, 'record'])->withTrashed()->name('record');
                Route::get('/record/{student}/file', [TransferController::class, 'package'])->withTrashed()->name('package');
                Route::get('/{transfer}', [TransferController::class, 'show'])->name('show');
                Route::post('/{transfer}/cancel', [TransferController::class, 'cancel'])->name('cancel');
            });
            Route::get('/student-archive', [ArchiveController::class, 'index'])->name('student-archive.index');
            Route::get('/student-archive/create', [ArchiveController::class, 'create'])->name('student-archive.create');
            Route::post('/student-archive', [ArchiveController::class, 'store'])->name('student-archive.store');
            Route::get('/student-archive/export', [ArchiveController::class, 'export'])->name('student-archive.export');
            Route::patch('/student-archive/{student}/certificate', [ArchiveController::class, 'certificate'])->name('student-archive.certificate');
            Route::get('/student-cards', [IdCardController::class, 'index'])->name('student-cards.index');

            // نتیجه‌ی سال‌هایی که در سیستم نیست، درج دستی (مرحله‌ی ۱۴)
            Route::prefix('student-past-results')->name('student-past-results.')->group(function () {
                Route::get('/{student}/create', [PastResultController::class, 'create'])->name('create');
                Route::post('/{student}', [PastResultController::class, 'store'])->name('store');
                Route::get('/item/{pastResult}/edit', [PastResultController::class, 'edit'])->name('edit');
                Route::put('/item/{pastResult}', [PastResultController::class, 'update'])->name('update');
                Route::post('/item/{pastResult}/cancel', [PastResultController::class, 'cancel'])->name('cancel');
            });
        });

        // ---------- معلمان و کارکنان ----------
        Route::middleware('can:staff.manage')->prefix('staff')->name('staff.')->group(function () {
            Route::get('/', [StaffController::class, 'index'])->name('index');
            Route::get('/create', [StaffController::class, 'create'])->name('create');
            Route::post('/', [StaffController::class, 'store'])->name('store');
            Route::get('/{staff}', [StaffController::class, 'show'])->withTrashed()->name('show');
            Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
            Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
            Route::patch('/{staff}/status', [StaffController::class, 'changeStatus'])->name('status');
            Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
            Route::patch('/{staff}/restore', [StaffController::class, 'restore'])->withTrashed()->name('restore');
            Route::get('/{staff}/photo', [StaffController::class, 'photo'])->withTrashed()->name('photo');

            Route::post('/{staff}/history', [WorkHistoryController::class, 'store'])->name('history.store');
            Route::delete('/{staff}/history/{history}', [WorkHistoryController::class, 'destroy'])->name('history.destroy');
        });

        // ---------- صنف‌ها و مضامین (مجوز دقیق بخش‌ها در SectionPolicy) ----------
        Route::prefix('academics')->name('academics.')->group(function () {
            Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');
            Route::get('/sections/create', [SectionController::class, 'create'])->name('sections.create');
            Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
            Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');
            Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])->name('sections.edit');
            Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
            Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');
            Route::put('/sections/{section}/assignments', [SectionController::class, 'updateAssignments'])->name('sections.assignments');
            Route::get('/sections/{section}/enroll', [SectionController::class, 'enrollForm'])->name('sections.enroll');
            Route::post('/sections/{section}/enroll', [SectionController::class, 'enroll'])->name('sections.enroll.store');
            Route::patch('/sections/{section}/renumber', [SectionController::class, 'renumber'])->name('sections.renumber');

            Route::middleware('can:academics.manage')->group(function () {
                Route::get('/years', [AcademicYearController::class, 'index'])->name('years.index');
                Route::get('/years/create', [AcademicYearController::class, 'create'])->name('years.create');
                Route::post('/years', [AcademicYearController::class, 'store'])->name('years.store');
                Route::get('/years/{year}/edit', [AcademicYearController::class, 'edit'])->name('years.edit');
                Route::put('/years/{year}', [AcademicYearController::class, 'update'])->name('years.update');
                Route::patch('/years/{year}/current', [AcademicYearController::class, 'setCurrent'])->name('years.current');
                Route::post('/years/{year}/terms', [AcademicYearController::class, 'storeTerm'])->name('years.terms.store');
                Route::put('/years/{year}/terms/{term}', [AcademicYearController::class, 'updateTerm'])->name('years.terms.update');
                Route::delete('/years/{year}/terms/{term}', [AcademicYearController::class, 'destroyTerm'])->name('years.terms.destroy');

                Route::get('/grades', [GradeSubjectController::class, 'index'])->name('grades.index');
                Route::post('/grades', [GradeSubjectController::class, 'storeGrade'])->name('grades.store');
                Route::put('/grades/{grade}', [GradeSubjectController::class, 'updateGrade'])->name('grades.update');
                Route::get('/grades/{grade}/subjects', [GradeSubjectController::class, 'editSubjects'])->name('grades.subjects');
                Route::put('/grades/{grade}/subjects', [GradeSubjectController::class, 'updateSubjects'])->name('grades.subjects.update');
                Route::post('/subjects', [GradeSubjectController::class, 'storeSubject'])->name('subjects.store');
                Route::put('/subjects/{subject}', [GradeSubjectController::class, 'updateSubject'])->name('subjects.update');
            });

            Route::middleware('can:students.manage')->group(function () {
                Route::get('/promotion', [PromotionController::class, 'create'])->name('promotion.create');
                Route::post('/promotion', [PromotionController::class, 'store'])->name('promotion.store');
            });
        });

        // ---------- تقسیم اوقات (مرحله‌ی ۱۵؛ دیدن در کنترلر، تغییر با timetable.manage) ----------
        Route::prefix('timetable')->name('timetable.')->group(function () {
            Route::get('/', [TimetableController::class, 'index'])->name('sections.index');
            Route::get('/teachers', [WeeklyViewController::class, 'teachers'])->name('teachers.index');
            Route::middleware('can:timetable.manage')->group(function () {
                Route::post('/sections/{section}/cell', [TimetableController::class, 'cell'])->name('sections.cell');
                Route::post('/sections/{section}/copy', [TimetableController::class, 'copy'])->name('sections.copy');
                Route::get('/rooms', [WeeklyViewController::class, 'rooms'])->name('rooms.index');
                Route::get('/setup', [TimetableSetupController::class, 'index'])->name('setup.index');
                Route::post('/setup/periods', [TimetableSetupController::class, 'storePeriod'])->name('setup.periods.store');
                Route::post('/setup/periods/defaults', [TimetableSetupController::class, 'defaults'])->name('setup.periods.defaults');
                Route::post('/setup/periods/generate', [TimetableSetupController::class, 'generate'])->name('setup.periods.generate');
                Route::post('/setup/shifts', [TimetableSetupController::class, 'shifts'])->name('setup.shifts');
                Route::put('/setup/periods/{period}', [TimetableSetupController::class, 'updatePeriod'])->name('setup.periods.update');
                Route::post('/setup/rooms', [TimetableSetupController::class, 'storeRoom'])->name('setup.rooms.store');
                Route::put('/setup/rooms/{room}', [TimetableSetupController::class, 'updateRoom'])->name('setup.rooms.update');
            });
        });

        // ---------- پلان تدریس و گزارش معلمان (مرحله‌ی ۱۶؛ مجوز دقیق در TeachingPlanPolicy) ----------
        Route::prefix('teaching')->name('teaching.')->group(function () {
            Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
            Route::post('/plans/open', [PlanController::class, 'open'])->name('plans.open');
            Route::get('/plans/{plan}', [PlanController::class, 'show'])->name('plans.show');
            Route::put('/plans/{plan}/notes', [PlanController::class, 'notes'])->name('plans.notes');
            Route::post('/plans/{plan}/topics', [PlanController::class, 'topics'])->name('plans.topics');
            Route::post('/plans/{plan}/submit', [PlanController::class, 'submit'])->name('plans.submit');
            Route::post('/plans/{plan}/review', [PlanController::class, 'review'])->name('plans.review');
            Route::post('/plans/{plan}/copy', [PlanController::class, 'copy'])->name('plans.copy');
            Route::put('/items/{item}', [PlanController::class, 'updateItem'])->name('items.update');
            Route::delete('/items/{item}', [PlanController::class, 'destroyItem'])->name('items.destroy');
            Route::post('/items/{item}/progress', [PlanController::class, 'progress'])->name('items.progress');
            Route::middleware('can:teaching.manage')->group(function () {
                Route::get('/reports', [TeacherReportController::class, 'index'])->name('reports.index');
                Route::get('/reports/export', [TeacherReportController::class, 'export'])->name('reports.export');
                Route::get('/reports/{staff}', [TeacherReportController::class, 'show'])->withTrashed()->name('reports.show');
            });
        });

        // ---------- کتابخانه (مرحله‌ی ۱۷): دیدن فهرست library.view؛ بقیه library.manage ----------
        Route::prefix('library')->name('library.')->group(function () {
            Route::middleware('can:library.manage')->group(function () {
                Route::get('/books/create', [CatalogController::class, 'create'])->name('catalog.create');
                Route::post('/books', [CatalogController::class, 'store'])->name('catalog.store');
                Route::get('/books/{book}/edit', [CatalogController::class, 'edit'])->name('catalog.edit');
                Route::put('/books/{book}', [CatalogController::class, 'update'])->name('catalog.update');
                Route::delete('/books/{book}', [CatalogController::class, 'destroy'])->name('catalog.destroy');
                Route::get('/books/{book}/labels', [CatalogController::class, 'labels'])->name('catalog.labels');
                Route::post('/books/{book}/copies', [CopyController::class, 'store'])->name('copies.store');
                Route::put('/copies/{copy}', [CopyController::class, 'update'])->name('copies.update');
                Route::post('/copies/{copy}/status', [CopyController::class, 'status'])->name('copies.status');

                Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
                Route::get('/loans/export', [LoanController::class, 'export'])->name('loans.export');
                Route::get('/loans/lookup', [LoanController::class, 'lookup'])->name('loans.lookup');
                Route::post('/loans/quick-return', [LoanController::class, 'quickReturn'])->name('loans.quick-return');
                Route::post('/loans/{loan}/return', [LoanController::class, 'returnLoan'])->name('loans.return');
                Route::post('/loans/{loan}/renew', [LoanController::class, 'renew'])->name('loans.renew');
                Route::post('/loans/{loan}/lost', [LoanController::class, 'lost'])->name('loans.lost');
                Route::get('/borrowers/student/{student}', [LoanController::class, 'student'])->withTrashed()->name('borrowers.student');
                Route::post('/borrowers/student/{student}', [LoanController::class, 'storeStudent'])->name('borrowers.student.store');
                Route::get('/borrowers/staff/{staff}', [LoanController::class, 'staff'])->withTrashed()->name('borrowers.staff');
                Route::post('/borrowers/staff/{staff}', [LoanController::class, 'storeStaff'])->name('borrowers.staff.store');

                Route::get('/textbooks', [TextbookController::class, 'index'])->name('textbooks.index');
                Route::post('/textbooks/distribute', [TextbookController::class, 'distribute'])->name('textbooks.distribute');
                Route::post('/textbooks/collect', [TextbookController::class, 'collect'])->name('textbooks.collect');
                Route::post('/textbooks/distribute-all', [TextbookController::class, 'distributeAll'])->name('textbooks.distribute-all');
                Route::post('/textbooks/collect-all', [TextbookController::class, 'collectAll'])->name('textbooks.collect-all');

                Route::get('/reports', [LibraryReportController::class, 'index'])->name('reports.index');
                Route::get('/setup', [LibraryReportController::class, 'setup'])->name('setup.index');
                Route::put('/setup', [LibraryReportController::class, 'saveSetup'])->name('setup.update');
            });
            Route::middleware('can:library.view')->group(function () {
                Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
                Route::get('/export', [CatalogController::class, 'export'])->name('catalog.export');
                Route::get('/books/{book}', [CatalogController::class, 'show'])->name('catalog.show');
            });
        });

        // ---------- لابراتوار (مرحله‌ی ۱۸): موجودی labs.view/labs.manage؛ فعالیت‌ها PracticalActivityPolicy ----------
        Route::prefix('labs')->name('labs.')->group(function () {
            Route::middleware('can:labs.manage')->group(function () {
                Route::get('/items/create', [LabItemController::class, 'create'])->name('items.create');
                Route::post('/items', [LabItemController::class, 'store'])->name('items.store');
                Route::get('/items/{item}/edit', [LabItemController::class, 'edit'])->name('items.edit');
                Route::put('/items/{item}', [LabItemController::class, 'update'])->name('items.update');
                Route::post('/items/{item}/move', [LabItemController::class, 'move'])->name('items.move');
                Route::get('/reports', [LabController::class, 'reports'])->name('reports.index');
                Route::get('/setup', [LabController::class, 'setup'])->name('setup.index');
                Route::post('/setup', [LabController::class, 'store'])->name('setup.store');
                Route::put('/setup/{lab}', [LabController::class, 'update'])->name('setup.update');
            });
            Route::middleware('can:labs.view')->group(function () {
                Route::get('/', [LabItemController::class, 'index'])->name('items.index');
                Route::get('/items/export', [LabItemController::class, 'export'])->name('items.export');
                Route::get('/items/{item}', [LabItemController::class, 'show'])->name('items.show');
            });
            Route::get('/schedule', [LabController::class, 'schedule'])->name('schedule.index');
            Route::get('/activities', [LabActivityController::class, 'index'])->name('activities.index');
            Route::get('/activities/create', [LabActivityController::class, 'create'])->name('activities.create');
            Route::post('/activities', [LabActivityController::class, 'store'])->name('activities.store');
            Route::get('/activities/{activity}', [LabActivityController::class, 'show'])->name('activities.show');
            Route::get('/activities/{activity}/edit', [LabActivityController::class, 'edit'])->name('activities.edit');
            Route::put('/activities/{activity}', [LabActivityController::class, 'update'])->name('activities.update');
            Route::post('/activities/{activity}/result', [LabActivityController::class, 'result'])->name('activities.result');
            Route::post('/activities/{activity}/cancel', [LabActivityController::class, 'cancel'])->name('activities.cancel');
            Route::post('/activities/{activity}/material', [LabActivityController::class, 'material'])->name('activities.material');
        });

        // ---------- حاضری (مجوز دقیق در AttendancePolicy) ----------
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [DailyAttendanceController::class, 'index'])->name('daily.index');
            Route::get('/export', [DailyAttendanceController::class, 'export'])->name('daily.export');
            Route::get('/sections/{section}', [DailyAttendanceController::class, 'show'])->name('daily.show');
            Route::post('/sections/{section}', [DailyAttendanceController::class, 'store'])->name('daily.store');

            Route::get('/monthly', [AttendanceReportController::class, 'monthly'])->name('monthly.index');
            Route::get('/monthly/export', [AttendanceReportController::class, 'monthlyExport'])->name('monthly.export');
            Route::get('/absentees', [AttendanceReportController::class, 'absentees'])->name('absentees.index');
            Route::get('/absentees/export', [AttendanceReportController::class, 'absenteesExport'])->name('absentees.export');

            Route::get('/staff', [StaffAttendanceController::class, 'index'])->name('staff.index');
            Route::post('/staff', [StaffAttendanceController::class, 'store'])->name('staff.store');
            Route::get('/staff/monthly', [StaffAttendanceController::class, 'monthly'])->name('staff.monthly');
            Route::get('/staff/monthly/export', [StaffAttendanceController::class, 'monthlyExport'])->name('staff.monthly.export');
        });

        // ---------- امتحانات، نمرات، کارنامه (مجوز دقیق در ExamPolicy) ----------
        Route::prefix('exams')->name('exams.')->group(function () {
            Route::middleware('can:exams.manage')->group(function () {
                Route::get('/manage', [ExamController::class, 'index'])->name('manage.index');
                Route::post('/manage', [ExamController::class, 'store'])->name('manage.store');
                Route::get('/manage/{exam}/edit', [ExamController::class, 'edit'])->name('manage.edit');
                Route::put('/manage/{exam}', [ExamController::class, 'update'])->name('manage.update');
                Route::patch('/manage/{exam}/status', [ExamController::class, 'status'])->name('manage.status');
                Route::delete('/manage/{exam}', [ExamController::class, 'destroy'])->name('manage.destroy');
                Route::post('/types', [ExamController::class, 'storeType'])->name('manage.types.store');
                Route::put('/types/{type}', [ExamController::class, 'updateType'])->name('manage.types.update');

                Route::post('/results/{section}/finalize', [ResultController::class, 'finalize'])->name('results.finalize');
                Route::post('/results/{section}/unfinalize', [ResultController::class, 'unfinalize'])->name('results.unfinalize');

                Route::get('/reexam', [ReexamController::class, 'index'])->name('reexam.index');
                Route::post('/reexam/{section}', [ReexamController::class, 'store'])->name('reexam.store');
                Route::post('/reexam/{section}/finalize', [ReexamController::class, 'finalize'])->name('reexam.finalize');
                Route::post('/reexam/{section}/unfinalize', [ReexamController::class, 'unfinalize'])->name('reexam.unfinalize');

                // مرحله‌ی ۱۴: قالب کارنامه و ترانسکریپت، مرور پایان سال
                Route::get('/templates', [ExamTemplateController::class, 'edit'])->name('templates.index');
                Route::put('/templates', [ExamTemplateController::class, 'update'])->name('templates.update');
                Route::get('/templates/preview', [ExamTemplateController::class, 'preview'])->name('templates.preview');
                Route::get('/year-review', [YearReviewController::class, 'index'])->name('year-review.index');
            });

            Route::middleware('can:marks.enter')->group(function () {
                Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
                Route::get('/marks/{exam}/{section}/{subject}', [MarkController::class, 'show'])->name('marks.show');
                Route::post('/marks/{exam}/{section}/{subject}', [MarkController::class, 'store'])->name('marks.store');
            });

            Route::get('/results', [ResultController::class, 'index'])->name('results.index');
            Route::get('/results/export', [ResultController::class, 'export'])->name('results.export');
            Route::get('/report-cards', [ReportCardController::class, 'index'])->name('reportcards.index');
            Route::get('/report-cards/student/{enrollment}', [ReportCardController::class, 'show'])->name('reportcards.show');
            Route::get('/report-cards/section/{section}', [ReportCardController::class, 'section'])->name('reportcards.section');
            Route::get('/transcripts', [TranscriptController::class, 'index'])->name('transcripts.index');
            Route::get('/transcripts/student/{student}', [TranscriptController::class, 'student'])->withTrashed()->name('transcripts.student');
            Route::get('/transcripts/section/{section}', [TranscriptController::class, 'section'])->name('transcripts.section');
        });

        // ---------- گزارش‌ها (مجوز reports.academic / reports.finance در ReportController) ----------
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/students', [ReportController::class, 'students'])->name('students.index');
            Route::get('/students/export', [ReportController::class, 'studentsExport'])->name('students.export');
            Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance.index');
            Route::get('/attendance/export', [ReportController::class, 'attendanceExport'])->name('attendance.export');
            Route::get('/results', [ReportController::class, 'results'])->name('results.index');
            Route::get('/results/export', [ReportController::class, 'resultsExport'])->name('results.export');
            Route::get('/finance', [ReportController::class, 'finance'])->name('finance.index');
            Route::get('/finance/export', [ReportController::class, 'financeExport'])->name('finance.export');
        });

        // ---------- کورس‌های تقویتی (مجوز دقیق در CoursePolicy) ----------
        Route::prefix('courses')->name('courses.')->group(function () {
            Route::get('/', [CourseController::class, 'index'])->name('list.index');
            Route::get('/create', [CourseController::class, 'create'])->name('list.create');
            Route::post('/', [CourseController::class, 'store'])->name('list.store');
            Route::get('/{course}', [CourseController::class, 'show'])->whereNumber('course')->name('list.show');
            Route::get('/{course}/edit', [CourseController::class, 'edit'])->name('list.edit');
            Route::put('/{course}', [CourseController::class, 'update'])->name('list.update');
            Route::post('/{course}/groups', [CourseController::class, 'storeGroup'])->name('list.groups.store');
            Route::put('/groups/{group}', [CourseController::class, 'updateGroup'])->name('list.groups.update');
            Route::post('/{course}/participants/students', [ParticipantController::class, 'storeStudents'])->name('list.participants.students');
            Route::post('/{course}/participants/external', [ParticipantController::class, 'storeExternal'])->name('list.participants.external');
            Route::put('/participants/{participant}', [ParticipantController::class, 'update'])->name('list.participants.update');

            Route::get('/attendance', [CourseAttendanceController::class, 'index'])->name('attendance.index');
            Route::get('/attendance/{group}', [CourseAttendanceController::class, 'show'])->name('attendance.show');
            Route::post('/attendance/{group}', [CourseAttendanceController::class, 'store'])->name('attendance.store');

            Route::get('/finance', [CourseLedgerController::class, 'index'])->name('ledger.index');
            Route::get('/finance/{course}', [CourseLedgerController::class, 'show'])->name('ledger.show');
            Route::get('/finance/{course}/export', [CourseLedgerController::class, 'export'])->name('ledger.export');
            Route::post('/finance/{course}', [CourseLedgerController::class, 'store'])->name('ledger.store');
            Route::patch('/finance/entries/{entry}/void', [CourseLedgerController::class, 'void'])->name('ledger.void');
        });

        // ---------- مالی مکتب (اختیاری؛ فیس: feature:fees، دفتر درآمد و مصرف: feature:ledger) ----------
        Route::prefix('finance')->name('finance.')->middleware('can:finance.view')->group(function () {
            Route::middleware('feature:fees')->group(function () {
                Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
                Route::get('/payments/export', [PaymentController::class, 'export'])->name('payments.export');
                Route::get('/payments/new/{student}', [PaymentController::class, 'create'])->name('payments.create');
                Route::post('/payments/new/{student}', [PaymentController::class, 'store'])->name('payments.store');
                Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
                Route::patch('/payments/{payment}/void', [PaymentController::class, 'void'])->name('payments.void');

                Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
                Route::get('/invoices/issue', [InvoiceController::class, 'create'])->name('invoices.create');
                Route::post('/invoices/issue', [InvoiceController::class, 'store'])->name('invoices.store');
                Route::post('/invoices/student/{student}', [InvoiceController::class, 'storeSingle'])->name('invoices.single');
                Route::patch('/invoices/{invoice}/discount', [InvoiceController::class, 'discount'])->name('invoices.discount');
                Route::patch('/invoices/{invoice}/void', [InvoiceController::class, 'void'])->name('invoices.void');

                Route::get('/debtors', [DebtorController::class, 'index'])->name('debtors.index');
                Route::get('/debtors/export', [DebtorController::class, 'export'])->name('debtors.export');

                Route::middleware('can:finance.manage')->group(function () {
                    Route::get('/setup', [FeeSetupController::class, 'index'])->name('setup.index');
                    Route::post('/setup/types', [FeeSetupController::class, 'storeType'])->name('setup.types.store');
                    Route::put('/setup/types/{feeType}', [FeeSetupController::class, 'updateType'])->name('setup.types.update');
                    Route::put('/setup/rates', [FeeSetupController::class, 'saveRates'])->name('setup.rates');
                });
            });

            Route::middleware('feature:ledger')->group(function () {
                Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index');
                Route::get('/ledger/export', [LedgerController::class, 'export'])->name('ledger.export');
                Route::post('/ledger', [LedgerController::class, 'store'])->name('ledger.store');
                Route::patch('/ledger/{transaction}/void', [LedgerController::class, 'void'])->name('ledger.void');
                Route::post('/ledger/categories', [LedgerController::class, 'storeCategory'])->name('ledger.categories.store');
                Route::patch('/ledger/categories/{category}', [LedgerController::class, 'toggleCategory'])->name('ledger.categories.toggle');
            });
        });

        // ---------- ورود گروهی از Excel (مجوز هر نوع در ImportController) ----------
        Route::prefix('import')->name('import.')->group(function () {
            Route::get('/', [ImportController::class, 'index'])->name('index');
            Route::get('/template/{type}', [ImportController::class, 'template'])->whereIn('type', ImportService::TYPES)->name('template');
            Route::post('/upload', [ImportController::class, 'upload'])->name('upload');
            Route::get('/preview', [ImportController::class, 'preview'])->name('preview');
            Route::post('/store', [ImportController::class, 'store'])->name('store');
        });

        // ---------- اعلان‌ها (مرحله‌ی ۱۲): دیدن برای همه، مدیریت با announcements.manage ----------
        Route::prefix('announcements')->name('announcements.')->group(function () {
            Route::middleware('can:announcements.manage')->group(function () {
                Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
                Route::post('/', [AnnouncementController::class, 'store'])->name('store');
                Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
                Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
                Route::patch('/{announcement}/status', [AnnouncementController::class, 'status'])->name('status');
            });
            Route::get('/', [AnnouncementController::class, 'index'])->name('index');
            Route::get('/{announcement}', [AnnouncementController::class, 'show'])->name('show');
            Route::get('/{announcement}/attachment', [AnnouncementController::class, 'attachment'])->name('attachment');
        });

        // ---------- مکاتیب رسمی (مرحله‌ی ۱۲؛ letters.manage) ----------
        Route::middleware('can:letters.manage')->prefix('letters')->name('letters.')->group(function () {
            Route::get('/outgoing', [LetterController::class, 'outgoing'])->name('outgoing.index');
            Route::get('/outgoing/create', [LetterController::class, 'create'])->name('outgoing.create');
            Route::post('/outgoing', [LetterController::class, 'store'])->name('outgoing.store');
            Route::get('/outgoing/{letter}', [LetterController::class, 'show'])->name('outgoing.show');
            Route::get('/outgoing/{letter}/edit', [LetterController::class, 'edit'])->name('outgoing.edit');
            Route::put('/outgoing/{letter}', [LetterController::class, 'update'])->name('outgoing.update');
            Route::post('/outgoing/{letter}/issue', [LetterController::class, 'issue'])->name('outgoing.issue');

            Route::get('/incoming', [LetterController::class, 'incoming'])->name('incoming.index');
            Route::get('/incoming/create', [LetterController::class, 'createIncoming'])->name('incoming.create');
            Route::post('/incoming', [LetterController::class, 'storeIncoming'])->name('incoming.store');
            Route::get('/incoming/{letter}', [LetterController::class, 'show'])->name('incoming.show');
            Route::get('/incoming/{letter}/edit', [LetterController::class, 'editIncoming'])->name('incoming.edit');
            Route::put('/incoming/{letter}', [LetterController::class, 'updateIncoming'])->name('incoming.update');

            Route::get('/export', [LetterController::class, 'export'])->name('export');
            Route::post('/{letter}/cancel', [LetterController::class, 'cancel'])->name('cancel');
            Route::post('/{letter}/attachments', [LetterController::class, 'storeAttachment'])->name('attachments.store');
            Route::get('/{letter}/attachments/{attachment}', [LetterController::class, 'attachment'])->name('attachments.show');
            Route::delete('/{letter}/attachments/{attachment}', [LetterController::class, 'destroyAttachment'])->name('attachments.destroy');

            Route::get('/templates', [LetterTemplateController::class, 'index'])->name('templates.index');
            Route::post('/templates', [LetterTemplateController::class, 'store'])->name('templates.store');
            Route::put('/templates/{template}', [LetterTemplateController::class, 'update'])->name('templates.update');
        });

        // ---------- تنظیمات ----------
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::middleware('can:settings.manage')->group(function () {
                Route::get('school', [SchoolSettingController::class, 'edit'])->name('school.edit');
                Route::put('school', [SchoolSettingController::class, 'update'])->name('school.update');
            });

            Route::middleware('can:users.manage')->group(function () {
                Route::resource('users', UserController::class)->except(['show', 'destroy']);
                Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
                Route::put('users/{user}/password', [UserController::class, 'resetPassword'])->name('users.password');
            });

            Route::middleware('can:backups.manage')->group(function () {
                Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
                Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
                Route::get('backups/{name}/download', [BackupController::class, 'download'])
                    ->where('name', '[A-Za-z0-9_.\-]+')->name('backups.download');
            });

            Route::middleware('can:license.manage')->group(function () {
                Route::get('license', [LicenseController::class, 'index'])->name('license.index');
                Route::post('license', [LicenseController::class, 'store'])->name('license.store');
            });

            Route::get('activity-logs', ActivityLogController::class)
                ->middleware('can:activity_logs.view')
                ->name('activity-logs.index');
        });
    });
});
