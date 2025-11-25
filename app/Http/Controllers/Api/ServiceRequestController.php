<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index()
    {
        return response()->json(ServiceRequest::with(['student', 'admin'])->get());
    }

    public function show($id)
    {
        $req = ServiceRequest::with(['student', 'admin', 'tasks'])->find($id);
        return $req
            ? response()->json($req)
            : response()->json(['error' => 'Request not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'admin_id' => 'required|exists:admins,admin_id',
            'request_reason' => 'required',
        ]);

        $req = ServiceRequest::create($data);
        return response()->json($req, 201);
    }

    public function update(Request $request, $id)
    {
        $req = ServiceRequest::find($id);
        if (!$req) return response()->json(['error' => 'Request not found'], 404);

        $req->update($request->only(['request_reason', 'status']));
        return response()->json($req);
    }

    public function destroy($id)
    {
        $req = ServiceRequest::find($id);
        if (!$req) return response()->json(['error' => 'Request not found'], 404);

        $req->delete();
        return response()->json(['message' => 'Service request deleted']);
    }
}
