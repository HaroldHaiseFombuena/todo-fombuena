<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $students = Student::orderby('lastname', 'asc')->limit(10)->get();

        // $students = Student::where('status', true)
        //             ->where('course', 'BSIT')
        //             ->whereBetween('id',[1,10])
        //             ->orderby('lastname', 'asc')
        //             ->get();

        // $students = Student::where('lastname', 'like' , '%a%')
        //             ->orderBy('lastname', 'asc')
        //             ->paginate(3);
        
        return view('students.index', compact('students'));
    }

    public function adminIndex()
    {
        $students = Student::orderBy('id', 'asc')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function show($id){
        $student = Student::query()->find($id);

        if ($student) {
            return response()->json($student);
        }
        return response()->json('Student Not Found');
    }
}
