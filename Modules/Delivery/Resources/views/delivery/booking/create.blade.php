@extends('core::layouts.master')
@section('title')
    {{ trans_choice('delivery::general.add_booking', 1) }}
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
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('booking') }}"><i class="fas fa-cogs"></i>
                                 {{ trans_choice('delivery::general.booking_transaction', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('delivery::general.add_booking', 1) }}

                                <a href="#" onclick="window.history.back()" style="color:#007bff"
                                    class="btn-sm d-none d-sm-inline-flex">
                                    <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                                </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content" id="app">
       <form method="post" action="{{ url('booking/store') }}" enctype="multipart/form-data" @submit.prevent="handleSubmit">
            {{ csrf_field() }}
            <div class="card card-bordered card-preview">
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="client_id"
                                    class="control-label">{{ trans_choice('client::general.shop_name', 1) }} <span class="text-danger">*</span> </label>
                                <v-select label="names" :options="clients" :reduce="client => client.id"
                                  v-model="client_id">
                                    <template #search="{attributes, events}">
                                        <input autocomplete="off"
                                            class="vs__search @error('client_id') is-invalid @enderror" v-bind="attributes"
                                            v-bind:required="!client_id" v-on="events" />
                                    </template>
                                </v-select>
                                <input type="hidden" name="client_id" v-model="client_id">
                                @error('client_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="number_booking" class="control-label">{{ trans_choice('delivery::general.total_packages', 1) }}</label>
                                <input type="text" name="number_booking" id="number_booking"
                                    class="form-control @error('number_booking') is-invalid @enderror numeric"
                                    v-model="number_booking" required>
                                @error('number_booking')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="address" class="control-label">{{ trans_choice('delivery::general.address', 1) }}</label>
                                <input type="text" name="address" id="address"
                                    class="form-control @error('address') is-invalid @enderror numeric"
                                    v-model="address" required>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date"
                                    class="control-label">{{ trans_choice('delivery::general.date', 1) }} <span class="text-danger">*</span> </label>
                                <flat-pickr v-model="date" class="form-control  @error('date') is-invalid @enderror"
                                    name="date" id="date" required>
                                </flat-pickr>
                                @error('date')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes"
                                    class="control-label">{{ trans_choice('core::general.file', 2) }}</label>
                                <input type="file" name="file_image[]"
                                    accept="image/*"
                                    multiple
                                    @change="onSelectImage($event, 0)"
                                    id="file_image" 
                                    class="form-control  @error('file_image') is-invalid @enderror" step='any' required
                                    
                                    >
                                @error('file_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes"
                                    class="control-label">{{ trans_choice('core::general.note', 2) }}</label>
                                <textarea type="text" name="notes" v-model="notes" id="notes"
                                    class="form-control @error('notes') is-invalid @enderror" rows="1">
                                    </textarea>
                                @error('notes')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12 p-0">
                            <table class="table table-striped table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans_choice('delivery::general.no', 1) }}</th>
                                        <th style="text-align:left;white-space: nowrap;">{{ trans_choice('delivery::general.image', 1) }}</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody">
                                    <tr v-for="(content, index) in tableRows" :key="index">
                                        <td>1</td>
                                        
                                        <td style="height:100px">
                                            <div v-if="preview_image[index] && preview_image[index].length"
                                                style="display:flex; flex-wrap:wrap; gap:8px; margin-top:10px;">
                                                <img v-for="(image, imageIndex) in preview_image[index]"
                                                    :key="index + '-' + imageIndex"
                                                    :src="image"
                                                    style="width:120px;" />
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                </div>
                                            </div>
                                        </td>               
                                        <td style="">
                                            <div class="row" style="text-align:center">
                                                <div class="form-group" style="text-align:center"> 
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                       
                    </div>

                </div>
                <div class="card-footer border-top ">
                    <button type="submit" 
                            class="btn btn-primary float-right @if (Auth()->user()->eod_enable == 1) isDisabled @endif"
                            :disabled="submitting">
                            <span v-if="submitting">Saving...</span>
                            <span v-else>{{ trans_choice('core::general.save', 1) }}</span>
                        </button>
                </div>
            </div>
        </form>
    </section>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                stage: 1,
                notes: "{{ old('notes') }}",
                number_booking: "{{ old('number_booking') }}",
                client_id: "{{ old('client_id') }}",
                date: "{{ old('date', date('Y-m-d')) }}",
                file_image: [],
                preview_image: [],
                submitting: false,
                address: '',
                test: [],
                
                clients: clients,
                tableRows:['Table Row 1'],
            },
            created: function() {},
            watch: {
                

            },
            computed: {},
            methods: {
                handleSubmit(event) {
                    // 1. Get the form element
                    const form = event.target;

                    // 2. Check if browser validation (required fields, etc.) passes
                    if (!form.checkValidity()) {
                        // If form is invalid, trigger the browser's validation UI
                        form.reportValidity();
                        return;
                    }

                    // 3. If valid, disable the button
                    this.submitting = true;

                    // 4. Manually submit the form
                    form.submit();
                },

                is_loads() {
                    this.is_load = true;
                    $("#is_confrim").hide();
                    $("#is_show").show();
                    $("#is_close").hide();
                },
                onSelectImage(event, index) {
                    const files = Array.from(event.target.files || []);
                    this.$set(this.file_image, index, files);

                    const previews = files.map(file => URL.createObjectURL(file));
                    this.$set(this.preview_image, index, previews);
                },
                addTableRow(focus = true) {
                    this.counter++;
                    this.tableRows.push("Table Row " + this.counter);
                },
                deleteRow(index, invoice_product) {
                    this.tableRows.splice(index, 1);
                },
            }
        });
    </script>
@endsection
