
<x-datatable :dataTable="$dataTable" :title="__('examinations')">
    <x-slot:header>
        <div class="d-flex justify-content-between align-items-center w-100">
        <div>
            <a href="{{ route('admin.users.examinations.create',$user->id) }}" type="button" class="btn btn-primary waves-effect waves-light">
                {{ __('dataTable.add') }}
            </a>
            <a href="{{ route('admin.users.index') }}" type="button" class="btn btn-secondary waves-effect waves-light">
                {{ __('back') }}
            </a>
        </div>

        <!-- اسم المستخدم أقصى اليمين -->
        <div class="fw-bold">
         <span class="badge text-dark p-2 px-3 border" style="background-color: #d0e7ff; font-size: 1rem;">
                    {{ $user->name }}
                </span>
        </div>
        </div>
    </x-slot:header>
</x-datatable>
