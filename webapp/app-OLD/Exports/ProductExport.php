<?php

namespace App\Exports;

use App\Models\product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return product::all();
    }

    public function headings(): array
    {
        return [
            'Product ID',
            'Product',
            'Model',
            'Price',
            'Sale Price',
        ];
    }
    public function map($product): array
    {
        return [
            $product->id,
            $product->product_name,
            $product->product_model,
            $product->product_price,
            $product->product_sale_price,
        ];
    }
}
