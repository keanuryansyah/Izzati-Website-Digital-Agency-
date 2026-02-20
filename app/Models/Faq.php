<?php

namespace App\Models;
use App\Models\FaqCategory;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{

    protected $fillable = ['faq_category_id', 'title',  'content'];

    public function category() {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }
}
