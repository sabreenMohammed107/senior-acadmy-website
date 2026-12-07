<?php

/*
| Arabic validation messages for the rules the admin panel uses.
| Anything missing falls back to the English messages.
*/

return [
    'accepted' => 'لازم توافق على :attribute.',
    'active_url' => ':attribute لازم يكون رابط شغال.',
    'alpha_dash' => ':attribute لازم يكون حروف إنجليزي وأرقام وشرطة (-) أو (_) بس.',
    'array' => ':attribute لازم يكون قائمة.',
    'boolean' => ':attribute لازم يكون نعم أو لا.',
    'confirmed' => 'تأكيد :attribute مش مطابق.',
    'date' => ':attribute لازم يكون تاريخ صحيح.',
    'email' => ':attribute لازم يكون إيميل صحيح.',
    'exists' => 'الاختيار في :attribute مش موجود.',
    'file' => ':attribute لازم يكون ملف.',
    'image' => ':attribute لازم يكون صورة.',
    'in' => 'الاختيار في :attribute مش صحيح.',
    'integer' => ':attribute لازم يكون رقم صحيح.',
    'json' => ':attribute لازم يكون JSON صحيح.',
    'max' => [
        'array' => ':attribute مينفعش يزيد عن :max عنصر.',
        'file' => 'حجم :attribute مينفعش يزيد عن :max كيلوبايت.',
        'numeric' => ':attribute مينفعش يزيد عن :max.',
        'string' => ':attribute مينفعش يزيد عن :max حرف.',
    ],
    'mimes' => ':attribute لازم يكون من نوع: :values.',
    'min' => [
        'array' => ':attribute لازم يكون فيه :min عنصر على الأقل.',
        'file' => 'حجم :attribute لازم يكون :min كيلوبايت على الأقل.',
        'numeric' => ':attribute لازم يكون :min على الأقل.',
        'string' => ':attribute لازم يكون :min حروف على الأقل.',
    ],
    'numeric' => ':attribute لازم يكون رقم.',
    'regex' => 'صيغة :attribute مش صحيحة.',
    'required' => ':attribute مطلوب.',
    'string' => ':attribute لازم يكون نص.',
    'unique' => ':attribute ده مستخدم قبل كده.',
    'uploaded' => 'رفع :attribute فشل.',
    'url' => ':attribute لازم يكون رابط صحيح.',

    'custom' => [],

    'attributes' => [
        'email' => 'الإيميل',
        'password' => 'كلمة السر',
    ],
];
