@extends('admin.layouts.app')

@section('title', 'Add Subjects - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Subjects !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> subjects
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addSubjectToggleForm"
              aria-expanded="false"
              aria-controls="addSubjectToggleForm">
              <i class="bx bx-plus me-1"></i> Add Subject
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-subjects') }}" method="GET">
            <div class="row g-2 align-items-end">
              <div class="col-md-3 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm board-filter-select" data-target-class="#classFilter">
                  <option value="">All Boards</option>
                  @foreach ($boards as $board)
                  <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                    {{ $board->name }}
                  </option>
                  @endforeach
                  <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                </select>
              </div>

              <div class="col-md-3 col-sm-6">
                <label for="classFilter" class="form-label small mb-1 fw-bold">Class</label>
                <select name="class" id="classFilter" class="form-select form-select-sm">
                  <option value="">All Classes</option>
                  @foreach ($classes as $class)
                  <option
                    value="{{ $class->id }}"
                    data-board-id="{{ $class->board_id ?? 'none' }}"
                    {{ request('class') == $class->id ? 'selected' : '' }}>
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
                  placeholder="Search subject, class or board..."
                  value="{{ request('search') }}">
              </div>

              <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-subjects') }}" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="bx bx-reset me-1"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Toggle Add Subject Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addSubjectToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Add New Subject
                </h6>
                <form action="{{ route('admin.admin-subjects.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label for="add_board_id" class="form-label small mb-1 fw-bold">Choose Board</label>
                      <select id="add_board_id" class="form-select form-select-sm board-dependent-select" data-target-class="#add_class_id">
                        <option value="">-- All / Select Board --</option>
                        @foreach ($boards as $board)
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
                        @foreach ($classes as $class)
                        <option
                          value="{{ $class->id }}"
                          data-board-id="{{ $class->board_id ?? 'none' }}"
                          {{ request('class') == $class->id ? 'selected' : '' }}>
                          {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                        </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="subjectNameAdd" class="form-label small mb-1 fw-bold">Subject Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" id="subjectNameAdd" class="form-control form-control-sm" placeholder="Enter subject name" required />
                    </div>

                    <div class="col-md-4">
                      <label for="bg_color_txt" class="form-label small mb-1 fw-bold">Subject BG <span class="text-danger">*</span></label>
                      <select name="bg_color_txt" id="bg_color_txt" class="form-select form-select-sm" required>
                        <option value="" selected>Choose Subject BG Color</option>
                        <option value="maths-bg">Math Background Color</option>
                        <option value="science-bg">Science Background Color</option>
                        <option value="english-bg">English Background Color</option>
                        <option value="social-bg">Bengali Background Color</option>
                        <option value="social-bg">Social Background Color</option>
                        <option value="social-bg">Geography Background Color</option>
                        <option value="social-bg">History Background Color</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="icon_txt" class="form-label small mb-1 fw-bold">Subject Icon <span class="text-danger">*</span></label>
                      <select name="icon_txt" id="icon_txt" class="form-select form-select-sm" required>
                        <option value="" selected>Choose Subject Icon</option>
                        <option value="fas fa-calculator">Math Icon</option>
                        <option value="fas fa-flask">Science Icon</option>
                        <option value="fas fa-book-open">English Icon</option>
                        <option value="fas fa-globe-asia">Social Science Icon</option>
                        <option value="fas fa-language">Bengali Icon</option>
                        <option value="fas fa-map-marked-alt">Geography Icon</option>
                        <option value="fas fa-landmark">History Icon</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="background_image" class="form-label small mb-1 fw-bold">Subject Background Image</label>
                      <input type="file" name="background_image" id="background_image" class="form-control form-control-sm" accept="image/*" />
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addSubjectToggleForm">
                        Close
                      </button>
                      <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bx bx-save me-1"></i> Save Subject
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
                  <th>Class Names</th>
                  <th>Subjects</th>
                  <th>Subject BGs</th>
                  <th>Subject Icons</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse ($subjects as $subject)
                <tr>
                  <td>
                    <strong>{{ ($subjects->currentPage() - 1) * $subjects->perPage() + $loop->iteration }}</strong>
                  </td>
                  <td>
                    @if($subject->class && $subject->class->board)
                      <span class="badge bg-label-info">{{ $subject->class->board->name }}</span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>{{$subject->class->name ?? '-'}}</td>
                  <td>{{$subject->name}}</td>
                  <td>{{$subject->bg_color_txt}}</td>
                  <!-- maths-bg -->
                  <td>{{$subject->icon_txt}}</td>
                  <!-- fas fa-calculator -->

                  <td>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                      data-bs-target="#backDropModalEditClass{{$subject->id}}">
                      Edit
                    </button>
                    &nbsp;
                    <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                      data-bs-target="#backDropModalDeleteClass{{$subject->id}}">
                      Delete
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center py-4 text-muted">No subjects found.</td>
                </tr>
                @endforelse
              </tbody>
              <!-- Pagination -->
              <tfoot>
                <tr>
                  <td colspan="7">
                    <div class="d-flex justify-content-center">
                      <div class="d-flex justify-content-center align-items-center mt-3">
                        @if ($subjects->onFirstPage())
                        <button class="btn btn-secondary me-2" disabled>Prev</button>
                        @else
                        <a href="{{ $subjects->previousPageUrl() }}" class="btn btn-primary me-2">Prev</a>
                        @endif

                        <form action="" method="GET" class="d-flex align-items-center">
                          <input type="number" name="page" value="{{ $subjects->currentPage() }}" min="1"
                            max="{{ $subjects->lastPage() }}" class="form-control text-center me-1" style="width: 70px;"
                            onchange="this.form.submit()" readonly>

                          <span class="mx-1">/</span>
                          <input type="text" readonly value="{{ $subjects->lastPage() }}"
                            class="form-control text-center ms-1" style="width: 70px;">
                        </form>

                        @if ($subjects->hasMorePages())
                        <a href="{{ $subjects->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
                        @else
                        <button class="btn btn-secondary ms-2" disabled>Next</button>
                        @endif
                      </div>
                    </div>
                  </td>
                </tr>
              </tfoot>

            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Subject Modal -->
@foreach ($subjects as $subject)
<div class="modal fade" id="backDropModalEditClass{{ $subject->id }}" data-bs-backdrop="static" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-subjects.update', $subject->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit Subject</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        @php
          $selectedBoardId = $subject->class ? ($subject->class->board_id ?? 'none') : '';
        @endphp
        <div class="row">
          <div class="col mb-3">
            <label for="edit_board_id_{{ $subject->id }}" class="form-label">Choose Board</label>
            <select id="edit_board_id_{{ $subject->id }}" class="form-select board-dependent-select" data-target-class="#edit_class_id_{{ $subject->id }}">
              <option value="">-- All / Select Board --</option>
              @foreach ($boards as $board)
              <option value="{{ $board->id }}" {{ $selectedBoardId == $board->id ? 'selected' : '' }}>{{ $board->name }}</option>
              @endforeach
              <option value="none" {{ $selectedBoardId === 'none' ? 'selected' : '' }}>No Board</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="edit_class_id_{{ $subject->id }}" class="form-label">Choose Class <span class="text-danger">*</span></label>
            <select name="class_id" id="edit_class_id_{{ $subject->id }}" class="form-select" required>
              <option value="">-- Select Class --</option>
              @foreach ($classes as $class)
              <option
                value="{{ $class->id }}"
                data-board-id="{{ $class->board_id ?? 'none' }}"
                {{ $subject->class_id == $class->id ? 'selected' : '' }}>
                {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label class="form-label">Subject Name</label>
            <input type="text" name="name" value="{{ $subject->name }}" class="form-control" />
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label class="form-label">Subject BG</label>
            <select name="bg_color_txt" class="form-select">
              <option value="{{ $subject->bg_color_txt }}" selected>{{ $subject->bg_color_txt }}</option>
              <option value="maths-bg">Math Background Color</option>
              <option value="science-bg">Science Background Color</option>
              <option value="english-bg">English Background Color</option>
              <option value="bengali-bg">Bengali Background Color</option>
              <option value="social-bg">Social Background Color</option>
              <option value="geography-bg">Geography Background Color</option>
              <option value="history-bg">History Background Color</option>
            </select>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label class="form-label">Subject Icon</label>
            <select name="icon_txt" class="form-select">
              <option value="{{ $subject->icon_txt }}" selected>{{ $subject->icon_txt }}</option>
              <option value="fas fa-calculator">Math Icon</option>
              <option value="fas fa-flask">Science Icon</option>
              <option value="fas fa-book-open">English Icon</option>
              <option value="fas fa-globe-asia">Social Science Icon</option>
              <option value="fas fa-language">Bengali Icon</option>
              <option value="fas fa-map-marked-alt">Geography Icon</option>
              <option value="fas fa-landmark">History Icon</option>
            </select>
          </div>
        </div>

        <div class="row g-2 mb-2">
          <div class="col mb-3">
            <label for="background_image" class="form-label">Subject Background Image<span class="text-danger">*</span></label>
            <input type="file" name="background_image" id="background_image" class="form-control" accept="image/*" />
          </div>
        </div>

        <!-- Show current image if exists -->
        @if($subject->background_image)
        <img src="{{ asset('storage/' . $subject->background_image) }}" alt="Current Image" width="100">
        @endif


      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
@endforeach


<!-- Delete Subject Modal -->
@foreach ($subjects as $subject)
<div class="modal fade" id="backDropModalDeleteClass{{ $subject->id }}" data-bs-backdrop="static" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-subjects.delete', $subject->id) }}" method="POST">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete Subject
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            <p>Are you sure you want to delete this {{ $subject->name }}?</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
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