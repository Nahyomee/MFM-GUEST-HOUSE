<?php

namespace App\Exports;

use App\Models\Financials;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FinancialRecordsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */


    public function __construct(public $records){

    }

    public function headings(): array
    {
        return [
            'Type',
            'Category',
            'Description',
            'Amount',
            'Date',
        ];
    }

    public function collection()
    {
        $selectCols = ['type', 'category', 'description', 'amount', 'date'];
        return Financials::whereIn('id', $this->records)->get($selectCols);
    }
}
