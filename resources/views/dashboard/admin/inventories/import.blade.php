@extends('dashboard.layouts.master')
@section('title', 'Import Inventories')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">Import Inventories from Excel</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{--            <a href="{{ route('inventories.import.template') }}" class="btn btn-outline-secondary mb-3">--}}
            {{--                Download CSV Template--}}
            {{--            </a>--}}

            <form action="{{ route('admin.inventories.import.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Excel File (xlsx/xls/csv)</label>
                    <input type="file" name="file" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Import</button>
                <a href="{{ route('admin.inventories.index') }}" class="btn btn-light">Back</a>
            </form>
        </div>
    </div>
@endsection
