@extends('admin.layouts.app')

@section('title', 'Boards - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              List of Boards !
            </h5>
            <p class="mb-4">
              You can <strong>add/ edit/ delete</strong> boards
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addBoardToggleForm"
              aria-expanded="false"
              aria-controls="addBoardToggleForm">
              <i class="bx bx-plus me-1"></i> Add Board
            </button>
          </div>
        </div>

        <!-- Toggle Add Board Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addBoardToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Add New Board
                </h6>
                <form method="POST" action="{{ route('admin.admin-boards.store') }}">
                  @csrf
                  <div class="row g-2 align-items-end">
                    <div class="col-md-8 col-sm-12">
                      <label for="boardNameAdd" class="form-label small mb-1 fw-bold">Board Name <span class="text-danger">*</span></label>
                      <input type="text" id="boardNameAdd" class="form-control form-control-sm" name="name" placeholder="e.g., CBSE, ICSE, WBBSE" required />
                    </div>
                    <div class="col-md-4 col-sm-12 d-flex gap-2">
                      <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bx bx-save me-1"></i> Save
                      </button>
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary w-100"
                        data-bs-toggle="collapse"
                        data-bs-target="#addBoardToggleForm">
                        Close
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
                  <th style="width: 70px;">SL</th>
                  <th>Board Name</th>
                  <th style="width: 220px;" class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse($boards as $board)
                <tr>
                  <td>
                    <strong>{{ $loop->iteration }}</strong>
                  </td>
                  <td>
                    <span class="badge bg-label-primary fs-6">{{ $board->name }}</span>
                  </td>
                  <td class="text-center">
                    <button
                      type="button"
                      class="btn btn-sm btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalEditBoard{{ $board->id }}">
                      <i class="bx bx-edit-alt me-1"></i> Edit
                    </button>
                    &nbsp;
                    <button
                      class="btn btn-sm btn-danger"
                      type="button"
                      data-bs-toggle="modal"
                      data-bs-target="#backDropModalDeleteBoard{{ $board->id }}">
                      <i class="bx bx-trash me-1"></i> Delete
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="3" class="text-center py-4 text-muted">
                    No boards found. Click the <strong>Add</strong> button to create one.
                  </td>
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
<!-- / Content -->

<!-- Edit Board Modals -->
@foreach($boards as $board)
<div
  class="modal fade"
  id="backDropModalEditBoard{{ $board->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-boards.update', $board->id) }}">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title">
          Edit Board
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
            <label for="boardNameEdit{{ $board->id }}" class="form-label">Board Name <span class="text-danger">*</span></label>
            <input type="text" id="boardNameEdit{{ $board->id }}" class="form-control" name="name" value="{{ $board->name }}" required />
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

<!-- Delete Board Modals -->
@foreach($boards as $board)
<div
  class="modal fade"
  id="backDropModalDeleteBoard{{ $board->id }}"
  data-bs-backdrop="static"
  tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('admin.admin-boards.delete', $board->id) }}">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title">
          Delete Board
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
            <p>Are you sure you want to delete the <span class="badge bg-danger">{{ $board->name }}</span> board?</p>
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
