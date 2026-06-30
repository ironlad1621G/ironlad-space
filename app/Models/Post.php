<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    // Add this line! Include all the fields your form submits.
    // Based on your previous code, you likely need at least 'title' and 'author'.
    protected $fillable = [
        'title', 
        'author', 
        'content',
        // 'content', (Add any other column names your form sends)
    ];
}
