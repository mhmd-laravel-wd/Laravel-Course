<?php
return [


    'permissions' => [
        ['name' => 'create_post', 'name_ar' => 'اضافة منشور', 'name_en' => "Create Post"],
        ['name' => 'edit_post', 'name_ar' => 'تعديل منشور', 'name_en' => "Edit Post"],
        ['name' => 'read_post', 'name_ar' => 'قراءة منشور', 'name_en' => "Read Post"],
        ['name' => 'create_post_2', 'name_ar' => 'قراءة منشور 2', 'name_en' => "Read Post 2"],
    ],
    'roles' => [
        ['name' => 'super_admin', 'name_ar' => 'مشرف اعلى', 'name_en' => 'Super Admin', 'can_delete' => false],
        ['name' => 'user',        'name_ar' => 'مستخدم',    'name_en' => 'User',         'can_delete' => true],
        ['name' => 'default',     'name_ar' => 'افتراضي',   'name_en' => 'Default',      'can_delete' => false],
    ],


    'super_admin'=>[
        'create_post',
        'edit_post',
        'read_post'
    ],

    'user'=>[
        'read_post'
    ],
];
