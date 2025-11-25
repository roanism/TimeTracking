<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'service_request_id';
    protected $fillable = ['student_id', 'admin_id', 'request_reason', 'status', 'requested_at'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'service_request_id', 'service_request_id');
    }
}
