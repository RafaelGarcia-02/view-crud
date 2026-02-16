<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    //
    public function index(){
        $courses = Course::all();
        return response()->json($courses);
    }
    public function store(Request $request){
        $course = Course::create($request->all());
        return response()->json($course,201);
    }
    public function show($id){
        $course = Course::find($id);
        if($course){
            return response()->json($course);
        }
        else{
            return response()->json(['message'=>'Course not found'],404);
        }

    }
    public function update(Request $request , $id){
        $course= Course::find($id);
        if($course){
            $course->update($request->all());
            return response()->json($course);
        }
        else{
            return response()->json(['message'=>'course not found'],404);
        }

    }
    public function destroy($id){
        $course = Course::find($id);
        if($course){
            $course->delete();
            return response()->json(['message'=>'Course deleted']);
        }
        else{
            return response()->json(['message'=>'Course not found'],404);
        }
        
    }
    public function students($id){
        $course = Course::find($id);
        if($course){
            $students= $course->students;
            return response()->json($students);
          
        }
        else{
            return response()->json(['message'=>'Course not found'],404);
        }
    }
}
