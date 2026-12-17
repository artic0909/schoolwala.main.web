@extends('admin.layouts.app')

@section('title', 'Tuition Fees - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Tuition Fees !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> tuitions
              fees
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addFeesToggleForm"
              aria-expanded="false"
              aria-controls="addFeesToggleForm">
              <i class="bx bx-plus me-1"></i> Add Tuition Fees
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-tuition-fees') }}" method="GET">
            <div class="row g-2 align-items-end">
              <div class="col-md-3 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm board-filter-select" data-target-class="#filter_class_id">
                  <option value="">All Boards</option>
                  @foreach($boards as $board)
                  <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                    {{ $board->name }}
                  </option>
                  @endforeach
                  <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                </select>
              </div>

              <div class="col-md-3 col-sm-6">
                <label for="filter_class_id" class="form-label small mb-1 fw-bold">Class</label>
                <select name="class_id" id="filter_class_id" class="form-select form-select-sm">
                  <option value="">All Classes</option>
                  @foreach($classes as $class)
                  <option
                    value="{{ $class->id }}"
                    data-board-id="{{ $class->board_id ?? 'none' }}"
                    {{ request('class_id') == $class->id ? 'selected' : '' }}>
                    {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                  </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-3 col-sm-6">
                <label for="filter_search" class="form-label small mb-1 fw-bold">Search</label>
                <input
                  type="text"
                  name="search"
                  id="filter_search"
                  class="form-control form-control-sm"
                  placeholder="Class, board, amount..."
                  value="{{ request('search') }}">
              </div>

              <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-tuition-fees') }}" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="bx bx-reset me-1"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Toggle Add Tuition Fees Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addFeesToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Add New Tuition Fees
                </h6>
                <form action="{{ route('admin.admin-tuition-fees.add') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="row g-3 align-items-end">
                    <div class="col-md-4">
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

                    <div class="col-md-4">
                      <label for="add_class_id" class="form-label small mb-1 fw-bold">Choose Class <span class="text-danger">*</span></label>
                      <select name="class_id" id="add_class_id" class="form-select form-select-sm" required>
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $class)
                        <option
                          value="{{ $class->id }}"
                          data-board-id="{{ $class->board_id ?? 'none' }}"
                          {{ request('class_id') == $class->id ? 'selected' : '' }}>
                          {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                        </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="amountAdd" class="form-label small mb-1 fw-bold">Fees Amount <span class="text-danger">*</span></label>
                      <input type="number" name="amount" id="amountAdd" class="form-control form-control-sm" placeholder="e.g., 199" required />
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addFeesToggleForm">
                        Close
                      </button>
                      <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bx bx-save me-1"></i> Save Fees
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-12">
          <div class="table-responsive text-nowrap">
            <table class="table table-hover table-bordered align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>SL</th>
                  <th>Board</th>
                  <th>Class Name</th>
                  <th>Fees Amount</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse($feeses as $fees)
                <tr>
                  <td>
                    <strong>{{ $loop->iteration }}</strong>
                  </td>

                  <td>
                    @if($fees->class && $fees->class->board)
                      <span class="badge bg-label-info">{{ $fees->class->board->name }}</span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>

                  <td>
                    <span class="badge bg-label-primary">{{ $fees->class->name ?? '-' }}</span>
                  </td>
                  <td>₹{{ $fees->amount }}</td>

                  <td>
                    <button
                      type="button"
                      class="btn btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalEditClass{{ $fees->id }}">
                      Edit
                    </button>
                    &nbsp;
                    <button
                      class="btn btn-danger"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalDeleteClass{{ $fees->id }}">
                      Delete
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No tuition fees found.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Tuition Fees Modal -->
@foreach($feeses as $fees)
<div
  class="modal fade"
  id="backDropModalEditClass{{ $fees->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form class="modal-content" action="{{ route('admin.admin-tuition-fees.edit', $fees->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Edit Tuition Fees
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @php
          $selectedBoardId = $fees->class ? ($fees->class->board_id ?? 'none') : '';
        @endphp
        <div class="row">
          <div class="col mb-3">
            <label for="edit_board_id_{{ $fees->id }}" class="form-label">Choose Board</label>
            <select id="edit_board_id_{{ $fees->id }}" class="form-select board-dependent-select" data-target-class="#edit_class_id_{{ $fees->id }}">
              <option value="">-- All / Select Board --</option>
              @foreach($boards as $board)
              <option value="{{ $board->id }}" {{ $selectedBoardId == $board->id ? 'selected' : '' }}>{{ $board->name }}</option>
              @endforeach
              <option value="none" {{ $selectedBoardId === 'none' ? 'selected' : '' }}>No Board</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="edit_class_id_{{ $fees->id }}" class="form-label">Choose Class</label>
            <select name="class_id" id="edit_class_id_{{ $fees->id }}" class="form-select" required>
              <option value="">-- Select Class --</option>
              @foreach($classes as $class)
              <option
                value="{{ $class->id }}"
                data-board-id="{{ $class->board_id ?? 'none' }}"
                {{ $fees->class_id == $class->id ? 'selected' : '' }}>
                {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Fees Amount</label>
            <input type="number" name="amount" id="amount" value="{{$fees->amount}}" class="form-control" />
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
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
@endforeach

<!-- Delete Tuition Fees Modal -->
@foreach($feeses as $fees)
<div
  class="modal fade"
  id="backDropModalDeleteClass{{ $fees->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-tuition-fees.delete', $fees->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete Tuition Fees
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
              Are you sure you want to delete this tuition fees
              <span class="text-danger">{{ $fees->class->name }} Fees: {{ $fees->amount }}</span>?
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