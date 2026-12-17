@extends('admin.layouts.app')

@section('title', 'Add Videos - Schoolwala')

@section('content')

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <div class="row">
    <div class="col-lg-12 mb-4 order-0">
      <div class="card">
        <div class="d-flex align-items-end row">
          <div class="col-sm-7">
            <div class="card-body">
              <h5 class="card-title text-primary">
                List of Videos !
              </h5>
              <p class="mb-4">
                You can <strong>add/ edit/ delete</strong> videos
              </p>
            </div>
          </div>
          <div class="col-sm-5 text-center text-sm-end">
            <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
              <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="collapse"
                data-bs-target="#addVideoToggleForm"
                aria-expanded="false"
                aria-controls="addVideoToggleForm">
                <i class="bx bx-plus me-1"></i> Add Video
              </button>
            </div>
          </div>

          <!-- Filters -->
          <div class="col-lg-12 px-4 mb-3">
            <form action="{{ route('admin.admin-videos') }}" method="GET">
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
                    placeholder="Title, chapter..."
                    value="{{ request('search') }}">
                </div>

                <div class="col-md-2 col-sm-12 d-flex gap-1">
                  <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bx bx-search me-1"></i> Filter
                  </button>
                  <a href="{{ route('admin.admin-videos') }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bx bx-reset me-1"></i> Reset
                  </a>
                </div>
              </div>
            </form>
          </div>

          <!-- Toggle Add Video Form -->
          <div class="col-lg-12 px-4">
            <div class="collapse mb-3" id="addVideoToggleForm">
              <div class="card border shadow-none bg-light">
                <div class="card-body">
                  <h6 class="card-title text-primary mb-3">
                    <i class="bx bx-plus-circle me-1"></i> Add New Video
                  </h6>
                  <form action="{{ route('admin.admin-videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                      <div class="col-md-3">
                        <label for="add_board_id" class="form-label small mb-1 fw-bold">Choose Board</label>
                        <select id="add_board_id" class="form-select form-select-sm board-dependent-select" data-target-class="#class_id">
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
                        <label for="class_id" class="form-label small mb-1 fw-bold">Choose Class <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id" class="form-select form-select-sm class-select" required>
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
                        <label for="subject_id" class="form-label small mb-1 fw-bold">Choose Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" id="subject_id" class="form-select form-select-sm subject-select" required>
                          <option value="">-- Select Subject --</option>
                          @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject') == $subject->id ? 'selected' : '' }}>
                              {{ $subject->name }}
                            </option>
                          @endforeach
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label for="chapter_id" class="form-label small mb-1 fw-bold">Choose Chapter <span class="text-danger">*</span></label>
                        <select name="chapter_id" id="chapter_id" class="form-select form-select-sm chapter-select" required>
                          <option value="">-- Select Chapter --</option>
                          @foreach ($chapters as $chapter)
                            <option value="{{ $chapter->id }}" {{ request('chapter') == $chapter->id ? 'selected' : '' }}>
                              {{ $chapter->name }}
                            </option>
                          @endforeach
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label for="video_title" class="form-label small mb-1 fw-bold">Video Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="video_title" id="video_title" required />
                      </div>

                      <div class="col-md-3">
                        <label for="video_type" class="form-label small mb-1 fw-bold">Video Type <span class="text-danger">*</span></label>
                        <select name="video_type" id="video_type" class="form-select form-select-sm" required>
                          <option value="paid">Paid</option>
                          <option value="free" selected>Free</option>
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label for="video_thumbnail" class="form-label small mb-1 fw-bold">Video Thumbnail</label>
                        <input type="file" class="form-control form-control-sm" name="video_thumbnail" id="video_thumbnail" />
                      </div>

                      <div class="col-md-4">
                        <label for="video_link" class="form-label small mb-1 fw-bold">Video Link</label>
                        <input type="text" class="form-control form-control-sm" name="video_link" id="video_link" />
                      </div>

                      <div class="col-md-4">
                        <label for="note_link" class="form-label small mb-1 fw-bold">Note's Drive Link</label>
                        <input type="text" class="form-control form-control-sm" name="note_link" id="note_link" />
                      </div>

                      <div class="col-md-2">
                        <label for="duration" class="form-label small mb-1 fw-bold">Duration</label>
                        <input type="text" class="form-control form-control-sm" name="duration" id="duration" />
                      </div>

                      <div class="col-md-2">
                        <label for="views" class="form-label small mb-1 fw-bold">Views</label>
                        <input type="text" class="form-control form-control-sm" name="views" id="views" />
                      </div>

                      <div class="col-12">
                        <label for="video_description" class="form-label small mb-1 fw-bold">Video Description</label>
                        <textarea name="video_description" id="video_description" class="form-control form-control-sm" rows="3"></textarea>
                      </div>

                      <div class="col-12 d-flex justify-content-end gap-2">
                        <button
                          type="button"
                          class="btn btn-sm btn-outline-secondary"
                          data-bs-toggle="collapse"
                          data-bs-target="#addVideoToggleForm">
                          Close
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                          <i class="bx bx-save me-1"></i> Save Video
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
                    <th>Thumbnails</th>
                    <th>Board</th>
                    <th>Class Names</th>
                    <th>Subjects</th>
                    <th>Chapters</th>
                    <th>Paid/ Free</th>
                    <th>Video Titles</th>
                    <th>Videos</th>
                    <th>Practice Q/A</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                  @forelse ($videos as $video)
                    <tr>
                      <td>
                        <strong>{{ ($videos->currentPage() - 1) * $videos->perPage() + $loop->iteration }}</strong>
                      </td>
                      <td>
                        <img class="img-fluid rounded" src="{{ asset('storage/' . $video->video_thumbnail) }}" width="50" />
                      </td>
                      <td>
                        @if($video->class && $video->class->board)
                          <span class="badge bg-label-info">{{ $video->class->board->name }}</span>
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>
                      <td>{{ $video->class->name ?? '-' }}</td>
                      <td>{{ $video->subject->name ?? '-' }}</td>
                      <td>{{ $video->chapter->name ?? '-' }}</td>
                      <td>
                        @if ($video->video_type == 'paid')
                          <span class="badge bg-label-success">Paid</span>
                        @elseif ($video->video_type == 'free')
                          <span class="badge bg-label-info">Free</span>
                        @endif
                      </td>
                      <td style="text-transform: capitalize; white-space: normal; word-break: break-word;">
                        <strong>{{ $video->video_title }}</strong>
                      </td>

                      <td>
                        <div class="d-flex flex-column gap-2">
                          <button type="button" class="btn btn-info" data-bs-toggle="modal"
                            data-bs-target="#backDropModalPlayVideo{{ $video->id }}">
                            <i class="fa-solid fa-video"></i>
                          </button>

                          <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                            data-bs-target="#backDropModalDescription{{ $video->id }}">
                            <i class="fa-solid fa-file"></i>
                          </button>
                        </div>
                      </td>

                      <td>
                        <div class="d-flex flex-column gap-2">
                          <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#backDropModalAddTest{{ $video->id }}" style="width: fit-content;">
                            <i class="fa-solid fa-plus"></i>
                          </button>

                          <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#backDropModalViewTest{{ $video->id }}" style="width: fit-content;">
                            <i class="fa-solid fa-eye"></i>
                          </button>
                        </div>
                      </td>

                      <td>
                        <div class="d-flex flex-column gap-2">
                          <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                            data-bs-target="#backDropModalEditClass{{ $video->id }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                          </button>
                          <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                            data-bs-target="#backDropModalDeleteClass{{ $video->id }}">
                            <i class="fa-solid fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="11" class="text-center py-4 text-muted">No videos found.</td>
                    </tr>
                  @endforelse
                </tbody>

                <!-- Pagination -->
                <tfoot>
                  <tr>
                    <td colspan="11">
                      <div class="d-flex justify-content-center">
                        <div class="d-flex justify-content-center align-items-center mt-3">
                          @if ($videos->onFirstPage())
                            <button class="btn btn-secondary me-2" disabled>Prev</button>
                          @else
                            <a href="{{ $videos->previousPageUrl() }}" class="btn btn-primary me-2">Prev</a>
                          @endif

                          <form action="" method="GET" class="d-flex align-items-center">
                            <input type="number" name="page" value="{{ $videos->currentPage() }}" min="1"
                              max="{{ $videos->lastPage() }}" class="form-control text-center me-1" style="width: 70px;"
                              onchange="this.form.submit()" readonly>

                            <span class="mx-1">/</span>
                            <input type="text" readonly value="{{ $videos->lastPage() }}"
                              class="form-control text-center ms-1" style="width: 70px;">
                          </form>

                          @if ($videos->hasMorePages())
                            <a href="{{ $videos->nextPageUrl() }}" class="btn btn-primary ms-2">Next</a>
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

  <!-- Video Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalPlayVideo{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              {{ $video->class->name}} | {{ $video->subject->name}} | {{ $video->chapter->name}}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <p style="width: 100%">
                  <strong>{{ $video->video_title }}</strong>
                  <br />
                  <br />
                  <iframe src="{{ $video->video_link }}" title="YouTube video player"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen style="width: 100%; height: 500px"></iframe>
                </p>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </form>
      </div>
    </div>
  @endforeach


  <!-- Test View Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalViewTest{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Practice Test | {{ $video->class->name}} | {{ $video->subject->name}} | {{ $video->chapter->name}}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <p class="fw-bold">Video Title: {{ $video->video_title }}</p>

                @php
                  $questions = is_string($video->questions) ? json_decode($video->questions, true) : ($video->questions ?? []);
                  $answers = is_string($video->answers) ? json_decode($video->answers, true) : ($video->answers ?? []);
                  $correct = is_string($video->correct_answers) ? json_decode($video->correct_answers, true) : ($video->correct_answers ?? []);
                @endphp


                @if(!empty($questions))
                  @foreach($questions as $i => $q)
                    <p>
                      <strong>{{ $i + 1 }}.</strong> {{ $q }} <br>
                      @php $ansArr = explode(',', $answers[$i] ?? ''); @endphp
                      @foreach($ansArr as $key => $ans)
                        @php $isCorrect = trim($ans) == ($correct[$i] ?? ''); @endphp
                        <span class="me-2 {{ $isCorrect ? 'badge bg-success' : '' }}">
                          {!! $isCorrect ? '<strong>' . chr(65 + $key) . '. ' . trim($ans) . '</strong>' : chr(65 + $key) . '. ' . trim($ans) !!}
                        </span>
                      @endforeach
                    </p>
                  @endforeach
                @else
                  <p>No practice test added yet.</p>
                @endif



              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

  <!-- Test Add Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalAddTest{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form class="modal-content" action="{{ route('admin.admin-videos.practice-test.update', $video->id) }}"
          method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Practice Test | {{ $video->class->name}} | {{ $video->subject->name}} | {{ $video->chapter->name}}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-2">
              <div class="col mb-3">
                <label class="form-label">Video Title: {{ $video->video_title }}</label> <br>
                <label class="form-label">Practice Questions & Answers</label>

                <input type="hidden" value="{{ $video->id }}" name="video_id">

                @php
                  $questions = is_string($video->questions) ? json_decode($video->questions, true) : ($video->questions ?? []);
                  $answers = is_string($video->answers) ? json_decode($video->answers, true) : ($video->answers ?? []);
                  $correct = is_string($video->correct_answers) ? json_decode($video->correct_answers, true) : ($video->correct_answers ?? []);
                @endphp

                <div id="questions-wrapper-{{ $video->id }}">
                  @if(!empty($questions))
                    @foreach($questions as $i => $q)
                      @php $ansArr = explode(',', $answers[$i] ?? ''); @endphp
                      <div class="multiple-section mb-3 border rounded p-3">
                        <input type="text" class="form-control mb-2" placeholder="Enter Question" name="questions[]"
                          value="{{ $q }}" />

                        <input type="text" class="form-control mb-2 answers-field"
                          placeholder="Enter MCQ Answers (Comma Separated)" name="answers[]" value="{{ $answers[$i] ?? '' }}" />

                        <select class="form-control mb-2 correct-answer-field" name="correct_answers[]">
                          <option value="">-- Select Correct Answer --</option>
                          @foreach($ansArr as $ans)
                            <option value="{{ trim($ans) }}" {{ (trim($ans) == ($correct[$i] ?? '')) ? 'selected' : '' }}>
                              {{ trim($ans) }}
                            </option>
                          @endforeach
                        </select>

                        <button type="button" class="btn btn-danger remove-section">Remove</button>
                      </div>
                    @endforeach
                  @endif

                  {{-- Blank section for new question --}}
                  <div class="multiple-section mb-3 border rounded p-3">
                    <input type="text" class="form-control mb-2" placeholder="Enter Question" name="questions[]" />
                    <input type="text" class="form-control mb-2 answers-field"
                      placeholder="Enter MCQ Answers (Comma Separated)" name="answers[]" />
                    <select class="form-control mb-2 correct-answer-field" name="correct_answers[]">
                      <option value="">-- Select Correct Answer --</option>
                    </select>
                    <button type="button" class="btn btn-danger remove-section">Remove</button>
                  </div>
                </div>

                <button type="button" class="mt-2 btn btn-primary add-section"
                  data-target="questions-wrapper-{{ $video->id }}">Add</button>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>

      </div>
    </div>
  @endforeach


  <!-- Video Description Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalDescription{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Video Description | {{ $video->class->name}} | {{ $video->subject->name}} | {{ $video->chapter->name}}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <p class="fw-bold">Video Title: {{ $video->video_title }}</p>

                <p class="fw-bold">Video Description: {{ $video->video_description }}</p>

                <br>
                <p>Notes Link: <a href="{{ $video->note_link }}" target="_blank">View</a></p>

                <p>Video Duration: {{ $video->duration }}</p>
                <p>Views: {{ $video->views }}</p>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </form>
      </div>
    </div>
  @endforeach







  <!-- Edit Video Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalEditClass{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <form class="modal-content" action="{{ route('admin.admin-videos.update', $video->id) }}" method="POST"
          enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Edit Video</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            @php
              $selectedBoardId = $video->class ? ($video->class->board_id ?? 'none') : '';
            @endphp
            <div class="row">
              <div class="col mb-3">
                <label for="edit_board_id_{{ $video->id }}" class="form-label">Choose Board</label>
                <select id="edit_board_id_{{ $video->id }}" class="form-select board-dependent-select" data-target-class="#class_id_edit{{ $video->id }}">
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
                <label for="class_id" class="form-label">Choose Class</label>
                <select name="class_id" id="class_id_edit{{ $video->id }}" class="form-select class-select">
                  <option value="">-- Select Class --</option>
                  @foreach ($classes as $class)
                    <option
                      value="{{ $class->id }}"
                      data-board-id="{{ $class->board_id ?? 'none' }}"
                      {{ $class->id == $video->class_id ? 'selected' : '' }}>
                      {{ $class->name }}{{ $class->board ? ' (' . $class->board->name . ')' : '' }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col mb-3">
                <label for="subject_id" class="form-label">Choose Subject</label>
                <select name="subject_id" id="subject_id_edit{{ $video->id }}" class="form-select subject-select">
                  <option value="" disabled>Choose Subject</option>
                  @foreach (\App\Models\Subject::where('class_id', $video->class_id)->get() as $subject)
                    <option value="{{ $subject->id }}" {{ $subject->id == $video->subject_id ? 'selected' : '' }}>
                      {{ $subject->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col mb-3">
                <label for="chapter_id" class="form-label">Choose Chapter</label>
                <select name="chapter_id" id="chapter_id_edit{{ $video->id }}" class="form-select chapter-select">
                  <option value="" disabled>Choose Chapter</option>
                  @foreach (\App\Models\Chapter::where('subject_id', $video->subject_id)->get() as $chapter)
                    <option value="{{ $chapter->id }}" {{ $chapter->id == $video->chapter_id ? 'selected' : '' }}>
                      {{ $chapter->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col mb-3">
                <label for="video_type" class="form-label">Video Type</label>
                <select name="video_type" id="video_type_edit{{ $video->id }}" class="form-select">
                  <option value="paid" {{ $video->video_type == 'paid' ? 'selected' : '' }}>Paid</option>
                  <option value="free" {{ $video->video_type == 'free' ? 'selected' : '' }}>Free</option>
                </select>
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="video_title" class="form-label">Video Title</label>
                <input type="text" class="form-control" name="video_title" value="{{ $video->video_title }}">
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="video_link" class="form-label">Video Link</label>
                <input type="text" class="form-control" name="video_link" value="{{ $video->video_link }}">
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="nameBackdrop" class="form-label">Note's Drive Link</label>
                <input type="text" class="form-control" name="note_link" id="note_link" value="{{ $video->note_link }}" />
              </div>
            </div>

            <div class="row g-2">
              <div class="col-6 mb-3">
                <label for="nameBackdrop" class="form-label">Video Duration</label>
                <input type="text" class="form-control" name="duration" id="duration" value="{{ $video->duration }}" />
              </div>

              <div class="col-6 mb-3">
                <label for="nameBackdrop" class="form-label">Views</label>
                <input type="text" class="form-control" name="views" id="views" value="{{ $video->views }}" />
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="video_description" class="form-label">Video Description</label>
                <textarea name="video_description" class="form-control" rows="5">{{ $video->video_description }}</textarea>
              </div>
            </div>

            <div class="row g-2">
              <div class="col mb-3">
                <label for="video_thumbnail" class="form-label">Video Thumbnail</label>
                <input type="file" class="form-control" name="video_thumbnail">
                @if($video->video_thumbnail)
                  <img src="{{ asset('storage/' . $video->video_thumbnail) }}" alt="Thumbnail" class="mt-2"
                    style="max-width: 120px; border-radius: 8px;">
                @endif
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


  <!-- Delete Video Modal -->
  @foreach ($videos as $video)
    <div class="modal fade" id="backDropModalDeleteClass{{ $video->id }}" data-bs-backdrop="static" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('admin.admin-videos.delete', $video->id) }}" method="POST">
          @csrf
          @method('DELETE')

          <div class="modal-header">
            <h5 class="modal-title" id="backDropModalTitle">
              Delete Video
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col mb-3">
                <p>Are you sure you want to delete this Video?</p>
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
      let subjectRoute = "{{ route('admin.get-subjects', ':classId') }}";
      let chapterRoute = "{{ route('admin.get-chapters', ':subjectId') }}";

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

      // --- Filter Bar Class -> Subject -> Chapter ---
      $('#classSelect').on('change', function () {
        let classId = $(this).val();
        $('#subjectSelect').html('<option value="">All Subjects</option>');
        $('#chapterSelect').html('<option value="">All Chapters</option>');

        if (classId) {
          let url = subjectRoute.replace(':classId', classId);
          $.get(url, function (data) {
            $.each(data, function (key, subject) {
              $('#subjectSelect').append('<option value="' + subject.id + '">' + subject.name + '</option>');
            });
          });
        }
      });

      $('#subjectSelect').on('change', function () {
        let subjectId = $(this).val();
        $('#chapterSelect').html('<option value="">All Chapters</option>');

        if (subjectId) {
          let url = chapterRoute.replace(':subjectId', subjectId);
          $.get(url, function (data) {
            $.each(data, function (key, chapter) {
              $('#chapterSelect').append('<option value="' + chapter.id + '">' + chapter.name + '</option>');
            });
          });
        }
      });

      // --- Add Toggle Form & Edit Modal Logic ---
      $(document).on('change', '.class-select', function () {
        let classId = $(this).val();
        let container = $(this).closest('.modal-body, form');
        let subjectSelect = container.find('.subject-select');
        let chapterSelect = container.find('.chapter-select');

        subjectSelect.html('<option value="" selected>-- Select Subject --</option>');
        chapterSelect.html('<option value="" selected>-- Select Chapter --</option>');

        if (classId) {
          let url = subjectRoute.replace(':classId', classId);
          $.get(url, function (data) {
            $.each(data, function (key, subject) {
              subjectSelect.append('<option value="' + subject.id + '">' + subject.name + '</option>');
            });
          });
        }
      });

      $(document).on('change', '.subject-select', function () {
        let subjectId = $(this).val();
        let container = $(this).closest('.modal-body, form');
        let chapterSelect = container.find('.chapter-select');

        chapterSelect.html('<option value="" selected>-- Select Chapter --</option>');

        if (subjectId) {
          let url = chapterRoute.replace(':subjectId', subjectId);
          $.get(url, function (data) {
            $.each(data, function (key, chapter) {
              chapterSelect.append('<option value="' + chapter.id + '">' + chapter.name + '</option>');
            });
          });
        }
      });
    });

  </script>

  <script>
    $(document).ready(function () {
      // Function to build a new section
      function buildSection() {
        return `
            <div class="multiple-section mb-3 border rounded p-3">
              <input type="text" class="form-control mb-2 question-field" 
                     placeholder="Enter Question" name="questions[]" />

              <input type="text" class="form-control mb-2 answers-field" 
                     placeholder="Enter MCQ Answers (Comma Separated)" name="answers[]" />

              <select class="form-control mb-2 correct-answer-field" name="correct_answers[]">
                <option value="">-- Select Correct Answer --</option>
              </select>

              <button type="button" class="btn btn-danger remove-section">Remove</button>
            </div>
          `;
      }

      // Add new section
      $(document).on("click", ".add-section", function () {
        let targetWrapper = $(this).data("target");
        $("#" + targetWrapper).append(buildSection());
      });

      // Remove section (ensure at least one remains)
      $(document).on("click", ".remove-section", function () {
        let wrapper = $(this).closest("[id]");
        if (wrapper.find(".multiple-section").length > 1) {
          $(this).closest(".multiple-section").remove();
        } else {
          alert("At least one question is required.");
        }
      });

      // Populate correct answer dropdown when answers field changes
      $(document).on("input", ".answers-field", function () {
        let answers = $(this).val().split(",");
        let select = $(this).closest(".multiple-section").find(".correct-answer-field");

        select.empty(); // clear old options
        select.append(`<option value="">-- Select Correct Answer --</option>`);

        answers.forEach(function (ans) {
          let trimmed = ans.trim();
          if (trimmed) {
            select.append(`<option value="${trimmed}">${trimmed}</option>`);
          }
        });
      });
    });
  </script>



@endsection