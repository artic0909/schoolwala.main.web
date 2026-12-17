@extends('admin.layouts.app')

@section('title', 'Add Chapters - Schoolwala')

@section('content')

  <div class="row">
    <div class="col-lg-12 mb-4 order-0">
      <div class="card">
        <div class="d-flex align-items-end row">
          <div class="col-sm-7">
            <div class="card-body">
              <h5 class="card-title text-primary">
                List of Capters !
              </h5>
              <p class="mb-4">
                You can <strong>add/ edit/ delete</strong> chapters
              </p>
            </div>
          </div>
          <div class="col-sm-5 text-center text-sm-end">
            <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
              <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="collapse"
                data-bs-target="#addChapterToggleForm"
                aria-expanded="false"
                aria-controls="addChapterToggleForm">
                <i class="bx bx-plus me-1"></i> Add Chapter
              </button>
            </div>
          </div>

          <!-- Filters -->
          <div class="col-lg-12 px-4 mb-3">
            <form action="{{ route('admin.admin-chapters') }}" method="GET">
              <div class="row g-2 align-items-end">
                <div class="col-md-2 col-sm-6">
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

                <div class="col-md-2 col-sm-6">
                  <label for="subjectFilter" class="form-label small mb-1 fw-bold">Subject</label>
                  <select name="subject" id="subjectFilter" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                      <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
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
                    placeholder="Search chapter, subject, class..."
                    value="{{ request('search') }}">
                </div>

                <div class="col-md-2 col-sm-12 d-flex gap-2">
                  <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bx bx-search me-1"></i> Filter
                  </button>
                  <a href="{{ route('admin.admin-chapters') }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bx bx-reset me-1"></i> Reset
                  </a>
                </div>
              </div>
            </form>
          </div>

          <!-- Toggle Add Chapter Form -->
          <div class="col-lg-12 px-4">
            <div class="collapse mb-3" id="addChapterToggleForm">
              <div class="card border shadow-none bg-light">
                <div class="card-body">
                  <h6 class="card-title text-primary mb-3">
                    <i class="bx bx-plus-circle me-1"></i> Add New Chapter
                  </h6>
                  <form action="{{ route('admin.admin-chapters.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                      <div class="col-md-3">
                        <label for="add_board_id" class="form-label small mb-1 fw-bold">Choose Board</label>
                        <select id="add_board_id" class="form-select form-select-sm board-dependent-select" data-target-class="#class_id_add">
                          <option value="">-- All / Select Board --</option>
                          @foreach ($boards as $board)
                          <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                            {{ $board->name }}
                          </option>
                          @endforeach
                          <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label for="class_id_add" class="form-label small mb-1 fw-bold">Choose Class <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id_add" class="form-select form-select-sm class-select" data-selected-subject="{{ request('subject') }}" required>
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

                      <div class="col-md-3">
                        <label for="subject_id_add" class="form-label small mb-1 fw-bold">Choose Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" id="subject_id_add" class="form-select form-select-sm subject-select" required>
                          <option value="">-- Select Subject --</option>
                          @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                              {{ $subject->name }}
                            </option>
                          @endforeach
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label for="chapterNameAdd" class="form-label small mb-1 fw-bold">Chapter Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="name" id="chapterNameAdd" placeholder="Enter chapter name" required />
                      </div>

                      <div class="col-12 d-flex justify-content-end gap-2">
                        <button
                          type="button"
                          class="btn btn-sm btn-outline-secondary"
                          data-bs-toggle="collapse"
                          data-bs-target="#addChapterToggleForm">
                          Close
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                          <i class="bx bx-save me-1"></i> Save Chapter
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
                    <th>Chapters</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                  @forelse($chapters as $chapter)
                    <tr>
                      <td>
                        <strong>{{ ($chapters->currentPage() - 1) * $chapters->perPage() + $loop->iteration }}</strong>
                      </td>

                      <td>
                        @if($chapter->class && $chapter->class->board)
                          <span class="badge bg-label-info">{{ $chapter->class->board->name }}</span>
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>
                      <td>{{ $chapter->class->name ?? '-' }}</td>
                      <td>{{ $chapter->subject->name ?? '-' }}</td>
                      <td>{{ $chapter->name }}</td>

                      <td>
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                          data-bs-target="#backDropModalEditClass{{ $chapter->id }}">
                          Edit
                        </button>
                        &nbsp;
                        <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                          data-bs-target="#backDropModalDeleteClass{{ $chapter->id }}">
                          Delete
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center py-4 text-muted">No chapters found.</td>
                    </tr>
                  @endforelse
                </tbody>
                <!-- Pagination -->
                <tfoot>
                  <tr>
                    <td colspan="6">
                      <div class="d-flex justify-content-center">
                        <div class="d-flex justify-content-center align-items-center mt-3">
                          @if ($chapters->onFirstPage())
                            <button class="btn btn-secondary me-2" disabled>Prev</button>
                          @else
                            <a href="{{ $chapters->previousPageUrl() }}" class="btn btn-primary me-2">Prev</a>
                          @endif

                          <form action="" method="GET" class="d-flex align-items-center">
                            <input type="number" name="page" value="{{ $chapters->currentPage() }}" min="1"
                              max="{{ $chapters->lastPage() }}" class="form-control text-center me-1" style="width: 70px;"
                              onchange="this.form.submit()" readonly>

                            <span class="mx-1">/</span>
                            <input type="text" readonly value="{{ $chapters->lastPage() }}"
                              class="form-control text-center ms-1" style="width: 70px;">
                          </form>

                          @if ($chapters->hasMorePages())
                            <a href="{{ $chapters->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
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

  <!-- Edit Chapter Modal -->
  @foreach($chapters as $chapter)
    <div class="modal fade" id="backDropModalEditClass{{ $chapter->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('admin.admin-chapters.update', $chapter->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Edit Chapter
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            @php
              $selectedBoardId = $chapter->class ? ($chapter->class->board_id ?? 'none') : '';
            @endphp
            <div class="row">
              <div class="col mb-3">
                <label for="edit_board_id_{{ $chapter->id }}" class="form-label">Choose Board</label>
                <select id="edit_board_id_{{ $chapter->id }}" class="form-select board-dependent-select" data-target-class="#class_id_edit{{ $chapter->id }}">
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
                <label for="class_id_edit{{ $chapter->id }}" class="form-label">Choose Class</label>
                <select name="class_id" id="class_id_edit{{ $chapter->id }}" class="form-select class-select"
                  data-chapter-id="{{ $chapter->id }}" data-selected-class="{{ $chapter->class_id }}"
                  data-selected-subject="{{ $chapter->subject_id }}">
                  <option value="">-- Select Class --</option>
                  @foreach ($classes as $class)
                    <option
                      value="{{ $class->id }}"
                      data-board-id="{{ $class->board_id ?? 'none' }}"
                      {{ $class->id == $chapter->class_id ? 'selected' : '' }}>
                      {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col mb-3">
                <label for="subject_id_edit{{ $chapter->id }}" class="form-label">Choose Subject</label>
                <select name="subject_id" id="subject_id_edit{{ $chapter->id }}" class="form-select subject-select">
                  <!-- subjects will be loaded dynamically -->
                </select>
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="nameBackdrop" class="form-label">Chapter Name</label>
                <input type="text" class="form-control" name="name" id="name" value="{{ $chapter->name }}" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <!-- Delete Chapter Modal -->
  @foreach($chapters as $chapter)
    <div class="modal fade" id="backDropModalDeleteClass{{ $chapter->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('admin.admin-chapters.delete', $chapter->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Delete Chapter
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <p>Are you sure you want to delete this {{ $chapter->name }}?</p>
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    $(document).ready(function () {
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
          $(classSelect).trigger('change');
        }
      }

      document.querySelectorAll('.board-filter-select, .board-dependent-select').forEach(function (boardSelect) {
        filterClassesByBoard(boardSelect);
        boardSelect.addEventListener('change', function () {
          filterClassesByBoard(this);
        });
      });

      // --- Filter Class -> Subject Logic ---
      $('#classFilter').on('change', function () {
        let classId = $(this).val();
        $('#subjectFilter').html('<option value="">All Subjects</option>');

        if (classId) {
          let url = "{{ route('admin.get-subjects', ':id') }}".replace(':id', classId);
          $.get(url, function (data) {
            $.each(data, function (key, subject) {
              $('#subjectFilter').append('<option value="' + subject.id + '">' + subject.name + '</option>');
            });
          });
        }
      });

      // --- Toggle Add Form & Edit Modal Class -> Subject Logic ---
      function loadSubjects(classId, subjectDropdown, selectedSubjectId) {
        subjectDropdown.empty().append('<option value="">Loading...</option>');

        if (classId) {
          let url = "{{ route('admin.get-subjects', ':id') }}".replace(':id', classId);

          $.ajax({
            url: url,
            type: "GET",
            success: function (data) {
              subjectDropdown.empty().append('<option value="">-- Select Subject --</option>');
              $.each(data, function (key, subject) {
                let selected = subject.id == selectedSubjectId ? 'selected' : '';
                subjectDropdown.append('<option value="' + subject.id + '" ' + selected + '>' + subject.name + '</option>');
              });
            }
          });
        } else {
          subjectDropdown.empty().append('<option value="">-- Select Subject --</option>');
        }
      }

      $(document).on('change', '.class-select', function () {
        let classId = $(this).val();
        let container = $(this).closest('.modal-body, form');
        let subjectDropdown = container.find('.subject-select');

        loadSubjects(classId, subjectDropdown, null);
      });

      // Preload subjects for edit modals and pre-filtered toggle add form
      $('.class-select').each(function () {
        let classId = $(this).val() || $(this).data('selected-class');
        let selectedSubjectId = $(this).data('selected-subject');
        let container = $(this).closest('.modal-body, form');
        let subjectDropdown = container.find('.subject-select');

        if (classId) {
          loadSubjects(classId, subjectDropdown, selectedSubjectId);
        }
      });
    });
  </script>





@endsection