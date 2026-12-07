<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\TreeHelper;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonateController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin();

        $departments = Department::orderBy('name')->get();
        $departmentOptions = TreeHelper::buildOptions($departments, 0, '', $request->department_id);

        $query = User::query()->with(['department', 'departmentlv1', 'departmentlv2', 'wallet']);

        if ($request->filled('key')) {
            $key = trim((string) $request->key);
            $query->where(function ($q) use ($key) {
                $q->where('yourname', 'like', "%{$key}%")
                    ->orWhere('email', 'like', "%{$key}%")
                    ->orWhere('secondary_email', 'like', "%{$key}%")
                    ->orWhere('employee_code', 'like', "%{$key}%")
                    ->orWhere('phone', 'like', "%{$key}%");
            });
        }

        if ($request->filled('department_id')) {
            $departmentId = $request->department_id;
            $query->where(function ($q) use ($departmentId) {
                $q->where('department_lv1', $departmentId)
                    ->orWhere('department_lv2', $departmentId)
                    ->orWhere('department_id', $departmentId);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('permission')) {
            $query->where('permission', $request->permission);
        }

        $users = $query->orderByDesc('id')->paginate(30)->withQueryString();

        return view('admin.impersonate.index', [
            'pageTitle' => 'Đăng nhập với danh nghĩa người dùng',
            'users' => $users,
            'departmentOptions' => $departmentOptions,
        ]);
    }

    public function start(Request $request, User $user)
    {
        $this->authorizeSuperAdmin();

        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->back()->with('error', 'Bạn đang đăng nhập bằng chính tài khoản này.');
        }

        if (!$request->session()->has('impersonator_id')) {
            $request->session()->put('impersonator_id', Auth::id());
        }

        Auth::login($user);

        return redirect()->route('account.dashboard.main')
            ->with('success', 'Đã đăng nhập với danh nghĩa: ' . ($user->yourname ?: $user->email));
    }

    public function leave(Request $request)
    {
        $impersonatorId = $request->session()->get('impersonator_id');
        if (!$impersonatorId) {
            return redirect()->route('account.dashboard.main');
        }

        $impersonator = User::find($impersonatorId);
        $request->session()->forget('impersonator_id');

        if (!$impersonator || (int) ($impersonator->permission ?? 6) > 1) {
            return redirect()->route('account.dashboard.main')
                ->with('error', 'Không thể khôi phục tài khoản SuperAdmin.');
        }

        Auth::login($impersonator);

        return redirect()->route('admin.impersonate.index')
            ->with('success', 'Đã quay lại tài khoản SuperAdmin.');
    }

    private function authorizeSuperAdmin(): void
    {
        abort_unless(Auth::check() && (int) (Auth::user()->permission ?? 6) <= 1, 403);
    }
}
