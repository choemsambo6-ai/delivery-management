@extends('core::layouts.master')

@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ __('Stock') }}
@endsection

@section('content')
    {{-- Messages --}}
    @if (session('msg'))
        <div class="alert alert-success">{{ session('msg') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">
                            <a href="{{ url('dashboard') }}">
                                <i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('inventory/add_stock') }}">
                                <i class="fas fa-info"></i> ប្រតិបត្ដិការសិស្ស
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-eye"></i> បង្កើតទីតាំងថ្មី
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm d-none d-sm-inline-flex">
                                <span>
                                    <i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}
                                </span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">

                {{-- OLD style header --}}
                <div class="card-header">
                    <h3 class="card-title text-dark mt-1">{{ trans('loan::general.add_stock') }}</h3>
                    <div class="card-tools float-right">
                        <a href="" class="btn btn-primary btn-sm">
                            <i class="fas fa-upload"></i> {{ trans('loan::general.import_stock') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Form --}}
                    <form id="form1" action="{{ url('inventory/add_stock') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            {{-- Item Category --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="item_category">
                                        {{ trans('loan::general.category') }} <sup  style="color:red;font-weight:bold">*</sup>
                                    </label>
                                    <select id="item_category" name="item_category" class="form-control select2-1">
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($itemCategory as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ request('item_category') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->item_category }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('item_category')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Group --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="group">
                                        {{ trans('loan::general.group') }} <sup  style="color:red;font-weight:bold">*</sup>
                                    </label>
                                    <select id="group" name="group" class="form-control select2-1">
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($itemGroupCategory as $grp)
                                            <option value="{{ $grp->id }}"
                                                {{ request('group') == $grp->id ? 'selected' : '' }}>
                                                {{ $grp->group }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('group')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Material Fee / Item Code --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="item_code">
                                        {{ trans('loan::general.material_fee') }} <sup  style="color:red;font-weight:bold">*</sup>
                                    </label>
                                    <div class="input-group">
                                        <select id="item_code" name="item_code" class="form-control">
                                            <option value="">{{ __('Select') }}</option>
                                            @foreach ($allItems as $it)
                                                <option value="{{ $it->item_code }}"
                                                    {{ request('item_code') == $it->item_code ? 'selected' : '' }}>
                                                    {{ $it->item_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="input-group-append">
                                            <button type="submit" name="search" id="search-btn"
                                                class="btn btn-flat btn-primary">
                                                <i class="fas fa-shopping-cart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ url('inventory/add_stock') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </form>


                    {{-- Items Table --}}
                    @if ($items->count() > 0)
                        <form action="{{ url('inventory/add_stock_save') }}" method="POST" class="mt-3">
                            @csrf
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{ trans('loan::general.item_code') }}</th>
                                            <th>{{ trans('loan::general.qty') }}</th>
                                            <th>{{ trans('loan::general.price') }}</th>
                                            <th>{{ trans('loan::general.group') }}</th>
                                            <th>{{ trans('loan::general.category') }}</th>
                                            <th class="text-center">{{ trans('loan::general.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $index => $item)
                                            <tr>
                                                <td>{{ $items->firstItem() + $index }}</td>
                                                <td>
                                                    {{ $item->item_code }}
                                                    <input type="hidden" name="item_codes[]"
                                                        value="{{ $item->item_code }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="quantities[]" value="{{ $item->quantity }}"
                                                        class="form-control form-control-sm" min="0">
                                                </td>
                                                <td>
                                                    <input type="number" name="prices[]" value="{{ $item->unit_price }}"
                                                        class="form-control form-control-sm" step="0.01" min="0">
                                                </td>
                                                <td>{{ $item->group_name }}</td>
                                                <td>{{ $item->item_category }}</td>
                                                <td class="text-center">
                                                    <a href="{{ url('inventory/add_stock_delete/' . $item->item_code) }}"
                                                        class="btn btn-sm"
                                                        onclick="return confirm('Are you sure to delete this item?')">
                                                        <i class="fas fa-trash-alt text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 text-right">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> {{ trans('loan::general.save') }}
                                </button>
                            </div>

                            {{-- Pagination --}}
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of
                                    {{ $items->total() }} entries
                                </small>
                                <div>
                                    {{ $items->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning mt-4">
                            <i class="fas fa-info-circle"></i> No items found for the selected filters.
                        </div>
                        {{-- <div class="text-right">
                            <button type="button" class="btn btn-info">
                                {{ trans('loan::general.save') }}
                            </button>
                        </div> --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
