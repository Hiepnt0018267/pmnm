<h2>Nhập tuổi của bạn</h2>
<form action="{{ route('save.age') }}" method="POST">
    @csrf
    <input type="text" name="age" placeholder="Nhập tuổi (phải là số)">
    <button type="submit">Lưu vào Session</button>
</form>