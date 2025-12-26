<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
        public $timestamps = false;

    protected $table = 'items';
    protected $guarded = ['updated_at'];
    protected $fillable = [
    'item_name','sale_price','sale_unit','unit_id','pur_unit',
    'pur_unit_equal','expire_date','item_group','incom_date',
    'min_quantity','about','supplier_id','img','add_user',
    'edit_user','edit_date','shop_id','purchase_vat_id'
];

}
