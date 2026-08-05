@extends('core::layouts.master')

@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ __('Stock Adjustment') }}
@endsection

@section('content')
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
                        <li class="breadcrumb-item active">
                            {{ __('Stock Adjustment') }}
                            <a href="#" onclick="window.history.back()"
                                class="btn btn-outline-light btn-danger btn-sm ml-2">
                                <i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}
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
                <div class="card-header">
                    <h3 class="card-title">{{ trans('loan::general.stock_adjustment') }}</h3>
                </div>
                <div class="card-body">
                    {{-- Filter Form --}}
                    <form action="{{ url('inventory/add_stock_adjustment') }}" method="GET">
                        <div class="row">
                            {{-- Item Category --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans('loan::general.category') }}</label>
                                    <select name="item_category" class="form-control select2-1">
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($itemCategoryList as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ request('item_category') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->item_category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- Group --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans('loan::general.group') }}</label>
                                    <select name="group" class="form-control select2-1">
                                        <option value="">{{ __('Select') }}</option>
                                        @foreach ($itemGroupCategoryList as $grp)
                                            <option value="{{ $grp->id }}"
                                                {{ request('group') == $grp->id ? 'selected' : '' }}>
                                                {{ $grp->group }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- Item Code --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ trans('loan::general.material_fee') }}</label>
                                    <div class="input-group">
                                        <select name="item_code" class="form-control">
                                            <option value="">{{ __('Select') }}</option>
                                            @foreach ($allItems as $it)
                                                <option value="{{ $it->item_code }}"
                                                    {{ request('item_code') == $it->item_code ? 'selected' : '' }}>
                                                    {{ $it->item_code }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary"><i
                                                    class="fas fa-shopping-cart"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Actions --}}
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i>
                                {{ __('Filter') }}</button>
                            <a href="{{ url('inventory/add_stock_adjustment') }}" class="btn btn-secondary"><i
                                    class="fas fa-redo"></i> Reset</a>
                        </div>
                    </form>

                    {{-- Items Table --}}
                    @if ($items->count())
                        <form action="{{ url('inventory/add_stock_adjustment_save') }}" method="POST" class="mt-3">
                            @csrf
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{ trans('loan::general.item_code') }}</th>
                                            <th>{{ trans('loan::general.qty') }}</th>
                                            <th>{{ trans('loan::general.remark') }}</th>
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
                                                    <input type="hidden" name="stock_adjustment_ids[]"
                                                        value="{{ $item->id }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="quantities[]" value="{{ $item->quantity }}"
                                                        class="form-control form-control-sm" min="0">
                                                </td>
                                                <td>
                                                    <input type="text" name="descriptions[]"
                                                        value="{{ $item->description }}"
                                                        class="form-control form-control-sm">
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ url('inventory/add_stock_adjustment_delete/' . $item->id) }}"
                                                        onclick="return confirm('Are you sure to delete this adjustment?')">
                                                        <i class="fas fa-trash-alt text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{-- Save button --}}
                            <div class="mt-3 text-right">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i>
                                    {{ trans('loan::general.save') }}</button>
                            </div>
                            {{-- Pagination --}}
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Showing {{ $items->firstItem() ?? 0 }} to
                                    {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} entries</small>
                                {{ $items->links() }}
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning mt-4"><i class="fas fa-info-circle"></i> No items found for the
                            selected filters.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
