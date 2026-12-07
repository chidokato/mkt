@extends('account.layout.index')

@section('css')
<style>
  .user-status-switch {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 20px;
    margin-bottom: 0;
  }

  .user-status-switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .user-status-switch__slider {
    position: absolute;
    inset: 0;
    cursor: pointer;
    background-color: #d9e2ef;
    transition: .2s ease;
    border-radius: 999px;
  }

  .user-status-switch__slider:before {
    position: absolute;
    content: "";
    height: 14px;
    width: 14px;
    left: 3px;
    top: 3px;
    background-color: #fff;
    transition: .2s ease;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(18, 38, 63, .18);
  }

  .user-status-switch input:checked + .user-status-switch__slider {
    background-color: #00c9a7;
  }

  .user-status-switch input:checked + .user-status-switch__slider:before {
    transform: translateX(18px);
  }

  @media (min-width: 992px) {
    .user-filter-row {
      display: grid;
      grid-template-columns: minmax(170px, 1.6fr) minmax(150px, 1.2fr) minmax(130px, 1fr) minmax(130px, 1fr) minmax(130px, 1fr) minmax(130px, 1fr) auto;
      gap: 12px;
      align-items: end;
    }

    .user-filter-row > div {
      max-width: none;
      width: 100%;
      padding-right: 0;
      padding-left: 0;
    }

    .user-filter-row .user-filter-actions .d-flex {
      flex-wrap: nowrap !important;
    }

    .user-filter-row .mb-2 {
      margin-bottom: 0 !important;
    }
  }

  @media (max-width: 767.98px) {
    .user-filter-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      z-index: 1055;
      opacity: 0;
      visibility: hidden;
      transition: opacity .2s ease, visibility .2s ease;
    }
    .user-filter-backdrop.open {
      opacity: 1;
      visibility: visible;
    }
    .user-filter-sheet {
      position: fixed;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 1060 !important;
      background: #fff !important;
      border-radius: 22px 22px 0 0 !important;
      max-height: 84vh;
      overflow-y: auto;
      padding: 16px 16px 26px !important;
      border: 0 !important;
      box-shadow: 0 -12px 36px rgba(15, 23, 42, 0.22);
      transform: translateY(100%);
      visibility: hidden;
      transition: transform .25s cubic-bezier(0.2, 0.8, 0.2, 1), visibility .25s ease;
    }
    .user-filter-sheet.open {
      transform: translateY(0);
      visibility: visible;
    }
    .user-filter-row {
      margin-left: -4px;
      margin-right: -4px;
    }
    .user-filter-row > [class*="col-"] {
      padding-left: 4px;
      padding-right: 4px;
      margin-bottom: 8px !important;
    }
    .user-filter-sheet .form-control {
      height: 38px;
      font-size: 12.5px;
      border-radius: 10px;
    }
  }
</style>
@endsection

@section('content')
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-center">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('account.dashboard.main') }}">Account</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li>
          </ol>
        </nav>
        <h1 class="page-header-title">{{ $pageTitle }}</h1>
      </div>
      <div class="col-sm-auto d-flex">
        <button type="button" class="btn btn-success mr-2" data-toggle="modal" data-target="#importKpiModal">
          <i class="tio-upload-on-cloud mr-1"></i> Upload KPI
        </button>
        <a class="btn btn-primary" href="{{ route('account.users.create') }}">
          <i class="tio-add mr-1"></i> Thêm người dùng
        </a>
      </div>
    </div>
  </div>

  <!-- Mobile Filter Bar (< 768px) -->
  <div class="d-block d-md-none mb-2">
    <div class="d-flex align-items-center mb-2" style="gap: 6px;">
      <div class="position-relative flex-grow-1 min-w-0">
        <input type="text" id="mobileUserKeyInput" value="{{ request('key') }}" class="form-control" placeholder="Tìm mã NV / tên / email..." style="height: 40px; padding-left: 34px; border-radius: 12px; font-size: 13px; border-color: #e2e8f0; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
        <i class="tio-search text-muted position-absolute" style="left: 11px; top: 50%; transform: translateY(-50%); font-size: 15px;"></i>
      </div>
      <button type="button" onclick="openUserFilterSheet()" class="btn btn-white border flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="height: 40px; border-radius: 12px; font-size: 12.5px; font-weight: 600; padding: 0 10px; border-color: #e2e8f0; box-shadow: 0 2px 8px rgba(15,23,42,0.04); white-space: nowrap;">
        <i class="tio-filter-list mr-1 text-primary"></i> Lọc thêm
      </button>
      <button type="button" id="mobileUserResetBtn" title="Tải lại / Reset" class="btn btn-white border flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 12px; padding: 0; border-color: #e2e8f0; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
        <i class="tio-refresh text-primary" style="font-size: 16px;"></i>
      </button>
    </div>

    <div class="d-flex align-items-center" style="gap: 6px;">
      <a class="btn btn-sm btn-primary flex-fill font-weight-bold" href="{{ route('account.users.create') }}" style="border-radius: 10px; font-size: 12px;">
        <i class="tio-add mr-1"></i> Thêm người dùng
      </a>
      <button type="button" class="btn btn-sm btn-soft-success font-weight-bold" data-toggle="modal" data-target="#importKpiModal" style="border-radius: 10px; font-size: 12px;">
        <i class="tio-upload-on-cloud mr-1"></i> Upload KPI
      </button>
    </div>
  </div>

  <div id="userFilterBackdrop" class="user-filter-backdrop d-md-none" onclick="closeUserFilterSheet()"></div>

  <div class="card mb-3 bg-transparent-mobile">
    <div id="userFilterSheet" class="card-header user-filter-sheet">
      <div class="d-flex d-md-none align-items-center justify-content-between mb-3 pb-2 border-bottom">
        <h5 class="mb-0 font-weight-bold" style="font-size: 15px;">Lọc người dùng</h5>
        <button type="button" onclick="closeUserFilterSheet()" class="border-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 50%; background: #f1f5f9; color: #475569;">
          <i class="tio-clear"></i>
        </button>
      </div>
      <form id="userFilterForm" method="GET" action="{{ route('account.users.index') }}">
        <div class="row align-items-end user-filter-row">
          <div class="col-12 col-md-6 mb-2 user-filter-key d-none d-md-block">
            <input type="text" name="key" value="{{ request('key') }}" class="form-control" placeholder="Mã NV / tên / email / email phụ / số điện thoại">
          </div>
          <div class="col-6 col-md-6 mb-2 user-filter-department">
            <select class="form-control" name="department_id">
              <option value="">Tất cả phòng ban</option>
              {!! $departmentOptions !!}
            </select>
          </div>
          <div class="col-6 col-md-3 mb-2 user-filter-status">
            <select class="form-control" name="status">
              <option value="">Tất cả trạng thái</option>
              <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang hoạt động</option>
              <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Ngừng hoạt động</option>
            </select>
          </div>
          <div class="col-6 col-md-3 mb-2 user-filter-rank">
            <select class="form-control" name="rank">
              <option value="">Tất cả chức vụ</option>
              <option value="1" {{ request('rank') === '1' ? 'selected' : '' }}>Giám đốc</option>
              <option value="2" {{ request('rank') === '2' ? 'selected' : '' }}>Trưởng phòng</option>
              <option value="3" {{ request('rank') === '3' ? 'selected' : '' }}>Nhân viên</option>
            </select>
          </div>
          <div class="col-6 col-md-3 mb-2 user-filter-permission">
            <select class="form-control" name="permission">
              <option value="">Tất cả loại TK</option>
              <option value="1" {{ request('permission') === '1' ? 'selected' : '' }}>SuperAdmin</option>
              <option value="2" {{ request('permission') === '2' ? 'selected' : '' }}>Admin</option>
              <option value="3" {{ request('permission') === '3' ? 'selected' : '' }}>Editor</option>
              <option value="6" {{ request('permission') === '6' ? 'selected' : '' }}>Member</option>
            </select>
          </div>
          <div class="col-12 col-md-3 mb-2 user-filter-mkt">
            <select class="form-control" name="allow_marketing">
              <option value="">Tất cả trạng thái MKT</option>
              <option value="1" {{ request('allow_marketing') === '1' ? 'selected' : '' }}>Đã bật MKT</option>
              <option value="0" {{ request('allow_marketing') === '0' ? 'selected' : '' }}>Chưa bật MKT</option>
            </select>
          </div>
          <div class="col-12 col-md-6 mb-2 user-filter-actions">
            <div class="d-flex" style="gap: 8px;">
              <button type="button" onclick="closeUserFilterSheet()" class="btn btn-primary flex-fill d-md-none" style="border-radius: 10px;">Xem kết quả</button>
              <a href="{{ route('account.users.index') }}" id="resetUserFilterBtn" class="btn btn-warning flex-fill mb-md-2" style="border-radius: 10px;">Reset</a>
            </div>
          </div>
        </div>
      </form>
    </div>

    <div id="usersTableContainer" style="transition: opacity .15s ease;">
      @include('account.users._table', ['users' => $users])
    </div>
  </div>
  <!-- Modal Import KPI -->
  <div class="modal fade" id="importKpiModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="{{ route('account.users.importKpi') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Cập nhật KPI hàng loạt</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <i class="tio-clear"></i>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Chọn file Excel (cột 1: Mã NV, cột 2: KPI)</label>
              <input type="file" name="kpi_file" class="form-control-file" accept=".xls,.xlsx" required>
            </div>
            <p class="text-danger mb-0"><small>* Lưu ý: Tất cả KPI hiện tại sẽ bị xóa và cập nhật lại theo file upload mới.</small></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-white" data-dismiss="modal">Đóng</button>
            <button type="submit" class="btn btn-primary">Tải lên</button>
          </div>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection

@section('js')
<script>
(function () {
  const filterForm = document.getElementById('userFilterForm');
  const tableContainer = document.getElementById('usersTableContainer');
  const resetBtn = document.getElementById('resetUserFilterBtn');

  if (!filterForm || !tableContainer) {
    return;
  }

  let debounceTimer = null;
  let activeController = null;

  function buildFilterUrl() {
    const url = new URL(filterForm.action, window.location.origin);
    const formData = new FormData(filterForm);

    for (const [key, value] of formData.entries()) {
      const trimmed = String(value).trim();
      if (trimmed !== '') {
        url.searchParams.set(key, trimmed);
      }
    }

    return url.toString();
  }

  function fetchUsers(targetUrl) {
    if (activeController) {
      activeController.abort();
    }

    activeController = new AbortController();
    tableContainer.style.opacity = '0.55';

    fetch(targetUrl, {
      method: 'GET',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      signal: activeController.signal
    })
      .then(async (response) => {
        const data = await response.json().catch(() => ({}));
        if (!response.ok || typeof data.html !== 'string') {
          throw new Error('Không thể tải danh sách người dùng');
        }

        tableContainer.innerHTML = data.html;
        window.history.replaceState({}, '', targetUrl);
      })
      .catch((error) => {
        if (error.name === 'AbortError') {
          return;
        }
        if (typeof showToast === 'function') {
          showToast('error', error.message || 'Có lỗi xảy ra khi lọc dữ liệu');
        }
      })
      .finally(() => {
        tableContainer.style.opacity = '1';
      });
  }

  const keyInput = filterForm.querySelector('input[name="key"]');
  const mobileKeyInput = document.getElementById('mobileUserKeyInput');
  const mobileResetBtn = document.getElementById('mobileUserResetBtn');

  if (keyInput) {
    keyInput.addEventListener('input', function () {
      if (mobileKeyInput) mobileKeyInput.value = this.value;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(function () {
        fetchUsers(buildFilterUrl());
      }, 300);
    });
  }

  if (mobileKeyInput && keyInput) {
    mobileKeyInput.addEventListener('input', function () {
      keyInput.value = this.value;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(function () {
        fetchUsers(buildFilterUrl());
      }, 300);
    });
  }

  if (mobileResetBtn && resetBtn) {
    mobileResetBtn.addEventListener('click', function () {
      if (mobileKeyInput) mobileKeyInput.value = '';
      resetBtn.click();
    });
  }

  filterForm.querySelectorAll('select').forEach(function (select) {
    select.addEventListener('change', function () {
      clearTimeout(debounceTimer);
      fetchUsers(buildFilterUrl());
    });
  });

  filterForm.addEventListener('submit', function (event) {
    event.preventDefault();
    clearTimeout(debounceTimer);
    fetchUsers(buildFilterUrl());
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', function (event) {
      event.preventDefault();
      clearTimeout(debounceTimer);
      filterForm.reset();
      if (mobileKeyInput) mobileKeyInput.value = '';
      filterForm.querySelectorAll('input[type="text"]').forEach(function (input) {
        input.value = '';
      });
      filterForm.querySelectorAll('select').forEach(function (select) {
        select.selectedIndex = 0;
      });
      fetchUsers(filterForm.action);
      closeUserFilterSheet();
    });
  }

  tableContainer.addEventListener('click', function (event) {
    const pageLink = event.target.closest('.pagination a');
    if (!pageLink) {
      return;
    }
    event.preventDefault();
    fetchUsers(pageLink.href);
  });
})();

document.addEventListener('change', function (event) {
  const toggle = event.target.closest('.js-user-status-toggle');

  if (!toggle) {
    return;
  }

  const nextStatus = toggle.checked ? 'active' : 'inactive';
  fetch(toggle.dataset.url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Accept': 'application/json'
    },
    body: JSON.stringify({ status: nextStatus })
  })
    .then(async (response) => {
      const data = await response.json().catch(() => ({}));

      if (!response.ok || !data.status) {
        throw new Error(data.message || 'Không thể cập nhật trạng thái');
      }

      if (typeof showToast === 'function') {
        showToast('success', data.message || 'Cập nhật trạng thái thành công');
      }
    })
    .catch((error) => {
      toggle.checked = !toggle.checked;

      if (typeof showToast === 'function') {
        showToast('error', error.message || 'Có lỗi xảy ra khi cập nhật');
      } else {
        alert(error.message || 'Có lỗi xảy ra khi cập nhật');
      }
    });
});

document.addEventListener('change', function (event) {
  const toggle = event.target.closest('.js-user-marketing-toggle');

  if (!toggle) {
    return;
  }

  const nextStatus = toggle.checked ? 1 : 0;
  fetch(toggle.dataset.url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Accept': 'application/json'
    },
    body: JSON.stringify({ allow_marketing: nextStatus })
  })
    .then(async (response) => {
      const data = await response.json().catch(() => ({}));

      if (!response.ok || !data.status) {
        throw new Error(data.message || 'Không thể cập nhật quyền đăng ký marketing');
      }

      if (typeof showToast === 'function') {
        showToast('success', data.message || 'Cập nhật quyền đăng ký marketing thành công');
      }
    })
    .catch((error) => {
      toggle.checked = !toggle.checked;

      if (typeof showToast === 'function') {
        showToast('error', error.message || 'Có lỗi xảy ra khi cập nhật');
      } else {
        alert(error.message || 'Có lỗi xảy ra khi cập nhật');
      }
    });
});
function openUserFilterSheet() {
  var bd = document.getElementById('userFilterBackdrop');
  var sh = document.getElementById('userFilterSheet');
  if (bd) bd.classList.add('open');
  if (sh) sh.classList.add('open');
}

function closeUserFilterSheet() {
  var bd = document.getElementById('userFilterBackdrop');
  var sh = document.getElementById('userFilterSheet');
  if (bd) bd.classList.remove('open');
  if (sh) sh.classList.remove('open');
}
</script>
@endsection
