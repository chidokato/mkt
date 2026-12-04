

<?php $__env->startSection('css'); ?>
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
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content container-fluid">
  <div class="page-header">
    <div class="row align-items-center">
      <div class="col-sm mb-2 mb-sm-0">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb breadcrumb-no-gutter">
            <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?php echo e(route('account.dashboard.main')); ?>">Account</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e($pageTitle); ?></li>
          </ol>
        </nav>
        <h1 class="page-header-title"><?php echo e($pageTitle); ?></h1>
      </div>
      <div class="col-sm-auto d-flex">
        <button type="button" class="btn btn-success mr-2" data-toggle="modal" data-target="#importKpiModal">
          <i class="tio-upload-on-cloud mr-1"></i> Upload KPI
        </button>
        <a class="btn btn-primary" href="<?php echo e(route('account.users.create')); ?>">
          <i class="tio-add mr-1"></i> Thêm người dùng
        </a>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <form id="userFilterForm" method="GET" action="<?php echo e(route('account.users.index')); ?>">
        <div class="row align-items-end user-filter-row">
          <div class="col-12 col-md-6 mb-2 user-filter-key">
            <input type="text" name="key" value="<?php echo e(request('key')); ?>" class="form-control" placeholder="Mã NV / tên / email / email phụ / số điện thoại">
          </div>
          <div class="col-12 col-md-6 mb-2 user-filter-department">
            <select class="form-control" name="department_id">
              <option value="">Tất cả phòng ban</option>
              <?php echo $departmentOptions; ?>

            </select>
          </div>
          <div class="col-12 col-md-3 mb-2 user-filter-status">
            <select class="form-control" name="status">
              <option value="">Tất cả trạng thái</option>
              <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Đang hoạt động</option>
              <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>Ngừng hoạt động</option>
            </select>
          </div>
          <div class="col-12 col-md-3 mb-2 user-filter-rank">
            <select class="form-control" name="rank">
              <option value="">Tất cả chức vụ</option>
              <option value="1" <?php echo e(request('rank') === '1' ? 'selected' : ''); ?>>Giám đốc</option>
              <option value="2" <?php echo e(request('rank') === '2' ? 'selected' : ''); ?>>Trưởng phòng</option>
              <option value="3" <?php echo e(request('rank') === '3' ? 'selected' : ''); ?>>Nhân viên</option>
            </select>
          </div>
          <div class="col-12 col-md-3 mb-2 user-filter-permission">
            <select class="form-control" name="permission">
              <option value="">Tất cả loại TK</option>
              <option value="1" <?php echo e(request('permission') === '1' ? 'selected' : ''); ?>>SuperAdmin</option>
              <option value="2" <?php echo e(request('permission') === '2' ? 'selected' : ''); ?>>Admin</option>
              <option value="3" <?php echo e(request('permission') === '3' ? 'selected' : ''); ?>>Editor</option>
              <option value="6" <?php echo e(request('permission') === '6' ? 'selected' : ''); ?>>Member</option>
            </select>
          </div>
          <div class="col-12 col-md-3 mb-2 user-filter-mkt">
            <select class="form-control" name="allow_marketing">
              <option value="">Tất cả trạng thái MKT</option>
              <option value="1" <?php echo e(request('allow_marketing') === '1' ? 'selected' : ''); ?>>Đã bật MKT</option>
              <option value="0" <?php echo e(request('allow_marketing') === '0' ? 'selected' : ''); ?>>Chưa bật MKT</option>
            </select>
          </div>
          <div class="col-12 col-md-6 mb-2 user-filter-actions">
            <div class="d-flex flex-wrap">
              <a href="<?php echo e(route('account.users.index')); ?>" id="resetUserFilterBtn" class="btn btn-white mb-2">Reset</a>
            </div>
          </div>
        </div>
      </form>
    </div>

    <div id="usersTableContainer" style="transition: opacity .15s ease;">
      <?php echo $__env->make('account.users._table', ['users' => $users], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
  <!-- Modal Import KPI -->
  <div class="modal fade" id="importKpiModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="<?php echo e(route('account.users.importKpi')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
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
  if (keyInput) {
    keyInput.addEventListener('input', function () {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(function () {
        fetchUsers(buildFilterUrl());
      }, 300);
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
      filterForm.querySelectorAll('input[type="text"]').forEach(function (input) {
        input.value = '';
      });
      filterForm.querySelectorAll('select').forEach(function (select) {
        select.selectedIndex = 0;
      });
      fetchUsers(filterForm.action);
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
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('account.layout.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/users/index.blade.php ENDPATH**/ ?>