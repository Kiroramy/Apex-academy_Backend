<?php

namespace App\Http\Controllers;

use App\Models\Code;
use App\Models\Lesson;
use App\Models\LessonPurchase;
use App\Models\Level;
use App\Models\Subject;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;

class MainController extends Controller
{
    //
    public function getAllSubjects(){
        return response()->json(['subjects' => Subject::all()]);
    }


    public function getAllTeachers(){
        return response()->json(['teachers' => TeacherProfile::with('user','subject')->get()]);
    }
    public function getTeacherProfile($id){
        return response()->json(['teacher' => TeacherProfile::with('user', 'subjects')->find($id)]);
    }
    public function getTeachersSubjects($id){
        return response()->json(['subjects' => Subject::where('teacher_id', $id)->get()]);
    }

 public function getAllLevels(){
        return response()->json(['levels' => Level::all()]);
    }
    public function getAllLessons(){
        $lessons = Lesson::with('level', 'subject', 'teacher', 'teacher.user')->get()->makeHidden(['lesson_url']);
        return response()->json(['lessons' => $lessons]);
    }
    public function getLesson($id){
        $lesson = Lesson::with('level', 'subject', 'teacher', 'teacher.user')->find($id);
        return response()->json(['lesson' => $lesson->makeHidden(['lesson_url'])]);
    }
    public function getLessonByLevel($id){
        return response()->json(['lessons' => Lesson::with('level', 'subject', 'teacher', 'teacher.user')->where('level_id', $id)->get()]);
    }
    public function getLessonBySubject($id){
        return response()->json(['lessons' => Lesson::with('level', 'subject', 'teacher', 'teacher.user')->where('subject_id', $id)->get()]);
    }

    public function getLessonByTeacher($id){
        return response()->json(['lessons' => Lesson::with('level', 'subject', 'teacher', 'teacher.user')->where('teacher_id', $id)->get()]);
    }
    public function getLessonByLevelAndSubject($level_id, $subject_id){
        return response()->json(['lessons' => Lesson::where('level_id', $level_id)->where('subject_id', $subject_id)->get()]);
    }
    public function getLessonByLevelAndTeacher($level_id, $teacher_id){
        return response()->json(['lessons' => Lesson::where('level_id', $level_id)->where('teacher_id', $teacher_id)->get()]);
    }


public function redeemCode(Request $request){
    $code_text = $request->input('code_text'); // جلب الكود من body
    $code = Code::where('code_text', $code_text)->first();
    $user = $request->user();

    if($code && $code->is_redeemed == false){
        $code->is_redeemed = true;
        $user->student_profile->wallet_balance += $code->price;
        $user->student_profile->save();
        $code->save();
return response()->json([
    'success' => true,
    'wallet_balance' => $user->student_profile->wallet_balance
]);
    } elseif($code && $code->is_redeemed == true){
        return response()->json(['error' => 'Code already redeemed'], 404);
    } else{
        return response()->json(['error' => 'Invalid code'], 404);
    }
}

public function getLessonStatus(Request $request,$lesson_id){
    $lesson = Lesson::find($lesson_id)->with('level', 'subject', 'teacher', 'teacher.user')->first();
    $user = $request->user();
    $get_is_owned = LessonPurchase::where('lesson_id', $lesson_id)->where('student_id', $user->student_profile->id)->exists();
    $is_owned = $get_is_owned ? true : false;
    $get_can_purchase = $lesson->price <= $user->student_profile->wallet_balance;
    $can_purchase = $get_can_purchase ? true : false;

    return response()->json([
    'is_owned' => $is_owned,
        'can_purchase' => $can_purchase,

    'lesson' => $lesson,
    'user' => $user,
    'student_profile' => $user->student_profile
    
]);
}


    public function purchaseLesson(Request $request, $lesson_id){
    $lesson = Lesson::find($lesson_id);
    $user = $request->user();
    $student = $user->student_profile;

    // التحقق من رصيد الطالب
    if ($student->wallet_balance < $lesson->price) {
        return response()->json([
            'success' => false,
            'message' => 'Insufficient balance'
        ], 400); // كود 400 Bad Request
    }

    // إذا الرصيد كافي نكمل عملية الشراء
    $lesson_purchase = new LessonPurchase();
    $lesson_purchase->lesson_id = $lesson->id;
    $lesson_purchase->student_id = $student->id;
    $lesson_purchase->purchase_date = now(); // التاريخ الحالي
    $lesson_purchase->save();

    // خصم السعر من رصيد الطالب
    $student->wallet_balance -= $lesson->price;
    $student->save();

    return response()->json([
        'success' => true,
        'wallet_balance' => $student->wallet_balance, // ممكن ترجع الرصيد الجديد
        'is_owned' => true
    ]);
}


    public function getUserLessons(Request $request){
        $user = $request->user();
        $lessons = LessonPurchase::where('student_id', $user->student_profile->id)->with('lesson', 'lesson.teacher', 'lesson.teacher.user', 'lesson.level')->get();
        return response()->json($lessons);
    }

    public function getLessonData(Request $request, $purchase_id){
        $user = $request->user();
        $lesson_purchase = LessonPurchase::where('id', $purchase_id)->where('student_id', $user->student_profile->id)->with('lesson', 'lesson.teacher', 'lesson.teacher.user', 'lesson.level')->first();
        return response()->json($lesson_purchase);
    }

}
