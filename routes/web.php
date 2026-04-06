<?php

use App\Http\Controllers\Admin\AcademicBatchController;
use App\Http\Controllers\Admin\AdmissionCategoryController;
use App\Http\Controllers\Admin\AlliedBranchController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DegreeController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeExperienceController;
use App\Http\Controllers\Admin\EmployeePublicationController;
use App\Http\Controllers\Admin\EmployeeQualificationController;
use App\Http\Controllers\Admin\EmployeeTypeController;
use App\Http\Controllers\Admin\EmployeQualificationController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\PayscaleController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\PolicyTypesController;
use App\Http\Controllers\Admin\PoliciesController;
use App\Http\Controllers\Admin\QualificationController;
use App\Http\Controllers\Admin\LeaveTypeController;
use App\Http\Controllers\Admin\AssignLeaveController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\EmployeeAttendanceSummaryController;
use App\Http\Controllers\Admin\EmployeeBankController;
use App\Http\Controllers\Admin\EmployeeLeaveApproverController;
use App\Http\Controllers\Admin\EmployeeSettingsController;
use App\Http\Controllers\Admin\EmployeeWorkShiftController;
use App\Http\Controllers\StatusUpdateController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\HolidayGenerationController;
use App\Http\Controllers\Admin\InterviewController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\LeaveApproverController;
use App\Http\Controllers\Admin\LeaveSetController;
use App\Http\Controllers\Admin\LeaveSetTitleController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\WorkSessionController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Employee\StudentController;
use App\Http\Controllers\Employee\EmployeeAttendanceController;
use App\Http\Controllers\Public\VacancyController;
use App\Models\Candidate;
use App\Models\EmployeeLeaveApprover;
use App\Http\Controllers\BiometricPushController;
// use App\Http\Controllers\ESSLController;
use App\Http\Controllers\Admin\SalaryAttendanceController;
use App\Http\Controllers\Employee\AdmissionManagementController;
use App\Http\Controllers\Employee\AttendanceController;
use App\Http\Controllers\Admin\SchemeController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\DegreeSemesterController;
use App\Http\Controllers\Admin\BatchBranchController;
use App\Http\Controllers\Admin\BatchBranchSemesterController;
use App\Http\Controllers\Admin\BloomLevelController;
use App\Http\Controllers\Admin\BranchOutcomeController;
use App\Http\Controllers\Admin\CorrelationController;
use App\Http\Controllers\Admin\CourseOutcomeController;
use App\Http\Controllers\Admin\ModuleCOController;
use App\Http\Controllers\Admin\QuestionBankController;
use App\Http\Controllers\Admin\PhDSpecializationController;
use App\Http\Controllers\Admin\ProgramOutcomeController;
use App\Http\Controllers\Admin\Subjects\SubjectTypeController;
use App\Http\Controllers\Admin\Subjects\SubjectCategoryController;
use App\Http\Controllers\Admin\Subjects\SubjectController;
use App\Http\Controllers\Admin\Subjects\SubjectModuleController;
use App\Http\Controllers\Admin\Subjects\BranchSemesterSubjectController;
use App\Http\Controllers\Admin\Subjects\SubjectStaffAllocationController;
use App\Http\Controllers\Admin\COPOController;
use App\Http\Controllers\Employee\EmployeeSubjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout']);
Route::get('/applyOnline', [App\Http\Controllers\CandidateController::class, 'step1'])->name('apply.step1');
Route::post('/applyOnline/step1/submit', [App\Http\Controllers\CandidateController::class, 'step1Store'])->name('step1.submit');
Route::get('/applyOnline/step2/{id}', [App\Http\Controllers\CandidateController::class, 'getStep2'])->name('apply.step2');
Route::post('/applyOnline/step2', [App\Http\Controllers\CandidateController::class, 'step2Store'])->name('step2.store');
Route::get('/applyOnline/step3/{id}', [App\Http\Controllers\CandidateController::class, 'getStep3'])->name('apply.step3');
Route::post('/applyOnline/step3', [App\Http\Controllers\CandidateController::class, 'step3Store'])->name('experience.store');
Route::get('/applyOnline/step4/{id}', [App\Http\Controllers\CandidateController::class, 'getStep4'])->name('apply.step4');
Route::post('/applyOnline/step4', [App\Http\Controllers\CandidateController::class, 'step4Store'])->name('submit.publications');
Route::get('/applyOnline/success/{id}', [App\Http\Controllers\CandidateController::class, 'successMessage'])->name('apply.success');

// // vacancy view page for public
// Route::get('vacancies', [VacancyController::class, 'index'])->name('vacancies.index');
// Route::get('vacancies/{id}', [VacancyController::class, 'step1'])->name('vacancies.step1');
// vacancy view page for public
Route::get('vacancies', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('vacancies/{id}', [VacancyController::class, 'step1'])->name('vacancies.step1');
Route::get('/offer/{token}/accept', [InterviewController::class, 'acceptOffer'])->name('offer.accept');
Route::get('/offer/{token}/reject', [InterviewController::class, 'rejectOffer'])->name('offer.reject');

//student application management
Route::get('admission/enquiry', [AdmissionController::class, 'step1'])->name('application.step1');
Route::post('admission/enquiry', [AdmissionController::class, 'storeStep1'])->name('admissionEnquiry-step1.submit');
Route::get('admission/step1/success/{id}', [AdmissionController::class, 'step1Success'])->name('step1.success');


// Route::match(['GET', 'POST'], '/iclock/cdata', [ESSLController::class, 'handlePush']);
// Route::any('/iclock/cdata', [BiometricPushController::class, 'handle']);




Route::middleware(['web'])->group(function () {
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\HomeController::class, 'index'])->name('admin.dashboard');
            Route::get('/test', [App\Http\Controllers\Admin\HomeController::class, 'testFun']);


            Route::post('/{model}/status/{id}', [StatusUpdateController::class, 'update'])->name('employees.updateStatus');

            // Route::get('/', [App\Http\Controllers\Admin\HomeController::class, 'index']);

            Route::get('/configurations', [App\Http\Controllers\Admin\HomeController::class, 'configuration']);
            /****************************roles & permissions **************************** */
            Route::get('/roles/gridView', [App\Http\Controllers\Admin\RoleController::class, 'gridView'])->name('roles.grid');

            Route::resource('/roles', RoleController::class);
            Route::get('/roles/toggle/{id}', [App\Http\Controllers\Admin\RoleController::class, 'toggle'])->name('roles.toggle');
            Route::get('/roles/employees/view/{id}', [App\Http\Controllers\Admin\RoleController::class, 'viewEmployees'])->name('employees.view');

            Route::get('/role/permissions/{id}', [App\Http\Controllers\Admin\RoleController::class, 'addPermissions'])->name('roles.permissions');
            Route::post('/role/permissions/assign', [App\Http\Controllers\Admin\RoleController::class, 'rolePermissions'])->name('role-permissions.assign');
            Route::get('/role/permissions/get/{id}', [App\Http\Controllers\Admin\RoleController::class, 'getrolePermissions'])->name('role-permissions.get');
            Route::post('/role/permissions/update/{id}', [App\Http\Controllers\Admin\RoleController::class, 'updaterolePermissions'])->name('role-permissions.update');


            Route::resource('/modules', ModuleController::class);

            /****************************Qualifications creation**************************** */
            Route::resource('/qualifications', QualificationController::class);
            Route::post('/qualifications/toggle-status', [QualificationController::class, 'toggleStatus'])->name('qualifications.toggleStatus');

            /****************************Degree creation**************************** */
            Route::resource('/degree', DegreeController::class);
            Route::post('/degree/toggle-status', [DegreeController::class, 'toggleStatus'])->name('degrees.toggleStatus');
            Route::get('/degree-pos/{degree}', [ProgramOutcomeController::class, 'getPOs']);
            Route::post('/degree-pos', [ProgramOutcomeController::class, 'store']);
           Route::delete('/degree-pos/{id}', [ProgramOutcomeController::class, 'destroy']);
            /****************************PhD Specialization creation**************************** */
            Route::resource('/phDSpecialization', PhDSpecializationController::class);
            Route::post('phDSpecialization/toggle-status', [PhDSpecializationController::class, 'toggleStatus'])->name('phDSpecialization.toggle-status');

            /****************************Employee types creation**************************** */
            Route::resource('/employeeTypes', EmployeeTypeController::class);
            Route::post('employeeTypes/toggle-status', [EmployeeTypeController::class, 'toggleStatus'])->name('employeeTypes.toggle-status');

            /**************************** Batches **************************** */
            Route::resource('/batches', BatchController::class);
            Route::get('admin/get-schemes/{degree}', [BatchController::class, 'getSchemesByDegree'])->name('admin.get.schemes');
            Route::post('/batch/{batch}/semesters/add-all', [BatchController::class, 'addAll'])->name('batch.semesters.addAll');
            Route::get('admin/batch/{id}', [BatchController::class, 'showBranchDetails'])->name('batch.brnachDetails');
            Route::post('/batches/toggle-status', [BatchController::class, 'batchToggleStatus'])->name('batches.toggleStatus');
            Route::post('/branch/assign/{id}', [BatchController::class, 'storeassignedBranch']);
            Route::get('/batch/branch/delete/{id}', [BatchController::class, 'deleteAssignedBranch']);
            Route::put('/batch/branch/update/{id}', [BatchController::class, 'updateBranch'])->name('batch.branch.update');
            Route::get('/batch/tutors/assign/{id}', [BatchController::class, 'viewTutors'])->name('batches.tutors');
            Route::get('/departments-by-branch/{branch_id}', [BatchController::class, 'getDepartments'])->name('admin.departments.by.branch');
            Route::get('/semesters-by-branch/{batch_id}/{branch_id}', [BatchController::class, 'getSemesters'])->name('admin.semesters.by.branch');
            Route::post('/batch/tutor/assign/{id}', [BatchController::class, 'storeAssignedTutor'])->name('batch-tutor.store');
            Route::get('/batch/tutor/edit/{id}', [BatchController::class, 'editTutors'])->name('batch-tutor.edit');
            Route::post('/batch/tutor/update/{id}', [BatchController::class, 'updateTutors'])->name('batch-tutor.update');
            Route::delete('/batch-tutor/delete/{id}', [BatchController::class, 'deleteTutor'])->name('batch-tutor.delete');
            Route::get('admin/batch/semester/create/{batchBranch}', [BatchController::class, 'createSemester'])->name('batch.semester.create');
            Route::post('admin/batch/semester/store/{batchBranch}', [BatchController::class, 'storeSemester'])->name('batch.semester.store');
            Route::post('/semesters/toggle-status', [BatchController::class, 'toggleStatus'])->name('semesters.toggleStatus');
            Route::put('/batch/semester/update/{id}', [BatchController::class, 'updateSemester'])->name('batch.semester.update');
            Route::delete('/batch/semester/delete/{id}', [BatchController::class, 'deleteSemester'])->name('batch.semester.delete');
            /****************************Branches creation**************************** */

            Route::resource('branches', BranchController::class);
            Route::resource('/allied-branches', AlliedBranchController::class);
            Route::post('/branches/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggleStatus');
            Route::get('branch-outcomes/{branch}', [BranchOutcomeController::class, 'getOutcomes']);
            Route::post('branch-outcomes', [BranchOutcomeController::class, 'store']);
            Route::delete('branch-outcomes/{id}', [BranchOutcomeController::class, 'destroy']);

            /****************************Batch Branches **************************** */

            Route::resource('batch-branches', BatchBranchController::class);
            Route::post('/batch-branches/toggle-status', [BatchBranchController::class, 'toggleStatus'])->name('batch-branches.toggleStatus');

            /****************************Batch Branch semester **************************** */

            Route::resource('batch-branch-semesters', BatchBranchSemesterController::class);
            Route::post('/batch-branch-semesters/toggle-status', [BatchBranchSemesterController::class, 'toggleStatus'])->name('batch-branch-semesters.toggleStatus');
            Route::get('admin/batch/{academicBatch}/branches', [BatchBranchSemesterController::class, 'getBranchesByBatch'])->name('batch.branches');
            Route::post('/batch-branch-semesters/toggle-status', [BatchBranchSemesterController::class, 'toggleStatus'])->name('batch-branch-semesters.toggleStatus');

            /****************************Designation creation**************************** */

            Route::resource('/designation', DesignationController::class);
            Route::get('/designations/toggle/{id}', [App\Http\Controllers\Admin\DesignationController::class, 'toggle'])->name('designations.toggle');

            /****************************Department creation**************************** */

            Route::resource('/department', DepartmentController::class);
            Route::post('/department/toggle-status', [DepartmentController::class, 'toggleStatus'])->name('department.toggleStatus');
            // Update existing HOD
            Route::put('/department/head/update/{id}', [DepartmentController::class, 'updateAssignedHead'])->name('department.saveUpdatedHead');
            // Route::get('/department/toggle/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'toggleStatus'])->name('department.toggleStatus');
            Route::get('/department/head/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'assignHead'])->name('department.head');

            Route::post('/department/head/store/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'storeAssignedHead'])->name('assignedHead.store');
            Route::get('/department/view/head/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'viewDetails'])->name('department.viewHead');
            Route::post('/department/details/store/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'storeDetails'])->name('department.details');
            Route::put('/department/details/store/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'storeDetails'])->name('department.details');
            Route::get('/department/employees/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'viewEmployees'])->name('department.employees');


            /****************************Country creation**************************** */

            Route::resource('/country', CountryController::class);
            Route::get('/country/toggle/{id}', [App\Http\Controllers\Admin\CountryController::class, 'toggle'])->name('country.toggle');

            /****************************State creation**************************** */

            Route::resource('/state', StateController::class);
            Route::get('/state/toggle/{id}', [App\Http\Controllers\Admin\StateController::class, 'toggle'])->name('state.toggle');

            /****************************Employment creation**************************** */

            Route::get('/employment-status', [App\Http\Controllers\Admin\EmploymentController::class, 'index'])->name('employment-status.index');
            Route::get('/employment-status/create', [App\Http\Controllers\Admin\EmploymentController::class, 'create'])->name('employment-status.create');
            Route::get('/employment-status/edit/{id}', [App\Http\Controllers\Admin\EmploymentController::class, 'edit'])->name('employment.edit');
            Route::post('/employment-status/store', [App\Http\Controllers\Admin\EmploymentController::class, 'store'])->name('employment-status.store');
            Route::post('/employment-status/update/{id}', [App\Http\Controllers\Admin\EmploymentController::class, 'update'])->name('employment-status.update');
            Route::get('/employment-status/toggle', [App\Http\Controllers\Admin\EmploymentController::class, 'toggle'])->name('employment.toggle');

            /****************************Grade creation**************************** */

            Route::resource('/grades', GradeController::class);
            Route::get('/grades/toggle', [App\Http\Controllers\Admin\GradeController::class, 'toggle'])->name('grades.toggle');

            /****************************Grade creation**************************** */

            Route::resource('/grades', GradeController::class);
            Route::get('/grades/toggle', [App\Http\Controllers\Admin\GradeController::class, 'toggle'])->name('grades.toggle');
            /****************************Payscale creation**************************** */
            Route::resource('/payscales', PayscaleController::class);
            Route::get('/payscales/toggle', [App\Http\Controllers\Admin\PayscaleController::class, 'toggle'])->name('payscales.toggle');

            /****************************Employee creation**************************** */
            Route::resource('/employees', EmployeeController::class);
            Route::get('/get-allied/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'getAllied'])->name('program.allied');
            Route::get('/employees/toggle/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'getAllied'])->name('employees.toggle');
            Route::get('/employee/personal/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'getPersonal'])->name('employee.personal');
            Route::post('/employee/personal/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'storePersonal'])->name('employeePersonal.store');
            Route::get('/employee/familyUpdate/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'getMember'])->name('employee.familyUpdate');
            Route::post('/employee/familyUpdate/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'updateMember'])->name('employeePersonal.update');
            Route::delete('/employee/familyDelete/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'deleteMember'])->name('employeePersonal.delete');
            /**********************Qualifications******************* */

            Route::get('/employee/qualifications/create/{id}', [App\Http\Controllers\Admin\EmployeeQualificationController::class, 'create'])->name('qualifications.create');
            Route::get('/get-degrees/{qualification_id}', [EmployeeController::class, 'getDegrees'])->name('getDegrees');
            Route::post('/employee/qualifications/store/{id}', [EmployeeQualificationController::class, 'store'])->name('employeeQualification.store');
            Route::get('/employee/qualification/edit/{id}', [EmployeeQualificationController::class, 'editDegree']);
            Route::put('/employee/qualifications/update/{id}', [EmployeeQualificationController::class, 'update'])->name('employeeQualification.update');
            // Route::delete('/employee/qualificationDelete/{id}', [EmployeeQualificationController::class, 'deleteQualification'])->name('employeeQualification.delete');
            Route::delete('/employee/qualificationDelete/{id}', [EmployeeQualificationController::class, 'deleteQualification'])->name('employeeQualification.delete');
            /**********************experiences******************* */
            // Route::resource('employeeExperience', EmployeeExperienceController::class);
            Route::post('/reorder-records', [EmployeeExperienceController::class, 'reorder'])->name('records.reorder');
            Route::post('/employee/experience/store', [EmployeeExperienceController::class, 'store'])->name('employeeExperience.store');
            Route::get('employeeExperience/{id}/edit', [EmployeeExperienceController::class, 'edit'])->name('employeeExperience.edit');
            Route::put('experience/update/{id}', [EmployeeExperienceController::class, 'update'])->name('employeeExperience.update');

            Route::delete('/employee/experienceDelete/{id}', [EmployeeExperienceController::class, 'deleteExperience'])->name('employeeExperience.delete');
            Route::get('/employee/experiences/create/{id}', [EmployeeExperienceController::class, 'create'])->name('qualifications.create');
            /**********************publications******************* */
            Route::get('/employee/publications/create/{id}', [EmployeePublicationController::class, 'create'])->name('employeePublications.create');
            Route::post('/employee/publications/store', [EmployeePublicationController::class, 'store'])->name('employeePublications.store');
            Route::get('employee-publications/{employee}/edit', [EmployeePublicationController::class, 'edit'])->name('employeePublications.edit');
            Route::put('employee-publications/{employee}', [EmployeePublicationController::class, 'update'])->name('employeePublications.update');
            Route::delete('/employee-publications/{id}', [EmployeePublicationController::class, 'destroy'])->name('employeePublications.destroy');
            /************************** Settings ************************************ */

            Route::get('/employee/settings/{id}', [EmployeeSettingsController::class, 'index']);

            Route::get('/employee/leave-set/edit/{id}', [EmployeeSettingsController::class, 'editLeaveSet'])->name('employee-leaveset.edit');
            Route::post('/employee/leave-set/store/{id}', [EmployeeSettingsController::class, 'storeLeaveSet'])->name('employee-leaveset.store');
            Route::post('/employee/roles/assign/{id}', [App\Http\Controllers\Admin\EmployeeSettingsController::class, 'assignRoles'])->name('role.assign');



            /******************************Candidates handling*************************** */
            Route::get('/candidates', [App\Http\Controllers\Admin\CandidateController::class, 'index'])->name('candidates.index');
            Route::get('/candidate/create', [App\Http\Controllers\Admin\CandidateController::class, 'create'])->name('candidates.create');
            Route::post('/candidate/store', [App\Http\Controllers\Admin\CandidateController::class, 'store'])->name('candidates.store');
            Route::get('/candidate/store', [App\Http\Controllers\Admin\CandidateController::class, 'toggle'])->name('candidate.toggle');
            Route::get('/candidate/store', [App\Http\Controllers\Admin\CandidateController::class, 'edit'])->name('candidates.edit');


            /**************************** Policy-Types **************************** */
            Route::resource('policy-types', PolicyTypesController::class);
            Route::get('policy-types/{id}/toggle', [PolicyTypesController::class, 'toggle'])->name('policy-types.toggle');

            /**************************** Policies **************************** */

            Route::resource('policies', PoliciesController::class);
            Route::get('policies/{id}/toggle', [PoliciesController::class, 'toggle'])->name('policies.toggle');
            /*****************Image uploading****************** */
            Route::get('employees/crop-image/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'viewImage']);
            Route::post('employees/crop-image-upload-ajax', [App\Http\Controllers\Admin\EmployeeController::class, 'cropImageUploadAjax']);

            /****************************LeaveType **************************** */

            Route::resource('leave-types', LeaveTypeController::class);
            Route::get('leave-types/{id}/toggle', [LeaveTypeController::class, 'toggle'])->name('leave-types.toggle');

            Route::resource('/admission-categories', AdmissionCategoryController::class);
            Route::get('admission-categories/{id}/toggle', [AdmissionCategoryController::class, 'toggle'])->name('admission-categories.toggle');

            /****************************Assign Leave **************************** */

            Route::resource('assign-leave', AssignLeaveController::class);
            Route::get('assign-leave/{id}/toggle', [AssignLeaveController::class, 'toggle'])->name('assign-leave.toggle');

            /**************************** Leave Set Title**************************** */

            Route::resource('leave-set-title', LeaveSetTitleController::class);
            Route::get('leave-set-title/{id}/toggle', [AssignLeaveController::class, 'toggle'])->name('leave-set-title.toggle');

            /**************************** Bank Details**************************** */
            Route::get('employee/bankDetails/add/{id}', [EmployeeBankController::class, 'getBankDetails']);
            Route::get('leave-set-title/{id}/toggle', [EmployeeBankController::class, 'toggle'])->name('leave-set-title.toggle');
            Route::post('employee/bankDetails/store/{id}', [EmployeeBankController::class, 'storeBankDetails'])->name('bankDetails.store');

            /**************************** Leave Set **************************** */

            Route::get('leave-set', [LeaveSetController::class, 'index'])->name('leave-set.index');
            Route::get('leave-set/create', [LeaveSetController::class, 'create'])->name('leave-set.create');
            Route::post('leave-set/store', [LeaveSetController::class, 'store'])->name('leave-set.store');
            Route::get('leave-set/edit/{id}', [LeaveSetController::class, 'edit'])->name('leave-set.edit');
            Route::get('leave-set-title/{id}/toggle', [LeaveSetController::class, 'toggle'])->name('leave-set.toggle');
            Route::get('leave-set/show/{id}', [LeaveSetController::class, 'edit'])->name('leave-set.show');
            Route::get('leave-set/shift-assign/{id}', [LeaveSetTitleController::class, 'assignShift'])->name('assign-shift');
            Route::post('leave-set/assignedShift', [LeaveSetTitleController::class, 'storeassignShift'])->name('assignedShift.store');

            /**************************** Leave Approvers **************************** */
            Route::get('leave-approvers/', [LeaveApproverController::class, 'create'])->name('leaveApprover.create');
            Route::post('leave-approvers/store', [LeaveApproverController::class, 'store'])->name('leaveApprovers.store');

            Route::get('leave-approvers/remove/{id}', [LeaveApproverController::class, 'remove'])->name('leaveApprover.remove');

            Route::post('leave-approvers/assign/{id}', [EmployeeLeaveApproverController::class, 'store']);

            /**************************** Holiday **************************** */

            Route::resource('holiday', HolidayController::class);
            Route::get('holiday/{id}/toggle', [HolidayController::class, 'toggle'])->name('holiday.toggle');
            Route::get('holiday-set', [HolidayController::class, 'viewHolidaySet'])->name('holiday-set.index');
            Route::get('holiday-set/create', [HolidayController::class, 'createHolidaySet'])->name('holiday-set.create');
            Route::post('holiday-set/store', [HolidayController::class, 'storeHolidaySet'])->name('holiday-set.store');
            Route::get('holiday-set/edit/{id}', [HolidayController::class, 'editHolidaySet'])->name('holiday-set.edit');
            Route::get('holiday-set/show/{id}', [HolidayController::class, 'viewHolidaySet'])->name('holiday-set.show');
            /**************************** Work Sessions **************************** */
            Route::resource('work-sessions', WorkSessionController::class);
            Route::get('work-sessions/show/{id}', [WorkSessionController::class, 'viewworkSessions'])->name('work-sessions.show');
            /**************************** Appointments   **************************** */

            Route::get('employeeAppointment/new/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'addAppointment']);
            Route::post('employeeAppointment/store/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'storeAppointment']);
            Route::get('employeeAppointment/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'editAppointment']);
            Route::post('employeeAppointment/update/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'updateAppointment']);



            /**************************** settings **************************** */

            Route::get('global-settings', [SettingsController::class, 'viewSettings'])->name('settings.show');
            Route::get('principal/assign', [SettingsController::class, 'assignPrincipal'])->name('principal.assign');
            Route::post('principal/store', [SettingsController::class, 'storePrincipal'])->name('principal.store');

            Route::get('device-settings', [SettingsController::class, 'viewDevice'])->name('device.info');
            //Generate sunday and saturday
            Route::get('/generate-holidays', [HolidayGenerationController::class, 'index'])->name('admin.holidays.generate.index');
            Route::post('/generate-holidays', [HolidayGenerationController::class, 'store'])->name('admin.holidays.generate.store');
            Route::get('/holiday-calendar', [HolidayController::class, 'calendar'])->name('holiday.calendar');
            Route::get('/holiday-events', [HolidayController::class, 'getCalendarEvents'])->name('holiday.events');
            Route::get('/workshift/assign', [EmployeeWorkShiftController::class, 'assignForm'])->name('admin.workshift.assign');
            Route::post('/workshift/assign', [EmployeeWorkShiftController::class, 'assignStore'])->name('admin.workshift.assign.store');

            Route::get('/attendance/process-summary', [EmployeeAttendanceSummaryController::class, 'processSummary'])->name('admin.attendance.processSummary');
            Route::get('/attendance', [EmployeeAttendanceSummaryController::class, 'adminIndex'])->name('admin.attendance.index');

            Route::get('fingerprint-punch', [\App\Http\Controllers\Admin\FingerprintPunchController::class, 'index'])->name('admin.fingerprint.punch.index');
            Route::post('fingerprint-punch', [\App\Http\Controllers\Admin\FingerprintPunchController::class, 'store'])->name('admin.fingerprint.punch.store');

            // Route::get('/admin/attendance/process-summary', [\App\Http\Controllers\Admin\AttendanceProcessController::class, 'run'])->name('admin.attendance.processSummary');
            Route::get('/employee-attendance-summary', [\App\Http\Controllers\Admin\EmployeeAttendanceSummaryController::class, 'adminIndex'])->name('admin.employee-attendance-summary.index');
            Route::get('/attendance/export', [EmployeeAttendanceSummaryController::class, 'exportExcel'])->name('admin.attendance.export');
            Route::get('/salary-attendance', [SalaryAttendanceController::class, 'index'])->name('admin.salary-attendance.index');
            Route::get('/salary-attendance/export', [SalaryAttendanceController::class, 'export'])->name('admin.salary-attendance.export');
            Route::get('/admin/employees/by-department/{id}', [EmployeeAttendanceSummaryController::class, 'getEmployeesByDepartment']);

            /**************************** Jobs & Interviews  **************************** */
            Route::resource('job', JobController::class);
            Route::get('job/{id}/toggle', [JobController::class, 'toggle'])->name('job.toggle');
            Route::get('job/{jobId}/candidates', [JobController::class, 'show'])->name('job.show');
            Route::get('/job/{id}/schedule', [JobController::class, 'schedule'])->name('job.schedule');
            Route::post('/job/{id}/schedule', [JobController::class, 'storeSchedule'])->name('job.schedule.store');
            Route::post('/job/update-status', [JobController::class, 'updateStatus'])->name('job.updateStatus');
            Route::post('/candidates/update-status', [JobController::class, 'updateStatus'])->name('candidates.update-status');
            Route::get('/job/{id}/candidate-schedule', [JobController::class, 'candidateSchedule'])->name('job.candidateSchedule');
            Route::get('/job/{id}/candidate-schedule/export', [JobController::class, 'candidateScheduleExport'])->name('job.candidateSchedule.export');
            Route::get('job/{id}/send-email-reminder', [JobController::class, 'sendEmailReminder'])->name('job.candidate.sendEmailReminder');

            Route::get('/interview/{job}', [InterviewController::class, 'index'])->name('interview.index');
            Route::post('/interview/store', [InterviewController::class, 'store'])->name('interview.store');
            Route::delete('/interview/{id}/destroy', [InterviewController::class, 'destroy'])->name('interview.destroy');
            Route::get('/interview/{jobId}/result', [InterviewController::class, 'result'])->name('interview.result');
            Route::post('/send-offer/{candidateId}', [InterviewController::class, 'sendOffer'])->name('send.offer');
            Route::get('/interview-results/export', [InterviewController::class, 'exportToExcel'])->name('interview.results.export');
            Route::post('/view-offer/{candidateId}', [InterviewController::class, 'viewTheOfferLetter'])->name('view.offer');

            /***************************** Schemes  **************************** */

            Route::get('/scheme', [SchemeController::class, 'index'])->name('scheme.index');
            Route::get('/scheme/create', [SchemeController::class, 'create'])->name('scheme.create');
            Route::post('/scheme/store', [SchemeController::class, 'store'])->name('scheme.store');
            Route::post('/scheme/toggle-status', [SchemeController::class, 'toggleStatus'])->name('schemes.toggleStatus');
            Route::get('admin/scheme/edit/{scheme}', [SchemeController::class, 'edit'])->name('scheme.edit');
            Route::put('admin/scheme/update/{scheme}', [SchemeController::class, 'update'])->name('scheme.update');
            Route::delete('/scheme/delete/{scheme}', [SchemeController::class, 'destroy'])->name('scheme.destroy');

            /***************************** Semester  **************************** */

            Route::resource('semesters', SemesterController::class);

            /***************************** degree Semester  **************************** */

            Route::resource('degree-semesters', DegreeSemesterController::class);
            Route::post('degree-semesters/toggle-status', [DegreeSemesterController::class, 'toggleStatus'])->name('degree-semesters.toggle-status');
            Route::resource('subject-types', SubjectTypeController::class)->names('admin.subject-types');
            Route::resource('subject-categories', SubjectCategoryController::class)->names('admin.subject-categories');
            Route::resource('subjects', SubjectController::class);
            Route::post('subjects/toggle-status', [SubjectController::class, 'toggleStatus'])->name('subjects.toggleStatus');
            Route::resource('subjects.modules', SubjectModuleController::class)->names('subject-modules');
            Route::get('/subject/{code}', [SubjectController::class, 'showByCode'])->name('subject.byCode');
            Route::get('branch-semester-subjects/', [BranchSemesterSubjectController::class, 'index'])->name('branch-semester-subjects.index');
            Route::get('branch-semester-subjects/semesters/{id}', [BranchSemesterSubjectController::class, 'getSemesters'])->name('branch-semester-subjects.semesters');
            Route::get('branch-semester-subjects/{branchSemester}/subjects', [BranchSemesterSubjectController::class, 'subjectsIndex'])->name('branch-semester-subjects.subjects.index');
            Route::post('branch-semester-subjects/{branchSemester}/subjects', [BranchSemesterSubjectController::class, 'storeSubject'])->name('branch-semester-subjects.subjects.store');
            Route::put('branch-semester-subjects/{branchSemester}/subjects/{id}', [BranchSemesterSubjectController::class, 'updateSubject'])->name('branch-semester-subjects.subjects.update');
            Route::delete('branch-semester-subjects/{branchSemester}/subjects/{id}', [BranchSemesterSubjectController::class, 'deleteSubject'])->name('branch-semester-subjects.subjects.delete');
            Route::get('academic-batches/by-scheme/{scheme}', [BranchSemesterSubjectController::class, 'getBatchesByScheme'])->name('academic-batches.by-scheme');
            Route::get('branch-semester-subjects/{branchSemester}/staff-allocation', [SubjectStaffAllocationController::class, 'index'])->name('subject-staff-allocation.index');
            Route::post('branch-semester-subjects/assign-staff', [SubjectStaffAllocationController::class, 'assignStaff'])->name('subject.staff.assign');
            Route::post('subject-staff/remove', [SubjectStaffAllocationController::class, 'removeStaff'])->name('subject.staff.remove');

            /***************************** bloom's taxonomy  **************************** */
            Route::resource('/bloom-levels', BloomLevelController::class);
            Route::post('/bloom-levels/toggle-status', [BloomLevelController::class, 'ToggleStatus'])->name('bloom_levels.toggleStatus');

            /***************************** Course Outcome  **************************** */
            Route::get('/subject-course-outcomes/{subject_id}', [CourseOutcomeController::class, 'index'])
                ->name('subject-course-outcomes.index');
            Route::post('/course-outcomes', [CourseOutcomeController::class, 'store'])
                ->name('course-outcomes.store');
            Route::post('/course-outcomes/update', [CourseOutcomeController::class, 'update'])
                ->name('course-outcomes.update');
            Route::delete('/course-outcomes/{id}', [CourseOutcomeController::class, 'destroy'])
                ->name('course-outcomes.destroy');
            Route::get('/get-bloom-levels', [CourseOutcomeController::class, 'getBloomLevels']);


            /***************************** Module Outcome  **************************** */
            // Get all course outcomes for dropdown
            Route::get('/get-course-outcomes', [ModuleCOController::class, 'getCourseOutcomes'])->name('module-cos.getCourseOutcomes');

            Route::get('/module-cos/{moduleId}', [ModuleCOController::class, 'getModuleCOs'])->name('module-cos.getModuleCOs');

            Route::post('/module-cos', [ModuleCOController::class, 'storeOrUpdate'])->name('module-cos.store');

            Route::delete('/module-cos/{id}', [ModuleCOController::class, 'destroy'])->name('module-cos.destroy');


            /***************************** Question Bank  **************************** */
            Route::get('question-banks/{subject}', [QuestionBankController::class, 'index'])
                ->name('question-banks.index');

            Route::get('question-banks/{subject}/create', [QuestionBankController::class, 'create'])
                ->name('question-banks.create');

            Route::post('question-banks/store', [QuestionBankController::class, 'store'])
                ->name('question-banks.store');

            Route::get('question-banks/{id}/edit', [QuestionBankController::class, 'edit'])
                ->name('question-banks.edit');

            Route::post('question-banks/{id}/update', [QuestionBankController::class, 'update'])
                ->name('question-banks.update');

            Route::delete('question-banks/{id}', [QuestionBankController::class, 'destroy'])
                ->name('question-banks.destroy');

            /***************************** Correlation values **************************** */
            
            Route::resource('/correlations',CorrelationController::class);

            /***************************** Correlation values **************************** */
            Route::get('/subjects/{subject}', [COPOController::class, 'index']);
            Route::post('/co-po-mapping/store', [COPOController::class, 'store'])->name('copo.store');
            Route::get('/co-po-mapping/data/{subject}', [COPOController::class, 'getData'])->name('copo.data');
            Route::get('/co-po-mapping/justification/{subject}', [COPOController::class, 'justification']);
            Route::get('/copo/get-outcome', [COPOController::class, 'getOutcome']);
                
        });
    });
    Route::middleware(['auth', 'employee'])->group(function () {
        Route::prefix('employee')->group(function () {

            Route::get('/', [App\Http\Controllers\Employee\HomeController::class, 'index'])->name('employee.dashboard');;

            Route::get('/my-profile', [App\Http\Controllers\Employee\ProfileController::class, 'myProfile'])->name('my-profile');
            Route::get('/crop-image', [App\Http\Controllers\Employee\ProfileController::class, 'getImage']);
            Route::post('crop-image-upload-ajax', [App\Http\Controllers\Employee\ProfileController::class, 'cropImageUploadAjax']);
            Route::post('profile/update', [App\Http\Controllers\Employee\ProfileController::class, 'updateProfile'])->name('profile.update');
            Route::get('/leave-management', [App\Http\Controllers\Employee\ProfileController::class, 'myLeave']);
            Route::get('/holidays', [App\Http\Controllers\Employee\HomeController::class, 'viewHolidays']);
            Route::POST('/check-holiday', [App\Http\Controllers\Employee\HomeController::class, 'checkHoliday'])->name('check-holiday');
            Route::get('/get-holidays', [App\Http\Controllers\Employee\HomeController::class, 'getHolidays'])->name('get-holidays');
            Route::post('/leave/apply', [App\Http\Controllers\Employee\LeaveController::class, 'storeLeave'])->name('leave.apply');
            Route::post('/calculateLeaveCount', [App\Http\Controllers\Employee\LeaveController::class, 'calculateLeaveCount'])->name('calculateLeaveCount');
            Route::get('/apply-leave', [App\Http\Controllers\Employee\LeaveController::class, 'applyLeave']);
            Route::get('/viewRoles/{id}', [App\Http\Controllers\Employee\RoleManagementController::class, 'viewRoleMenu'])->name('employee.viewRoles');
            //Leave application using compensatory requests

            Route::get('/compOff/apply-leave/{id}', [App\Http\Controllers\Employee\LeaveController::class, 'applyCompOff'])->name('apply.compOff');
            Route::post('/compOff/apply-leave/store', [App\Http\Controllers\Employee\LeaveController::class, 'storeapplyCompOff'])->name('compOff-leave.store');

            //Leave management           
            Route::get('/leave-requests/view', [App\Http\Controllers\Employee\LeaveManagementController::class, 'viewAll'])->name('leave.requests');
            Route::get('/leave/view/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'viewLeave'])->name('leave.view');
            Route::post('/leave/toggle/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'changeLeaveStatus'])->name('leaveStatus.toggle');
            Route::post('/leave/reject/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'storerejectReason'])->name('leaveRequest.reject');

            //Leave management using comp-offs

            Route::get('/compsensatoryLeaves/all', [App\Http\Controllers\Employee\LeaveManagementController::class, 'viewcompOffLeaves'])->name('leave.compOffs');
            Route::get('/compensatoryLeave/view/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'singlecompOffLeave'])->name('single.compOffs');
            Route::post('/compensatoryLeave/view/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'changecompOffLeave'])->name('compOffLeave.toggle');

            // approval for compensatory request
            Route::get('/compsensatoryRequest/all', [App\Http\Controllers\Employee\LeaveManagementController::class, 'allCompOffs'])->name('compOffs.all');
            Route::get('/compsensatoryRequest/single/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'singleCompOffs'])->name('compo-off.single');
            Route::post('/compsensatoryRequest/toggle/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'changeCompStatus'])->name('compOff.toggle');
            Route::post('/compsensatoryRequest/reject/{id}', [App\Http\Controllers\Employee\LeaveManagementController::class, 'storerejectCompOff'])->name('compOff-Request.reject');

            Route::resource('degree-semesters', DegreeSemesterController::class);
            Route::post('degree-semesters/toggle-status', [DegreeSemesterController::class, 'toggleStatus'])->name('degree-semesters.toggle-status');


            //employees compensatory leave request for approval
            Route::get('/compensatory-leave', [App\Http\Controllers\Employee\LeaveController::class, 'viewCompensatory'])->name('compensatory-leave.requests');
            Route::get('/compensatory-leave/create', [App\Http\Controllers\Employee\LeaveController::class, 'createCompensatory'])->name('compensatory-request.add');
            Route::post('/compensatory-request/store', [App\Http\Controllers\Employee\LeaveController::class, 'storeCompensatoryRequest'])->name('compensatory-request.store');

            // leave request for long leaves
            Route::get('/long-leaves', [App\Http\Controllers\Employee\LongLeaveController::class, 'index'])->name('long-leave.requests');
            Route::get('/long-leaves/create', [App\Http\Controllers\Employee\LongLeaveController::class, 'createRequest'])->name('long-leave.create');
            Route::post('/long-leaves/store', [App\Http\Controllers\Employee\LongLeaveController::class, 'storeRequest'])->name('longLeave-request.store');

            //long leave approval

            Route::get('/longLeave/view/{id}', [App\Http\Controllers\Employee\LongLeaveController::class, 'viewLongLeave'])->name('long-leave.single');
            Route::post('/longLeave/approval/{id}', [App\Http\Controllers\Employee\LongLeaveController::class, 'changeStatus'])->name('longLeave.toggle');
            Route::post('/longLeave/approval/approver2/{id}', [App\Http\Controllers\Employee\LongLeaveController::class, 'changeStatusByApprover2'])->name('longLeave-toggle.approver2');
            Route::post('/longLeave/approval/approver3/{id}', [App\Http\Controllers\Employee\LongLeaveController::class, 'changeStatusByApprover3'])->name('longLeave-toggle.approver3');
            Route::post('/longLeave/rejection/approver3/{id}', [App\Http\Controllers\Employee\LongLeaveController::class, 'rejectionByApprover3'])->name('longLeave-Request.reject');

            // students management


            Route::resource('students', StudentController::class);
            Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->name('employee-attendance.page');

            // Save a punch (in or out)
            Route::post('/attendance/punch', [EmployeeAttendanceController::class, 'punch'])->name('employee-attendance.punch');
            // Route::get('/attendance/summary', [EmployeeAttendanceController::class, 'summary'])->name('employee-attendance.summary');


            // Fingerprint assignment
            Route::get('/fingerprint', [App\Http\Controllers\Employee\FingerprintController::class, 'create'])->name('employee.fingerprint.create');
            Route::post('/fingerprint', [App\Http\Controllers\Employee\FingerprintController::class, 'store'])->name('employee.fingerprint.store');

            Route::get('/attendance/summary', [AttendanceController::class, 'index'])->name('employee.attendance.summary');
            Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
            Route::post('/fingerprint/punch', [EmployeeAttendanceController::class, 'fingerprintPunch']);
            //Admission Management

            Route::get('/admission-management', [App\Http\Controllers\Employee\AdmissionManagementController::class, 'index'])->name('employee.admission-management.index');
            Route::get('/admissions', [AdmissionManagementController::class, 'index'])->name('admissions.index');
            Route::get('/admission-management/{id}', [AdmissionManagementController::class, 'show'])->name('admission-management.show');
            Route::get('/admission-management/{id}/print', [AdmissionManagementController::class, 'print'])->name('admission-management.print');
            // Show admit form
            Route::get('/admission-management/{id}/admit', [AdmissionManagementController::class, 'admit'])->name('admission-management.admit');
            // Store admission data
            Route::post('/admission-management/{id}/admit', [AdmissionManagementController::class, 'storeAdmission'])->name('admission-management.store');
            // Show the change quota form
            Route::get('/admission-management/{id}/change-quota', [AdmissionManagementController::class, 'showChangeQuotaForm'])->name('admission-management.change-quota');
            // Handle the form submission
            Route::post('/admission-management/{id}/change-quota', [AdmissionManagementController::class, 'updateQuota'])->name('employee.admission-management.change-quota.update');
            Route::post('/admission-management/{id}/cancel', [AdmissionManagementController::class, 'cancel'])->name('admission-management.cancel');

            //stock management
            Route::get('/stock', [App\Http\Controllers\Employee\StockController::class, 'index'])->name('admin.stock.index');
            Route::resource('/stock/asset-types', App\Http\Controllers\Employee\AssetTypeController::class);
            Route::resource('/stock/categories', App\Http\Controllers\Employee\CategoryController::class);
            Route::resource('/stock/subcategories', App\Http\Controllers\Employee\SubcategoryController::class);
            Route::resource('/stock/racks', App\Http\Controllers\Employee\RackController::class);
            Route::resource('/stock/bins', App\Http\Controllers\Employee\BinController::class);
            Route::resource('/stock/measurements', App\Http\Controllers\Employee\MeasurementController::class);
            Route::resource('/stock/tax-titles', App\Http\Controllers\Employee\TaxTitleController::class);
            Route::resource('/stock/buildings', App\Http\Controllers\Employee\BuildingController::class);
            Route::resource('/stock/locations', App\Http\Controllers\Employee\LocationController::class);
            Route::resource('/stock/labs', App\Http\Controllers\Employee\LabController::class);
            Route::resource('/stock/suppliers', App\Http\Controllers\Employee\SupplierController::class);
            Route::resource('/stock/purchases', App\Http\Controllers\Employee\PurchaseController::class);
            Route::post('/stock/purchases/{purchase}/items/assign', [App\Http\Controllers\Employee\PurchaseController::class, 'assignItem'])->name('purchases.items.assign');
            Route::delete('/stock/purchases/{purchase}/items/{item}/remove', [App\Http\Controllers\Employee\PurchaseController::class, 'removeItem'])->name('purchases.items.remove');
            Route::post('/stock/items/store-ajax', [App\Http\Controllers\Employee\PurchaseController::class, 'storeItemAjax'])->name('items.store.ajax');
            Route::resource('/stock/assignments', App\Http\Controllers\Employee\ItemAssignmentController::class);

            Route::resource('/stock/items', App\Http\Controllers\Employee\ItemController::class);
            Route::patch('items/{id}/toggle-status', [App\Http\Controllers\Employee\ItemController::class, 'toggleStatus'])->name('items.toggle-status');

            // Material Request & Purchase Request
            Route::resource('material-requests', App\Http\Controllers\Employee\MaterialRequestController::class);
            Route::resource('purchase-requests', App\Http\Controllers\Employee\PurchaseRequestController::class);

            Route::get('approvals', [App\Http\Controllers\Employee\ApprovalController::class, 'index'])->name('approvals.index');
            Route::post('approvals/{id}/approve', [App\Http\Controllers\Employee\ApprovalController::class, 'approve'])->name('approvals.approve');
            Route::post('approvals/{id}/reject', [App\Http\Controllers\Employee\ApprovalController::class, 'reject'])->name('approvals.reject');

            // APIs for dependent dropdowns
            Route::get('api/subcategories/{category}', [App\Http\Controllers\Employee\ApiController::class, 'getSubcategories']);
            Route::get('api/items/{subcategory}', [App\Http\Controllers\Employee\ApiController::class, 'getItems']);
            // Approvals
            Route::get('/approvals', [App\Http\Controllers\Employee\ApprovalController::class, 'index'])->name('approvals.index');
            Route::post('/approvals/{id}/approve', [App\Http\Controllers\Employee\ApprovalController::class, 'approve'])->name('approvals.approve');
            Route::post('/approvals/{id}/reject', [App\Http\Controllers\Employee\ApprovalController::class, 'reject'])->name('approvals.reject');

            // AJAX API for dependent dropdowns
            Route::get('/api/subcategories/{categoryId}', [App\Http\Controllers\Employee\ApiController::class, 'getSubcategories']);
            Route::get('/api/items/{subcategoryId}', [App\Http\Controllers\Employee\ApiController::class, 'getItems']);
            Route::get('/api/stock-count/{itemId}', [App\Http\Controllers\Employee\ApiController::class, 'getStockCount']);

            Route::resource('/brands', App\Http\Controllers\Employee\BrandController::class);

            //Subjects
            Route::get('/subjects', [EmployeeSubjectController::class, 'index'])->name('subjects.index');
            Route::get('/subjects/{id}', [EmployeeSubjectController::class, 'show'])->name('subjects.show');
            Route::post('/subjects/{id}/modules', [EmployeeSubjectController::class, 'storeModule'])->name('modules.store');
            Route::post('/modules/{id}/sub-modules', [EmployeeSubjectController::class, 'storeSubModule'])->name('submodules.store');

            

        });
    });
});
Route::middleware(['auth', 'applicant'])->group(function () {
    Route::prefix('applicant')->group(function () {

        Route::get('/', [App\Http\Controllers\Applicant\HomeController::class, 'index']);

        Route::get('/keamStatus/update/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'updateKEAM']);

        Route::post('/step2.submit/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'storeStep2'])->name('step2.submit');
        Route::post('/applicant-preference/submit/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'storePreferences'])->name('applicant-preference.submit');
        Route::post('/applicant-educations/submit/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'storeEducations'])->name('applicant-educations.submit');
        Route::post('/entrance-status/update/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'updateEntrance'])->name('entranceStatus.submit');
        Route::put('/entrance/updateStatus/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'updateEntrance'])->name('entranceStatus.update');
        Route::post('/certificates/submit/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'submitCertificate'])->name('applicant.certificates');
        Route::get('/review/applications/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'reviewApplications']);

        Route::post('/declarationForm/submit/{id}', [App\Http\Controllers\Applicant\HomeController::class, 'declaFormSubmission']);
    });
});
