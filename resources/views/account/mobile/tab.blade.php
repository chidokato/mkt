@extends('account.layout.index')

@section('title')
  @if($tab === 'marketing') Marketing @elseif($tab === 'wallet') Ví tiền @elseif($tab === 'account') Tài khoản @else Tiện ích @endif - Indochine
@endsection

@section('css')
<style>
  .mtab-wrap { padding: 14px 14px 16px; }
  .mtab-section-title { font-size: 13px; font-weight: 700; color: #0f172a; margin: 14px 0 10px; }
  .mtab-list { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05); border: 1px solid #e2e8f0; margin-bottom: 14px; }
  .mtab-item { display: flex; align-items: center; justify-content: space-between; padding: 13px 14px; text-decoration: none !important; color: #0f172a; border-bottom: 1px solid #f1f5f9; gap: 12px; }
  .mtab-item:last-child { border-bottom: 0; }
  .mtab-item:active { background: #f8fafc; }
  .mtab-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
  .mtab-icon { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .mtab-title { font-size: 13.5px; font-weight: 600; color: #0f172a; margin: 0; }
  .mtab-desc { font-size: 11.5px; color: #64748b; margin: 2px 0 0; }
</style>
@endsection

@section('content')
<div class="mtab-wrap">
  @if($tab === 'marketing')
    <a href="{{ route('account.marketing.register') }}" class="d-flex align-items-center justify-content-between p-3 text-white text-decoration-none mb-3" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border-radius: 16px; box-shadow: 0 6px 18px rgba(37,99,235,0.25);">
      <div>
        <div style="font-size: 15px; font-weight: 700;">+ Đăng ký Marketing mới</div>
        <div style="font-size: 12px; opacity: 0.9;">Tạo chiến dịch chạy quảng cáo kỳ mới</div>
      </div>
      <i class="tio-chevron-right" style="font-size: 20px;"></i>
    </a>

    <div class="mtab-section-title">Quản lý & Chi phí</div>
    <div class="mtab-list">
      <a href="{{ route('tasks.actualcosts') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-purple"><i class="tio-layers-outlined"></i></div>
          <div>
            <p class="mtab-title">Quản lý Marketing</p>
            <p class="mtab-desc">Xem chi phí thực tế & trạng thái chiến dịch</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('tasks.nsDebt') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-rose"><i class="tio-user-outlined"></i></div>
          <div>
            <p class="mtab-title">Danh sách nợ tiền</p>
            <p class="mtab-desc">Theo dõi công nợ quảng cáo chưa tất toán</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('tasks.expense') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-cyan"><i class="tio-chart-bar-1"></i></div>
          <div>
            <p class="mtab-title">Báo cáo chi phí</p>
            <p class="mtab-desc">Chi tiết chi phí theo từng hạng mục</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>

    @if(auth()->check() && in_array((int)auth()->user()->rank, [1], true))
    <div class="mtab-section-title">Phê duyệt (Quản lý)</div>
    <div class="mtab-list">
      <a href="{{ route('report.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-blue"><i class="tio-checkmark-circle"></i></div>
          <div>
            <p class="mtab-title">Duyệt Marketing</p>
            <p class="mtab-desc">Phê duyệt đăng ký & điều chỉnh KPI</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('deposits.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-green"><i class="tio-credit-card-outlined"></i></div>
          <div>
            <p class="mtab-title">Duyệt đóng tiền</p>
            <p class="mtab-desc">Xác nhận giao dịch nạp ví</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('withdrawals.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-amber"><i class="tio-money-vs"></i></div>
          <div>
            <p class="mtab-title">Duyệt rút tiền</p>
            <p class="mtab-desc">Xử lý yêu cầu rút số dư</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>
    @endif

  @elseif($tab === 'account')
    <div class="d-flex align-items-center p-3 mb-3 bg-white" style="gap: 14px; border-radius: 16px; box-shadow: 0 4px 16px rgba(15,23,42,0.05); border: 1px solid #e2e8f0;">
      <img src="{{ Auth::user()->avatar }}" alt="" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; flex-shrink: 0;">
      <div class="min-w-0">
        <div style="font-size: 16px; font-weight: 700; color: #0f172a;">{{ Auth::user()->yourname }}</div>
        <div style="font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->email }}</div>
        @if(Auth::user()->employee_code)
          <span class="badge badge-soft-primary mt-1">Mã NV: {{ Auth::user()->employee_code }}</span>
        @endif
      </div>
    </div>

    <div class="mtab-list">
      @if(auth()->check() && (int) (auth()->user()->permission ?? 6) <= 2)
      <a href="{{ route('account.users.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff;"><i class="fas fa-user-shield" style="font-size: 15px;"></i></div>
          <div>
            <p class="mtab-title">Trang quản trị (Admin)</p>
            <p class="mtab-desc">Quản lý người dùng, cấu hình hệ thống</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      @endif
      <a href="{{ route('account.profile.edit') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-blue"><i class="tio-user-outlined"></i></div>
          <div>
            <p class="mtab-title">Thông tin cá nhân</p>
            <p class="mtab-desc">Cập nhật hồ sơ nhân sự</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('logout') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-rose"><i class="tio-sign-out"></i></div>
          <div>
            <p class="mtab-title text-danger">Đăng xuất</p>
            <p class="mtab-desc">Thoát tài khoản khỏi thiết bị</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>

  @elseif($tab === 'wallet')
    <div class="p-3 mb-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #334155 100%); border-radius: 20px; box-shadow: 0 12px 28px rgba(15,23,42,0.25);">
      <div style="font-size: 12px; opacity: 0.78;">Số dư ví hiện tại</div>
      <div style="font-size: 28px; font-weight: 700; margin: 4px 0 2px;">
        {{ number_format(Auth::user()->wallet?->balance ?? 0, 0, ',', '.') }} đ
      </div>
      <div style="font-size: 11.5px; opacity: 0.72;">
        {{ Auth::user()->yourname }} {{ Auth::user()->employee_code ? '• ' . Auth::user()->employee_code : '' }}
      </div>
      <div class="d-flex mt-3" style="gap: 10px;">
        <a href="{{ route('wallet.deposit.form') }}" class="btn btn-primary flex-fill font-weight-bold" style="border-radius: 12px; font-size: 13px;">
          <i class="tio-credit-card-add mr-1"></i> Nạp tiền
        </a>
        <a href="{{ route('wallet.withdraw.form') }}" class="btn flex-fill font-weight-bold js-withdraw-guard" style="border-radius: 12px; font-size: 13px; background: rgba(255,255,255,0.14); color: #fff;">
          <i class="tio-money-vs mr-1"></i> Rút tiền
        </a>
      </div>
    </div>

    <div class="mtab-section-title">Giao dịch & Tiện ích ví</div>
    <div class="mtab-list">
      <a href="{{ route('wallet.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-blue"><i class="tio-wallet"></i></div>
          <div>
            <p class="mtab-title">Lịch sử biến động ví</p>
            <p class="mtab-desc">Xem toàn bộ giao dịch thu chi trong ví</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('wallet.deposit.form') }}#depositHistory" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-green"><i class="tio-history"></i></div>
          <div>
            <p class="mtab-title">Lịch sử nạp tiền</p>
            <p class="mtab-desc">Theo dõi trạng thái lệnh nạp của bạn</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      @if(auth()->check() && in_array((int)auth()->user()->rank, [1], true))
      <a href="{{ route('wallet.bulk.form') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-amber"><i class="tio-send"></i></div>
          <div>
            <p class="mtab-title">Chuyển tiền hàng loạt</p>
            <p class="mtab-desc">Phân bổ ngân sách cho nhân sự</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      @endif
    </div>

  @else
    <div class="mtab-section-title">Hệ thống & Đào tạo</div>
    <div class="mtab-list">
      <a href="{{ route('account.guide.index') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-blue"><i class="tio-book-opened"></i></div>
          <div>
            <p class="mtab-title">Hướng dẫn sử dụng</p>
            <p class="mtab-desc">Quy trình đăng ký & quyết toán MKT</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.learning') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-purple"><i class="tio-education"></i></div>
          <div>
            <p class="mtab-title">Indochine Learning</p>
            <p class="mtab-desc">Cổng đào tạo nội bộ (SSO)</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.izi') }}" class="mtab-item">
        <div class="mtab-left">
          <div class="mtab-icon bg-soft-cyan"><i class="tio-globe"></i></div>
          <div>
            <p class="mtab-title">Cổng IZI</p>
            <p class="mtab-desc">Truy cập nhanh hệ thống IZI</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>

    @if(auth()->check() && ((int)auth()->user()->rank === 1 || (int)auth()->user()->permission <= 2))
    <div class="mtab-section-title">Quản trị & Cấu hình</div>
    <div class="mtab-list">
      <a href="{{ route('account.users.index') }}" class="mtab-item">
        <div class="mtab-left"><div class="mtab-icon bg-soft-blue"><i class="tio-user-outlined"></i></div><div><p class="mtab-title">Người dùng</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.wallets') }}" class="mtab-item">
        <div class="mtab-left"><div class="mtab-icon bg-soft-green"><i class="tio-wallet"></i></div><div><p class="mtab-title">Quản lý ví tiền</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('task_cost_period.index') }}" class="mtab-item">
        <div class="mtab-left"><div class="mtab-icon bg-soft-purple"><i class="tio-chart-bar-1"></i></div><div><p class="mtab-title">Thống kê kỳ</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('duan.index') }}" class="mtab-item">
        <div class="mtab-left"><div class="mtab-icon bg-soft-amber"><i class="tio-layers-outlined"></i></div><div><p class="mtab-title">Quản lý dự án</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('departments.index') }}" class="mtab-item">
        <div class="mtab-left"><div class="mtab-icon bg-soft-cyan"><i class="tio-group-senior"></i></div><div><p class="mtab-title">Phòng ban</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>
    @endif
  @endif
</div>
@endsection
