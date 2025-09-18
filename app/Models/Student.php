<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'email', 
        'course_id'
        
    ];

    
    // Each student belongs to a course
    public function course()
    {
        return $this->hasOne(Course::class);
    }
    public function enrollement()
    {
        return $this->hasOne(Enrollements::class);
    }

}
