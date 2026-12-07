@extends('account.mobile_preview.layout')

@section('title', 'Indochine MKT - Mobile App Preview')

@section('app_css')
<style>
  .app-tab-pane { display: none; animation: fadeSlideIn 0.18s ease-out; }
  .app-tab-pane.active { display: block; }
  @keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .app-debt-alert {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: #fff;
    border-radius: var(--app-radius);
    padding: 12px 14px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    box-shadow: 0 6px 18px rgba(220, 38, 38, 0.22);
  }
  .app-debt-alert .debt-title { font-size: 12px; opacity: 0.9; margin-bottom: 2px; }
  .app-debt-alert .debt-amount { font-size: 16px; font-weight: 700; }
  .app-debt-alert .btn-debt {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 999px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
  }

  .filter-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }
  .filter-strip-label { font-size: 12px; font-weight: 600; color: var(--app-muted); }
  .filter-select-pill {
    border: 1px solid var(--app-border);
    background: #fff;
    color: var(--app-dark);
    border-radius: 999px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    outline: none;
  }

  .hero-kpi-card {
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    color: #fff;
    border-radius: 20px;
    padding: 16px;
    margin-bottom: 14px;
    box-shadow: 0 10px 24px rgba(37, 99, 235, 0.24);
  }
  .hero-kpi-eyebrow { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.88; margin-bottom: 4px; }
  .hero-kpi-value { font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 12px; }
  .hero-kpi-subgrid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .hero-sub-box {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 12px;
    padding: 9px 11px;
  }
  .hero-sub-label { font-size: 10.5px; opacity: 0.88; margin-bottom: 2px; }
  .hero-sub-val { font-size: 14px; font-weight: 700; }

  .quick-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 14px; }
  .quick-item {
    background: var(--app-surface);
    border-radius: 14px;
    padding: 10px 6px;
    text-align: center;
    text-decoration: none !important;
    color: var(--app-dark);
    box-shadow: var(--app-shadow);
    border: 1px solid rgba(226, 232, 240, 0.7);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
  }
  .quick-icon { width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
  .quick-text { font-size: 11px; font-weight: 600; line-height: 1.25; color: #334155; }

  .segmented-tabs {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    background: #e2e8f0;
    padding: 3px;
    border-radius: 12px;
    margin-bottom: 12px;
    gap: 2px;
  }
  .segmented-btn {
    border: 0;
    background: transparent;
    padding: 7px 4px;
    font-size: 11.5px;
    font-weight: 600;
    color: #475569;
    border-radius: 9px;
    cursor: pointer;
  }
  .segmented-btn.active { background: #fff; color: var(--app-primary); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08); }
  .breakdown-pane { display: none; }
  .breakdown-pane.active { display: block; }
  .breakdown-row { padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
  .breakdown-row:last-child { border-bottom: 0; padding-bottom: 0; }
  .breakdown-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 5px; }
  .breakdown-name { font-size: 13px; font-weight: 600; color: var(--app-dark); display: flex; align-items: center; gap: 7px; min-width: 0; }
  .breakdown-name span.truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .breakdown-amount { font-size: 13px; font-weight: 700; color: var(--app-dark); white-space: nowrap; }
  .breakdown-bar-wrap { display: flex; align-items: center; gap: 8px; }
  .breakdown-bar-bg { flex: 1; height: 6px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
  .breakdown-bar-fill { height: 100%; border-radius: 999px; }
  .breakdown-pct { font-size: 11px; font-weight: 600; color: var(--app-muted); min-width: 38px; text-align: right; }

  .wallet-hero-card {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #334155 100%);
    color: #fff;
    border-radius: 20px;
    padding: 18px;
    margin-bottom: 14px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
  }
  .wallet-actions-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
  .wallet-action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 12px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
  }
</style>
@endsection

@section('app_content')
  @php $tab = $activeTab ?? 'home'; @endphp

  @if(isset($sumPrice) && $sumPrice > 0)
  <div class="app-debt-alert">
    <div>
      <div class="debt-title">Nợ tiền quảng cáo cần thanh toán</div>
      <div class="debt-amount">{{ number_format((float)$sumPrice, 0, ',', '.') }} đ</div>
    </div>
    <a href="{{ route('account.app.ns_debt') }}" class="btn-debt">Xem chi tiết</a>
  </div>
  @endif

  <!-- TAB 1: TỔNG QUAN -->
  <section class="app-tab-pane {{ $tab === 'home' ? 'active' : '' }}" data-tab="home" data-title="Tổng quan">
    <form method="GET" action="{{ route('account.app.preview') }}" class="filter-strip">
      <span class="filter-strip-label"><i class="tio-calendar-month mr-1"></i> Kỳ thống kê</span>
      <select name="month" class="filter-select-pill" onchange="this.form.submit()">
        <option value="" {{ $selectedMonth === null ? 'selected' : '' }}>Tất cả tháng ({{ $statisticalYear }})</option>
        @foreach($monthOptions as $monthValue => $monthLabel)
          <option value="{{ $monthValue }}" {{ (int) $selectedMonth === (int) $monthValue ? 'selected' : '' }}>
            {{ $monthLabel }}/{{ $statisticalYear }}
          </option>
        @endforeach
      </select>
    </form>

    <div class="hero-kpi-card">
      <div class="hero-kpi-eyebrow">
        {{ $selectedMonth === null ? 'Tổng chi phí thực tế (T1 - T' . count($monthOptions) . '/' . $statisticalYear . ')' : 'Tổng chi phí thực tế (Tháng ' . $selectedMonth . '/' . $statisticalYear . ')' }}
      </div>
      <div class="hero-kpi-value">{{ number_format((float) ($summary->total_actual_costs ?? 0), 0, ',', '.') }} đ</div>
      <div class="hero-kpi-subgrid">
        <div class="hero-sub-box">
          <div class="hero-sub-label">Tổng bù thêm</div>
          <div class="hero-sub-val">+{{ number_format((float) ($summary->total_extra_money ?? 0), 0, ',', '.') }} đ</div>
        </div>
        <div class="hero-sub-box">
          <div class="hero-sub-label">Tổng hoàn lại</div>
          <div class="hero-sub-val">{{ number_format((float) ($summary->total_refund_money ?? 0), 0, ',', '.') }} đ</div>
        </div>
      </div>
    </div>

    <div class="section-title"><span>Thao tác nhanh</span></div>
    <div class="quick-grid">
      <a href="{{ route('account.app.mkt_register') }}" class="quick-item">
        <div class="quick-icon bg-soft-blue"><i class="tio-add-circle"></i></div>
        <span class="quick-text">Đăng ký MKT</span>
      </a>
      <a href="{{ route('account.app.actualcosts') }}" class="quick-item">
        <div class="quick-icon bg-soft-purple"><i class="tio-layers-outlined"></i></div>
        <span class="quick-text">Quản lý MKT</span>
      </a>
      <a href="{{ route('account.app.deposit') }}" class="quick-item">
        <div class="quick-icon bg-soft-green"><i class="tio-credit-card-add"></i></div>
        <span class="quick-text">Nạp tiền</span>
      </a>
      <a href="{{ route('account.app.ns_debt') }}" class="quick-item">
        <div class="quick-icon bg-soft-rose"><i class="tio-receipt-outlined"></i></div>
        <span class="quick-text">Nợ tiền</span>
      </a>
    </div>

    <div class="app-card">
      <div class="app-card-header">
        <h2 class="app-card-title"><i class="tio-chart-bar-4 text-primary mr-1"></i> Chi phí năm {{ $statisticalYear }}</h2>
        <div class="d-flex align-items-center" style="font-size: 10.5px; gap: 8px;">
          <span><i class="fas fa-circle text-primary mr-1" style="font-size: 7px;"></i>Cty</span>
          <span><i class="fas fa-circle text-success mr-1" style="font-size: 7px;"></i>Sale</span>
        </div>
      </div>
      <div style="position: relative; height: 210px;">
        <canvas id="appMonthlyChart"></canvas>
      </div>
    </div>

    <div class="app-card">
      <div class="app-card-header">
        <h2 class="app-card-title"><i class="tio-chart-pie-1 text-primary mr-1"></i> Phân bổ chi phí</h2>
      </div>
      <div class="segmented-tabs">
        <button type="button" class="segmented-btn active" onclick="switchBreakdown('company', this)">Công ty</button>
        <button type="button" class="segmented-btn" onclick="switchBreakdown('project', this)">Dự án</button>
        <button type="button" class="segmented-btn" onclick="switchBreakdown('dept', this)">Phòng</button>
        <button type="button" class="segmented-btn" onclick="switchBreakdown('floor', this)">Sàn</button>
      </div>

      <div class="breakdown-pane active" data-breakdown="company">
        @if($companySummaries->isNotEmpty() && $companyTotalActualCosts > 0)
        <div style="position: relative; height: 150px; margin-bottom: 10px;">
          <canvas id="appCompanyChart"></canvas>
        </div>
        @endif
        @php $companyColors = ['#377dff', '#00c9a7', '#fd7e14', '#de4437', '#8c57ff', '#00d2d3', '#20c997']; @endphp
        @forelse($companySummaries as $idx => $row)
          @php
            $ratio = $companyTotalActualCosts > 0 ? ($row->total_actual_costs / $companyTotalActualCosts) * 100 : 0;
            $color = $companyColors[$idx % count($companyColors)];
          @endphp
          <div class="breakdown-row">
            <div class="breakdown-top">
              <div class="breakdown-name">
                <span class="rounded-circle flex-shrink-0" style="width: 8px; height: 8px; background: {{ $color }};"></span>
                <span class="truncate">{{ $row->company_name }}</span>
              </div>
              <div class="breakdown-amount">{{ number_format((float) $row->total_actual_costs, 0, ',', '.') }} đ</div>
            </div>
            <div class="breakdown-bar-wrap">
              <div class="breakdown-bar-bg"><div class="breakdown-bar-fill" style="width: {{ min(100, $ratio) }}%; background: {{ $color }};"></div></div>
              <span class="breakdown-pct">{{ number_format($ratio, 1, ',', '.') }}%</span>
            </div>
          </div>
        @empty
          <p class="text-muted text-center mb-0 py-3" style="font-size: 12px;">Chưa có dữ liệu.</p>
        @endforelse
      </div>

      <div class="breakdown-pane" data-breakdown="project">
        @forelse($projectSummaries->take(10) as $row)
          @php $ratio = $projectTotalActualCosts > 0 ? ($row->total_actual_costs / $projectTotalActualCosts) * 100 : 0; @endphp
          <div class="breakdown-row">
            <div class="breakdown-top">
              <div class="breakdown-name"><span class="truncate">{{ $row->post_name }}</span></div>
              <div class="breakdown-amount">{{ number_format((float) $row->total_actual_costs, 0, ',', '.') }} đ</div>
            </div>
            <div class="breakdown-bar-wrap">
              <div class="breakdown-bar-bg"><div class="breakdown-bar-fill" style="width: {{ min(100, $ratio) }}%; background: #377dff;"></div></div>
              <span class="breakdown-pct">{{ number_format($ratio, 1, ',', '.') }}%</span>
            </div>
          </div>
        @empty
          <p class="text-muted text-center mb-0 py-3" style="font-size: 12px;">Chưa có dữ liệu.</p>
        @endforelse
      </div>

      <div class="breakdown-pane" data-breakdown="dept">
        @forelse($departmentSummaries->take(10) as $row)
          @php $ratio = $departmentTotalActualCosts > 0 ? ($row->total_actual_costs / $departmentTotalActualCosts) * 100 : 0; @endphp
          <div class="breakdown-row">
            <div class="breakdown-top">
              <div class="breakdown-name"><span class="truncate">{{ $row->department_name }}</span></div>
              <div class="breakdown-amount">{{ number_format((float) $row->total_actual_costs, 0, ',', '.') }} đ</div>
            </div>
            <div class="breakdown-bar-wrap">
              <div class="breakdown-bar-bg"><div class="breakdown-bar-fill" style="width: {{ min(100, $ratio) }}%; background: #8c57ff;"></div></div>
              <span class="breakdown-pct">{{ number_format($ratio, 1, ',', '.') }}%</span>
            </div>
          </div>
        @empty
          <p class="text-muted text-center mb-0 py-3" style="font-size: 12px;">Chưa có dữ liệu.</p>
        @endforelse
      </div>

      <div class="breakdown-pane" data-breakdown="floor">
        @forelse($floorSummaries as $idx => $row)
          @php
            $ratio = $floorTotalActualCosts > 0 ? ($row->total_actual_costs / $floorTotalActualCosts) * 100 : 0;
            $color = $floorColors[$idx % count($floorColors)] ?? '#377dff';
          @endphp
          <div class="breakdown-row">
            <div class="breakdown-top">
              <div class="breakdown-name">
                <span class="rounded-circle flex-shrink-0" style="width: 8px; height: 8px; background: {{ $color }};"></span>
                <span class="truncate">{{ $row->floor_name }}</span>
              </div>
              <div class="breakdown-amount">{{ number_format((float) $row->total_actual_costs, 0, ',', '.') }} đ</div>
            </div>
            <div class="breakdown-bar-wrap">
              <div class="breakdown-bar-bg"><div class="breakdown-bar-fill" style="width: {{ min(100, $ratio) }}%; background: {{ $color }};"></div></div>
              <span class="breakdown-pct">{{ number_format($ratio, 1, ',', '.') }}%</span>
            </div>
          </div>
        @empty
          <p class="text-muted text-center mb-0 py-3" style="font-size: 12px;">Chưa có dữ liệu.</p>
        @endforelse
      </div>
    </div>
  </section>

  <!-- TAB 2: MARKETING -->
  <section class="app-tab-pane {{ $tab === 'marketing' ? 'active' : '' }}" data-tab="marketing" data-title="Marketing">
    <a href="{{ route('account.app.mkt_register') }}" class="app-card d-flex align-items-center justify-content-between text-decoration-none" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff;">
      <div>
        <div style="font-size: 15px; font-weight: 700;">+ Đăng ký Marketing mới</div>
        <div style="font-size: 12px; opacity: 0.9;">Tạo chiến dịch chạy quảng cáo kỳ mới</div>
      </div>
      <i class="tio-chevron-right" style="font-size: 20px;"></i>
    </a>

    <div class="section-title"><span>Quản lý & Chi phí</span></div>
    <div class="app-list-group">
      <a href="{{ route('account.app.actualcosts') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-purple"><i class="tio-layers-outlined"></i></div>
          <div>
            <p class="app-list-title">Quản lý Marketing</p>
            <p class="app-list-desc">Xem chi phí thực tế & trạng thái chiến dịch</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.app.ns_debt') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-rose"><i class="tio-user-outlined"></i></div>
          <div>
            <p class="app-list-title">Danh sách nợ tiền</p>
            <p class="app-list-desc">Theo dõi công nợ quảng cáo chưa tất toán</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="tasks/expense" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-cyan"><i class="tio-chart-bar-1"></i></div>
          <div>
            <p class="app-list-title">Báo cáo chi phí</p>
            <p class="app-list-desc">Chi tiết chi phí theo từng hạng mục</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>

    @if(auth()->check() && in_array((int)auth()->user()->rank, [1], true))
    <div class="section-title"><span>Phê duyệt (Quản lý)</span></div>
    <div class="app-list-group">
      <a href="{{ route('account.app.report') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-blue"><i class="tio-checkmark-circle"></i></div>
          <div>
            <p class="app-list-title">Duyệt Marketing</p>
            <p class="app-list-desc">Phê duyệt đăng ký & điều chỉnh KPI</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="deposits" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-green"><i class="tio-credit-card-outlined"></i></div>
          <div>
            <p class="app-list-title">Duyệt đóng tiền</p>
            <p class="app-list-desc">Xác nhận giao dịch nạp ví</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="withdrawals" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-amber"><i class="tio-money-vs"></i></div>
          <div>
            <p class="app-list-title">Duyệt rút tiền</p>
            <p class="app-list-desc">Xử lý yêu cầu rút số dư</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>
    @endif
  </section>

  <!-- TAB 3: VÍ TIỀN -->
  <section class="app-tab-pane {{ $tab === 'wallet' ? 'active' : '' }}" data-tab="wallet" data-title="Ví tiền">
    <div class="wallet-hero-card">
      <div style="font-size: 12px; opacity: 0.78;">Số dư ví hiện tại</div>
      <div style="font-size: 28px; font-weight: 700; margin: 4px 0 2px;">
        {{ number_format(Auth::user()->wallet?->balance ?? 0, 0, ',', '.') }} đ
      </div>
      <div style="font-size: 11.5px; opacity: 0.72;">
        {{ Auth::user()->yourname }} {{ Auth::user()->employee_code ? '• ' . Auth::user()->employee_code : '' }}
      </div>
      <div class="wallet-actions-row">
        <a href="{{ route('account.app.deposit') }}" class="wallet-action-btn" style="background: #2563eb; color: #fff;">
          <i class="tio-credit-card-add"></i> Nạp tiền
        </a>
        <a href="wallet/withdraw" class="wallet-action-btn" style="background: rgba(255,255,255,0.14); color: #fff;">
          <i class="tio-money-vs"></i> Rút tiền
        </a>
      </div>
    </div>

    <div class="section-title"><span>Giao dịch & Tiện ích ví</span></div>
    <div class="app-list-group">
      <a href="{{ route('account.app.wallet') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-blue"><i class="tio-wallet"></i></div>
          <div>
            <p class="app-list-title">Lịch sử biến động ví</p>
            <p class="app-list-desc">Xem toàn bộ giao dịch thu chi trong ví</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="wallet/deposits" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-green"><i class="tio-history"></i></div>
          <div>
            <p class="app-list-title">Lịch sử nạp tiền</p>
            <p class="app-list-desc">Theo dõi trạng thái lệnh nạp của bạn</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      @if(auth()->check() && in_array((int)auth()->user()->rank, [1], true))
      <a href="wallet/transfer" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-amber"><i class="tio-send"></i></div>
          <div>
            <p class="app-list-title">Chuyển tiền hàng loạt</p>
            <p class="app-list-desc">Phân bổ ngân sách cho nhân sự</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      @endif
    </div>
  </section>

  <!-- TAB 4: TIỆN ÍCH -->
  <section class="app-tab-pane {{ $tab === 'tools' ? 'active' : '' }}" data-tab="tools" data-title="Tiện ích">
    <div class="section-title"><span>Hệ thống & Đào tạo</span></div>
    <div class="app-list-group">
      <a href="opened" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-blue"><i class="tio-book-opened"></i></div>
          <div>
            <p class="app-list-title">Hướng dẫn sử dụng</p>
            <p class="app-list-desc">Quy trình đăng ký & quyết toán MKT</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="learning" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-purple"><i class="tio-education"></i></div>
          <div>
            <p class="app-list-title">Indochine Learning</p>
            <p class="app-list-desc">Cổng đào tạo nội bộ (SSO)</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="izi" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-cyan"><i class="tio-globe"></i></div>
          <div>
            <p class="app-list-title">Cổng IZI</p>
            <p class="app-list-desc">Truy cập nhanh hệ thống IZI</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="invite" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-green"><i class="tio-share"></i></div>
          <div>
            <p class="app-list-title">Thư mời</p>
            <p class="app-list-desc">Tạo và tải thư mời sự kiện</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>

    @if(auth()->check() && ((int)auth()->user()->rank === 1 || (int)auth()->user()->permission <= 2))
    <div class="section-title"><span>Quản trị & Cấu hình</span></div>
    <div class="app-list-group">
      <a href="{{ route('account.users.index') }}" class="app-list-item">
        <div class="app-list-left"><div class="app-list-icon bg-soft-blue"><i class="tio-user-outlined"></i></div><div><p class="app-list-title">Người dùng</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.wallets') }}" class="app-list-item">
        <div class="app-list-left"><div class="app-list-icon bg-soft-green"><i class="tio-wallet"></i></div><div><p class="app-list-title">Quản lý ví tiền</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('task_cost_period.index') }}" class="app-list-item">
        <div class="app-list-left"><div class="app-list-icon bg-soft-purple"><i class="tio-chart-bar-1"></i></div><div><p class="app-list-title">Thống kê kỳ</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('duan.index') }}" class="app-list-item">
        <div class="app-list-left"><div class="app-list-icon bg-soft-amber"><i class="tio-layers-outlined"></i></div><div><p class="app-list-title">Quản lý dự án</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('departments.index') }}" class="app-list-item">
        <div class="app-list-left"><div class="app-list-icon bg-soft-cyan"><i class="tio-group-senior"></i></div><div><p class="app-list-title">Phòng ban</p></div></div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>
    @endif
  </section>

  <!-- TAB 5: TÀI KHOẢN -->
  <section class="app-tab-pane {{ $tab === 'account' ? 'active' : '' }}" data-tab="account" data-title="Tài khoản">
    <div class="app-card d-flex align-items-center" style="gap: 14px;">
      <img src="{{ Auth::user()->avatar }}" alt="" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0;">
      <div class="min-w-0">
        <div style="font-size: 16px; font-weight: 700;">{{ Auth::user()->yourname }}</div>
        <div style="font-size: 12px; color: var(--app-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->email }}</div>
        @if(Auth::user()->employee_code)
          <span class="badge badge-soft-primary mt-1">Mã NV: {{ Auth::user()->employee_code }}</span>
        @endif
      </div>
    </div>

    <div class="app-list-group">
      <a href="{{ route('account.app.profile') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-blue"><i class="tio-user-outlined"></i></div>
          <div>
            <p class="app-list-title">Thông tin cá nhân & Bảo mật</p>
            <p class="app-list-desc">Cập nhật hồ sơ, mật khẩu, email phụ</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('account.dashboard.main') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-slate"><i class="tio-desktop"></i></div>
          <div>
            <p class="app-list-title">Chuyển sang giao diện Web</p>
            <p class="app-list-desc">Mở phiên bản bảng đầy đủ</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
      <a href="{{ route('logout') }}" class="app-list-item">
        <div class="app-list-left">
          <div class="app-list-icon bg-soft-rose"><i class="tio-sign-out"></i></div>
          <div>
            <p class="app-list-title text-danger">Đăng xuất</p>
            <p class="app-list-desc">Thoát tài khoản khỏi thiết bị</p>
          </div>
        </div>
        <i class="tio-chevron-right text-muted"></i>
      </a>
    </div>
  </section>
@endsection

@section('bottom_nav')
  @php $tab = $activeTab ?? 'home'; @endphp
  <button type="button" class="nav-tab-btn {{ $tab === 'home' ? 'active' : '' }}" data-target="home" onclick="switchAppTab('home')">
    <i class="tio-home-vs-1-outlined"></i><span>Tổng quan</span>
  </button>
  <button type="button" class="nav-tab-btn {{ $tab === 'marketing' ? 'active' : '' }}" data-target="marketing" onclick="switchAppTab('marketing')">
    <i class="tio-layers-outlined"></i><span>Marketing</span>
  </button>
  <button type="button" class="nav-tab-btn {{ $tab === 'wallet' ? 'active' : '' }}" data-target="wallet" onclick="switchAppTab('wallet')">
    <i class="tio-wallet-outlined"></i><span>Ví tiền</span>
  </button>
  <button type="button" class="nav-tab-btn {{ $tab === 'tools' ? 'active' : '' }}" data-target="tools" onclick="switchAppTab('tools')">
    <i class="tio-apps"></i><span>Tiện ích</span>
  </button>
  <button type="button" class="nav-tab-btn {{ $tab === 'account' ? 'active' : '' }}" data-target="account" onclick="switchAppTab('account')">
    <i class="tio-user-outlined"></i><span>Tài khoản</span>
  </button>
@endsection

@section('app_js')
<script>
  function switchAppTab(tabName) {
    document.querySelectorAll('.app-tab-pane').forEach(function (pane) {
      var isActive = pane.getAttribute('data-tab') === tabName;
      pane.classList.toggle('active', isActive);
      if (isActive) {
        document.getElementById('appTopTitle').textContent = pane.getAttribute('data-title') || 'Indochine MKT';
      }
    });
    document.querySelectorAll('.nav-tab-btn').forEach(function (btn) {
      btn.classList.toggle('active', btn.getAttribute('data-target') === tabName);
    });
    var bodyEl = document.querySelector('.app-body');
    if (bodyEl) bodyEl.scrollTop = 0;
  }

  function switchBreakdown(key, btnEl) {
    document.querySelectorAll('.segmented-btn').forEach(function (b) { b.classList.remove('active'); });
    btnEl.classList.add('active');
    document.querySelectorAll('.breakdown-pane').forEach(function (p) {
      p.classList.toggle('active', p.getAttribute('data-breakdown') === key);
    });
  }

  $(document).ready(function () {
    var initTab = @json($activeTab ?? 'home');
    if (initTab && initTab !== 'home') {
      switchAppTab(initTab);
    }

    if (typeof Chart === 'undefined') return;
    var monthlyCanvas = document.getElementById('appMonthlyChart');
    if (monthlyCanvas) {
      var chartLabels = @json($chartMonthlyLabels);
      var dataSale = @json($chartMonthlySale);
      var dataCompany = @json($chartMonthlyCompany);
      var selectedMonth = @json($selectedMonth);

      new Chart(monthlyCanvas.getContext('2d'), {
        type: 'bar',
        data: {
          labels: chartLabels,
          datasets: [
            { label: 'Sale trả', data: dataSale, backgroundColor: '#00c9a7', maxBarThickness: 18 },
            { label: 'Công ty chi', data: dataCompany, backgroundColor: '#377dff', maxBarThickness: 18 }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: { display: false },
          scales: {
            xAxes: [{ stacked: true, gridLines: { display: false, drawBorder: false }, ticks: { fontSize: 10, fontColor: '#64748b' } }],
            yAxes: [{
              stacked: true,
              gridLines: { color: '#f1f5f9', drawBorder: false },
              ticks: {
                beginAtZero: true, fontSize: 9.5, fontColor: '#94a3b8',
                callback: function (value) {
                  if (value >= 1e9) return (value / 1e9).toFixed(1) + ' tỷ';
                  if (value >= 1e6) return (value / 1e6).toFixed(0) + ' tr';
                  return Number(value).toLocaleString('vi-VN');
                }
              }
            }]
          },
          tooltips: {
            mode: 'index', intersect: false,
            callbacks: {
              label: function (item, data) { return data.datasets[item.datasetIndex].label + ': ' + Number(item.yLabel || 0).toLocaleString('vi-VN') + ' đ'; }
            }
          },
          onClick: function (evt, elements) {
            if (elements && elements.length > 0) {
              var clickedMonth = elements[0]._index + 1;
              var url = new URL(window.location.href);
              if (parseInt(selectedMonth) === clickedMonth) url.searchParams.delete('month');
              else url.searchParams.set('month', clickedMonth);
              window.location.href = url.toString();
            }
          }
        }
      });
    }

    var companyCanvas = document.getElementById('appCompanyChart');
    if (companyCanvas) {
      new Chart(companyCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: @json($companyChartLabels ?? []),
          datasets: [{ data: @json($companyChartData ?? []), backgroundColor: ['#377dff', '#00c9a7', '#fd7e14', '#de4437', '#8c57ff'], borderWidth: 2, borderColor: '#ffffff' }]
        },
        options: {
          responsive: true, maintainAspectRatio: false, cutoutPercentage: 65, legend: { display: false },
          tooltips: {
            callbacks: {
              label: function (item, data) { return (data.labels[item.index] || '') + ': ' + Number(data.datasets[0].data[item.index] || 0).toLocaleString('vi-VN') + ' đ'; }
            }
          }
        }
      });
    }
  });
</script>
@endsection
