@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('loan') }}"><i class="fas fa-info"></i>
                                ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតទីតាំងថ្មី
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content" id="app">
        <div class="card card-bordered card-preview">
            <form method="post" action="{{ url('delivery/banner/store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="branch_id"
                                    class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                                <select class="form-control @error('branch_id') is-invalid @enderror" name="branch_id"
                                    id="branch_id" v-model="branch_id" required>
                                    <option value="" disabled selected>{{ trans_choice('core::general.select', 1) }}
                                    </option>
                                    @foreach ($branches as $key)
                                        <option value="{{ $key->id }}">{{ $key->name }}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="control-label">{{ trans_choice('loan::general.date', 1) }}
                                    <span class="text-danger">*</span></label>
                                <flat-pickr v-model="date" class="form-control @error('date') is-invalid @enderror"
                                    name="date" id="date" required></flat-pickr>
                                @error('date')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="title"
                                    class="control-label">{{ trans_choice('loan::general.title', 2) }}</label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror numeric" v-model="title"
                                    required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="description"
                                    class="control-label">{{ trans_choice('loan::general.description', 2) }}</label>
                                <input type="text" name="description" id="description"
                                    class="form-control @error('description') is-invalid @enderror numeric"
                                    v-model="description" required>
                                @error('description')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="group-form styled-group">
                                <label for="gallery" class="control-label">{{ trans_choice('loan::general.banner', 1) }}
                                    <span class="text-danger">*</span></label><br>
                                <div id="app">
                                    <input type="file" id="gallery" name="gallery" class="form-control file-input"
                                        accept="image/*" @change="previewImage" style="display: none;">
                                    <label for="gallery" class="custom-file-label">
                                        <img v-if="galleryPreview" :src="galleryPreview" alt="Preview"
                                            class="preview-img">
                                        <span v-else>Click to choose image</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top" style="margin-top:150px">
                    <button type="submit"
                        class="btn btn-primary float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.save', 1) }}</button>
                </div>
            </form>
            <div class="row">
                <div class="col-sm-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ trans_choice('loan::general.no', 1) }}</th>
                                <th>{{ trans_choice('loan::general.image', 1) }}</th>
                                <th>{{ trans_choice('loan::general.title', 1) }}</th>
                                <th>{{ trans_choice('loan::general.description', 1) }}</th>
                                <th>{{ trans_choice('loan::general.date', 1) }}</th>
                                <th>{{ trans_choice('loan::general.activity', 1) }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banners as $index => $banner)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if ($banner->gallery)
                                            <img src="{{ asset('storage/uploads/clients/' . $banner->gallery) }}"
                                                alt="Banner Image" style="width: 100px; height: auto;">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>{{ $banner->title }}</td>
                                    <td>{{ $banner->description }}</td>
                                    <td>{{ $banner->date }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button"
                                                id="dropdownMenuButton_{{ $banner->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu"
                                                aria-labelledby="dropdownMenuButton_{{ $banner->id }}">
                                                <a class="dropdown-item"
                                                    href="{{ url('delivery/banner/' . $banner->id . '/edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                    {{ trans_choice('loan::general.edits', 1) }}
                                                </a>
                                                <button class="dropdown-item text-danger" data-toggle="modal"
                                                    data-target="#DeleteModal_{{ $banner->id }}">
                                                    <i
                                                        class="fas fa-trash"></i>{{ trans_choice('loan::general.deletes', 1) }}
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="DeleteModal_{{ $banner->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="DeleteModalLabel_{{ $banner->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="DeleteModalLabel_{{ $banner->id }}">Confirm Deletion
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ trans_choice('loan::general.are_you_sure_do_you_want_to_delete', 1) }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">{{ trans_choice('loan::general.cancel', 1) }}</button>
                                                        <form action="{{ url('delivery/banner/' . $banner->id) }}"
                                                            method="POST" style="display:inline;">
                                                            {{ csrf_field() }}
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger">{{ trans_choice('loan::general.yes_delete', 1) }}</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }

    .styled-group {
        margin-top: 10px;
    }

    .file-input {
        padding: 80px;
        border: 2px solid #ced4da;
        border-radius: 6px;
        background-color: #f9f9f9;
        transition: border-color 0.3s;
    }

    .file-input:hover {
        border-color: #86b7fe;
    }

    .file-input:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .custom-file-label {
        width: 200px !important;
        height: 200px !important;
        border: 2px dashed #ccc;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        overflow: hidden;
        position: relative;
        text-align: center;
        color: #888;
        background-color: #f9f9f9;
    }

    .preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .dropdown-menu {
        min-width: 6rem;
    }
</style>

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                stage: 1,
                branch_id: parseInt("{{ old('branch_id', auth::user()->branch_id) }}"),
                date: "{{ old('date', date('Y-m-d')) }}",
                title: "{{ old('title') }}",
                description: "{{ old('description') }}",
                galleryPreview: null
            },
            methods: {
                previewImage(event) {
                    const file = event.target.files[0];
                    if (file && file.type.startsWith("image/")) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.galleryPreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        this.galleryPreview = null;
                    }
                }
            }
        });
    </script>
@endsection
