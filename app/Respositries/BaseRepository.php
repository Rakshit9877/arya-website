<?php

namespace App\Repositries;

use Illuminate\Support\Facades\DB;
use App\Interfaces\BaseInterface;

class BaseRepository implements BaseInterface
{
    public function getRowById($table, $id)
    {
        $data = DB::table($table)->where('id', $id)->first();
        return $data;
    }

    public function getRowByConditions($table, $condition)
    {
        $data = DB::table($table)->where($condition)->first();
        return $data;
    }
}
