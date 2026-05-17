<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CrudController extends Controller
{
    /** @var array<string, class-string<Model>> */
    private array $models = [
        'roles' => \Spatie\Permission\Models\Role::class,
        'permissions' => \Spatie\Permission\Models\Permission::class,
        'employees' => \App\Models\Employee::class,
        'employee-documents' => \App\Models\EmployeeDocument::class,
        'employee-position-histories' => \App\Models\EmployeePositionHistory::class,
        'departments' => \App\Models\Department::class,
        'positions' => \App\Models\Position::class,
        'work-locations' => \App\Models\WorkLocation::class,
        'work-schedules' => \App\Models\WorkSchedule::class,
        'employee-schedules' => \App\Models\EmployeeSchedule::class,
        'attendances' => \App\Models\Attendance::class,
        'leave-types' => \App\Models\LeaveType::class,
        'leave-balances' => \App\Models\LeaveBalance::class,
        'leave-requests' => \App\Models\LeaveRequest::class,
        'leave-approvals' => \App\Models\LeaveApproval::class,
        'salary-components' => \App\Models\SalaryComponent::class,
        'employee-salary-components' => \App\Models\EmployeeSalaryComponent::class,
        'payroll-periods' => \App\Models\PayrollPeriod::class,
        'payroll-runs' => \App\Models\PayrollRun::class,
        'payslips' => \App\Models\Payslip::class,
        'payslip-items' => \App\Models\PayslipItem::class,
        'education-levels' => \App\Models\EducationLevel::class,
        'skills' => \App\Models\Skill::class,
        'employee-educations' => \App\Models\EmployeeEducation::class,
        'employee-skills' => \App\Models\EmployeeSkill::class,
        'announcements' => \App\Models\Announcement::class,
        'performance-periods' => \App\Models\PerformancePeriod::class,
        'performance-reviews' => \App\Models\PerformanceReview::class,
        'job-postings' => \App\Models\JobPosting::class,
        'job-applications' => \App\Models\JobApplication::class,
    ];

    public function index(Request $request, string $resource)
    {
        $query = $this->model($resource)::query()->latest('id');

        if ($resource === 'roles') {
            $query->with('permissions');
        }

        $items = $query->paginate((int) $request->integer('per_page', 15));

        return ApiResponse::success($items->items(), 'OK', [
            'pagination' => Arr::except($items->toArray(), ['data']),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $data = $request->except('permissions');
        $item = $this->model($resource)::create($data);

        if ($resource === 'roles' && $request->has('permissions')) {
            $item->syncPermissions($request->input('permissions'));
        }

        if ($resource === 'roles') {
            $item->load('permissions');
        }

        return ApiResponse::success($item, 'Data berhasil dibuat.', status: 201);
    }

    public function show(string $resource, int $id)
    {
        return ApiResponse::success($this->model($resource)::findOrFail($id));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $item = $this->model($resource)::findOrFail($id);
        $data = $request->except('permissions');
        $item->update($data);

        if ($resource === 'roles' && $request->has('permissions')) {
            $item->syncPermissions($request->input('permissions'));
        }

        if ($resource === 'roles') {
            $item->load('permissions');
        }

        return ApiResponse::success($item->fresh(), 'Data berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id)
    {
        $this->model($resource)::findOrFail($id)->delete();

        return ApiResponse::success(null, 'Data berhasil dihapus.');
    }

    /** @return class-string<Model> */
    private function model(string $resource): string
    {
        abort_unless(isset($this->models[$resource]), 404, 'Resource tidak ditemukan.');

        return $this->models[$resource];
    }
}
