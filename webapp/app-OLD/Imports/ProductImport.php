<?php

namespace App\Imports;

use App\Models\product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $name = trim($row['product']);
        //echo $name;
        var_dump($row);
        return new product([
            'product_name'     => $name,
            'product_slug'    => strtolower(trim(preg_replace('/[\s-]+/', '-', preg_replace('/[^A-Za-z0-9-]+/', '-', preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $name))))), '-')),
            'product_model'    => trim($row['model']),
            'product_price'    => trim($row['price']),
            'product_sale_price'    => trim($row['sale_price']),
            'product_quantity'    => trim($row['quantity']),
            'tax'    => trim($row['tax']),
            'product_short_description'    => trim($row['short_description']),
        ]);
    }
}
