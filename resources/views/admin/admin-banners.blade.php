@extends('admin.layouts.app')

@section('title', 'App Banners (Ads) - Schoolwala')

@section('content')

<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="d-flex align-items-end row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary">
              App Ad Banners Carousel
            </h5>
            <p class="mb-4">
              Upload promotional/ad banners shown after the student profile card in the app.
            </p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-end">
          <div class="card-body d-flex justify-content-sm-end justify-content-center align-items-center">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="collapse"
              data-bs-target="#addBannerToggleForm"
              aria-expanded="false"
              aria-controls="addBannerToggleForm">
              <i class="bx bx-plus me-1"></i> Add Banner
            </button>
          </div>
        </div>

        <!-- Toggle Add Banner Form -->
        <div class="col-lg-12 px-4">
          <div class="collapse mb-3" id="addBannerToggleForm">
            <div class="card border shadow-none bg-light">
              <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                  <i class="bx bx-plus-circle me-1"></i> Upload New Ad Banner
                </h6>
                <form method="POST" action="{{ route('admin.admin-banners.store') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="row g-3 align-items-end">
                    <div class="col-md-3 col-sm-12">
                      <label class="form-label small mb-1 fw-bold">Banner Image <span class="text-danger">*</span></label>
                      <input type="file" class="form-control form-control-sm" name="image" accept="image/*" required />
                    </div>
                    <div class="col-md-3 col-sm-12">
                      <label class="form-label small mb-1 fw-bold">Title (Optional)</label>
                      <input type="text" class="form-control form-control-sm" name="title" placeholder="e.g., Summer Offer" />
                    </div>
                    <div class="col-md-3 col-sm-12">
                      <label class="form-label small mb-1 fw-bold">Click URL (Optional)</label>
                      <input type="url" class="form-control form-control-sm" name="link_url" placeholder="https://schoolwala.info/..." />
                    </div>
                    <div class="col-md-1 col-sm-6">
                      <label class="form-label small mb-1 fw-bold">Order</label>
                      <input type="number" class="form-control form-control-sm" name="sort_order" value="0" />
                    </div>
                    <div class="col-md-2 col-sm-6 d-flex gap-2">
                      <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bx bx-save me-1"></i> Upload
                      </button>
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="collapse"
                        data-bs-target="#addBannerToggleForm">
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
                  <th style="width: 60px;">SL</th>
                  <th style="width: 160px;">Banner</th>
                  <th>Title</th>
                  <th>Link URL</th>
                  <th style="width: 90px;" class="text-center">Order</th>
                  <th style="width: 100px;" class="text-center">Status</th>
                  <th style="width: 180px;" class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @forelse($banners as $banner)
                <tr>
                  <td><strong>{{ $loop->iteration }}</strong></td>
                  <td>
                    <img
                      src="{{ asset('storage/' . $banner->image) }}"
                      alt="{{ $banner->title ?? 'Banner' }}"
                      style="width: 140px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;" />
                  </td>
                  <td>{{ $banner->title ?? '-' }}</td>
                  <td>
                    @if($banner->link_url)
                      <a href="{{ $banner->link_url }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 220px;">
                        {{ $banner->link_url }}
                      </a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td class="text-center">{{ $banner->sort_order }}</td>
                  <td class="text-center">
                    @if($banner->is_active)
                      <span class="badge bg-label-success">Active</span>
                    @else
                      <span class="badge bg-label-secondary">Inactive</span>
                    @endif
                  </td>
                  <td class="text-center">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-primary me-1"
                      data-bs-toggle="modal"
                      data-bs-target="#editBannerModal{{ $banner->id }}">
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteBannerModal{{ $banner->id }}">
                      <i class="bx bx-trash"></i>
                    </button>
                  </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editBannerModal{{ $banner->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content" method="POST" action="{{ route('admin.admin-banners.update', $banner->id) }}" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Banner</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label">Replace Image (Optional)</label>
                          <input type="file" class="form-control" name="image" accept="image/*" />
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Title</label>
                          <input type="text" class="form-control" name="title" value="{{ $banner->title }}" />
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Click URL</label>
                          <input type="url" class="form-control" name="link_url" value="{{ $banner->link_url }}" />
                        </div>
                        <div class="row">
                          <div class="col-6 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" class="form-control" name="sort_order" value="{{ $banner->sort_order }}" />
                          </div>
                          <div class="col-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeSwitch{{ $banner->id }}" {{ $banner->is_active ? 'checked' : '' }} />
                              <label class="form-check-label" for="activeSwitch{{ $banner->id }}">Active</label>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                      </div>
                    </form>
                  </div>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteBannerModal{{ $banner->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered modal-sm">
                    <form class="modal-content" method="POST" action="{{ route('admin.admin-banners.delete', $banner->id) }}">
                      @csrf
                      @method('DELETE')
                      <div class="modal-header">
                        <h5 class="modal-title text-danger">Delete Banner?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <p class="mb-0">Are you sure you want to delete this ad banner?</p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </div>
                    </form>
                  </div>
                </div>
                @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    No ad banners uploaded yet. Click <strong>Add Banner</strong> to upload.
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

@endsection
