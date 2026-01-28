<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Commit 1: Trả về view SignIn
    public function SignIn() {
        return view('signin');
    }

    // Commit 1: Kiểm tra dữ liệu đăng ký
    public function CheckSignIn(Request $request) {
        $password = $request->input('password');
        $repass = $request->input('repass');
        $mssv = $request->input('mssv');

        // Thông tin sinh viên (để khớp với bài của bạn)
        $my_mssv = "0018267"; 

        if ($password === $repass && $mssv === $my_mssv) {
            return "Đăng ký thành công!";
        } else {
            return "Đăng ký thất bại";
        }
    }

    // Commit 2: Lưu tuổi vào session
    public function SaveAge(Request $request) {
        $age = $request->input('age');
        session(['user_age' => $age]); // Lưu tuổi vào session
        return "Đã lưu tuổi là $age vào session. <a href='/trang-bi-mat'>Chào mừng đến thế giới đàn ông.</a>";
    }
}