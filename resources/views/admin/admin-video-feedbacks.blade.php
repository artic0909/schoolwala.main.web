@extends('admin.layouts.app')

@section('title', 'Video Feedbacks - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-12">
          <div class="card-body pb-2">
            <h5 class="card-title text-primary">
              List of Video Feedbacks !
            </h5>
            <p class="mb-2">
              You can <strong>view/ edit/ delete</strong> video feedback
            </p>
          </div>
        </div>

        <!-- Filters -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-video-feedbacks') }}" method="GET">
            <div class="row g-2 align-items-end">
              <div class="col-md-2 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm board-filter-select" data-target-class="#classSelect">
                  <option value="">All Boards</option>
                  @foreach ($boards as $board)
                  <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                    {{ $board->name }}
                  </option>
                  @endforeach
                  <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                </select>
              </div>

              <div class="col-md-2 col-sm-6">
                <label for="classSelect" class="form-label small mb-1 fw-bold">Class</label>
                <select name="class" id="classSelect" class="form-select form-select-sm">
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
                <label for="subjectSelect" class="form-label small mb-1 fw-bold">Subject</label>
                <select name="subject" id="subjectSelect" class="form-select form-select-sm">
                  <option value="">All Subjects</option>
                  @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                      {{ $subject->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-2 col-sm-6">
                <label for="chapterSelect" class="form-label small mb-1 fw-bold">Chapter</label>
                <select name="chapter" id="chapterSelect" class="form-select form-select-sm">
                  <option value="">All Chapters</option>
                  @foreach ($chapters as $chapter)
                    <option value="{{ $chapter->id }}" {{ request('chapter') == $chapter->id ? 'selected' : '' }}>
                      {{ $chapter->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-2 col-sm-6">
                <label for="filter_search" class="form-label small mb-1 fw-bold">Search</label>
                <input
                  type="text"
                  name="search"
                  id="filter_search"
                  class="form-control form-control-sm"
                  placeholder="Video, student, feedback..."
                  value="{{ request('search') }}">
              </div>

              <div class="col-md-2 col-sm-12 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-video-feedbacks') }}" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="bx bx-reset me-1"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>

        <div class="col-lg-12">
          <div class="table-responsive text-nowrap">
            <table class="table table-hover table-bordered align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>SL</th>
                  <th>Video Details</th>
                  <th>Total Likes</th>
                  <th>Student Details</th>
                  <th>Feedbacks</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse ($videoFeedbacks as $key => $feedback)
                <tr>
                  <td><strong>{{ ($videoFeedbacks->currentPage() - 1) * $videoFeedbacks->perPage() + $loop->iteration }}</strong></td>

                  <td>
                    @if($feedback->video && $feedback->video->class && $feedback->video->class->board)
                      <span class="badge bg-label-info mb-1">{{ $feedback->video->class->board->name }}</span>
                    @endif
                    <p class="m-0 p-0">{{ $feedback->video->class->name ?? '-' }}</p>
                    <p class="m-0 p-0">{{ $feedback->video->subject->name ?? '-' }}</p>
                    <p class="m-0 p-0">{{ $feedback->video->chapter->name ?? '-' }}</p>
                    <p class="m-0 p-0 fw-semibold">{{ $feedback->video->video_title ?? '-' }}</p>
                  </td>

                  <td>
                    <span class="text-danger fw-bold">{{ $feedback->video->likes ?? '-' }}</span>
                  </td>

                  <td>
                    <p class="m-0 p-0"><strong>Name:</strong> {{ $feedback->student->student_name ?? '-' }}</p>
                    <p class="m-0 p-0"><strong>Email:</strong> {{ $feedback->student->email ?? '-' }}</p>
                    <p class="m-0 p-0"><strong>Mobile:</strong> {{ $feedback->student->mobile ?? '-' }}</p>
                    <p class="m-0 p-0"><strong>STU ID:</strong> {{ $feedback->student->student_id ?? '-' }}</p>
                  </td>

                  <td>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                      data-bs-target="#backDropModalFeedback{{ $feedback->id }}">
                      Feedback
                    </button>
                  </td>

                  <td>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                      data-bs-target="#backDropModalEdit{{ $feedback->id }}">Edit</button>
                    &nbsp;
                    <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                      data-bs-target="#backDropModalDelete{{ $feedback->id }}">Delete</button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center py-4 text-muted">No video feedbacks found.</td>
                </tr>
                @endforelse

              </tbody>

              <!-- Pagination Footer -->
              <tr>
                <td colspan="6">
                  <div class="d-flex justify-content-center align-items-center mt-2">
                    <!-- Custom Pagination -->
                    <div class="d-flex justify-content-center align-items-center mt-3">
                      @if ($videoFeedbacks->onFirstPage())
                      <button class="btn btn-secondary me-2" disabled>Prev</button>
                      @else
                      <a href="{{ $videoFeedbacks->previousPageUrl() }}" class="btn btn-primary me-2">Prev</a>
                      @endif

                      <form action="" method="GET" class="d-flex align-items-center">
                        <input type="number" name="page" value="{{ $videoFeedbacks->currentPage() }}"
                          min="1" max="{{ $videoFeedbacks->lastPage() }}"
                          class="form-control text-center me-1" style="width: 70px;"
                          onchange="this.form.submit()" readonly>

                        <span class="mx-1">/</span>
                        <input type="text" readonly value="{{ $videoFeedbacks->lastPage() }}"
                          class="form-control text-center ms-1" style="width: 70px;">
                      </form>

                      @if ($videoFeedbacks->hasMorePages())
                      <a href="{{ $videoFeedbacks->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
                      @else
                      <button class="btn btn-secondary ms-2" disabled>Next</button>
                      @endif
                    </div>

                  </div>
                </td>
              </tr>

            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Feedback Modal -->
@foreach ($videoFeedbacks as $feedback)
<div
  class="modal fade"
  id="backDropModalFeedback{{ $feedback->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Student Feedback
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
            <p class="fw-bold">
              {{ $feedback->student->student_id ?? '-' }} | {{ $feedback->student->student_name ?? '-' }}
            </p>
            <p class="fw-bold m-0 p-0">Video Title:</p>
            <span>{{ $feedback->video->video_title ?? '-' }}</span>
            <p class="fw-bold m-0 p-0 mt-2 text-danger">
              Rating: {{ $feedback->rating ?? '-' }}/5
            </p>
            <p class="fw-bold m-0 p-0 mt-2">Feedback:</p>
            <p>
              {{ $feedback->feedback ?? '-' }}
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
      </div>
    </form>
  </div>
</div>
@endforeach

<!-- Add Video Feedback Modal -->
<!-- <div
  class="modal fade"
  id="backDropModalAddClass"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Add Video Feedback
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
            <label for="nameBackdrop" class="form-label">Choose Class</label>
            <select name="" id="" class="form-select">
              <option value="1">Class 1</option>
              <option value="2">Class 2</option>
              <option value="3">Class 3</option>
              <option value="4">Class 4</option>
              <option value="5">Class 5</option>
            </select>
          </div>

          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Choose Subject</label>
            <select name="" id="" class="form-select">
              <option value="1">Subject 1</option>
              <option value="2">Subject 2</option>
              <option value="3">Subject 3</option>
              <option value="4">Subject 4</option>
              <option value="5">Subject 5</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Choose Chapter</label>
            <select name="" id="" class="form-select">
              <option value="1">Chapter 1</option>
              <option value="2">Chapter 2</option>
              <option value="3">Chapter 3</option>
              <option value="4">Chapter 4</option>
              <option value="5">Chapter 5</option>
            </select>
          </div>

          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Video Type</label>
            <select name="" id="" class="form-select">
              <option value="paid">Paid</option>
              <option value="free">Free</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Choose Video Title</label>
            <select name="" id="" class="form-select">
              <option value="1">Title 1</option>
              <option value="2">Title 2</option>
              <option value="3">Title 3</option>
              <option value="4">Title 4</option>
              <option value="5">Title 5</option>
            </select>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Student ID</label>
            <input type="text" class="form-control" />
          </div>

          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Student Name</label>
            <input type="text" class="form-control" />
          </div>

          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Student Email</label>
            <input type="text" class="form-control" />
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Student Mobile</label>
            <input type="text" class="form-control" />
          </div>

          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Rating</label>
            <input type="text" class="form-control" />
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Feedback</label>
            <textarea
              name=""
              id=""
              class="form-control"
              rows="5"></textarea>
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
        <button type="button" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div> -->

<!-- Edit Video Feedback Modal -->
@foreach ($videoFeedbacks as $feedback)
<div
  class="modal fade"
  id="backDropModalEdit{{ $feedback->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-video-feedbacks.edit', $feedback->id) }}">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Edit Video Feedback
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
            <label for="nameBackdrop" class="form-label">Rating</label>
            <div class="d-flex gap-5">
              <input type="number" name="rating" id="rating" value="{{ $feedback->rating }}" class="form-control" /> Out of
              <input type="number" class="form-control" value="5" readonly>
            </div>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Feedback</label>
            <textarea
              name="feedback"
              id="feedback"
              class="form-control"
              rows="5">{{ $feedback->feedback }}</textarea>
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

<!-- Delete Video Feedback Modal -->
@foreach ($videoFeedbacks as $feedback)
<div
  class="modal fade"
  id="backDropModalDelete{{ $feedback->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-video-feedbacks.delete', $feedback->id) }}">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete Video Feedback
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
              Are you sure you want to delete this video feedback?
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
  const subjectRoute = "{{ route('admin.get-subjects', ':classId') }}";
  const chapterRoute = "{{ route('admin.get-chapters', ':subjectId') }}";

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
      classSelect.dispatchEvent(new Event('change'));
    }
  }

  document.querySelectorAll('.board-filter-select').forEach(function (boardSelect) {
    filterClassesByBoard(boardSelect);
    boardSelect.addEventListener('change', function () {
      filterClassesByBoard(this);
    });
  });

  const classSelect = document.getElementById('classSelect');
  const subjectSelect = document.getElementById('subjectSelect');
  const chapterSelect = document.getElementById('chapterSelect');

  if (classSelect && subjectSelect && chapterSelect) {
    classSelect.addEventListener('change', function () {
      const classId = this.value;
      subjectSelect.innerHTML = '<option value="">All Subjects</option>';
      chapterSelect.innerHTML = '<option value="">All Chapters</option>';

      if (classId) {
        fetch(subjectRoute.replace(':classId', classId))
          .then(res => res.json())
          .then(data => {
            data.forEach(function (subject) {
              const opt = document.createElement('option');
              opt.value = subject.id;
              opt.textContent = subject.name;
              subjectSelect.appendChild(opt);
            });
          });
      }
    });

    subjectSelect.addEventListener('change', function () {
      const subjectId = this.value;
      chapterSelect.innerHTML = '<option value="">All Chapters</option>';

      if (subjectId) {
        fetch(chapterRoute.replace(':subjectId', subjectId))
          .then(res => res.json())
          .then(data => {
            data.forEach(function (chapter) {
              const opt = document.createElement('option');
              opt.value = chapter.id;
              opt.textContent = chapter.name;
              chapterSelect.appendChild(opt);
            });
          });
      }
    });
  }
});
</script>

@endsection