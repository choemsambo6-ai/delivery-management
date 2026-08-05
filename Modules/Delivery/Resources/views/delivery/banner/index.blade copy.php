@extends('core::layouts.master')
@section('title')
    {{ trans_choice('loan::general.banner', 1) }}
@endsection

@section('content')
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <form method="post" action="{{ url('delivery/banner/store') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="card-header">
        <h5>{{ trans_choice('loan::general.add_new', 1) }}</h5>
    </div>
    <div class="card-body" id="app">
        <div class="row">
            <!-- Branch -->
            <div class="col-sm-12 col-lg-3">
                <div class="form-group">
                    <label for="branch_id" class="control-label">{{ trans_choice('core::general.branch', 1) }}</label>
                    <select class="form-control @error('branch_id') is-invalid @enderror"
                            name="branch_id" id="branch_id" v-model="branch_id" required>
                        <option value="" disabled>
                            {{ trans_choice('core::general.select', 1) }}
                        </option>
                        @foreach ($branches as $key)
                            <option value="{{ $key->id }}">{{ $key->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>

            <!-- Date -->
            <div class="col-sm-12 col-lg-3">
                <div class="form-group">
                    <label for="date" class="control-label">{{ trans_choice('loan::general.date', 1) }}
                        <span class="text-danger">*</span>
                    </label>
                    <flat-pickr v-model="date" class="form-control @error('date') is-invalid @enderror"
                                name="date" id="date" required></flat-pickr>
                    @error('date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>

            <!-- Title -->
            <div class="col-sm-12 col-lg-3">
                <div class="form-group">
                    <label for="title">{{ trans_choice('loan::general.title', 1) }}
                        <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control" value="" required>
                    @error('title')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="col-sm-12 col-lg-3">
                <div class="form-group">
                    <label for="description">{{ trans_choice('loan::general.description', 1) }}
                        <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="description" class="form-control" value="" required>
                    @error('description')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

                                <div class="col-sm-12 col-lg-3">
                                    <div class="group-form styled-group">
                                        <label for="gallery"
                                            class="control-label">{{ trans_choice('loan::general.banner', 1) }}
                                            <span class="text-danger">*</span>
                                        </label><br>

                                        <!-- File Input -->
                                        <div id="app">
                                            <!-- Hidden real file input -->
                                            <input type="file" id="gallery" class="form-control file-input" accept="image/*" @change="previewImage"
                                                style="display: none;">

                                            <!-- Custom input label acting as preview box -->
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
                </div>
                <div class="card-footer text-right">
                     <button type="submit" @click="is_loads(true)" id="is_confrim"
                        class="btn btn-primary  float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif">{{ trans_choice('core::general.save', 1) }}</button>
                    </button>
                </div>
                </form>
                <hr>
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
                            {{-- <tbody>
                                @if (isset($banners) && $banners->isNotEmpty())
                                    @foreach ($banners as $key)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <img style="width:150px;height:120px"
                                                    src="{{ asset('Uploads/' . $key->gallery) }}" alt="Banner image">
                                            </td>
                                            <td>{{ $key->title }}</td>
                                            <td>{{ $key->description }}</td>
                                            <td>{{ $key->date }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <a href="{{ url('banner/' . $key->id . '/edit') }}"
                                                            class="dropdown-item">
                                                            <i
                                                                class="fa fa-edit"></i>{{ trans_choice('loan::general.modify', 1) }}</span>
                                                        </a>
                                                        <a href="javascript:void(0)" data-toggle="modal"
                                                            data-target="#DeleteModal" class="dropdown-item"
                                                            onclick="deleteData({{ $key->id }})">
                                                            <i class="fa fa-trash"
                                                                aria-hidden="true">{{ trans_choice('loan::general.delete', 1) }}</i>
                                                            <span></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            {{ trans_choice('loan::general.not_found', 1) }}</td>
                                    </tr>
                                @endif
                            </tbody> --}}
                        </table>
                        <div id="DeleteModal" class="modal fade text-danger" role="dialog" data-backdrop="static">
                            <div class="modal-dialog">
                                <form action="" id="deleteForm" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">
                                                {{ trans_choice('loan::general.delete_information', 1) }}</h4>
                                        </div>
                                        <div class="modal-body">
                                            <p class="text-center">
                                                {{ trans_choice('loan::general.are_you_sure_do_you_want_to_delete', 1) }}
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-success btn-square"
                                                data-dismiss="modal">
                                                {{ trans_choice('setting::general.cancel', 1) }}
                                            </button>
                                            <button type="submit" class="btn btn-danger btn-square">
                                                {{ trans_choice('setting::general.yes_delete', 1) }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <style scoped>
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
            width: 200px;
            height: 200px;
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


    </style>

@endsection
@section('scripts')
    <script>
       


        var app = new Vue({
            el: '#app',
            data: function() {
                return {
                    branch_id: parseInt("{{ old('branch_id', auth::user()->branch_id) }}"),
                    description: `{{ old('description') }}`,
                    title: `{{ old('title') }}`,
                    date: "{{ old('date', date('Y-m-d')) }}",
                    galleryPreview: null
                };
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
