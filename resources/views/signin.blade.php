<h2>Đăng ký tài khoản</h2>
<form action="{{ route('check.signin') }}" method="POST">
    @csrf
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="password" name="repass" placeholder="Nhập lại Password" required><br><br>
    <input type="text" name="mssv" placeholder="MSSV (VD: 0018267)" required><br><br>
    <input type="text" name="lopmonhoc" placeholder="Lớp môn học"><br><br>
    <select name="gioitinh">
        <option value="nam">Nam</option>
        <option value="nu">Nữ</option>
    </select><br><br>
    <button type="submit">Sign In</button>
</form>