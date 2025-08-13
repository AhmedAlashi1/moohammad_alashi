<?php

namespace App\DataTables;

use App\Models\LensType;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class LensTypeDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($lens_types) {
                $viewData = [
                    'id' => $lens_types->id,
                    'name' => $lens_types->name,
                    'nameUrl' => 'lens_type',
                    'routeEdit' => 'admin.lens-types.edit',
                    'routeDelete' => 'admin.lens-types.destroy',
                ];
                return view('components.datatable.actions', $viewData);
            })

            ->editColumn('created_at', fn($row) => $row->created_at?->format('Y-m-d H:i'))
            ->rawColumns(['status','action'])
            ->setRowId('id');
    }

    public function query(LensType $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(3, 'asc'); // order_by ASC
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(60),
            Column::make('name')->title('Name'),
            Column::make('created_at')->title('Created At'),
            Column::computed('action')
                ->title('Actions')
                ->exportable(false)->printable(false)
                ->width(120)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'LensTypes_' . date('YmdHis');
    }
}
