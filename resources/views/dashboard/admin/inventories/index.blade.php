
<x-datatable :dataTable="$dataTable" :title="__('inventories')">
    <x-slot:header>
        <a href="{{ route('admin.inventories.create') }}" type="button" class="btn btn-primary waves-effect waves-light">{{__('dataTable.add')}}</a>
        <a href="{{ route('admin.inventories.import') }}" class="btn btn-success waves-effect waves-light">{{__('import excel')}}</a>
    </x-slot:header>
</x-datatable>
