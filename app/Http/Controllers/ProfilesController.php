<?php

namespace App\Http\Controllers;

use App\Models\AssistantProfile;
use App\Models\ParentProfile;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // لإدارة تخزين الملفات

class ProfilesController extends Controller
{
    /**
     * إنشاء ملف شخصي للمستخدم بناءً على دوره.
     * يجب أن يتم إرسال الطلب من نوع multipart/form-data في حالة وجود صورة.
     */
    public function create_profile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            // يجب أن يكون المستخدم مصادقًا
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($user->role == 'student') {
            $validated = $request->validate([
                'wallet_balance' => 'numeric|nullable',
                // تم تغيير القاعدة للتعامل مع ملف صورة (حجم أقصى 2 ميجابايت)
                'profile_picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
                'date_of_birth' => 'date|nullable',
                'gender'      => 'in:male,female|nullable',
                'address' => 'string|nullable',
                'city' => 'string|nullable',
                'phone' => 'string|nullable',
                'parent_phone' => 'string|nullable',
                'level_id' => 'exists:levels,id|nullable',
            ]);

            // === منطق معالجة رفع الصورة ===
            $imagePath = null;
            if ($request->hasFile('profile_picture')) {
                // حفظ الملف في مجلد 'public/profile_pictures' وإرجاع مسار الملف
                $imagePath = $request->file('profile_picture')->store('public/profile_pictures');
                // الحصول على المسار العام (Public URL) للوصول إليها
                $imagePath = Storage::url($imagePath);
            }
            // =============================
            
            $profile = StudentProfile::create([
                'user_id' => $user->id,
                'wallet_balance' => $validated['wallet_balance'] ?? 0,
                'profile_picture' => $imagePath, // حفظ مسار الصورة العام
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? null,
                'level_id' => $validated['level_id'] ?? null,
            ]);

            return response()->json([
                'message' => 'Student profile created successfully',
                'profile' => $profile,
            ], 201);
            
        } elseif ($user->role == 'teacher') {
            $validated = $request->validate([
                // تم تغيير القاعدة هنا أيضًا
                'profile_picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048|nullable',
                'date_of_birth' => 'date|nullable',
                'bio'      => 'string|nullable',
                'phone' => 'string|nullable',
                'subject_id' => 'exists:subjects,id|nullable',
            ]);

            // === منطق معالجة رفع الصورة للمعلم ===
            $imagePath = null;
            if ($request->hasFile('profile_picture')) {
                $imagePath = $request->file('profile_picture')->store('public/teacher_profiles');
                $imagePath = Storage::url($imagePath);
            }
            // ===================================

            $profile = TeacherProfile::create([
                'user_id' => $user->id,
                'profile_picture' => $imagePath, // حفظ مسار الصورة العام
                'bio' => $validated['bio'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'subject_id' => $validated['subject_id'] ?? null,
            ]);
            
            return response()->json([
                'message' => 'Teacher profile created successfully',
                'profile' => $profile,
            ], 201);

        } elseif ($user->role == 'admin') {
            // يفضل استخدام 403 Forbidden لعدم السماح بإنشاء بروفايل بهذه الطريقة
            return response()->json(['message' => 'Admins cannot create profiles using this endpoint.'], 403);

        } elseif ($user->role == 'parent') {
    $validated = $request->validate([
        'phone' => 'string|nullable',
        'student_slug' => 'exists:student_profiles,slug|nullable',
    ]);

    // نحصل على الطالب عبر الـ slug
    $student = null;
    if (!empty($validated['student_slug'])) {
        $student = StudentProfile::where('slug', $validated['student_slug'])->first();
    }

    $profile = ParentProfile::create([
        'user_id' => $user->id,
        'phone' => $validated['phone'] ?? null,
        'student_id' => $student ? $student->id : null, // ← نخزن الـ id
    ]);
    
    return response()->json([
        'message' => 'Parent profile created successfully',
        'profile' => $profile,
    ], 201);
}
 elseif ($user->role == 'assistant') {
            // ملاحظة: بما أن المستخدم هو من يقوم بإنشاء ملفه الشخصي،
            // يجب أن يأتي user_id من المستخدم المصادق ($user->id) وليس من الطلب.
            $validated = $request->validate([
                // تم حذف 'user_id' من قواعد التحقق
                'assistant_for_teacher' => 'exists:teacher_profiles,id|required',
            ]);

            $profile = AssistantProfile::create([
                'user_id' => $user->id, // استخدام معرف المستخدم المصادق
                'assistant_for_teacher' => $validated['assistant_for_teacher'],
            ]);
            
            return response()->json([
                'message' => 'Assistant profile created successfully',
                'profile' => $profile,
            ], 201);
        }
    }
}