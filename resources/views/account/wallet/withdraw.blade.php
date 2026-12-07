@extends('account.layout.index')

@section('title') Công Ty Cổ Phần Bất Động Sản Indochine @endsection

@section('css')
<style>
  @media (max-width: 767.98px) {
    .withdraw-card .card-body { padding: 12px 14px !important; }
    .withdraw-card .form-group { margin-bottom: 10px !important; }
    .withdraw-card label { font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
    .withdraw-card input.form-control { height: 38px; font-size: 13px; padding: 6px 10px; border-radius: 10px; }
    .withdraw-card textarea.form-control { font-size: 13px; padding: 8px 10px; border-radius: 10px; }
  }
</style>
@endsection

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Account</a></li>
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="wallet">Ví tiền</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rút tiền</li>
                    </ol>
                </nav>
                <h1 class="page-header-title">Rút tiền</h1>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="card mb-3 withdraw-card">
                <div class="card-header d-none d-md-flex">
                    <h2 class="card-header-title h5">Tạo lệnh rút tiền</h2>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="d-flex align-items-center justify-content-between p-2 mb-3 rounded" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px !important;">
                        <div>
                            <div style="font-size: 11px; color: #1e40af; font-weight: 600;">Số dư ví chính</div>
                            <div style="font-size: 16px; color: #1d4ed8; font-weight: 700;">{{ number_format($wallet->balance) }} đ</div>
                        </div>
                        @if((int)$wallet->balance > 0)
                        <button type="button" class="btn btn-xs btn-primary rounded-pill px-3 font-weight-bold" onclick="var el=document.getElementById('amount'); el.value='{{ (int)$wallet->balance }}'; el.dispatchEvent(new Event('input'));">
                            Rút hết
                        </button>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('wallet.withdraw.store') }}">
                        @csrf

                        <div class="form-group">
                            <label>Số tiền rút</label>
                            <input type="text" id="amount" class="form-control font-weight-bold text-primary" inputmode="numeric" autocomplete="off" placeholder="0 ₫" required>
                            <input type="hidden" id="amount_raw" name="amount" value="{{ old('amount') }}">
                        </div>

                        <div class="row" style="margin-left: -4px; margin-right: -4px;">
                            <div class="col-6" style="padding-left: 4px; padding-right: 4px;">
                                <div class="form-group">
                                    <label>Ngân hàng</label>
                                    <input type="text" name="bank_name" class="form-control" placeholder="VD: VPBank" value="{{ old('bank_name') }}" required>
                                </div>
                            </div>
                            <div class="col-6" style="padding-left: 4px; padding-right: 4px;">
                                <div class="form-group">
                                    <label>Số tài khoản</label>
                                    <input type="text" name="bank_account_number" class="form-control" placeholder="Nhập STK" value="{{ old('bank_account_number') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Chủ tài khoản</label>
                            <input type="text" name="bank_account_name" class="form-control" value="{{ old('bank_account_name', $user->yourname) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea name="note" rows="2" class="form-control" placeholder="Ghi chú thêm (nếu có)...">{{ old('note') }}</textarea>
                        </div>

                        <button class="btn btn-primary w-100 font-weight-bold py-2" style="border-radius: 14px; font-size: 14px; background: linear-gradient(135deg, #2563eb, #1d4ed8); border: 0; box-shadow: 0 6px 16px rgba(37,99,235,0.25);">
                            <i class="tio-checkmark-circle mr-1"></i> Tạo lệnh rút tiền
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card bg-transparent-mobile">
                <div class="card-header d-none d-md-flex">
                    <h2 class="card-header-title h5">Lịch sử rút tiền</h2>
                </div>
                <div class="card-body p-0 p-md-3">
                    <div class="d-block d-md-none mt-2">
                        <div class="font-weight-bold text-dark mb-2" style="font-size: 13.5px;">Lịch sử rút tiền</div>
                        @forelse($withdrawals as $item)
                            <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
                                <div class="card-body" style="padding: 10px 12px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-dark" style="font-size: 14px;">{{ number_format($item->amount) }} đ</strong>
                                        @if($item->status === 'pending')
                                            <span class="badge badge-soft-warning rounded-pill" style="font-size: 10.5px;">Chờ xử lý</span>
                                        @elseif($item->status === 'approved')
                                            <span class="badge badge-soft-success rounded-pill" style="font-size: 10.5px;">Đã chuyển tiền</span>
                                        @else
                                            <span class="badge badge-soft-danger rounded-pill" style="font-size: 10.5px;">Từ chối</span>
                                        @endif
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 11.5px;">
                                        {{ $item->bank_name }} • {{ $item->bank_account_number }} ({{ $item->bank_account_name }})
                                    </div>
                                    <div class="d-flex justify-content-between text-muted mt-1 pt-1" style="border-top: 1px solid #f1f5f9; font-size: 11px;">
                                        <span>Mã GD: {{ $item->transaction_code ?? '—' }}</span>
                                        <span>{{ $item->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="card border-0 p-3 text-center text-muted" style="border-radius: 12px; font-size: 12.5px;">Chưa có lệnh rút tiền</div>
                        @endforelse
                    </div>

                    <div class="table-responsive datatable-custom d-none d-md-block">
                        <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ngày tạo</th>
                                    <th>Số tiền</th>
                                    <th>Mã GD</th>
                                    <th>Ngân hàng</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($withdrawals as $item)
                                    <tr>
                                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                        <td><strong>{{ number_format($item->amount) }} đ</strong></td>
                                        <td><span class="badge badge-soft-info">{{ $item->transaction_code ?? '—' }}</span></td>
                                        <td>
                                            <div>{{ $item->bank_name }}</div>
                                            <div class="small text-muted">{{ $item->bank_account_name }} - {{ $item->bank_account_number }}</div>
                                        </td>
                                        <td>
                                            @if($item->status === 'pending')
                                                <span class="badge badge-soft-warning">Chờ xử lý</span>
                                            @elseif($item->status === 'approved')
                                                <span class="badge badge-soft-success">Đã chuyển tiền</span>
                                            @else
                                                <span class="badge badge-soft-danger">Từ chối</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Chưa có lệnh rút tiền</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $withdrawals->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
(function () {
  const displayEl = document.getElementById('amount');
  const rawEl = document.getElementById('amount_raw');
  const max = {{ (int) $wallet->balance }};

  if (!displayEl || !rawEl) return;

  const onlyDigits = (s) => (s || '').replace(/\D+/g, '');
  const formatVND = (n) => (Number(n) || 0).toLocaleString('vi-VN');

  displayEl.value = rawEl.value ? formatVND(rawEl.value) : '';

  function validate(n) {
    if (!n) return 'Vui lòng nhập số tiền';
    if (n < 1) return 'Số tiền phải lớn hơn 0';
    if (n > max) return 'Số tiền rút không được vượt quá số dư ví';
    return '';
  }

  function sync() {
    const digits = onlyDigits(displayEl.value);
    rawEl.value = digits;

    if (!digits) {
      displayEl.value = '';
      displayEl.setCustomValidity('Vui lòng nhập số tiền');
      return;
    }

    const n = parseInt(digits, 10);
    displayEl.value = formatVND(n);

    const message = validate(n);
    displayEl.setCustomValidity(message);
  }

  displayEl.addEventListener('input', sync);
  displayEl.addEventListener('blur', sync);
})();
</script>
@endsection
