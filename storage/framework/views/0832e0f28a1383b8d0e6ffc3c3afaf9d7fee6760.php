

<?php $__env->startSection('title'); ?> Công Ty Cổ Phần Bất Động Sản Indochine <?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="admin_asset/select2/css/select2.min.css">
<style>
  .mkt-register-card {
    border: 1px solid #e7edf5;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }

  .mkt-register-card > .card-header {
    background: #fff;
    border-bottom: 1px solid #eef2f7;
    padding: 1rem 1.25rem;
  }

  body > .select2-container--open {
    width: auto !important;
    z-index: 2150 !important;
  }
  .select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid #dfe7f3 !important;
    border-radius: 8px;
    padding: 7px 10px !important;
  }
  .select2-dropdown {
    border: 1px solid #dfe7f3 !important;
    border-radius: 12px !important;
    box-shadow: 0 14px 32px rgba(18, 38, 63, .12);
    overflow: hidden;
  }
  .select2-results__option {
    padding: 8px 12px;
    font-size: 13.5px;
  }
  .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: #eef4ff !important;
    color: #1f3f6b !important;
  }

  @media (min-width: 768px) {
    #myTable {
      margin-bottom: 0;
    }
    #myTable thead th {
      background: #f8fafc;
      color: #64748b;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      padding: 11px 10px;
      border-top: 0;
      border-bottom: 1px solid #e7edf5;
      white-space: nowrap;
    }
    #myTable tbody tr {
      transition: background-color .15s ease;
      border-bottom: 1px solid #f1f5f9;
    }
    #myTable tbody tr:last-child {
      border-bottom: 0;
    }
    #myTable tbody tr:hover {
      background-color: #f8fbff;
    }
    #myTable tbody td {
      padding: 10px 8px;
      vertical-align: middle;
    }
    #myTable tbody td:first-child {
      padding-left: 14px;
      width: 96px;
    }
    #myTable tbody td:last-child {
      padding-right: 14px;
    }
    #myTable .col-user    { min-width: 170px; }
    #myTable .col-project { min-width: 185px; }
    #myTable .col-channel { min-width: 135px; }
    #myTable .col-cost    { min-width: 155px; }
    #myTable .col-note    { min-width: 180px; }
    #myTable .col-report  { min-width: 165px; }

    #myTable .form-control,
    #myTable .select2-container {
      width: 100% !important;
      text-align: left;
    }
    #myTable .form-control {
      height: 40px;
      border: 1px solid #dfe7f3;
      border-radius: 10px;
      font-size: 13.5px;
      color: #1e293b;
      padding: 6px 12px;
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    #myTable .form-control:focus {
      border-color: #377dff;
      box-shadow: 0 0 0 .2rem rgba(55, 125, 255, .12);
    }
    #myTable .select2-container .select2-selection--single {
      height: 40px !important;
      border: 1px solid #dfe7f3 !important;
      border-radius: 10px !important;
      background: #fff;
      display: flex;
      align-items: center;
      padding: 0 32px 0 12px;
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    #myTable .select2-container--default.select2-container--open .select2-selection--single,
    #myTable .select2-container--default.select2-container--focus .select2-selection--single {
      border-color: #377dff !important;
      box-shadow: 0 0 0 .2rem rgba(55, 125, 255, .12) !important;
    }
    #myTable .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 38px !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
      color: #1e293b;
      font-size: 13.5px;
    }
    #myTable .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 38px !important;
      right: 8px !important;
    }

    #myTable .is-invalid-field .select2-selection--single,
    #myTable .form-control.is-invalid-field {
      border-color: #ef4444 !important;
      box-shadow: 0 0 0 .2rem rgba(239, 68, 68, .15) !important;
    }

    .mkt-row-actions {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .mkt-row-btn {
      width: 36px;
      height: 36px;
      padding: 0;
      border-radius: 9px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      cursor: pointer;
      transition: all .15s ease;
    }
    .mkt-row-btn.dupple {
      background: #eef4ff;
      color: #2563eb;
      border: 1px solid #d4e3ff;
    }
    .mkt-row-btn.dupple:hover {
      background: #dbeafe;
      color: #1d4ed8;
    }
    .mkt-row-btn.del {
      background: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
    }
    .mkt-row-btn.del:hover {
      background: #fee2e2;
      color: #b91c1c;
    }

    .mkt-form-footer-mobile {
      background: #f8fafc;
      border-top: 1px solid #eef2f7;
      padding: 14px 20px;
    }
    .mkt-submit-btn {
      height: 40px;
      padding: 0 20px !important;
      border-radius: 10px !important;
      font-size: 13.5px !important;
      font-weight: 600 !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(0, 201, 167, 0.22);
    }
  }

  @media (max-width: 767.98px) {
    #myTable thead { display: none; }
    #myTable, #myTable tbody { display: block; width: 100%; }
    #myTable tbody tr {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px 10px;
      width: 100%;
      background: #fff;
      border-radius: 16px;
      padding: 12px 14px !important;
      margin-bottom: 10px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    #myTable tbody td {
      display: block;
      width: 100%;
      text-align: left !important;
      padding: 0 !important;
      border: 0 !important;
      grid-column: span 2;
    }
    #myTable tbody td.m-col-half {
      grid-column: span 1;
    }
    #myTable tbody td.m-hide-mobile {
      display: none !important;
    }
    #myTable tbody td[data-label]::before {
      content: attr(data-label);
      display: block;
      font-size: 11.5px;
      font-weight: 600;
      color: #475569;
      margin-bottom: 4px;
    }
    #myTable tbody td:first-child {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 8px !important;
      border-bottom: 1px solid #f1f5f9 !important;
      margin-bottom: 2px;
    }
    #myTable tbody td:first-child::before {
      content: "Chiến dịch đăng ký";
      font-size: 12.5px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0;
    }
    #myTable tbody td .form-control,
    #myTable tbody td select {
      border-radius: 11px;
      min-height: 38px;
      height: 38px;
      font-size: 13px;
      padding: 6px 10px;
    }
    .mkt-form-footer-mobile {
      background: transparent !important;
      border: 0 !important;
      padding: 4px 0 0 !important;
    }
    .mkt-submit-btn {
      width: 100%;
      padding: 12px 16px !important;
      border-radius: 14px !important;
      font-size: 14px !important;
      font-weight: 700 !important;
      background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
      border: 0 !important;
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    }
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('body'); ?>  <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm mb-2 mb-sm-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-no-gutter">
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="./">Account</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Đăng ký marketing</li>
                    </ol>
                </nav>
                <h1 class="page-header-title">Đăng ký marketing</h1>
            </div>
        </div>
    </div>


    <div class="card mb-3 mb-lg-5 bg-transparent-mobile mkt-register-card">
          <!-- Header -->
        <div class="card-header d-none d-md-flex align-items-center justify-content-between">
            <h4 class="card-header-title mb-0">
              <i class="tio-layers-outlined text-primary mr-2"></i>Thêm link marketing
            </h4>
            <button type="button" class="btn btn-sm btn-soft-primary" id="btnAddMktRow" style="border-radius: 9px; font-weight: 600;">
              <i class="tio-add mr-1"></i> Thêm dòng
            </button>
        </div>
          <!-- End Header -->
          <!-- Body -->
        <form action="<?php echo e(route('account.tasksstore')); ?>" method="POST" novalidate>
            <?php echo csrf_field(); ?>
            <input type="hidden" name="" value="">
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered table-nowrap table-text-center table-align-middle card-table custon-table" id="myTable">
                    <thead class="thead-light">
                        <tr>
                            <th>Thao tác</th>
                            <?php if(Auth::user()->rank < 3): ?>
                            <th>Nhân viên</th>
                            <?php endif; ?>
                            <th>Dự án <span class="text-danger">(*)</span></th>
                            <th>Kênh <span class="text-danger">(*)</span></th>
                            <th>Ngân sách/ngày <span class="text-danger">(*)</span></th>
                            <th>Ghi chú</th>
                            <th>Thời gian chạy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="mkt-row-actions" role="group">
                                  <a href="javascript:;" class="mkt-row-btn dupple" title="Nhân bản dòng">
                                    <i class="tio-copy"></i>
                                  </a>
                                  <a href="javascript:;" class="mkt-row-btn del" title="Xóa dòng">
                                    <i class="tio-delete-outlined"></i>
                                  </a>
                                </div>
                              </td>
                            <?php if(Auth::user()->rank < 3): ?>
                            <td data-label="Nhân viên" class="col-user">
                                <select name="user_id[]" required class="form-control select2 user-select">
                                    <option value="">---</option>
                                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option <?php if(Auth::user()->id == $val->id){ echo "selected"; } ?> value="<?php echo e($val->id); ?>" data-department="<?php echo e($val->department_id); ?>">
                                        <?php echo e($val->yourname); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <input type="hidden" name="department_id[]" class="department-id" value="<?php echo e(Auth::user()->department_id); ?>">
                            </td>
                            <?php else: ?>
                            <input type="hidden" name="user_id[]" class="department-id" value="<?php echo e(Auth::user()->id); ?>">
                            <input type="hidden" name="department_id[]" class="department-id" value="<?php echo e(Auth::user()->department_id); ?>">
                            <?php endif; ?>
                            <td data-label="Dự án chạy quảng cáo *" class="col-project">
                                <select name="post_id[]" required class="form-control select2 post-select">
                                    <option value="">-- Chọn dự án --</option>
                                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val->id); ?>" data-rate="<?php echo e($val->rate); ?>">
                                        <?php echo e($val->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>

                            <td data-label="Kênh quảng cáo *" class="m-col-half col-channel">
                                <select name="channel_id[]" required class="form-control select2 channel_id">
                                    <option value="">-- Chọn kênh --</option>
                                    <?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val->id); ?>"><?php echo e($val->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <input type="hidden" name="days[]" class="days" value="">
                            </td>
                            <td data-label="Ngân sách/ngày *" class="m-col-half col-cost">
                                <select name="expected_costs[]" required class="form-control select2">
                                    <option value="">-- Chọn ngân sách --</option>
                                    <?php $__currentLoopData = config('datas.costs'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>">
                                            <?php echo e($label); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td data-label="Ghi chú chiến dịch" class="col-note"><input class="form-control" type="text" name="content[]" placeholder="Hỗ trợ, chạy chung ..."></td>
                            <td data-label="Thời gian chạy" class="m-hide-mobile col-report">
                                <select name="report_id[]" class="form-control select2 report_id" required>
                                    <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val->id); ?>" data-days="<?php echo e($val->days); ?>"><?php echo e($val->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                
                            </td>
                            
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer mkt-form-footer-mobile d-md-flex align-items-center justify-content-between">
                <p class="d-none d-md-block mb-0 text-muted" style="font-size: 13px;">
                  <i class="tio-info-outined text-primary mr-1"></i>
                  Nếu không đăng ký được, thiếu dự án, thiếu trường nhập dữ liệu. Liên hệ ngay <a href="https://zalo.me/0977572947" target="_blank"><strong>Nguyễn Tuấn</strong></a> để được hỗ trợ kỹ thuật
                </p>
                <div class="mb-0">
                  <button type="submit" class="btn btn-sm btn-success mkt-submit-btn"><i class="tio-checkmark-circle mr-1"></i> Gửi đăng ký Marketing</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header" data-select2-id="8">
            <div class="row align-items-center flex-grow-1" data-select2-id="7">
                <div class="col-sm mb-2 mb-sm-0">
                    <h4 class="card-header-title">Danh sách link đăng ký marketing của phòng/sàn</h4>
                </div>
                <!-- <div class="col-sm-auto" data-select2-id="6">
                    <select class="custom-select-sm form-control">
                        <option value="" data-select2-id="3">Online store</option>
                        <option value="in-store" data-select2-id="4">In-store</option>
                    </select>
                </div> -->
            </div>
        </div>
        <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($report->Task->isEmpty()): ?>
        <p>Kỳ này bạn chưa đăng ký dự án nào</p>
        <?php else: ?>
        <?php
            $tasks_all = $report->Task()->where('department_lv2', Auth::user()->department_lv2)->where('user', '!=', Auth::id())->get();
            $tasks = $report->Task()->where('user', Auth::id())->get();
        ?>
        <div class="d-block d-md-none p-2">
            <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card border-0 mb-2" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
                <div class="card-body" style="padding: 9px 12px;">
                    <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                        <div class="font-weight-bold text-dark text-truncate" style="font-size: 13px;"><?php echo e($val->Post?->name); ?></div>
                        <?php if($val->approved): ?>
                            <span class="badge badge-soft-success rounded-pill" style="font-size: 10px;">Đã duyệt</span>
                        <?php else: ?>
                            <span class="badge badge-soft-warning rounded-pill" style="font-size: 10px;">Chờ duyệt</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-muted text-truncate" style="font-size: 11px; margin-top: 2px;">
                        <?php echo e($val->handler?->yourname ?? '-'); ?> • <?php echo e($val->Department->name ?? ''); ?> • <span class="text-primary"><?php echo e($val->Channel?->name); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 pt-1" style="border-top: 1px solid #f1f5f9; font-size: 11.5px;">
                        <span class="text-muted">Hỗ trợ: <strong><?php echo e((float)$val->rate); ?>%</strong></span>
                        <span class="text-muted">Phải nộp: <strong class="text-primary"><?php echo e(number_format(($val->days * $val->expected_costs * (1 - $val->rate/100)), 0, ',', '.')); ?>đ</strong></span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="d-none d-md-block">
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-borderless table-thead-bordered card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>Nhân viên</th>
                            <th>Phòng/Nhóm</th>
                            <th>Dự án</th>
                            <th>Hỗ trợ</th>
                            <th>Kênh</th>
                            <th>Ngân sách</th>
                            <th>Tổng tiền</th>
                            <th>Tiền phải nộp</th>
                            <th>Ghi chú</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="padding16" id="row-<?php echo e($val->id); ?>">
                            <td><?php echo e($val->handler?->yourname ?? '-'); ?></td>
                            <td><?php echo e($val->Department->name); ?></td>
                            <td><?php echo e($val->Post?->name); ?></td>
                            <td><?php echo e((float)$val->rate); ?>%</td>
                            <td><?php echo e($val->Channel?->name); ?></td>
                            <td><?php echo e(number_format($val->expected_costs, 0, ',', '.')); ?></td>
                            <td><?php echo e(number_format(($val->days * $val->expected_costs), 0, ',', '.')); ?></td>
                            <td><?php echo e(number_format(($val->days * $val->expected_costs * (1 - $val->rate/100)), 0, ',', '.')); ?></td>
                            <td>
                                <?php echo e($val->content); ?>

                            </td>
                            <td>
                                <?php if($val->approved): ?>
                                    <span class="badge btn-success">Đã duyệt</span>
                                <?php else: ?>
                                    <span class="badge btn-warning">Chờ duyệt</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?php echo e(route('account.tasks.delete', $val->id)); ?>" method="POST" class="delete-form">
                                  <?php echo csrf_field(); ?>
                                  <button
                                    type="submit"
                                    class="button-none btn-white del-db"
                                    data-id="<?php echo e($val->id); ?>"
                                    data-approved="<?php echo e((int)$val->approved); ?>"
                                    data-paid="<?php echo e((int)$val->paid); ?>"
                                  >
                                    <i class="tio-delete-outlined"></i>
                                  </button>
                                </form>
                              </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $tasks_all; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="padding16" id="row-<?php echo e($val->id); ?>">
                            <td><?php echo e($val->handler?->yourname ?? '-'); ?></td>
                            <td><?php echo e($val->Department->name); ?></td>
                            <td><?php echo e($val->Post?->name); ?></td>
                            <td><?php echo e($val->rate); ?>%</td>
                            <td><?php echo e($val->Channel?->name); ?></td>
                            <td><?php echo e(number_format($val->expected_costs, 0, ',', '.')); ?></td>
                            <td><?php echo e(number_format(($val->days * $val->expected_costs), 0, ',', '.')); ?></td>
                            <td><?php echo e(number_format(($val->days * $val->expected_costs * (1 - $val->rate/100)), 0, ',', '.')); ?></td>
                            <td>
                                  <div class="note" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo e($val->content ?? ''); ?>">
                                    <?php echo e($val->content ?? ''); ?>

                                  </div>
                                </td>
                            <td>
                                <?php if($val->approved): ?>
                                    <span class="badge btn-success">Đã duyệt</span>
                                <?php else: ?>
                                    <span class="badge btn-warning">Chờ duyệt</span>
                                <?php endif; ?>
                            </td>
                            <td></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script src="admin_asset/select2/js/select2.min.js"></script>
<script src="admin_asset/select2/js/select2-searchInputPlaceholder.js"></script>

<script>
    function initMktSelect2($scope) {
        $scope.find('select.select2').select2({
            width: '100%',
            searchInputPlaceholder: 'Tìm kiếm...'
        });
    }

    $(document).ready(function() {
        initMktSelect2($(document));
    });

    $(document).on('click', '.del', function() {
        let row = $(this).closest('tr');
        let totalRows = $('#myTable tr').length; // đếm số hàng

        if (totalRows <= 2) {
            Swal.fire({
                icon: 'error',
                title: 'Không thể xóa!',
                text: 'Bạn phải có ít nhất 1 hàng.',
            });
            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Bạn có chắc muốn xóa?',
            showCancelButton: true,
            confirmButtonText: 'Có',
            cancelButtonText: 'Không'
        }).then(result => {
            if (result.isConfirmed) {
                row.remove();
            }
        });
    });

    $(document).on('click', '#btnAddMktRow', function() {
        $('#myTable tbody tr:last .dupple').trigger('click');
    });

    $(document).on('click', '.dupple', function() {
        let row = $(this).closest('tr');
        let clone = row.clone(false);

        // Xóa hoàn toàn dấu vết Select2 cũ trên bản clone (không dùng clone(true) để tránh đụng instance Select2 của dòng gốc)
        clone.find('.select2-container').remove();
        clone.find('select.select2')
            .removeClass('select2-hidden-accessible')
            .removeAttr('data-select2-id aria-hidden tabindex')
            .removeData('select2')
            .find('option')
            .removeAttr('data-select2-id');

        // Giữ nguyên dữ liệu
        clone.find('select').each(function(i) {
            $(this).val(row.find('select').eq(i).val());
        });

        clone.find('input').each(function(i) {
            $(this).val(row.find('input').eq(i).val());
        });

        // Chèn clone
        row.after(clone);

        // Khởi tạo lại select2 cho clone
        initMktSelect2(clone);
    });


    $(document).on('change input', '#myTable select, #myTable input', function() {
        $(this).removeClass('is-invalid-field');
        $(this).closest('td').removeClass('is-invalid-field');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form[action="<?php echo e(route('account.tasksstore')); ?>"]');

        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Ngăn submit mặc định

            let firstInvalid = null;
            let invalidRowNum = 0;

            $('#myTable tbody tr').each(function(idx) {
                $(this).find('select[required], input[required]').each(function() {
                    const val = $(this).val();
                    const isEmpty = val === null || val === undefined || String(val).trim() === '';
                    if (isEmpty) {
                        $(this).addClass('is-invalid-field');
                        $(this).closest('td').addClass('is-invalid-field');
                        if (!firstInvalid) {
                            firstInvalid = $(this);
                            invalidRowNum = idx + 1;
                        }
                    } else {
                        $(this).removeClass('is-invalid-field');
                        $(this).closest('td').removeClass('is-invalid-field');
                    }
                });
            });

            if (firstInvalid) {
                const fieldLabel = firstInvalid.closest('td').data('label') || 'thông tin bắt buộc';
                Swal.fire({
                    icon: 'warning',
                    title: 'Thiếu thông tin bắt buộc',
                    text: 'Vui lòng chọn "' + String(fieldLabel).replace(/\s*\*$/, '') + '" ở dòng số ' + invalidRowNum + '.',
                    confirmButtonText: 'Đã hiểu'
                }).then(() => {
                    if (firstInvalid.hasClass('select2')) {
                        firstInvalid.select2('open');
                    } else {
                        firstInvalid.focus();
                    }
                });
                return;
            }

            Swal.fire({
                title: 'Xác nhận',
                text: "Bạn đã chắc chắn gửi đăng ký chi phí marketing",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Có, gửi ngay!',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Submit form nếu xác nhận
                }
            });
        });
    });


</script>

<script>
$(document).on('click', '.del-db', function (e) {
  e.preventDefault();

  const btn = $(this);
  const id = btn.data('id');
  const approved = parseInt(btn.data('approved')) === 1;
  const paid = parseInt(btn.data('paid')) === 1; // paid=1 => đã hold tiền (theo bạn nói)

  if (approved) {
    Swal.fire('Không thể xóa!', 'Tác vụ đã được duyệt, không thể xóa.', 'warning');
    return;
  }

  if (paid) {
    Swal.fire('Không thể xóa!', 'Tác vụ đã đóng tiền, không thể xóa.', 'warning');
    return;
  }

  const row = $("#row-" + id);
  const form = btn.closest('form');
  const url = form.attr('action');

  Swal.fire({
    title: 'Bạn có chắc muốn xóa?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Có',
    cancelButtonText: 'Không'
  }).then((result) => {
    if (!result.isConfirmed) return;

    $.ajax({
      url: url,
      type: "POST",
      data: form.serialize(), // gửi _token luôn
      success: function(res) {
        if (res.status) {
          row.fadeOut(300, function() {
            $(this).remove();
            $("#tongduan").text(res.stats.total_project + " dự án");
            $("#tongtien").text(res.stats.total_expected + " đ");
            $("#tongphainop").text(res.stats.total_pay + " đ");
          });
        } else {
          Swal.fire('Lỗi!', res.message ?? 'Xóa thất bại', 'error');
        }
      },
      error: function() {
        Swal.fire('Lỗi!', 'Không thể kết nối server.', 'error');
      }
    });
  });
});
</script>



<script>
    $(document).on('change', '.user-select', function() {
        let departmentId = $(this).find(':selected').data('department');
        $(this).closest('td').find('.department-id').val(departmentId);
    });

</script>

<script>
$(document).on('change', '.channel_id', function () {
    const row = $(this).closest('tr');
    const channelId = parseInt($(this).val());
    let days = 1;

    if ([2, 3, 4].includes(channelId)) {
        const selectedReport = row.find('.report_id').find(':selected');
        const reportDays = parseInt(selectedReport.data('days'));

        if (!Number.isNaN(reportDays)) {
            days = reportDays;
        }
    }

    row.find('.days').val(days);
});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('account.layout.index', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\mkt\resources\views/account/marketing/register.blade.php ENDPATH**/ ?>