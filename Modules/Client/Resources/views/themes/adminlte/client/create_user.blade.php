@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('user::general.user',1) }}
@endsection
@section('content')
    <div class="nk-block-head-content mb-4" style="padding:0px 20px">
        <div class="nk-block-head nk-block-head-sm">
            <div class="nk-block-between">
                <div class="nk-block-head-content">
                    <h3 class="nk-block-title page-title">{{ trans_choice('core::general.add',1) }} {{ trans_choice('user::general.user',1) }}</h3>
                    <div class="nk-block-des text-soft">

                    </div>
                </div><!-- .nk-block-head-content -->
                <div class="nk-block-head-content">
                    <a href="#" onclick="window.history.back()"
                       class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                        <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                    </a>

                </div><!-- .nk-block-head-content -->
            </div><!-- .nk-block-between -->
        </div>
    </div>
    <div class="nk-block nk-block-lg" id="app" style="padding:10px 20px">
        <form method="post" action="{{ url('client/'.$client->id.'/user/store') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-inner">
                    <div >
                        <div class="row gy-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="first_name"
                                           class="control-label">{{trans('user::general.name')}}</label>
                                    <input type="text" name="first_name" v-model="first_name"
                                           id="first_name" readonly
                                           class="form-control @error('first_name') is-invalid @enderror" required>
                                    @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email"
                                           class="control-label">{{trans_choice('user::general.email',1)}}</label>
                                    <input type="email" name="email" id="email" v-model="email" readonly
                                           class="form-control @error('email') is-invalid @enderror"
                                           required>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="password"
                                           class="control-label">{{trans_choice('user::general.password',1)}}</label>
                                    <input type="text" name="password" id="password" v-model="password" readonly
                                           class="form-control @error('password') is-invalid @enderror"
                                           required>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="password_confirmation"
                                           class="control-label">{{trans_choice('user::general.password_confirmation',1)}}</label>
                                    <input type="text" name="password_confirmation" readonly
                                           v-model="password_confirmation" id="password_confirmation"
                                           class="form-control @error('password_confirmation') is-invalid @enderror"
                                           required>
                                    @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                         <div class="row gy-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"
                                           class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                    <textarea type="text" name="notes" id="notes" v-model="notes"
                                              class="form-control @error('notes') is-invalid @enderror"
                                              rows="3"></textarea>
                                    @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <input type="text" name="client_id" v-model="client_id" id="client_id" hidden>
                        <input type="text" name="photo" v-model="photo" id="photo" hidden>
                        <input type="text" name="gender" v-model="gender" id="gender" hidden>
                        <input type="text" name="phone" v-model="phone" id="phone" hidden>
                        <input type="text" name="last_name" v-model="last_name" id="last_name" hidden>
                        <input type="text" name="roles[]" value="2" id="role_id" hidden>
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
    </div>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                 client_id: "{{old('client_id',$client->id)}}",
                photo: "{{old('photo',$client->photo)}}",
                first_name: "{{old('first_name',$client->first_name)}}",
                last_name: "{{old('last_name','')}}",
                phone: "{{old('phone',$client->mobile)}}",
                email: "{{old('email',$client->mobile.'@gmail.com')}}",
                gender: "{{ old('gender', $client->gender ?? 'male') }}",
                notes: "{{old('notes')}}",
                address: "{{old('address')}}",
                password: "{{old('password',$client->mobile)}}",
                password_confirmation: "{{old('password_confirmation',$client->mobile)}}",
            }
        })
    </script>
@endsection