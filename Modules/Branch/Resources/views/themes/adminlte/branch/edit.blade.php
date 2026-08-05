@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit',1) }} {{ trans_choice('core::general.branch',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5>
                        {{ trans_choice('core::general.edit',1) }}{{ trans_choice('core::general.branch',1) }}
                        <a href="#" onclick="window.history.back()"
                           class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back',1) }}</span>
                        </a>
                    </h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('branch')}}">{{ trans_choice('core::general.branch',2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit',1) }}{{ trans_choice('core::general.branch',1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
        <form method="post" action="{{ url('branch/'.$branch->id.'/update') }}">
            {{csrf_field()}}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="form-group col-sm-12">
                            <label for="income_type_id" class="control-label">ហ្វ្រេនឆាយ
                            </label>
                            <v-select label="name" :options="franchises" :reduce="franchises => franchises.id" v-model="franchises_id">
                                <template #search="{attributes, events}">
                                    <input autocomplete="off" class="vs__search @error('franchises_id') is-invalid @enderror"
                                        :required="!franchises_id" v-bind="attributes" v-on="events" />
                                </template>
                            </v-select>
                            <input type="hidden" name="franchises_id" v-model="franchises_id">
                            @error('franchises_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                    </div>
                    <div class="col-md-2">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">អក្សរកាត់</label>
                                <input type="text" name="brshort" v-model="brshort"
                                       id="brshort"
                                       class="form-control @error('brshort') is-invalid @enderror" required>
                                @error('brshort')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">លេខកូដ</label>
                                <input type="text" name="brcode" v-model="brcode"
                                       id="brcode"
                                       class="form-control @error('brcode') is-invalid @enderror" required>
                                @error('brcode')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">ឈ្មោះសាខាភាសាអង់គ្លេស</label>
                                <input type="text" name="name" v-model="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name"
                                       class="control-label">ឈ្មោះសាខាភាសាខ្មែរ</label>
                                <input type="text" name="name_kh" v-model="name_kh"
                                       id="name_kh"
                                       class="form-control @error('name_kh') is-invalid @enderror" required>
                                @error('name_kh')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="open_date"
                                       class="control-label">{{trans_choice('core::general.date',1)}}{{trans_choice('core::general.open',1)}}</label>
                                <flat-pickr
                                        v-model="open_date"
                                        class="form-control  @error('open_date') is-invalid @enderror"
                                        name="open_date" required>
                                </flat-pickr>
                                @error('open_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="address"
                                       class="control-label">អាសយដ្ឋាន</label>
                                <textarea type="text" name="address" v-model="address"
                                          id="address"
                                          class="form-control @error('address') is-invalid @enderror">
                                </textarea>
                                @error('address')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="branch_number"
                                       class="control-label">លេខទូរស័ព្ទសាខា</label>
                                <textarea type="text" name="branch_number" v-model="branch_number"
                                          id="branch_number"
                                          class="form-control @error('branch_number') is-invalid @enderror">
                                </textarea>
                                @error('branch_number')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes"
                                       class="control-label">{{trans_choice('core::general.note',2)}}</label>
                                <textarea type="text" name="notes" v-model="notes"
                                          id="notes"
                                          class="form-control @error('notes') is-invalid @enderror">
                                </textarea>
                                @error('notes')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="active"
                                       class="control-label">{{trans_choice('core::general.active',1)}}</label>
                                <select class="form-control @error('active') is-invalid @enderror" name="active"
                                        id="active" v-model="active">
                                    <option value="0">{{trans_choice('core::general.no',1)}}</option>
                                    <option value="1">{{trans_choice('core::general.yes',1)}}</option>
                                </select>
                                @error('active')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        @foreach($custom_fields as $custom_field)
                            <?php
                            $field = custom_field_build_form_field($custom_field);
                            ?>
                            <div class="col-md-12">
                                <div class="form-group">
                                    @if($custom_field->type=='radio')
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @else
                                        <label class="control-label"
                                               for="field_{{$custom_field->id}}">{{$field['label']}}</label>
                                        {!! $field['html'] !!}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer border-top ">
                    <button type="submit"
                            class="btn btn-primary  float-right">{{trans_choice('core::general.save',1)}}</button>
                </div>
            </div><!-- .card-preview -->
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        var app = new Vue({
            el: "#app",
            data: {
                franchises_id: "{{old('franchises_id',$branch->franchises_id)}}",
                name: "{{old('name',$branch->name)}}",
                name_kh: "{{old('name',$branch->name_kh)}}",
                notes: `{{old('notes',$branch->notes)}}`,
                active: "{{old('active',$branch->active)}}",
                open_date: "{{old('open_date',$branch->open_date)}}",
                brshort: "{{old('brshort',$branch->brshort)}}",
                brcode: "{{old('brcode',$branch->brcode)}}",
                address: "{{old('address',$branch->address)}}",
                franchises:franchises,
                branch_number: "{{old('branch_number',$branch->branch_number)}}",
            }
        })
    </script>
@endsection
