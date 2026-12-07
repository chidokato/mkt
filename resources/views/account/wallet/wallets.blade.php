@extends('account.layout.index')

@section('title') Cong Ty Co Phan Bat Dong San Indochine @endsection

@section('css')
@endsection

@section('body') @endsection

@section('content')
<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm mb-2 mb-sm-0">
                <h1 class="page-header-title">Trang ch&#7911;</h1>
            </div>
        </div>
    </div>

    <div class="row gx-2 gx-lg-3">
        <div class="col-lg-12 mb-3 mb-lg-12">
            <div class="card h-100 bg-transparent-mobile">
                <form method="GET" action="{{ url()->current() }}">
                    <div class="card-header bg-white mb-2 mb-md-0" style="border-radius: 16px;">
                        <div class="row align-items-center flex-grow-1" style="margin-left: -4px; margin-right: -4px;">
                            <div class="col-lg-4 mb-2 mb-lg-0" style="padding: 0 4px;">
                                <input type="text"
                                       name="key"
                                       value="{{ request('key') }}"
                                       class="form-control"
                                       placeholder="Tìm mã nhân viên / tên...">
                            </div>

                            <div class="col-8 col-lg-4 mb-0" style="padding: 0 4px;">
                                <select name="department_id" class="form-control select2">
                                    <option value="">-- Nhóm/Phòng --</option>
                                    {!! $departmentOptions !!}
                                </select>
                            </div>

                            <div class="col-4 col-lg-4 d-flex" style="padding: 0 4px; gap: 6px;">
                                <button class="btn btn-primary flex-fill" style="padding-left: 8px; padding-right: 8px;">Lọc</button>
                                <a href="{{ url()->current() }}" class="btn btn-white border d-inline-flex align-items-center justify-content-center flex-shrink-0" title="Reset" style="width: 38px; padding: 0;">
                                    <i class="tio-refresh text-primary"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Mobile Cards (< 768px) -->
                <div class="d-block d-md-none">
                    @forelse($wallets as $w)
                        <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
                            <div class="card-body" style="padding: 10px 12px;">
                                <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                                    <div class="min-w-0">
                                        <span class="font-weight-bold text-dark" style="font-size: 13.5px;">{{ $w->user?->yourname ?? '---' }}</span>
                                        @if($w->user?->employee_code)
                                            <span class="text-muted" style="font-size: 11px;">• {{ $w->user->employee_code }}</span>
                                        @endif
                                    </div>
                                    <span class="text-muted text-truncate" style="font-size: 11px;">{{ $w->user?->department?->name ?? '---' }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2 pt-2" style="border-top: 1px solid #f1f5f9; font-size: 12px;">
                                    <span>
                                        Số dư: <strong class="text-primary" id="m-balance-{{ $w->id }}">{{ rtrim(rtrim(number_format($w->balance ?? 0, 2, '.', ','), '0'), '.') ?: '0' }}đ</strong>
                                        <a href="javascript:;" class="text-primary ml-1 btn-edit-balance" data-id="{{ $w->id }}" data-val="{{ floatval($w->balance ?? 0) }}"><i class="tio-edit"></i></a>
                                    </span>
                                    <span>
                                        Hold: <strong class="text-danger" id="m-held-{{ $w->id }}">{{ rtrim(rtrim(number_format($w->held_balance ?? 0, 2, '.', ','), '0'), '.') ?: '0' }}đ</strong>
                                        <a href="javascript:;" class="text-primary ml-1 btn-edit-held" data-id="{{ $w->id }}" data-val="{{ floatval($w->held_balance ?? 0) }}"><i class="tio-edit"></i></a>
                                    </span>
                                </div>

                                <div class="d-flex justify-content-end mt-2 pt-2" style="border-top: 1px solid #f1f5f9; gap: 6px;">
                                    <a class="btn btn-xs btn-white border btn-wallet-history flex-fill text-center"
                                       href="javascript:;"
                                       data-wallet-id="{{ $w->id }}"
                                       data-user-name="{{ $w->user?->yourname ?? '---' }}"
                                       data-toggle="modal"
                                       data-target="#editCardModal"
                                       style="border-radius: 8px; padding: 5px 8px;">
                                        <i class="tio-history mr-1"></i> Lịch sử
                                    </a>
                                    <a class="btn btn-xs btn-soft-primary flex-fill text-center"
                                       href="{{ route('wallets.detail', $w->id) }}"
                                       style="border-radius: 8px; padding: 5px 8px;">
                                        <i class="tio-visible-outlined mr-1"></i> Chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 p-4 text-center text-muted" style="border-radius: 14px;">Chưa có dữ liệu</div>
                    @endforelse

                    <div class="mt-2 d-flex justify-content-center">
                        {{ $wallets->onEachSide(1)->links() }}
                    </div>
                </div>

                <div class="table-responsive datatable-custom d-none d-md-block">
                    <table class="table table-lg table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                        <thead class="thead-light">
                            <tr>
                                <th>M&#227; NV</th>
                                <th>Email</th>
                                <th>H&#7885; t&#234;n</th>
                                <th>Ph&#242;ng ban</th>
                                <th>S&#7889; d&#432;</th>
                                <th>Ti&#7873;n Hold</th>
                                <th>L&#7883;ch s&#7917;</th>
                                <th>Chi ti&#7871;t</th>
                                <th>C&#7853;p nh&#7853;t</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($wallets as $w)
                                <tr>
                                    <td>{{ $w->user?->employee_code ?? '---' }}</td>
                                    <td>{{ $w->user?->email ?? '---' }}</td>
                                    <td>{{ $w->user?->yourname ?? '---' }}</td>
                                    <td>{{ $w->user?->department?->name ?? '---' }}</td>
                                    <td>
                                        <span id="balance-{{ $w->id }}">{{ rtrim(rtrim(number_format($w->balance ?? 0, 2, '.', ','), '0'), '.') ?: '0' }}</span> &#8363;
                                        <a href="javascript:;" class="text-primary ml-1 btn-edit-balance" data-id="{{ $w->id }}" data-val="{{ floatval($w->balance ?? 0) }}" title="Sửa Số Dư">
                                            <i class="tio-edit"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span id="held-balance-{{ $w->id }}">{{ rtrim(rtrim(number_format($w->held_balance ?? 0, 2, '.', ','), '0'), '.') ?: '0' }}</span> &#8363;
                                        <a href="javascript:;" class="text-primary ml-1 btn-edit-held" data-id="{{ $w->id }}" data-val="{{ floatval($w->held_balance ?? 0) }}" title="Sửa Tiền Hold">
                                            <i class="tio-edit"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <a class="btn btn-xs btn-white mr-2 btn-wallet-history"
                                           href="javascript:;"
                                           data-wallet-id="{{ $w->id }}"
                                           data-user-name="{{ $w->user?->yourname ?? '---' }}"
                                           data-toggle="modal"
                                           data-target="#editCardModal">
                                            <i class="tio-edit mr-1"></i> L&#7883;ch s&#7917;
                                        </a>
                                    </td>
                                    <td>
                                        <a class="btn btn-xs btn-outline-primary"
                                           href="{{ route('wallets.detail', $w->id) }}">
                                            <i class="tio-visible-outlined mr-1"></i> Chi ti&#7871;t
                                        </a>
                                    </td>
                                    <td>{{ $w->updated_at }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Ch&#432;a c&#243; d&#7919; li&#7879;u</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $wallets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editCardModal" tabindex="-1" role="dialog" aria-labelledby="editCardModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="editCardModalTitle" class="modal-title">L&#7883;ch s&#7917;</h4>

                <button type="button" class="btn btn-icon btn-sm btn-ghost-secondary" data-dismiss="modal" aria-label="Close">
                    <i class="tio-clear tio-lg"></i>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-lg table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <td>Th&#7901;i gian</td>
                            <td>Lo&#7841;i</td>
                            <td>S&#7889; ti&#7873;n</td>
                            <td>Ghi ch&#250;</td>
                        </tr>
                    </thead>
                    <tbody id="wallet-history-body">
                        <tr>
                            <td colspan="4" class="text-center text-muted">&#272;ang t&#7843;i...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editHoldModal" tabindex="-1" role="dialog" aria-labelledby="editHoldModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="editHoldModalTitle" class="modal-title">Cập nhật Tiền Hold</h4>
                <button type="button" class="btn btn-icon btn-sm btn-ghost-secondary" data-dismiss="modal" aria-label="Close">
                    <i class="tio-clear tio-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Số tiền Hold mới</label>
                    <input type="number" id="input-held-balance" class="form-control" placeholder="Nhập số tiền...">
                    <input type="hidden" id="input-held-wallet-id">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="btn-save-held">Lưu lại</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editBalanceModal" tabindex="-1" role="dialog" aria-labelledby="editBalanceModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="editBalanceModalTitle" class="modal-title">Cập nhật Số dư</h4>
                <button type="button" class="btn btn-icon btn-sm btn-ghost-secondary" data-dismiss="modal" aria-label="Close">
                    <i class="tio-clear tio-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Số dư mới</label>
                    <input type="number" id="input-balance" class="form-control" placeholder="Nhập số tiền...">
                    <input type="hidden" id="input-balance-wallet-id">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="btn-save-balance">Lưu lại</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
  $(document).on('click', '.btn-wallet-history', function () {
    const walletId = $(this).data('wallet-id');
    const userName = $(this).data('user-name') || '---';

    $('#editCardModalTitle').html('L&#7883;ch s&#7917; v&#237; - ' + userName);
    $('#wallet-history-body').html('<tr><td colspan="4" class="text-center text-muted">&#272;ang t&#7843;i...</td></tr>');

    let url = @json(route('wallets.histories', ['wallet' => 0]));
    url = url.replace('/0/', '/' + walletId + '/');

    $.ajax({
      url: url,
      method: 'GET',
      dataType: 'json',
      success: function (res) {
        if (!res || !res.ok) {
          $('#wallet-history-body').html('<tr><td colspan="4" class="text-center text-danger">Load th&#7845;t b&#7841;i</td></tr>');
          showToast?.('error', 'Khong tai duoc lich su vi.');
          return;
        }
        $('#wallet-history-body').html(res.html);
      },
      error: function (xhr) {
        $('#wallet-history-body').html('<tr><td colspan="4" class="text-center text-danger">C&#243; l&#7895;i x&#7843;y ra</td></tr>');
        showToast?.('error', 'Co loi khi tai lich su vi.');

        console.log('Status:', xhr.status);
        console.log('Response:', xhr.responseText);
      }
    });
  });

  $(document).on('click', '.btn-edit-held', function () {
    const walletId = $(this).data('id');
    const currentVal = $(this).data('val');
    
    $('#input-held-wallet-id').val(walletId);
    $('#input-held-balance').val(currentVal);
    $('#editHoldModal').modal('show');
  });

  $('#btn-save-held').on('click', function () {
    const walletId = $('#input-held-wallet-id').val();
    const newVal = $('#input-held-balance').val();
    
    if (isNaN(newVal) || newVal === '') {
      showToast && showToast('error', 'Số tiền không hợp lệ.');
      return;
    }
    
    let url = @json(route('wallets.updateHeldBalance', ['wallet' => 0]));
    url = url.replace('/0/', '/' + walletId + '/');
    
    $(this).prop('disabled', true).text('Đang lưu...');
    
    $.ajax({
      url: url,
      method: 'POST',
      data: {
        held_balance: newVal,
        _token: '{{ csrf_token() }}'
      },
      success: function(res) {
         if(res.ok) {
            $('#editHoldModal').modal('hide');
            showToast && showToast('success', res.message);
            setTimeout(() => location.reload(), 500);
         }
      },
      error: function(xhr) {
         $('#btn-save-held').prop('disabled', false).text('Lưu lại');
         showToast && showToast('error', 'Có lỗi xảy ra.');
         console.log(xhr.responseText);
      }
    });
  });

  $(document).on('click', '.btn-edit-balance', function () {
    const walletId = $(this).data('id');
    const currentVal = $(this).data('val');
    
    $('#input-balance-wallet-id').val(walletId);
    $('#input-balance').val(currentVal);
    $('#editBalanceModal').modal('show');
  });

  $('#btn-save-balance').on('click', function () {
    const walletId = $('#input-balance-wallet-id').val();
    const newVal = $('#input-balance').val();
    
    if (isNaN(newVal) || newVal === '') {
      showToast && showToast('error', 'Số tiền không hợp lệ.');
      return;
    }
    
    let url = @json(route('wallets.updateBalance', ['wallet' => 0]));
    url = url.replace('/0/', '/' + walletId + '/');
    
    $(this).prop('disabled', true).text('Đang lưu...');
    
    $.ajax({
      url: url,
      method: 'POST',
      data: {
        balance: newVal,
        _token: '{{ csrf_token() }}'
      },
      success: function(res) {
         if(res.ok) {
            $('#editBalanceModal').modal('hide');
            showToast && showToast('success', res.message);
            setTimeout(() => location.reload(), 500);
         }
      },
      error: function(xhr) {
         $('#btn-save-balance').prop('disabled', false).text('Lưu lại');
         showToast && showToast('error', 'Có lỗi xảy ra.');
         console.log(xhr.responseText);
      }
    });
  });
</script>
@endsection
