<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NumberSeries extends Model
{
    protected $fillable = [
        'module', 'prefix', 'suffix', 'next_number', 'padding', 'separator', 'include_year',
    ];

    protected $casts = ['include_year' => 'boolean'];

    public function getNextNumber(): string
    {
        $parts = [];

        if ($this->prefix) {
            $parts[] = $this->prefix;
        }

        if ($this->include_year) {
            $parts[] = date('Y');
        }

        $parts[] = str_pad($this->next_number, $this->padding ?? 0, '0', STR_PAD_LEFT);

        if ($this->suffix) {
            $parts[] = $this->suffix;
        }

        $number = implode($this->separator ?? '', $parts);

        $this->increment('next_number');

        return $number;
    }
}
