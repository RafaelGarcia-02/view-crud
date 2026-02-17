<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;

class StudentController extends Controller
{
    //
    public function index(){
        $students= Student::with('course')->get();
        return response()->json($students);
    }
    public function store(Request $request){
        $student = Student::create($request->all());
        return response()->json($student->load('course'));
    }
    public function show($id){
        $student = Student::with('course')->find($id);
        if($student){
            return response()->json($student);
        }
        else{
            return response()->json(['message'=>'student not found']);
        }

    }
    public function update(Request $request,$id){
        $student = Student::with('course')->find($id);
        if($student){
            $student->update($request->all());
            return response()->json($student);
        }
        else{
            return response()->json(['message'=>'student not found']);
        }

    }
    public function destroy($id){
        $student = Student::with('course')->find($id);
        if($student){
            $student->delete();
            return response()->json(['message'=>'student delete succesfully']);
        }
        else{
            return response()->json(['message'=>'student not found'],404);
        }
        
    }
    // nuevo para el examen
    public function desvincular($id){
        
        $student = Student::with('course')->find($id);
        if($student){
            $student->course_id=null;
            $student->save();
            return response()->json($student);
        }
        else{
            return response()->json(['message'=>'student not found'],404);
        }
    }
}
