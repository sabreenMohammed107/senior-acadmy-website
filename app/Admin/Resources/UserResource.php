<?php

namespace App\Admin\Resources;

use App\Admin\Column;
use App\Admin\Field;
use App\Admin\Resource;
use App\Models\User;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $slug = 'users';

    public static string $label = 'المستخدمين';

    public static string $singular = 'مستخدم';

    public static string $group = 'النظام';

    public static string $icon = 'users';

    public static array $search = ['name', 'email'];

    public static array $order = [['id', 'asc']];

    public static function fields(): array
    {
        return [
            Field::text('name', 'الاسم')->required(),
            Field::email('email', 'الإيميل')->required()->unique('users'),
            Field::password('password', 'كلمة السر')->help('سيبها فاضية لو مش عايز تغيرها. 8 حروف على الأقل.'),
            Field::boolean('is_admin', 'يدخل لوحة التحكم'),
        ];
    }

    public static function columns(): array
    {
        return [
            Column::make('name', 'الاسم'),
            Column::make('email', 'الإيميل')->ltr(),
            Column::make('is_admin', 'أدمن')->boolean(),
            Column::make('created_at', 'اتعمل')->date(),
        ];
    }
}
