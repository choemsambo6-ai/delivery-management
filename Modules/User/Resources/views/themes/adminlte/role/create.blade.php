@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.add',1) }} {{ trans_choice('user::general.role',1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a
                                    href="{{url('dashboard')}}"> <i class="fas fa-home"></i> {{ trans_choice('dashboard::general.dashboard',1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                    href="{{url('user/role')}}"><i class="fas fa-cogs"></i> {{ trans_choice('user::general.access_rights',1) }}</a>
                        </li>
                        <li class="breadcrumb-item active"><i class="fas fa-plus"></i> {{ trans_choice('user::general.create_new_role',1) }}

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



<!-- Bootstrap Modern Create Role UI -->
<div id="app" class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-12">

      <!-- Header -->
      <div class="mb-4">
        <h3 class="fw-bold">Create New Role</h3>
        <p class="text-muted">Define role name and assign permissions</p>
      </div>

      <!-- Card -->
      <form method="post" action="{{ url('setting/role/store') }}" class="card shadow-sm border-0">
        {{ csrf_field() }}

        <div class="card-body">

          <!-- Role Name -->
          <div class="mb-4">
                <label class="form-label fw-semibold">Role Name</label>

                <input 
                    type="text" 
                    name="name" 
                    v-model="name"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Enter role name"
                    required
                >

                @error('name')
                    <div class="invalid-feedback">
                    {{ $message }}
                    </div>
                @enderror
            </div>

          <!-- Permissions -->
          <div>
            <h5 class="fw-semibold mb-3">Permissions</h5>

            <div v-for="(items, key) in permissions" :key="key" class="mb-4 border rounded p-3">
              
                        <!-- Module Header -->
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">

                <!-- Left: Checkbox + Title -->
                <div class="d-flex align-items-center gap-2 ml-3">
                    <input 
                    class="form-check-input mt-0"
                    type="checkbox" 
                    :id="key"
                    :checked="isModuleChecked(key)"
                    @change="toggleModule(key)"
                    >

                    <label class="fw-semibold mb-0" :for="key">
                    @{{ key }}
                    </label>

                    <!-- Count Badge -->
                    <span class="badge bg-light text-dark">
                    @{{ permissions[key].length }}
                    </span>
                </div>

                <!-- Right: Toggle Button -->
                <button 
                    type="button" 
                    class="btn btn-sm"
                    :class="isModuleChecked(key) ? 'btn-outline-danger' : 'btn-outline-primary'"
                    @click="toggleModule(key)"
                >
                    <i :class="isModuleChecked(key) ? 'fas fa-times' : 'fas fa-check'"></i>
                    @{{ isModuleChecked(key) ? 'Unselect All' : 'Select All' }}
                </button>

                </div>
              <!-- Permission Grid -->
              <div class="row ml-4">
                <div 
                  class="col-md-6 mb-2" 
                  v-for="permission in items" 
                  :key="permission.id"
                >
                  <div class="form-check rounded px-2 py-2">
                    <input 
                      class="form-check-input"
                      type="checkbox"
                      name="permissions[]"
                      :value="permission.id"
                      v-model="selectedPermissions"
                      :data-parent="key"
                      :id="'perm_'+permission.id"
                    >
                    <label 
                      class="form-check-label"
                      :for="'perm_'+permission.id"
                    >
                      @{{ permission.display_name }}
                    </label>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>

        <!-- Footer -->
        <div class="card-footer bg-white d-flex justify-content-end gap-2">
          <button 
            type="button" 
            onclick="window.history.back()"
            class="btn btn-light ml-3"
          >
            Cancel
          </button>

          <button 
            type="submit"
            class="btn btn-success"
          >
            Save Role
          </button>
        </div>

      </form>

    </div>
  </div>
</div>


@endsection
@section('scripts')

<script>
new Vue({
  el: "#app",
  data: {
    name: "{{ old('name') }}",
    permissions: {!! json_encode($permissions) !!},
    selectedPermissions: @json(old('permissions', [])),
    },
  methods: {
  toggleModule(module) {
    const modulePermissions = this.permissions[module];
    const ids = modulePermissions.map(p => p.id);

    const allSelected = ids.every(id => this.selectedPermissions.includes(id));

    if (allSelected) {
      this.selectedPermissions = this.selectedPermissions.filter(id => !ids.includes(id));
    } else {
      this.selectedPermissions = [...new Set([...this.selectedPermissions, ...ids])];
    }
  },

  isModuleChecked(module) {
    const ids = this.permissions[module].map(p => p.id);
    return ids.every(id => this.selectedPermissions.includes(id));
  }
}
});
</script>


@endsection