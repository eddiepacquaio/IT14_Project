<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity',
        'stock_before', 'stock_after', 'note',
    ];

    protected $casts = [
        'quantity'     => 'float',
        'stock_before' => 'float',
        'stock_after'  => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Daan nga scanner rows naggamit ug 'in', ipakita isip 'import'. */
    public function getDisplayTypeAttribute(): string
    {
        return $this->type === 'in' ? 'import' : (string) $this->type;
    }

    /** Saktong note para sa history, bisan blanko o daan ang gi-save. */
    public function getDisplayNoteAttribute(): string
    {
        $note = trim((string) $this->note);

        // Dili import: ipakita ang gi-save nga note, o default base sa type
        if ($this->display_type !== 'import') {
            if ($note !== '') {
                return $note;
            }

            return match ($this->display_type) {
                'restock' => 'Restocked manually',
                'add'     => 'Product added',
                'sale'    => 'Sold',
                'adjust'  => 'Stock adjusted',
                default   => '—',
            };
        }

        // Blanko o daan nga scanner note
        if ($note === '' || in_array($note, [
            'Receipt scan import',
            'Receipt/CSV import',
            'Imported from receipt scan',
        ], true)) {
            return 'Imported from receipt scan';
        }

        // CSV/Excel nga saktong format na
        if (preg_match('/^Imported from (CSV|Excel) file:/i', $note)) {
            return $note;
        }

        // Daan nga CSV note: "Imported from filename.csv"
        if (preg_match('/^Imported from (.+)$/i', $note, $m)) {
            $file = trim($m[1]);
            $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $kind = in_array($ext, ['xlsx', 'xls']) ? 'Excel' : 'CSV';

            return "Imported from {$kind} file: {$file}";
        }

        return $note;
    }
}