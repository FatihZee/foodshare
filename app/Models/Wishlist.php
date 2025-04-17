<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationCategory extends Model
{
    protected $table = 'categories'; // <- ini penting karena nama tabel bukan 'donation_categories'
    protected $fillable = ['name'];
}
