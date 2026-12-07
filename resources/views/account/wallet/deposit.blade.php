@extends('account.layout.index')

@section('title') Cong Ty Co Phan Bat Dong San Indochine @endsection

@section('css')
<style>
  @media (max-width: 767.98px) {
    .deposit-qr-wrap .maqr {
      max-width: 165px !important;
      margin: 0 auto;
    }
    .deposit-qr-wrap .price {
      font-size: 1.35rem !important;
      margin-bottom: 0.75rem !important;
    }
    .deposit-card .card-body {
      padding: 12px 14px !important;
    }
  }
  .unc-upload-box {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 16px 12px;
    border: 2px dashed #3b82f6;
    border-radius: 14px;
    background: #eff6ff;
    color: #1d4ed8;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .unc-upload-box.has-file {
    border-color: #10b981;
    background: #ecfdf5;
    color: #047857;
  }
  .unc-upload-box input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
  }
</style>
@endsection

@section('body') @endsection

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-end">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Account</a></li>
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="wallet">Vi tien</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Nap tien</li>
                    </ol>
                </nav>
                <h1 class="page-header-title">Nap tien</h1>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-3 deposit-card">
                <div class="card-header d-none d-md-flex">
                    <h2 class="card-header-title h5">Nạp tiền</h2>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($activeDeposit)
                        @php
                            $remainSeconds = max(0, now()->diffInSeconds(\Carbon\Carbon::parse($activeDeposit->expires_at), false));
                        @endphp
                        <div class="alert alert-info text-center mb-2" style="padding: 8px 12px; border-radius: 12px; font-size: 12px; line-height: 1.4;">
                            Vui lòng chuyển khoản đúng số tiền và tải ảnh UNC trong
                            <strong id="countdown"
                                data-remain="{{ $remainSeconds }}"
                                data-expire-url="{{ route('wallet.deposit.expire', $activeDeposit->id) }}"
                                style="font-size: 13.5px;"></strong> phút
                        </div>

                        <div class="bankinfo deposit-qr-wrap">
                            <div class="maqr">
                                <img class="w-100 rounded" src="account/img/qr/phamthithuhang.jpg" alt="QR">
                                <div class="text-muted mt-1" style="font-size: 11.5px;">Số tiền cần nạp</div>
                                <div class="price">{{ number_format($activeDeposit->amount) }} đ</div>
                            </div>
                        </div>
                        <div class="bankname">
                            <form method="POST" action="{{ route('wallet.deposit.upload', $activeDeposit->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="p-2 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px !important; font-size: 12px;">
                                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #f1f5f9 !important;">
                                        <span class="text-muted">Ngân hàng</span>
                                        <strong class="text-dark">VP BANK</strong>
                                    </div>
                                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color: #f1f5f9 !important;">
                                        <span class="text-muted">Chủ tài khoản</span>
                                        <strong class="text-dark">PHAM THI THU HANG</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-1">
                                        <span class="text-muted">Số tài khoản</span>
                                        <span class="d-inline-flex align-items-center" style="gap: 6px;">
                                            <strong class="text-primary" id="bankAccNum">20825092002</strong>
                                            <button type="button" class="btn btn-xs btn-soft-primary py-0 px-2" style="border-radius: 6px; font-size: 10.5px;" onclick="navigator.clipboard && navigator.clipboard.writeText('20825092002'); this.textContent='Đã chép';">Copy</button>
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="unc-upload-box mb-0" id="uncUploadBox">
                                        <input type="file" name="proof_image" id="uncFileInput" accept="image/*" required onchange="onUncFileChange(this)">
                                        <i class="tio-cloud-upload mb-1" style="font-size: 26px;"></i>
                                        <div class="font-weight-bold" id="uncUploadTitle" style="font-size: 13.5px;">Tải lên ảnh UNC chuyển khoản</div>
                                        <div id="uncUploadSub" style="font-size: 11px; opacity: 0.85;">Chạm để chọn ảnh từ thiết bị *</div>
                                    </label>
                                </div>
                                <button class="btn btn-primary w-100 font-weight-bold py-2" style="border-radius: 14px; font-size: 14px; background: linear-gradient(135deg, #2563eb, #1d4ed8); border: 0; box-shadow: 0 6px 16px rgba(37,99,235,0.25);">
                                    <i class="tio-checkmark-circle mr-1"></i> Gửi xác nhận nạp tiền
                                </button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('wallet.deposit.create') }}">
                            @csrf
                            <div class="mb-3">
                                <label>So tien can nap</label>
                                <input type="text"
                                    id="amount"
                                    class="form-control"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="0 d"
                                    required>

                                <input type="hidden" id="amount_raw" name="amount">

                                <div class="invalid-feedback">
                                    Số tiền phải >= 10.000 và là bội số của 1.000
                                </div>
                            </div>

                            <div class="d-grid d-md-none mb-3" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                @foreach([500000 => '500.000đ', 1000000 => '1.000.000đ', 2000000 => '2.000.000đ', 5000000 => '5.000.000đ', 10000000 => '10.000.000đ', 20000000 => '20.000.000đ'] as $presetVal => $presetLabel)
                                    <button type="button" class="btn btn-sm btn-white border font-weight-bold py-2" style="border-radius: 12px; font-size: 12px;" onclick="document.getElementById('amount').value='{{ number_format($presetVal, 0, ',', '.') }}'; document.getElementById('amount_raw').value='{{ $presetVal }}'; document.getElementById('amount').dispatchEvent(new Event('input'));">
                                        {{ $presetLabel }}
                                    </button>
                                @endforeach
                            </div>
                            <button class="btn btn-primary w-100 font-weight-bold py-2" style="border-radius: 14px; font-size: 14px; background: linear-gradient(135deg, #2563eb, #1d4ed8); border: 0; box-shadow: 0 6px 16px rgba(37,99,235,0.25);">Tạo lệnh nạp và hiện QR</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6" id="depositHistory">
            <div class="card bg-transparent-mobile">
                <div class="card-header d-none d-md-flex">
                    <h2 class="card-header-title h5">Lịch sử nạp tiền</h2>
                </div>

                <div class="card-body p-0 p-md-3">
                    <!-- Mobile Cards (< 768px) -->
                    <div class="d-block d-md-none mt-2">
                        <div class="font-weight-bold text-dark mb-2" style="font-size: 13.5px;">Lịch sử nạp tiền</div>
                        @forelse($deposits as $d)
                            <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
                                <div class="card-body" style="padding: 10px 12px;">
                                    <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                                        <strong class="text-dark" style="font-size: 14px;">{{ number_format($d->amount) }} đ</strong>
                                        @switch($d->status)
                                            @case('pending_upload')
                                                <span class="badge badge-soft-warning rounded-pill" style="font-size: 10.5px;">Chờ chuyển khoản</span>
                                                @break
                                            @case('pending')
                                                <span class="badge badge-soft-primary rounded-pill" style="font-size: 10.5px;">Chờ duyệt</span>
                                                @break
                                            @case('approved')
                                                <span class="badge badge-soft-success rounded-pill" style="font-size: 10.5px;">Đã duyệt</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge badge-soft-danger rounded-pill" style="font-size: 10.5px;">Từ chối</span>
                                                @break
                                            @case('expired')
                                                <span class="badge badge-soft-secondary rounded-pill" style="font-size: 10.5px;">Hết hạn</span>
                                                @break
                                            @case('canceled')
                                                <span class="badge badge-soft-dark rounded-pill" style="font-size: 10.5px;">Đã hủy</span>
                                                @break
                                            @default
                                                <span class="badge badge-soft-light rounded-pill">-</span>
                                        @endswitch
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1 pt-1" style="border-top: 1px solid #f1f5f9; font-size: 11px;">
                                        <div class="text-muted text-truncate pr-2">
                                            <span class="text-info font-weight-semi-bold">{{ $d->transaction_code ?? '-' }}</span>
                                            • {{ $d->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        @if($d->proof_image)
                                            <button type="button" class="btn btn-xs btn-soft-primary flex-shrink-0 btn-proof-modal" data-src="{{ $d->proof_image_url }}" style="border-radius: 8px; padding: 2px 8px; font-size: 11px;">
                                                Xem UNC
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="card border-0 p-3 text-center text-muted" style="border-radius: 12px; font-size: 12.5px;">Chưa có lệnh nạp tiền</div>
                        @endforelse
                    </div>

                    <div class="table-responsive datatable-custom d-none d-md-block">
                        <table class="table table-lg table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ngay tao</th>
                                    <th>So tien</th>
                                    <th>Ma GD</th>
                                    <th>Image</th>
                                    <th>Trang thai</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($deposits as $d)
                                    <tr>
                                        <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                                        <td><strong>{{ number_format($d->amount) }} d</strong></td>
                                        <td>
                                            <span class="badge badge-soft-info">
                                                {{ $d->transaction_code ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($d->proof_image)
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary btn-proof-modal"
                                                    data-src="{{ $d->proof_image_url }}">
                                                    Xem anh
                                                </button>
                                            @else
                                                <span class="text-muted">Chưa có</span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($d->status)
                                                @case('pending_upload')
                                                    <span class="badge badge-soft-warning">Cho chuyen khoan</span>
                                                    @if($d->expires_at)
                                                        <div class="small text-muted">
                                                            Het han: {{ $d->expires_at->format('H:i d/m') }}
                                                        </div>
                                                    @endif
                                                    @break

                                                @case('pending')
                                                    <span class="badge badge-soft-primary">Cho duyet</span>
                                                    @break

                                                @case('approved')
                                                    <span class="badge badge-soft-success">Da duyet</span>
                                                    @break

                                                @case('rejected')
                                                    <span class="badge badge-soft-danger">Tu choi</span>
                                                    @break

                                                @case('expired')
                                                    <span class="badge badge-soft-secondary">Het han</span>
                                                    @break

                                                @case('canceled')
                                                    <span class="badge badge-soft-dark">Da huy</span>
                                                    @break

                                                @default
                                                    <span class="badge badge-soft-light">-</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Chua co lich su nap tien
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-3">
                            {{ $deposits->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="proofModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Anh UNC</h5>
                <button type="button" class="btn btn-icon btn-sm btn-ghost-secondary" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <i class="tio-clear tio-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="proofModalImg" src="" alt="Anh UNC" class="img-fluid rounded" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
(function () {
  $(document).on('click', '.btn-proof-modal', function () {
    const src = $(this).data('src');
    $('#proofModalImg').attr('src', src);

    const modal = new bootstrap.Modal(document.getElementById('proofModal'));
    modal.show();
  });

  $('#proofModal').on('hidden.bs.modal', function () {
    $('#proofModalImg').attr('src', '');
  });
})();
</script>

<script>
(function () {
  const el = document.getElementById('countdown');
  if (!el) return;

  let remain = Number(el.dataset.remain || 0);

  function pad(n){ return String(n).padStart(2,'0'); }

  function tick(){
    if (remain <= 0) { el.textContent = "00:00"; return; }
    const m = Math.floor(remain / 60);
    const s = remain % 60;
    el.textContent = `${pad(m)}:${pad(s)}`;
    remain--;
  }

  tick();
  setInterval(tick, 1000);
})();
</script>

<script>
(async function () {
  const el = document.getElementById('countdown');
  if (!el) return;

  let remain = Number(el.dataset.remain || 0);
  const expireUrl = el.dataset.expireUrl;

  function pad(n){ return String(n).padStart(2,'0'); }

  async function expireNow() {
    const res = await fetch(expireUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      }
    });

    const json = await res.json();
    console.log('expire response:', json);
    location.reload();
  }

  function tick(){
    if (remain <= 0) {
      el.textContent = "00:00";
      return;
    }
    const m = Math.floor(remain / 60);
    const s = remain % 60;
    el.textContent = `${pad(m)}:${pad(s)}`;
    remain--;
  }

  tick();
  setInterval(tick, 1000);
})();
</script>

<script>
(function () {
  const displayEl = document.getElementById('amount');
  const rawEl     = document.getElementById('amount_raw');

  if (!displayEl || !rawEl) return;

  const MIN  = 10000;
  const STEP = 1000;

  const onlyDigits = (s) => (s || '').replace(/\D+/g, '');
  const formatVND  = (n) => (Number(n) || 0).toLocaleString('vi-VN');

  function setInvalid(msg) {
    displayEl.setCustomValidity(msg || 'Khong hop le');
    displayEl.classList.add('is-invalid');
    displayEl.classList.remove('is-valid');
  }

  function setValid() {
    displayEl.setCustomValidity('');
    displayEl.classList.remove('is-invalid');
    if (displayEl.value.trim() !== '') displayEl.classList.add('is-valid');
  }

  function validate(n) {
    if (!n) return { ok: false, msg: 'Vui long nhap so tien' };
    if (n < MIN) return { ok: false, msg: `So tien phai >= ${formatVND(MIN)} d` };
    if (n % STEP !== 0) return { ok: false, msg: `So tien phai la boi so cua ${formatVND(STEP)} d` };
    return { ok: true, msg: '' };
  }

  function applyFormatKeepCaret() {
    const before = displayEl.value;
    const caret  = displayEl.selectionStart ?? before.length;
    const leftDigitsCount = onlyDigits(before.slice(0, caret)).length;

    const digits = onlyDigits(before);
    if (!digits) {
      displayEl.value = '';
      rawEl.value = '';
      setInvalid('Vui long nhap so tien');
      return;
    }

    const n = parseInt(digits, 10);
    rawEl.value = String(n);

    const formatted = formatVND(n);
    displayEl.value = formatted;

    const v = validate(n);
    if (v.ok) setValid();
    else setInvalid(v.msg);

    let pos = 0, digitSeen = 0;
    while (pos < formatted.length && digitSeen < leftDigitsCount) {
      if (/\d/.test(formatted[pos])) digitSeen++;
      pos++;
    }
    displayEl.setSelectionRange(pos, pos);
  }

  displayEl.addEventListener('input', applyFormatKeepCaret);

  displayEl.addEventListener('keydown', (e) => {
    const allowKeys = ['Backspace','Delete','ArrowLeft','ArrowRight','Home','End','Tab','Enter'];
    if (allowKeys.includes(e.key)) return;
    if (e.ctrlKey || e.metaKey) return;
    if (!/^\d$/.test(e.key)) e.preventDefault();
  });

  displayEl.addEventListener('paste', (e) => {
    e.preventDefault();
    const text = (e.clipboardData || window.clipboardData).getData('text');
    const digits = onlyDigits(text);
    if (!digits) return;
    displayEl.value = digits;
    applyFormatKeepCaret();
  });

  displayEl.addEventListener('blur', () => {
    const digits = onlyDigits(displayEl.value);
    if (!digits) return;

    let n = parseInt(digits, 10);
    n = Math.round(n / STEP) * STEP;

    rawEl.value = String(n);
    displayEl.value = formatVND(n);

    const v = validate(n);
    if (v.ok) setValid();
    else setInvalid(v.msg);
  });

  setInvalid('Vui long nhap so tien');
})();
</script>

<script>
$(document).on('change', '.js-ajax-upload-proof', async function() {
    const file = this.files[0];
    if (!file) return;

    const url = this.dataset.url;
    const formData = new FormData();
    formData.append('proof_image', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    // Disable the input during upload to prevent multiple uploads
    this.disabled = true;
    const label = $(this).prev('label');
    const originalText = label.text();
    label.text('Đang tải...');

    try {
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        });
        
        const data = await res.json().catch(() => ({}));

        if (!res.ok || !data.status) {
            throw new Error(data.message || 'Có lỗi xảy ra khi tải lên ảnh UNC');
        }

        if (typeof showToast === 'function') {
            showToast('success', data.message || 'Tải lên thành công');
        } else {
            alert(data.message || 'Tải lên thành công');
        }
        
        // Reload to show the updated status
        location.reload();
    } catch (e) {
        if (typeof showToast === 'function') {
            showToast('error', e.message);
        } else {
            alert(e.message);
        }
        this.value = ''; // Reset input
        this.disabled = false;
        label.text(originalText);
    }
});

function onUncFileChange(input) {
    var box = document.getElementById('uncUploadBox');
    var title = document.getElementById('uncUploadTitle');
    var sub = document.getElementById('uncUploadSub');
    if (input.files && input.files[0]) {
        box.classList.add('has-file');
        title.textContent = 'Đã chọn ảnh UNC';
        sub.textContent = input.files[0].name;
    } else {
        box.classList.remove('has-file');
        title.textContent = 'Tải lên ảnh UNC chuyển khoản';
        sub.textContent = 'Chạm để chọn ảnh từ thiết bị *';
    }
}
</script>
@endsection
