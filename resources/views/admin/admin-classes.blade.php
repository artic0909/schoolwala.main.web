@extends('admin.layouts.app')

@section('title', 'Add Classes - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Classes !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> classes
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addClassToggleForm"
              aria-expanded="false"
              aria-controls="addClassToggleForm">
              <i class="bx bx-plus me-1"></i> Add Class
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="col-lg-12 px-4 mb-3">
          <form action="{{ route('admin.admin-classes') }}" method="GET">
            <div class="row g-2 align-items-end">
              <div class="col-md-4 col-sm-6">
                <label for="filter_board_id" class="form-label small mb-1 fw-bold">Board</label>
                <select name="board_id" id="filter_board_id" class="form-select form-select-sm">
                  <option value="">All Boards</option>
                  @foreach ($boards as $board)
                  <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                    {{ $board->name }}
                  </option>
                  @endforeach
                  <option value="none" {{ request('board_id') === 'none' ? 'selected' : '' }}>No Board</option>
                </select>
              </div>

              <div class="col-md-5 col-sm-6">
                <label for="filter_search" class="form-label small mb-1 fw-bold">Search</label>
                <input
                  type="text"
                  name="search"
                  id="filter_search"
                  class="form-control form-control-sm"
                  placeholder="Search by class or board name..."
                  value="{{ request('search') }}">
              </div>

              <div class="col-md-3 col-sm-12 d-flex gap-2">
                <button class="btn btn-sm btn-primary w-100" type="submit">
                  <i class="bx bx-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.admin-classes') }}" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="bx bx-reset me-1"></i> Reset
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Toggle Add Class Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addClassToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Add New Class
                </h6>
                <form action="{{ route('admin.admin-classes.store') }}" method="POST">
                  @csrf
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label for="boardAdd" class="form-label small mb-1 fw-bold">Choose Board</label>
                      <select name="board_id" id="boardAdd" class="form-select form-select-sm">
                        <option value="">-- Select Board --</option>
                        @foreach ($boards as $board)
                        <option value="{{ $board->id }}" {{ request('board_id') == $board->id ? 'selected' : '' }}>
                          {{ $board->name }}
                        </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="nameBackdrop" class="form-label small mb-1 fw-bold">Class Name <span class="text-danger">*</span></label>
                      <input
                        type="text"
                        id="nameBackdrop"
                        class="form-control form-control-sm"
                        value="Class "
                        name="name"
                        required />
                    </div>

                    <div class="col-md-4">
                      <label for="descriptionAdd" class="form-label small mb-1 fw-bold">Class Description <span class="text-danger">*</span></label>
                      <textarea class="form-control form-control-sm" name="description" id="descriptionAdd" rows="2" required></textarea>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addClassToggleForm">
                        Close
                      </button>
                      <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bx bx-save me-1"></i> Save Class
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
            <table class="table table-hover table-bordered">
              <thead>
                <tr>
                  <th>SL</th>
                  <th>Board</th>
                  <th>Class Name</th>
                  <th>Description</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @foreach ($classes as $class)
                <tr>
                  <td>
                    <strong>{{ $loop->iteration }}</strong>
                  </td>
                  <td>
                    @if($class->board)
                      <span class="badge bg-label-info">{{ $class->board->name }}</span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>{{ $class->name }}</td>
                  <td>
                    <button
                      class="btn btn-primary"
                      type="button"
                      class="btn btn-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalDesc{{ $class->id }}">
                      Description
                    </button>
                  </td>
                  <td>
                    <button
                      type="button"
                      class="btn btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalEditClass{{ $class->id }}">
                      Edit
                    </button>
                    &nbsp;
                    <button
                      class="btn btn-danger"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalDeleteClass{{ $class->id }}">
                      Delete
                    </button>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Desc Modal -->
@foreach ($classes as $class)
<div
  class="modal fade"
  id="backDropModalDesc{{ $class->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          {{ $class->name }} Description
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
              <strong>Description:</strong>
              <br />
              {{ $class->description }}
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

<!-- Edit Class Modal -->
@foreach ($classes as $class)
<div
  class="modal fade"
  id="backDropModalEditClass{{ $class->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-class.update', $class->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Edit Class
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
            <label for="boardEdit{{ $class->id }}" class="form-label">Choose Board</label>
            <select name="board_id" id="boardEdit{{ $class->id }}" class="form-select">
              <option value="">-- Select Board --</option>
              @foreach ($boards as $board)
              <option value="{{ $board->id }}" {{ $class->board_id == $board->id ? 'selected' : '' }}>
                {{ $board->name }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Class Name</label>
            <input
              type="text"
              id="nameBackdrop"
              class="form-control"
              value="{{ $class->name }}" name="name"/>
          </div>
        </div>

        <div class="row g-2">
          <div class="col mb-3">
            <label for="nameBackdrop" class="form-label">Class Description</label>
            <textarea class="form-control" name="description" id="description" rows="5">
                        {{ $class->description }}</textarea>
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

<!-- Delete Class Modal -->
@foreach ($classes as $class)
<div
  class="modal fade"
  id="backDropModalDeleteClass{{ $class->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="{{ route('admin.admin-class.delete', $class->id) }}" method="POST">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="backDropModalTitle">
          Delete Class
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
            <p>Are you sure you want to delete this {{ $class->name }}?</p>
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

@endsection