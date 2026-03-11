<?php
// routes/web.php

return [
    ['GET', '/', 'HomeController@index'],
    ['GET', '/db-check', 'HomeController@dbCheck'],

    ['GET', '/login', 'AuthController@showLogin'],
    ['POST', '/login', 'AuthController@login'],
    ['POST', '/logout', 'AuthController@logout'],

    ['GET', '/admin', 'AdminController@dashboard', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/users', 'AdminUsersController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/users/trash', 'AdminUsersController@trash', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/users/create', 'AdminUsersController@create', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/users', 'AdminUsersController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/users/edit', 'AdminUsersController@edit', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/users/update', 'AdminUsersController@update', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/users/delete', 'AdminUsersController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/users/restore', 'AdminUsersController@restore', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/users/purge', 'AdminUsersController@purge', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/classes', 'AdminClassesController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/classes/trash', 'AdminClassesController@trash', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/classes/create', 'AdminClassesController@create', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/classes', 'AdminClassesController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/classes/edit', 'AdminClassesController@edit', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/classes/update', 'AdminClassesController@update', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/classes/delete', 'AdminClassesController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/classes/restore', 'AdminClassesController@restore', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/classes/purge', 'AdminClassesController@purge', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/subjects', 'AdminSubjectsController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/subjects/trash', 'AdminSubjectsController@trash', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/subjects/create', 'AdminSubjectsController@create', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/subjects', 'AdminSubjectsController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/subjects/edit', 'AdminSubjectsController@edit', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/subjects/update', 'AdminSubjectsController@update', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/subjects/delete', 'AdminSubjectsController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/subjects/restore', 'AdminSubjectsController@restore', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/subjects/purge', 'AdminSubjectsController@purge', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/assignments', 'AdminAssignmentsController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/assignments', 'AdminAssignmentsController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/assignments/delete', 'AdminAssignmentsController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/teachers', 'AdminTeachersController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/teachers/trash', 'AdminTeachersController@trash', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/teachers/create', 'AdminTeachersController@create', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/teachers', 'AdminTeachersController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/teachers/delete', 'AdminTeachersController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/teachers/restore', 'AdminTeachersController@restore', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/teachers/purge', 'AdminTeachersController@purge', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/students', 'AdminStudentsController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/students/trash', 'AdminStudentsController@trash', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['GET', '/admin/students/create', 'AdminStudentsController@create', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/students', 'AdminStudentsController@store', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/students/delete', 'AdminStudentsController@delete', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/students/restore', 'AdminStudentsController@restore', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/students/purge', 'AdminStudentsController@purge', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/admin/leaves', 'AdminLeavesController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],
    ['POST', '/admin/leaves/update', 'AdminLeavesController@update', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('admin'),
    ]],

    ['GET', '/teacher', 'TeacherController@dashboard', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('teacher'),
    ]],
    ['GET', '/teacher/attendance', 'TeacherAttendanceController@index', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('teacher'),
    ]],
    ['POST', '/teacher/attendance/load', 'TeacherAttendanceController@load', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('teacher'),
    ]],
    ['POST', '/teacher/attendance/save', 'TeacherAttendanceController@save', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('teacher'),
    ]],
    ['GET', '/teacher/reports', 'TeacherController@reports', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('teacher'),
    ]],

    ['GET', '/student', 'StudentController@dashboard', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('student'),
    ]],
    ['GET', '/student/attendance', 'StudentController@attendance', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('student'),
    ]],
    ['GET', '/student/leaves', 'StudentController@leaves', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('student'),
    ]],
    ['POST', '/student/leaves', 'StudentController@submitLeave', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('student'),
    ]],
    ['GET', '/student/notifications', 'StudentController@notifications', [
        fn () => Auth::requireLogin(),
        fn () => Auth::requireRole('student'),
    ]],
];
