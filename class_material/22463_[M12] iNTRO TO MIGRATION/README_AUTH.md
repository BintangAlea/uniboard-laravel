# Step:

- Konfigurasi dulu config/auth.php
    - Fix bagian provider -> model
- Pastikan model kita sudah extends Authenticable
    - Paste use Illuminate\Foundation\Auth\User as Authenticatable; dari User.php (bawaan laravel)
    - ganti extendsnya jadi -> extends Authenticatable
- Siapkan controller untuk handle login, ketika melakukan pengecekan login
    1. siapkan dulu credentials-nya
        - siapkan "username"-nya TAPI nama kolomnya sesuai dengan yang kita mau
        - siapkan "password"-nya TAPI TIDAK PEDULI DIDATABASE, NAMA KOLOMNYA APA, DISINI WAJIB MENULIS "password"
    2. COCOKAN NAMA KOLOM PASSWORD DI DATABASE:
        - buka model kalian
        - pasangkan
        ```php
            public function getAuthPasswordName()
            {
                return "sesuaikan-dengan-nama-kolom-password-didatabase";
            }
        ```
    3. Minta bantuan Auth untuk mencoba / attempt (LoginController)
        - Auth::guard("web")->attempt($credential)
