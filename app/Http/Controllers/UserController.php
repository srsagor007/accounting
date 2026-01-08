<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserPostRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Services\FileUploadService;
use App\Models\District;
use App\Models\Branch;
use App\Models\Designation;
use App\Models\Education;
use App\Models\Company;
use App\Models\Project;
use App\Models\EmployeeWiseProject;
use App\Models\BranchWiseProject;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
        view()->share('main_menu', 'users');
    }

    public function index()
    {
        view()->share('sub_menu', 'manage users');
        $projects = Project::all();
        return view('users.index',compact('projects'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('user-create'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'add new user');
        return view('users.create', [
            'user_types' => Role::where('slug', '!=', 'clinician')->active()->get(),
            'districts' => District::all(),
            'branches' => Branch::all(),
            'designations' => Designation::all(),
            'educations' => Education::all(),
        ]);
    }

    public function branch_wise_project($id)
    {
        $employee_branch = User::find($id);
        $get_project = BranchWiseProject::where('branch_id',$employee_branch->branch_id)->pluck('project_id')->toArray();
        $projects = Project::whereIn('id',$get_project)->get();

        $html = '';
	    if($projects->count()) {
	    		foreach($projects as $row) {
	    			$html .= '<option value="'.$row->id.'">'.$row->project_name.'</option>';
	    		}
	    }
    	return response()->json($html);
    }

    public function employee_wise_project($id)
    {
        $this->data['get_assign_project'] = EmployeeWiseProject::where('user_id',$id)->pluck('project_id')->toArray();
        return response()->json($this->data['get_assign_project']);
    }

    public function store(UserPostRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password'] );
        $company = Company::select('id')->first();
        $data['company_id'] = $company->id;
       
        try {
            $filePath = null;
            if (request()->has('photo')) {
                $filePath = $this->fileUploadService->uploadImage('photo', 'users');
            }

            // $data['dob'] = $data['dob'] ? Carbon::parse($data['dob'])->format('Y-m-d') : null;
            // $data['joining_date'] = $data['joining_date']
            //     ? Carbon::parse($data['joining_date'])->format('Y-m-d')
            //     : null;
            $data['photo'] = $filePath;
            DB::beginTransaction();
            $user = User::create($data);
            $userRoles[] = [
                'user_id' => $user->id,
                'role_id' => $request->user_type_id,
                'is_primary' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ];

            if ($request->other_roles_id) {
                $other_roles = collect($request->other_roles_id);

                $other_roles = $other_roles->filter(function ($value) {
                    return $value != request()->user_type_id;
                });

                foreach ($other_roles as $other_role) {
                    $userRoles[] = [
                        'user_id' => $user->id,
                        'role_id' => $other_role,
                        'is_primary' => 0,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
            }

            DB::table('role_user')->insert($userRoles);

            DB::commit();
            return redirect()->route('users.index')->withSuccess('User created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()->can('user-update'), Response::HTTP_UNAUTHORIZED);

        view()->share('sub_menu', 'manage users');
        return view('users.update', [
            'user' => $user,
            'districts' => District::all(),
            'branches' => Branch::all(),
            'designations' => Designation::all(),
            'educations' => Education::all(),
        ]);
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $data = $request->validated();

        try {
            if (request()->has('photo')) {
                $filePath = $this->fileUploadService->uploadImage('photo', 'users');
                $data['photo'] = $filePath;
            }

            // $data['dob'] = $data['dob'] ? Carbon::parse($data['dob'])->format('Y-m-d') : null;
            // $data['joining_date'] = $data['joining_date']
            //     ? Carbon::parse($data['joining_date'])->format('Y-m-d')
            //     : null;

            User::where('id', $user->id)->update($data);

            return redirect()->route('users.index')->withSuccess('User updated successfully');
        } catch (Exception $e) {
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }

    public function show(User $user)
    {
        abort_unless(auth()->user()->can('user-view'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'manage users');
        $user->load(['district', 'roles']);
        return view('users.show', compact('user'));
    }

    public function getUsers()
    {
        // Permissions
        $canEdit = auth()->user()->can('user-update');
        $canView = auth()->user()->can('user-view');
        $canActivation = auth()->user()->can('user-activation');
        $canPasswordReset = auth()->user()->can('user-password-reset');

        $status = request()->has('is_active') ? request()->is_active : 1;
        $users = User::query()
            ->select(['id', 'name', 'userid', 'photo', 'last_login', 'joining_date', 'is_active'])
            ->with([
                'roles' => function ($q) {
                    $q->where('is_primary', 1)
                        ->select('roles.id', 'roles.title');
                }
            ])
            // ->where('is_active', $status)
            ->when(request()->has('is_active'), function ($q) {
                return $q->where('is_active', request()->is_active);
            })
            ->staff();

        $result = DataTables::of($users)
            ->addIndexColumn()
            ->editColumn('photo', function ($row) {
                if ($row->user_photo) {
                    return "<img src='{$row->user_photo}' class='img-avatar img-avatar48' alt='Client Photo' />";
                }
                $firstChar = mb_substr($row->name, 0, 1, "UTF-8");
                return "<p class='profile-icon bg-info'>{$firstChar}</p>";
            })
            ->editColumn('name', function ($row) {
                return '<p class="font-w600 mb-0">'. mb_substr($row->name, 0) .'
                        </p>
                        <small class="text-muted mb-0">#'. $row->userid .'</small>';
            })
            ->addColumn('user_type', function ($row) {
                return $row->roles->count() ? $row->roles[0]->title : '-';
            })
            ->editColumn('last_login', function ($row) {
                return $row->last_login ? $row->last_login->format('d M Y h:i a') : '-';
            })
            ->editColumn('joining_date', function ($row) {
                return $row->joining_date ? $row->joining_date->format('d M Y') : '-';
            })
            ->addColumn('status', function ($row) {
                return $row->status;
            })
            ->addColumn('action', function ($row) use ($canView, $canEdit, $canActivation, $canPasswordReset) {
                $btn = '';

                if ($canEdit) {
                    $btn .= '<a href="'. route('users.edit', ['user'=> $row->id]) .'"
                        class="btn btn-sm btn-alt-info mr-1"
                        title="Edit"><i class="fa fa-fw fa-pen"></i></a>';
                }

                if ($canActivation) {
                    if ($row->is_active) {
                        $btn .= '<a href="'. route('users.deactivate', ['user'=> $row->id]) .'"
                            onClick="return confirmDeactivate()"
                            class="btn btn-sm btn-alt-info mr-1"
                            title="Deactivate"><i class="fa fa-fw fa-user-lock"></i></a>';
                    } else {
                        $btn .= '<a href="'. route('users.activate', ['user'=> $row->id]) .'"
                            onClick="return confirmActivate()"
                            class="btn btn-sm btn-alt-info mr-1"
                            title="Activate"><i class="fa fa-fw fa-user-check"></i></a>';
                    }
                }

                if ($canPasswordReset) {
                    $btn .= '<a href="'. route('users.password-reset', ['user'=> $row->id]) .'"
                        onClick="return confirmPasswordReset()"
                        class="btn btn-sm btn-alt-info"
                        title="Password Reset"><i class="fa fa-fw fa-fingerprint"></i></a>';
                }

                $btn .= '<button
                    type="button"
                    title="Assign Project"
                    class="btn btn-sm btn-alt-info mr-1"
                    data-toggle="modal"
                    data-targetid="'.$row->id.'"
                    data-url="'.route('employee.employeewiseproject', $row->id).'"
                    onclick="event.preventDefault(); assign(this)"
                    data-target="#assign-modal">
                    <i class="fa fa-fw fa-plus"></i>
                   </button>';

                return $btn;
            })
            ->rawColumns(['action', 'name', 'photo', 'status'])
            ->make(true);
        return $result;
    }

    public function passwordReset(User $user)
    {
        abort_unless(auth()->user()->can('user-password-reset'), Response::HTTP_UNAUTHORIZED);
        try {
            $user->password = Hash::make(env('USER_DEFAULT_PASSWORD'));
            $user->save();
            return back()->withSuccess('User password reset success');
        } catch (Exception $e) {
            return back()->withError('User password reset failed');
        }
    }

    public function employee_wise_project_submit(Request $request , $id)
    {
       
        $model = User::with('employee_project')->find($id);
        $model->employee_project()->sync($request->project_id);
        return back()->withSuccess("Project Assign Successfully created.");
    }

    public function activate(User $user)
    {
        abort_unless(auth()->user()->can('user-activation'), Response::HTTP_UNAUTHORIZED);
        try {
            $user->is_active = 1;
            $user->save();
            return back()->withSuccess('User activated successfully');
        } catch (Exception $e) {
            return back()->withError('User activation failed');
        }
    }

    public function deactivate(User $user)
    {
        abort_unless(auth()->user()->can('user-activation'), Response::HTTP_UNAUTHORIZED);
        try {
            $user->is_active = 0;
            $user->save();
            return back()->withSuccess('User deactivated successfully');
        } catch (Exception $e) {
            return back()->withError('User deactivation failed');
        }
    }

    public function setUserType($user_type)
    {
        session(['role_id' => $user_type]);
        session(['role' => Role::find($user_type)]);

        $user_id = auth()->id();
        Cache::forget("menus_{$user_id}");
        Cache::forget("user_permissions_{$user_id}");

        return redirect()->route('dashboard.index')->withSuccess('Your current user type updated');
    }
}
