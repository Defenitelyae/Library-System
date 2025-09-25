<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::paginate(15);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required',
            'email'      => 'required|email|unique:students,email',
            'username'   => 'required|unique:students,username',
            'password'   => 'required|min:6'
        ]);
        $data['password'] = Hash::make($data['password']);
        Student::create($data);
        return redirect()->route('students.index')->with('success','Student added!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:students,email,'.$student->id,
            'username' => 'required|unique:students,username,'.$student->id,
            'password' => 'nullable|min:6'
        ]);
        if($request->filled('password')){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $student->update($data);
        return redirect()->route('students.index')->with('success','Student updated!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted!');
    }
}
