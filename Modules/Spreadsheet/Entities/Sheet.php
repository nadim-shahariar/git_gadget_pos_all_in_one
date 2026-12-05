<?php

namespace Modules\Spreadsheet\Entities;

use Illuminate\Database\Eloquent\Model;

class Sheet extends Model
{
    protected $table = 'sheets';

    protected $guarded = ['id'];

    public function cells()
    {
        $decoded = json_decode((string) $this->data, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function cell($row, $col)
    {
        return $this->cells()[$row][$col] ?? '';
    }
}
