@extends('core::layouts.master')
@section('title')
    បង្កើត​ ការកត់ចំណាំ
@endsection
<style>
    .isDisabled {
        color: currentColor;
        cursor: not-allowed;
        opacity: 0.5;
        text-decoration: none;
        pointer-events: none;
    }
</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                            href="{{url('dashboard')}}"><i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                            href="{{url('loan')}}"><i class="fas fa-info"></i>  ប្រតិបត្ដិការ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-eye"></i> បង្កើតការកត់ចំណាំ

                            <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                            <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back',1) }}</span>
                            </a>
                        </li>

                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('delivery/reason_cancel/store_remark') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                    <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_en"
                                    class="control-label">ឈ្មោះជាភាសាអង់គ្លេស</label>
                                <input type="text" name="name_en"
                                    id="name_en"
                                    class="form-control @error('name_en') is-invalid @enderror numeric"
                                    v-model="name_en" required>
                                @error('name_en')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name_kh"
                                    class="control-label">ឈ្មោះជាភាសាខ្មែរ</label>
                                <input type="text" name="name_kh"
                                    id="name_kh"
                                    class="form-control @error('name_kh') is-invalid @enderror numeric"
                                    v-model="name_kh" required>
                                @error('name_kh')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div> 
                       
                       
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                        class="btn btn-primary  float-right @if(Auth()->user()->eod_enable==1) isDisabled @endif">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div>
        </form>
    </section>
@endsection

@section('scripts')
    <script>
       
    </script>
@endsection