@extends('core::layouts.master')
@section('title')
    {{ trans_choice('core::general.edit', 1) }} {{ trans_choice('user::general.role', 1) }}
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        {{ trans_choice('core::general.edit', 1) }} {{ trans_choice('user::general.role', 1) }}
                        <a href="#" onclick="window.history.back()"
                            class="btn btn-outline-light bg-white d-none d-sm-inline-flex">
                            <em class="icon ni ni-arrow-left"></em><span>{{ trans_choice('core::general.back', 1) }}</span>
                        </a>
                    </h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a
                                href="{{url('dashboard')}}">{{ trans_choice('dashboard::general.dashboard', 1) }}</a>
                        </li>
                        <li class="breadcrumb-item"><a
                                href="{{url('user/role')}}">{{ trans_choice('user::general.role', 2) }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ trans_choice('core::general.edit', 1) }}
                            {{ trans_choice('user::general.role', 1) }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    
    
    <!-- Bootstrap Modern Edit Role UI -->
<div id="app" class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-lg-12">

      <!-- Header -->
      <div class="mb-4">
        <h3 class="fw-bold">Edit Role</h3>
        <p class="text-muted">Update role name and permissions</p>
      </div>

      <!-- Card -->
      <form method="post" action="{{ url('setting/role/' . $role->id . '/update') }}" class="card shadow-sm border-0">
        @csrf
        @method('PUT')

        <div class="card-body">

          <!-- Role Name -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Role Name</label>
            <input 
              type="text" 
              name="name" 
              v-model="name"
              class="form-control @error('name') is-invalid @enderror"
              required
            >

            @error('name')
              <div class="invalid-feedback">
                {{ $message }}
              </div>
            @enderror
          </div>

          <!-- Permission Error -->
          @error('permissions')
            <div class="alert alert-danger">
              {{ $message }}
            </div>
          @enderror

          <!-- Permissions -->
          <div>
            <h5 class="fw-semibold mb-3">Permissions</h5>

            <div v-for="(items, key) in permissions" :key="key" class="mb-4 border rounded p-3">

              <!-- Module Header -->
              <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">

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

                  <span class="badge bg-light text-dark">
                    @{{ permissions[key].length }}
                  </span>
                </div>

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
            class="btn btn-light mr-3"
          >
            Cancel
          </button>

          <button 
            type="submit"
            class="btn btn-primary"
          >
            Update Role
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
    name: @json(old('name', $role->name)),
    permissions: {!! json_encode($permissions) !!},
    selectedPermissions: @json(old('permissions', $selected_permissions)),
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