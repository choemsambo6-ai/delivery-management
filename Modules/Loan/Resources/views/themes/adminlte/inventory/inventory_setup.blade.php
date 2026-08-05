@extends('core::layouts.master')

@section('title', trans('setting::general.system_settings'))

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}"><i class="fas fa-home"></i>
                                {{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ url('setting/inventory_setup') }}"><i class="fas fa-cogs"></i>
                                ការកំណត់ផ្សេងៗ</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> បង្កើតថ្នាក់សិក្សា
                            <a href="#" onclick="window.history.back()" style="color:#007bff"
                                class="btn-sm d-none d-sm-inline-flex">
                                <span><i class="fas fa-arrow-left"></i> {{ trans_choice('core::general.back', 1) }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            @include('loan::themes.adminlte.inventory.inventory_slidebar')

            <!-- Main Content -->
            <div class="col-md-10">
                <main id="main-content" class="bg-light rounded shadow-sm p-4">
                    <h4 class="mb-3">{{ trans('setting::general.welcome_to_content_area') }}</h4>
                    <p class="text-muted">{{ trans('setting::general.main_content_description') }}</p>
                    <!-- AJAX content will be loaded here -->
                </main>
            </div>
        </div>
    </div>
@endsection
