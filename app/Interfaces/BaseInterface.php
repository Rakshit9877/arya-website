<?php

namespace App\Interfaces;

interface BaseInterface
{
    public function getRowById($table, $id);
    public function getRowByConditions($table, $id);
}
