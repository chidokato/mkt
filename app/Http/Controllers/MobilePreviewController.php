<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Account\ExpenseController;
use App\Models\Channel;
use App\Models\Post;
use App\Models\Report;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MobilePreviewController extends Controller
{
    public function index(Request $request)
    {
        $dashboardView = app(AccountController::class)->index();
        $data = $dashboardView->getData();
        $data['activeTab'] = $request->query('tab', 'home');

        return view('account.mobile_preview.app', $data);
    }

    public function mktRegister()
    {
        $res = app(AccountController::class)->mktregister();
        if ($res instanceof View) {
            $data = $res->getData();
            $data['canRegister'] = true;
            $data['blockReason'] = null;
        } else {
            $data = [
                'posts' => Post::where('sort_by', 'Product')->whereNotNull('rate')->orderBy('name', 'asc')->take(20)->get(),
                'channels' => Channel::where('parent', '!=', 0)->get(),
                'canRegister' => false,
                'blockReason' => session('center_warning') ?: 'Hiện tại chưa đủ điều kiện hoặc chưa có kỳ Marketing đang mở.',
            ];
        }

        return view('account.mobile_preview.mkt_register', $data);
    }

    public function actualcosts(Request $request)
    {
        $res = app(ExpenseController::class)->actualcosts($request);
        $data = $res->getData();

        return view('account.mobile_preview.actualcosts', $data);
    }

    public function nsDebt(Request $request)
    {
        $res = app(ExpenseController::class)->nsDebt($request);
        $data = $res->getData();

        return view('account.mobile_preview.ns_debt', $data);
    }

    public function wallet(Request $request)
    {
        $res = app(WalletController::class)->index($request);
        $data = $res->getData();

        return view('account.mobile_preview.wallet', $data);
    }

    public function deposit()
    {
        $user = Auth::user();
        return view('account.mobile_preview.deposit', compact('user'));
    }

    public function report()
    {
        $reports = Report::withCount('tasks')->orderByDesc('id')->get();
        return view('account.mobile_preview.report', compact('reports'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('account.mobile_preview.profile', compact('user'));
    }
}
