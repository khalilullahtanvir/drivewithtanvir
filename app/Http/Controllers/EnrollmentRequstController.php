<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentRequst;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enrollment;

class EnrollmentRequstController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enrollment_requests = EnrollmentRequst::where('status','!=','approved')->get();
        return view('backend.enrollment_request.index', compact('enrollment_requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show( $enrollmentRequst)
    {
        $enrollmentRequst = EnrollmentRequst::find($enrollmentRequst);
        
        $enrollmentRequst->update(['status' => 'rejected']);
        return redirect()->route('enrollment_request.index')->with('success', 'Enrollment request rejected successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EnrollmentRequst $enrollment_request)
    {
        Enrollment::create([
                    'student_id' => $enrollment_request->student_id,
                    'course_id' => $enrollment_request->course_id,
                    'enroll_date' => now(),
                    'paymnt_status' => '',
                    'amount_paid'=>0
                ]);
            $enrollment_request->update(['status' => 'approved']);
        return redirect()->route('enrollment_request.index')->with('success', 'Enrollment request updated successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EnrollmentRequst $enrollment_request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $enrollment_request->update($request->all());

        if($request->status == 'approved'){
            // Logic to enroll the student in the course can be added here
            $user = User::where('email', $request->email)->first();
            if($user){
                $user_id= $user->id;
            }else{
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => bcrypt('password'), // Default password, should be changed
                ]);
                return $user;
            }
            Enrollment::create([
                    'student_id' => $user_id,
                    'course_id' => $enrollment_request->course_id,
                    'enrollment_date' => now(),
                    'status' => 'approved',
                    'amount_paid'=>0
                ]);
        }

        return redirect()->route('enrollment_request.index')
                         ->with('success', 'Enrollment request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EnrollmentRequst $enrollment_request)
    {
        //
    }
}
