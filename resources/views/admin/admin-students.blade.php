@extends('admin.layouts.app')

@section('title', 'Students - Schoolwala')

@section('content')

<style>
  /* Table styling */
  .table-students th {
    font-size: 0.78rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    white-space: nowrap;
    vertical-align: middle;
  }
  .table-students td {
    vertical-align: middle;
    font-size: 0.88rem;
  }
  /* Clean Bootstrap 5 pagination */
  .pagination-container .pagination {
    margin: 0;
    gap: 4px;
    display: flex;
    align-items: center;
  }
  .pagination-container .page-item .page-link {
    border-radius: 6px !important;
    padding: 6px 12px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #566a7f;
    border: 1px solid #d9dee3;
    line-height: 1.2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .pagination-container .page-item.active .page-link {
    background-color: #696cff !important;
    border-color: #696cff !important;
    color: #ffffff !important;
  }
  .pagination-container .page-item.disabled .page-link {
    color: #b4bdc6;
    background-color: #f5f5f9;
    border-color: #e4e6ea;
  }
  .pagination-container svg {
    display: none !important;
  }
</style>

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Students !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> students
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addStudentToggleForm"
              aria-expanded="false"
              aria-controls="addStudentToggleForm">
              <i class="bx bx-plus me-1"></i> Add Student
            </button>
          </div>
        </div>

        <!-- Student Search Filter -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-students') }}" method="GET">
            <div class="row g-2 align-items-end">
              <!-- Choose Board -->
              <div class="col-md-2 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm board-filter-select" data-target-class="#class_id">
                  <option value="">All Boards</option>
                  @foreach($boards as $board)
                  <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                    {{ $board->name }}
                  </option>
                  @endforeach
                  <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                </select>
              </div>

              <!-- Choose Class -->
              <div class="col-md-2 col-sm-6">
                <label for="class_id" class="form-label small mb-1 fw-bold">Class</label>
                <select name="class_id" id="class_id" class="form-select form-select-sm">
                  <option value="">All Classes</option>
                  @foreach($classes as $class)
                  <option
                    value="{{ $class->id }}"
                    data-board-id="{{ $class->board_id ?? 'none' }}"
                    {{ (isset($classId) && $classId == $class->id) || request('class_id') == $class->id ? 'selected' : '' }}>
                    {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Payment Status Filter -->
              <div class="col-md-2 col-sm-6">
                <label for="payment_status" class="form-label small mb-1 fw-bold">Payment Status</label>
                <select name="payment_status" id="payment_status" class="form-select form-select-sm">
                  <option value="">All Status</option>
                  <option value="active" {{ request('payment_status') == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="expired" {{ request('payment_status') == 'expired' ? 'selected' : '' }}>Expired</option>
                  <option value="not_subscribed" {{ request('payment_status') == 'not_subscribed' ? 'selected' : '' }}>Not Subscribed</option>
                  <option value="waiver" {{ request('payment_status') == 'waiver' ? 'selected' : '' }}>Waiver</option>
                </select>
              </div>

              <!-- Search Input -->
              <div class="col-md-2 col-sm-6">
                <label for="search" class="form-label small mb-1 fw-bold">Search</label>
                <input type="text" name="search" id="search" class="form-control form-control-sm" placeholder="Name, ID, mobile, email..." value="{{ request('search') }}">
              </div>

              <!-- Rows Per Page Filter -->
              <div class="col-md-2 col-sm-6">
                <label for="per_page" class="form-label small mb-1 fw-bold">Rows Per Page</label>
                <select name="per_page" id="per_page" class="form-select form-select-sm">
                  <option value="10" {{ request('per_page', $perPage ?? 10) == 10 ? 'selected' : '' }}>10 rows</option>
                  <option value="25" {{ request('per_page', $perPage ?? 10) == 25 ? 'selected' : '' }}>25 rows</option>
                  <option value="50" {{ request('per_page', $perPage ?? 10) == 50 ? 'selected' : '' }}>50 rows</option>
                  <option value="100" {{ request('per_page', $perPage ?? 10) == 100 ? 'selected' : '' }}>100 rows</option>
                </select>
              </div>

              <!-- Actions: Search & Reset -->
              <div class="col-md-2 col-sm-12 d-flex align-items-end gap-1 mt-auto pt-sm-0 pt-2">
                <button class="btn btn-sm btn-primary w-100" type="submit">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-students') }}" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="bx bx-reset me-1"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Toggle Add Student Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addStudentToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Add New Student
                </h6>
                <form method="POST" action="{{ route('admin.admin-students.add') }}">
                  @csrf
                  <div class="row g-3">
                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Student Type <span class="text-danger">*</span></label>
                      <select name="type" class="form-select form-select-sm" required>
                        <option value="regular" {{ old('type') == 'regular' ? 'selected' : '' }}>Regular</option>
                        <option value="waiver" {{ old('type') == 'waiver' ? 'selected' : '' }}>Waiver</option>
                      </select>
                    </div>

                    <div class="col-md-3">
                      <label for="add_board_id" class="form-label small mb-1 fw-bold">Choose Board</label>
                      <select id="add_board_id" class="form-select form-select-sm board-dependent-select" data-target-class="#add_class_id">
                        <option value="">-- All / Select Board --</option>
                        @foreach($boards as $board)
                        <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                          {{ $board->name }}
                        </option>
                        @endforeach
                        <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                      </select>
                    </div>

                    <div class="col-md-3">
                      <label for="add_class_id" class="form-label small mb-1 fw-bold">Choose Class <span class="text-danger">*</span></label>
                      <select name="class_id" id="add_class_id" class="form-select form-select-sm" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                        <option
                          value="{{ $class->id }}"
                          data-board-id="{{ $class->board_id ?? 'none' }}"
                          {{ (old('class_id', request('class_id')) == $class->id) ? 'selected' : '' }}>
                          {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                        </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Student's Age <span class="text-danger">*</span></label>
                      <input type="text" name="age" class="form-control form-control-sm" value="{{ old('age') }}" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Student's Name <span class="text-danger">*</span></label>
                      <input type="text" name="student_name" class="form-control form-control-sm" value="{{ old('student_name') }}" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Parent's Name <span class="text-danger">*</span></label>
                      <input type="text" name="parent_name" class="form-control form-control-sm" value="{{ old('parent_name') }}" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Email ID <span class="text-danger">*</span></label>
                      <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label small mb-1 fw-bold">Mobile <span class="text-danger">*</span></label>
                      <input type="text" name="mobile" class="form-control form-control-sm" value="{{ old('mobile') }}" required />
                    </div>

                    <div class="col-md-4">
                      <label class="form-label small mb-1 fw-bold">Password <span class="text-danger">*</span></label>
                      <input type="password" name="password" class="form-control form-control-sm" required />
                    </div>

                    <div class="col-md-4">
                      <label class="form-label small mb-1 fw-bold">Confirm Password <span class="text-danger">*</span></label>
                      <input type="password" name="password_confirmation" class="form-control form-control-sm" required />
                    </div>

                    <div class="col-md-4 d-flex align-items-end justify-content-end gap-2">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addStudentToggleForm">
                        Close
                      </button>
                      <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bx bx-save me-1"></i> Save Student
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-12">
          <div class="table-responsive">
            <table class="table table-hover table-bordered table-students align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width: 45px;" class="text-center">SL</th>
                  <th style="width: 130px;">Student ID</th>
                  <th style="min-width: 200px;">Student Details</th>
                  <th style="width: 90px;" class="text-center">Class</th>
                  <th style="min-width: 170px;">Email / Mobile</th>
                  <th style="width: 130px;" class="text-center">Payment Status</th>
                  <th style="width: 160px;" class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse ($students as $student)
                <tr>
                  <td class="text-center">
                    <strong>{{ $students->firstItem() ? ($students->firstItem() + $loop->index) : $loop->iteration }}</strong>
                  </td>

                  <td>
                    <span class="badge bg-label-danger text-nowrap">{{ $student->student_id }}</span>
                    @if($student->groundPartner)
                      <div class="mt-1">
                        <a href="{{ route('admin.admin-ground-partner.view', $student->groundPartner->id) }}" class="badge bg-label-info text-nowrap" title="Referred by GP: {{ $student->groundPartner->name }}">
                          <i class="bx bx-barcode me-1"></i>{{ $student->groundPartner->code }}
                        </a>
                      </div>
                    @endif
                  </td>

                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2 flex-shrink-0">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                          {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                        </span>
                      </div>
                      <div>
                        <div class="fw-bold text-dark text-nowrap">{{ $student->student_name }}</div>
                        <div class="small text-muted d-flex align-items-center gap-2 flex-wrap">
                          <span><i class="bx bx-user me-1"></i>Parent: {{ $student->parent_name ?? 'N/A' }}</span>
                          <span><i class="bx bx-calendar me-1"></i>Age: {{ $student->age }} yrs</span>
                          <span class="badge bg-label-{{ $student->type === 'waiver' ? 'info' : 'secondary' }} py-0 px-1">{{ ucfirst($student->type) }}</span>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td class="text-center">
                    <span class="badge bg-label-warning text-nowrap">{{ $student->classes->name ?? '-' }}</span>
                    @if($student->classes && $student->classes->board)
                      <div class="mt-1">
                        <span class="badge bg-label-info text-nowrap">{{ $student->classes->board->name }}</span>
                      </div>
                    @endif
                  </td>

                  <td>
                    <div class="small">
                      <div class="text-nowrap mb-1">
                        <i class="bx bx-envelope text-muted me-1"></i>{{ $student->email }}
                      </div>
                      <div class="text-nowrap">
                        <i class="bx bx-phone text-muted me-1"></i>{{ $student->mobile }}
                      </div>
                    </div>
                  </td>

                  <!-- Payment Status -->
                  <td class="text-center">
                    @php
                      $payStatus = $student->payment_status;
                    @endphp
                    @if($payStatus === 'Active')
                      <span class="badge bg-success text-nowrap px-3 py-2">Active</span>
                    @elseif($payStatus === 'Expired')
                      <span class="badge bg-danger text-nowrap px-3 py-2">Expired</span>
                    @elseif($payStatus === 'Waiver')
                      <span class="badge bg-info text-nowrap px-3 py-2">Waiver</span>
                    @else
                      <span class="badge bg-warning text-nowrap px-3 py-2">Not Subscribed</span>
                    @endif
                  </td>

                  <!-- Actions (Single Line, Just Icons, Waiver Text Only) -->
                  <td class="text-center">
                    <div class="d-flex align-items-center justify-content-center gap-1 flex-nowrap">
                      <!-- View Payments (Icon Only) -->
                      <a href="{{ route('admin.admin-student.payments', $student->id) }}"
                        class="btn btn-sm btn-icon btn-primary"
                        data-bs-toggle="tooltip"
                        title="View Payments">
                        <i class="bx bx-show"></i>
                      </a>

                      <!-- Edit (Icon Only) -->
                      <button
                        type="button"
                        class="btn btn-sm btn-icon btn-warning"
                        data-bs-toggle="modal"
                        data-bs-target="#backDropModalEditClass{{ $student->id }}"
                        title="Edit Student">
                        <i class="bx bx-edit-alt"></i>
                      </button>

                      <!-- Delete (Icon Only) -->
                      <button
                        type="button"
                        class="btn btn-sm btn-icon btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#backDropModalDeleteClass{{ $student->id }}"
                        title="Delete Student">
                        <i class="bx bx-trash"></i>
                      </button>

                      <!-- Waiver (Waiver Text Only) -->
                      @if($student->type == 'regular')
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-info px-2"
                        data-bs-toggle="modal"
                        data-bs-target="#backDropModalTypeChange{{ $student->id }}"
                        title="Convert to Waiver"
                        style="font-size: 0.78rem; font-weight: 600; line-height: 1.6;">
                        Waiver
                      </button>
                      @else
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary px-2"
                        data-bs-toggle="modal"
                        data-bs-target="#backDropModalTypeChangeRegular{{ $student->id }}"
                        title="Convert to Regular"
                        style="font-size: 0.78rem; font-weight: 600; line-height: 1.6;">
                        Regular
                      </button>
                      @endif
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center py-4">
                    <div class="text-muted">
                      <i class="bx bx-user-x fs-1 d-block mb-1"></i>
                      No students found matching your criteria.
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="card-footer d-flex justify-content-between align-items-center flex-wrap pt-3 pb-3 border-top">
            <div class="text-muted small mb-2 mb-sm-0">
              Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
            </div>
            <div class="pagination-container">
              {{ $students->links('pagination::bootstrap-5') }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Student Modal -->
@foreach ($students as $student)
<div class="modal fade" id="backDropModalEditClass{{ $student->id }}" data-bs-backdrop="static" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-students.edit', $student->id) }}">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title">Edit Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        {{-- TYPE --}}
        <div class="row">
          <div class="col mb-3">
            <label class="form-label">Choose Student Type</label>
            <select name="type" class="form-select">
              <option value="regular" {{ $student->type == 'regular' ? 'selected' : '' }}>Regular</option>
              <option value="waiver" {{ $student->type == 'waiver' ? 'selected' : '' }}>Waiver</option>
            </select>
          </div>
        </div>

        {{-- PARENT + STUDENT NAME --}}
        <div class="row">
          <div class="col mb-3">
            <label class="form-label">Parent's Name</label>
            <input type="text" name="parent_name" class="form-control" value="{{ old('parent_name', $student->parent_name) }}" />
          </div>
          <div class="col mb-3">
            <label class="form-label">Student's Name</label>
            <input type="text" name="student_name" class="form-control" value="{{ old('student_name', $student->student_name) }}" />
          </div>
        </div>

        {{-- EMAIL + MOBILE --}}
        <div class="row">
          <div class="col mb-3">
            <label class="form-label">Email ID</label>
            <input type="text" name="email" class="form-control" value="{{ old('email', $student->email) }}" />
          </div>
          <div class="col mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $student->mobile) }}" />
          </div>
        </div>

        {{-- AGE + BOARD + CLASS --}}
        @php
          $selectedBoardId = $student->classes ? ($student->classes->board_id ?? 'none') : '';
        @endphp
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Student's Age</label>
            <input type="text" name="age" class="form-control" value="{{ old('age', $student->age) }}" />
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Choose Board</label>
            <select id="edit_board_id_{{ $student->id }}" class="form-select board-dependent-select" data-target-class="#edit_class_id_{{ $student->id }}">
              <option value="">-- All / Select Board --</option>
              @foreach($boards as $board)
              <option value="{{ $board->id }}" {{ $selectedBoardId == $board->id ? 'selected' : '' }}>{{ $board->name }}</option>
              @endforeach
              <option value="none" {{ $selectedBoardId === 'none' ? 'selected' : '' }}>No Board</option>
            </select>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Choose Class</label>
            <select name="class_id" id="edit_class_id_{{ $student->id }}" class="form-select">
              <option value="">-- Select Class --</option>
              @foreach($classes as $class)
              <option
                value="{{ $class->id }}"
                data-board-id="{{ $class->board_id ?? 'none' }}"
                {{ $student->class_id == $class->id ? 'selected' : '' }}>
                {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- PASSWORD --}}
        <div class="row">
          <div class="col mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current" />
          </div>
          <div class="col mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" />
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endforeach


<!-- Delete Student Modal -->
@foreach ($students as $student)
<div
  class="modal fade"
  id="backDropModalDeleteClass{{ $student->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-students.delete', $student->id)}}">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete Student
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            <p>
              Are you sure you want to delete this student
              <span class="text-danger">{{ $student->student_id }}</span>?
            </p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-outline-secondary"
          data-bs-dismiss="modal">
          Close
        </button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>
@endforeach


<!-- Student Type Change into Waiver Modal -->
@foreach ($students as $student)
<div
  class="modal fade"
  id="backDropModalTypeChange{{ $student->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-students.type-waiver', $student->id)}}">
      @csrf

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Change Type of Student
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            <p>
              Are you sure you want to change the type of this student
              <span class="text-danger">{{ $student->student_id }}</span>?
            </p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-outline-secondary"
          data-bs-dismiss="modal">
          Close
        </button>
        <button type="submit" class="btn btn-danger">Yes, Convert to Waiver</button>
      </div>
    </form>
  </div>
</div>
@endforeach

<!-- Student Type Change into Regular Modal -->
@foreach ($students as $student)
<div
  class="modal fade"
  id="backDropModalTypeChangeRegular{{ $student->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-students.type-regular', $student->id)}}">
      @csrf

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Change Type of Student
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            <p>
              Are you sure you want to change the type of this student
              <span class="text-danger">{{ $student->student_id }}</span>?
            </p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-outline-secondary"
          data-bs-dismiss="modal">
          Close
        </button>
        <button type="submit" class="btn btn-danger">Yes, Convert to Regular</button>
      </div>
    </form>
  </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
  function filterClassesByBoard(boardSelect) {
    const targetSelector = boardSelect.getAttribute('data-target-class');
    const classSelect = document.querySelector(targetSelector);
    if (!classSelect) return;

    const selectedBoard = boardSelect.value;
    const options = Array.from(classSelect.querySelectorAll('option[data-board-id]'));

    options.forEach(function (opt) {
      const optBoard = opt.getAttribute('data-board-id');
      const match = !selectedBoard || optBoard === selectedBoard;
      opt.hidden = !match;
      opt.disabled = !match;
    });

    const currentSelected = classSelect.options[classSelect.selectedIndex];
    if (currentSelected && currentSelected.hasAttribute('data-board-id') && currentSelected.disabled) {
      classSelect.value = '';
    }
  }

  document.querySelectorAll('.board-filter-select, .board-dependent-select').forEach(function (boardSelect) {
    filterClassesByBoard(boardSelect);
    boardSelect.addEventListener('change', function () {
      filterClassesByBoard(this);
    });
  });
});
</script>

@endsection