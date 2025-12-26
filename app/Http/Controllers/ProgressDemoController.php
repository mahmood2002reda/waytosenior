<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use App\Events\ProgressUpdated;

class ProgressDemoController extends Controller
{
    public function index()
    {
       
 
    //    $user=item::get()->last();
    //    dd($user);
        return view('progress-demo');
    }

    public function start(Request $request)
    {
        try{  Item::create([
    'item_name' => 'منتج جديد',
    'sale_price' => 100,
    'sale_unit' => 1,
    'unit_id' => 1,
    'pur_unit'=> 1,
    'pur_unit_equal'=> 1,
    'expire_date'=> '2025-12-12',
    'item_group'=> 1,
    'incom_date'=> '2024-12-12',
    'min_quantity'=> 10,
    'about'=> 'هذا وصف المنتج',
    'supplier_id'=> 1,
    'img'=> 'path/to/image.jpg',
    'add_user'=> 1,
    'edit_user'=> 1,
    'edit_date'=> '2024-12-12',
    'shop_id'=> 1,
    'purchase_vat_id'=> 1,
]);
} catch (\Exception $e) {
    dd($e->getMessage());}
    }
}
