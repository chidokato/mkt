<div class="d-block d-md-none p-2">
    @foreach($reports as $r)
    <div class="card mb-2 border-0" data-id="{{ $r->id }}" style="border-radius: 16px; box-shadow: 0 4px 14px rgba(15,23,42,0.05);">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start mb-2" style="gap: 8px;">
                <div>
                    <div class="font-weight-bold text-dark r-name" style="font-size: 14px;">{{ $r->name }}</div>
                    <div class="text-muted r-date" style="font-size: 11.5px;">
                        {{ \Carbon\Carbon::parse($r->time_start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($r->time_end)->format('d/m/Y') }} ({{ $r->days }} ngày)
                    </div>
                </div>
                <label class="toggle-switch toggle-switch-sm mb-0" for="m_checkbox{{ $r->id }}">
                    <input type="checkbox" class="toggle-switch-input active-toggle" id="m_checkbox{{ $r->id }}" data-id="{{ $r->id }}" {{ $r->active ? 'checked' : '' }}>
                    <span class="toggle-switch-label"><span class="toggle-switch-indicator"></span></span>
                </label>
            </div>
            <div class="row mx-0 p-2 rounded mb-2" style="background: #f8fafc;">
                <div class="col-6 px-1">
                    <div class="text-muted" style="font-size: 10.5px;">Tổng tiền (duyệt)</div>
                    <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ number_format((int)$r->expected_costs, 0, ',', '.') }} đ</div>
                </div>
                <div class="col-6 px-1">
                    <div class="text-muted" style="font-size: 10.5px;">Thực tế</div>
                    <div class="font-weight-bold text-primary" style="font-size: 13px;">{{ number_format((int)$r->actual_costs, 0, ',', '.') }} đ</div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                <a class="btn btn-sm btn-success flex-grow-1 font-weight-bold" href="report/{{ $r->id }}" style="border-radius: 10px;">Duyệt MKT</a>
                <a class="btn btn-sm btn-white border edit" style="border-radius: 10px;"><i class="tio-edit"></i></a>
                <a class="btn btn-sm btn-white border del {{ (int) $r->tasks_count > 0 ? 'disabled' : '' }}" data-id="{{ $r->id }}" data-has-tasks="{{ (int) $r->tasks_count > 0 ? 1 : 0 }}" style="border-radius: 10px;"><i class="tio-delete"></i></a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="table-responsive d-none d-md-block">
    <table class="table table-thead-bordered table-nowrap table-align-middle card-table no-footer">
        <thead class="thead-light">
            <tr>
                 
                <th></th>
                <th>Thời gian</th>
                <th>Tổng tiền (duyệt)</th>
                <th>Thực tế</th>
                <th>Số ngày</th>
                <th>Đóng/mở</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $r)
            <tr data-id="{{ $r->id }}">
                <td>
                    <a class="btn btn-sm btn-success" href="report/{{ $r->id }}">Duyệt MKT</a>
                </td>
                <td><strong> <span class="r-date">{{ \Carbon\Carbon::parse($r->time_start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($r->time_end)->format('d/m/Y') }}</span></strong> <br> <small class="r-name">{{ $r->name }}</small> </td>
                <td class="js-expected-cell">
                  
                  <span class="js-expected-text">{{ number_format((int)$r->expected_costs, 0, ',', '.') }}</span>
                  <a href="javascript:void(0)" class="js-refresh-expected" data-id="{{ $r->id }}" title="Cập nhật tổng dự kiến">
                    <i class="tio-refresh"></i>
                  </a>
                </td>

                <td class="js-actual-cell">
                  
                  <span class="js-actual-text">{{ number_format((int)$r->actual_costs, 0, ',', '.') }}</span>
                  <a href="javascript:void(0)" class="js-refresh-actual" data-id="{{ $r->id }}" title="Cập nhật tổng thực tế">
                    <i class="tio-refresh"></i>
                  </a>
                </td>
                <td>{{ $r->days }}</td>
                <td>
                    <label class="toggle-switch toggle-switch-sm" for="checkbox{{ $r->id }}">
                        <input type="checkbox" class="toggle-switch-input active-toggle" id="checkbox{{ $r->id }}" data-id="{{ $r->id }}" {{ $r->active ? 'checked' : '' }}>
                        <span class="toggle-switch-label">
                            <span class="toggle-switch-indicator"></span>
                        </span>
                    </label>
                </td>
                <td>
                    <div class="btn-group" role="group">
                      <a class="btn btn-sm btn-white edit">
                        <i class="tio-edit"></i> Edit
                      </a>
                      <a class="btn btn-sm btn-white del {{ (int) $r->tasks_count > 0 ? 'disabled' : '' }}" data-id="{{ $r->id }}" data-has-tasks="{{ (int) $r->tasks_count > 0 ? 1 : 0 }}" title="{{ (int) $r->tasks_count > 0 ? 'Bao cao da co tac vu, khong the xoa' : 'Xoa bao cao' }}" aria-disabled="{{ (int) $r->tasks_count > 0 ? 'true' : 'false' }}">
                        <i class="tio-delete"></i>
                      </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


