@extends('layouts.app')

@section('content')
<div class="profile-section">
    <div class="profile-header text-center">
        <img src="{{ asset('img/profile.webp') }}" class="profile-picture" alt="Profile Picture">
        <h1>Nama Pengguna</h1>
        <p>user@email.com</p>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="openTab(event, 'edit-profile')">Edit Profil</button>
        <button class="tab" onclick="openTab(event, 'reset-password')">Reset Password</button>
    </div>

    {{-- Pesan sukses atau error contoh --}}
    <div class="message success">Profil berhasil diperbarui!</div>
    {{-- <div class="message error">Terjadi kesalahan.</div> --}}

    <div id="edit-profile" class="tab-content active">
        <form>
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="name" value="Nama Pengguna">
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="user@email.com">
            </div>
            <div class="form-group">
                <label>Password Saat Ini:</label>
                <input type="password" name="current_password">
            </div>
            <div class="form-group">
                <label>Password Baru:</label>
                <input type="password" name="new_password">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru:</label>
                <input type="password" name="confirm_password">
            </div>
            <button type="button" class="form-submit">Update Profil</button>
        </form>
    </div>

    <div id="reset-password" class="tab-content">
        <form>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="reset_email" placeholder="Masukkan email Anda">
            </div>
            <button type="button" class="form-submit">Kirim Instruksi Reset</button>
        </form>
    </div>
</div>

<script>
function openTab(evt, tabName) {
    const tabcontent = document.getElementsByClassName("tab-content");
    for (let el of tabcontent) el.classList.remove("active");
    const tablinks = document.getElementsByClassName("tab");
    for (let el of tablinks) el.classList.remove("active");
    document.getElementById(tabName).classList.add("active");
    evt.currentTarget.classList.add("active");
}
</script>

<style>
.profile-section { max-width: 600px; margin: 40px auto; font-family: Arial, sans-serif; }
.text-center { text-align: center; }
.profile-picture { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; }
.tabs { display: flex; justify-content: center; margin: 20px 0; }
.tab { background: #ddd; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px 6px 0 0; margin: 0 5px; }
.tab.active { background: #007BFF; color: white; }
.tab-content { display: none; border: 1px solid #ccc; padding: 20px; border-radius: 0 0 6px 6px; }
.tab-content.active { display: block; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 5px; font-weight: bold; }
input { width: 100%; padding: 8px; box-sizing: border-box; border-radius: 4px; border: 1px solid #ccc; }
.form-submit { background: #007BFF; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
.form-submit:hover { background: #0056b3; }
.message { padding: 10px; border-radius: 5px; margin: 10px 0; text-align: center; }
.message.success { background: #d4edda; color: #155724; }
.message.error { background: #f8d7da; color: #721c24; }
</style>
@endsection