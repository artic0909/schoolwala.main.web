@extends('admin.layouts.app')

@section('title', 'Add Class FAQs - Schoolwala')

@section('content')

<style>
  .fab {
    position: fixed;
    right: 34px;
    bottom: 54px;
    width: 56px;
    height: 56px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    background: #0d6efd;
    /* change color as you like */
    color: #fff !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15),
      0 6px 10px rgba(0, 0, 0, 0.08);
    text-decoration: none;
    z-index: 1050;
    /* sits above most UI */
    transition: transform 0.15s ease, box-shadow 0.15s ease,
      filter 0.15s ease;
  }

  .fab:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.18),
      0 8px 14px rgba(0, 0, 0, 0.1);
    filter: brightness(1.05);
  }

  .fab:focus-visible {
    outline: 3px solid rgba(13, 110, 253, 0.45);
    outline-offset: 2px;
  }

  @media (prefers-reduced-motion: reduce) {
    .fab {
      transition: none;
    }
  }
</style>

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Class's Frequently Asked Questions !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> faqs
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-left">
          <div class="card-body pb-0 px-0 px-md-4">
            <img
              src="{{ asset('./admin/assets/img/illustrations/man-with-laptop-light.png') }}"
              height="140"
              alt="View Badge User" />
          </div>
        </div>

        <!-- Filters -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-class-faqs') }}" method="GET">
            <div class="row g-2 align-items-end">
              <div class="col-md-3 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm board-filter-select" data-target-class="#filter_class_id">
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
                <label for="filter_class_id" class="form-label small mb-1 fw-bold">Class</label>
                <select name="class_id" id="filter_class_id" class="form-select form-select-sm">
                  <option value="">All Classes</option>
                  @foreach ($classes as $class)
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
                  placeholder="Search question or answer..."
                  value="{{ request('search') }}">
              </div>

              <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button class="btn btn-sm btn-primary w-100" type="submit">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-class-faqs') }}" class="btn btn-sm btn-outline-secondary w-100">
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
                  <th>Board</th>
                  <th>Class Names</th>
                  <th>Questions/ Answers</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse ($classFaqs as $classFaq)
                <tr>
                  <td>
                    <strong>{{$loop->iteration}}</strong>
                  </td>
                  <td>
                    @if($classFaq->class && $classFaq->class->board)
                      <span class="badge bg-label-info">{{ $classFaq->class->board->name }}</span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>{{$classFaq->class->name ?? '-'}}</td>
                  <td>
                    <button
                      class="btn btn-primary"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalQuestion{{$classFaq->id}}">
                      Question
                    </button>
                    &nbsp;
                    <button
                      class="btn btn-info"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalAnswers{{$classFaq->id}}">
                      Answer
                    </button>
                  </td>

                  <td>
                    <button
                      type="button"
                      class="btn btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalEditClass{{$classFaq->id}}">
                      Edit
                    </button>
                    &nbsp;
                    <button
                      class="btn btn-danger"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalDeleteClass{{$classFaq->id}}">
                      Delete
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No FAQs found.</td>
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

<!-- Question Modal -->
@foreach ($classFaqs as $classFaq)
<div
  class="modal fade"
  id="backDropModalQuestion{{ $classFaq->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Question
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
              <strong>Question:</strong>
              <br />
              {{ $classFaq->question }}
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

<!-- Answer Modal -->
@foreach ($classFaqs as $classFaq)
<div
  class="modal fade"
  id="backDropModalAnswers{{ $classFaq->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">Answer</h5>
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
              <strong>Answer:</strong>
              <br />
              {{ $classFaq->answer }}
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

<!-- Add FAQ Modal -->
<div
  class="modal fade"
  id="backDropModalAddClass"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-class-faqs.store') }}" method="POST">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">Add FAQ</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col mb-3">
            <label for="add_board_id" class="form-label">Choose Board</label>
            <select id="add_board_id" class="form-select board-dependent-select" data-target-class="#add_class_id">
              <option value="">-- All / Select Board --</option>
              @foreach ($boards as $board)
              <option value="{{ $board->id }}">{{ $board->name }}</option>
              @endforeach
              <option value="none">No Board</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="add_class_id" class="form-label">Choose Class <span class="text-danger">*</span></label>
            <select name="class_id" id="add_class_id" class="form-select" required>
              <option value="">-- Select Class --</option>
              @foreach ($classes as $class)
              <option value="{{ $class->id }}" data-board-id="{{ $class->board_id ?? 'none' }}">
                {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Question</label>
            <textarea class="form-control" name="question" id="question" rows="5"></textarea>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Answer</label>
            <textarea class="form-control" name="answer" id="answer" rows="5"></textarea>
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

<!-- Edit FAQ Modal -->
@foreach ($classFaqs as $classFaq)
<div
  class="modal fade"
  id="backDropModalEditClass{{ $classFaq->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-class-faqs.update', $classFaq->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Edit FAQ
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @php
          $selectedBoardId = $classFaq->class ? ($classFaq->class->board_id ?? 'none') : '';
        @endphp
        <div class="row">
          <div class="col mb-3">
            <label for="edit_board_id_{{ $classFaq->id }}" class="form-label">Choose Board</label>
            <select id="edit_board_id_{{ $classFaq->id }}" class="form-select board-dependent-select" data-target-class="#edit_class_id_{{ $classFaq->id }}">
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
            <label for="edit_class_id_{{ $classFaq->id }}" class="form-label">Choose Class <span class="text-danger">*</span></label>
            <select name="class_id" id="edit_class_id_{{ $classFaq->id }}" class="form-select" required>
              <option value="">-- Select Class --</option>
              @foreach ($classes as $class)
              <option
                value="{{ $class->id }}"
                data-board-id="{{ $class->board_id ?? 'none' }}"
                {{ $classFaq->class_id == $class->id ? 'selected' : '' }}>
                {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Question</label>
            <textarea class="form-control" name="question" id="question" rows="5">{{ $classFaq->question }}</textarea>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Answer</label>
            <textarea class="form-control" name="answer" id="answer" rows="5">{{ $classFaq->answer }}</textarea>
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

<!-- Delete FAQ Modal -->
@foreach ($classFaqs as $classFaq)
<div
  class="modal fade"
  id="backDropModalDeleteClass{{ $classFaq->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-class-faqs.delete', $classFaq->id) }}" method="POST">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete FAQ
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
            <p>Are you sure you want to delete this FAQ?</p>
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

<!-- Add Button -->
<a
  type="button"
  data-bs-toggle="modal"
  data-bs-target="#backDropModalAddClass"
  class="fab"
  aria-label="Add new item"
  title="Add">
  Add
</a>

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