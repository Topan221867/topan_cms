$port = 8000
$prefix = "http://localhost:$port/"
$listener = New-Object System.Net.HttpListener
$listener.Prefixes.Add($prefix)

try {
    $listener.Start()
    Write-Host "==========================================================" -ForegroundColor Green
    Write-Host " CMS Plant A Web Server Berhasil Berjalan!" -ForegroundColor Green
    Write-Host " URL Output : $prefix" -ForegroundColor Cyan
    Write-Host " URL Login  : ${prefix}login.html" -ForegroundColor Yellow
    Write-Host " Database   : database/users.json (Aktif & Terhubung)" -ForegroundColor Magenta
    Write-Host "==========================================================" -ForegroundColor Green
} catch {
    Write-Host "Gagal menjalankan server: $_" -ForegroundColor Red
    exit 1
}

$baseDir = Join-Path $PSScriptRoot "public"
$dbDir = Join-Path $PSScriptRoot "database"
$usersFile = Join-Path $dbDir "users.json"
$announcementsFile = Join-Path $dbDir "announcements.json"

# Pastikan folder database ada
if (!(Test-Path $dbDir)) {
    New-Item -ItemType Directory -Path $dbDir -Force | Out-Null
}

Add-Type -AssemblyName System.Web.Extensions

function ConvertFrom-LargeJson($jsonText) {
    if ([string]::IsNullOrWhiteSpace($jsonText)) { return $null }
    $ser = New-Object System.Web.Script.Serialization.JavaScriptSerializer
    $ser.MaxJsonLength = [int]::MaxValue
    return $ser.DeserializeObject($jsonText)
}

# Simpan media upload (foto/video base64) langsung ke public/assets/img/
function Save-UploadedMediaToAssetsImg($mediaData, $itemId) {
    if ([string]::IsNullOrWhiteSpace($mediaData)) { return $null }
    $str = $mediaData.ToString().Trim()
    if ($str -match '^data:(image|video)/([a-zA-Z0-9+.-]+);base64,(.+)$') {
        $subType = $matches[2].ToLower()
        $b64 = $matches[3]
        $ext = switch ($subType) {
            "jpeg" { "jpg" }
            "jpg" { "jpg" }
            "png" { "png" }
            "webp" { "webp" }
            "gif" { "gif" }
            "svg+xml" { "svg" }
            "mp4" { "mp4" }
            "webm" { "webm" }
            "ogg" { "ogg" }
            "quicktime" { "mov" }
            Default { $subType }
        }
        $imgDir = Join-Path $baseDir "assets\img"
        if (!(Test-Path $imgDir)) {
            New-Item -ItemType Directory -Path $imgDir -Force | Out-Null
        }
        $stamp = Get-Date -Format "yyyyMMdd_HHmmssfff"
        $fileName = "upload_${itemId}_${stamp}.${ext}"
        $destPath = Join-Path $imgDir $fileName
        $bytes = [Convert]::FromBase64String($b64)
        [System.IO.File]::WriteAllBytes($destPath, $bytes)
        return "assets/img/$fileName"
    }
    return $str
}

function Get-AllAnnouncements {
    if (!(Test-Path $announcementsFile)) {
        return @()
    }
    $raw = Get-Content -Raw -Path $announcementsFile -Encoding UTF8
    if ([string]::IsNullOrWhiteSpace($raw)) {
        return @()
    }
    try {
        $parsed = ConvertFrom-LargeJson $raw
        if ($null -eq $parsed) { return @() }
        if ($parsed -is [System.Collections.IEnumerable] -and -not ($parsed -is [string])) {
            return @($parsed)
        }
        return @($parsed)
    } catch {
        return @()
    }
}

function Save-AllAnnouncements($announcements) {
    $cleanList = @()
    foreach ($a in $announcements) {
        if ($a.judul -or $a.gambar) {
            $cleanList += @{
                id = [int]$a.id
                judul = if ($a.judul) { [string]$a.judul } else { "" }
                kategori = if ($a.kategori) { [string]$a.kategori } else { "Umum" }
                prioritas = if ($a.prioritas) { [string]$a.prioritas } else { "Normal" }
                jangkauan = if ($a.jangkauan) { [string]$a.jangkauan } else { "Departemen Barcode" }
                tanggal = if ($a.tanggal) { [string]$a.tanggal } else { (Get-Date).ToString("yyyy-MM-dd") }
                status = if ($a.status) { [string]$a.status } else { "Terbit" }
                penulis = if ($a.penulis) { [string]$a.penulis } else { "Admin Plant A" }
                views = if ($a.views) { [int]$a.views } else { 0 }
                ringkasan = if ($a.ringkasan) { [string]$a.ringkasan } else { "" }
                isi = if ($a.isi) { [string]$a.isi } else { "" }
                lampiran = if ($a.lampiran) { [string]$a.lampiran } else { $null }
                gambar = if ($a.gambar) { [string]$a.gambar } else { $null }
                createdAt = if ($a.createdAt) { [string]$a.createdAt } else { (Get-Date).ToString("o") }
            }
        }
    }
    $json = if ($cleanList.Count -eq 0) { "[]" } else { @($cleanList) | ConvertTo-Json -Depth 5 }
    if ($cleanList.Count -eq 1 -and -not $json.Trim().StartsWith("[")) {
        $json = "[$json]"
    }
    [System.IO.File]::WriteAllText($announcementsFile, $json, [System.Text.Encoding]::UTF8)
}

function Get-AllUsers {
    if (!(Test-Path $usersFile)) {
        return @()
    }
    $raw = Get-Content -Raw -Path $usersFile -Encoding UTF8
    if ([string]::IsNullOrWhiteSpace($raw)) {
        return @()
    }
    
    function Extract-Users($obj) {
        $result = @()
        if ($null -eq $obj) { return $result }
        
        if ($obj -is [System.Collections.IEnumerable] -and -not ($obj -is [string])) {
            foreach ($sub in $obj) {
                $result += Extract-Users $sub
            }
        } elseif ($obj.PSObject.Properties['username'] -and $obj.username) {
            $result += $obj
        } elseif ($obj.PSObject.Properties['value']) {
            $result += Extract-Users $obj.value
        }
        return $result
    }
    
    $parsed = $raw | ConvertFrom-Json
    return @(Extract-Users $parsed)
}

function Save-AllUsers($users) {
    $cleanList = @()
    foreach ($u in $users) {
        if ($u.username) {
            $cleanList += @{
                id = [int]$u.id
                nik = [string]$u.nik
                name = [string]$u.name
                username = [string]$u.username
                email = [string]$u.email
                dept = [string]$u.dept
                role = [string]$u.role
                password = [string]$u.password
                avatar = if ($u.avatar) { [string]$u.avatar } else { "default-avatar.png" }
                status = if ($u.status) { [string]$u.status } else { "active" }
                createdAt = if ($u.createdAt) { [string]$u.createdAt } else { (Get-Date).ToString("o") }
            }
        }
    }
    $json = $cleanList | ConvertTo-Json -Depth 5
    [System.IO.File]::WriteAllText($usersFile, $json, [System.Text.Encoding]::UTF8)
}

# Jika users.json kosong atau tidak ada, buat akun default
$existingUsers = @(Get-AllUsers)
if ($existingUsers.Count -eq 0) {
    $initialUsers = @(
        @{
            id = 1
            nik = "GT-ADM-001"
            name = "Administrator Plant A"
            username = "admin"
            email = "admin.planta@gt-tires.com"
            dept = "GT Barcode & Ops"
            role = "admin"
            password = "admin123"
            avatar = "default-avatar.png"
            status = "active"
            createdAt = (Get-Date).ToString("o")
        },
        @{
            id = 2
            nik = "M26-0741"
            name = "Topan Wijaksono"
            username = "topan123"
            email = "topan123@gt-tires.com"
            dept = "Departemen Barcode"
            role = "admin"
            password = "admin123"
            avatar = "default-avatar.png"
            status = "active"
            createdAt = (Get-Date).ToString("o")
        },
        @{
            id = 3
            nik = "M"
            name = "topan wijaksono"
            username = "topan wijaksono"
            email = "topan.wijaksono@gt-tires.com"
            dept = "Departemen Barcode"
            role = "admin"
            password = "topan123"
            avatar = "default-avatar.png"
            status = "active"
            createdAt = (Get-Date).ToString("o")
        },
        @{
            id = 4
            nik = "M26-0741"
            name = "Topan Wijaksono"
            username = "saya"
            email = "saya@gt-tires.com"
            dept = "Departemen Barcode"
            role = "admin"
            password = "21092005"
            avatar = "default-avatar.png"
            status = "active"
            createdAt = (Get-Date).ToString("o")
        },
        @{
            id = 5
            nik = "GT-KRY-002"
            name = "Operator Plant A"
            username = "karyawan"
            email = "karyawan.planta@gt-tires.com"
            dept = "Divisi Operasional"
            role = "admin"
            password = "user123"
            avatar = "default-avatar.png"
            status = "active"
            createdAt = (Get-Date).ToString("o")
        }
    )
    Save-AllUsers $initialUsers
}

function Get-RequestBody($request) {
    if (-not $request.HasEntityBody) { return "" }
    $encoding = if ($request.ContentEncoding) { $request.ContentEncoding } else { [System.Text.Encoding]::UTF8 }
    $len = $request.ContentLength64
    if ($len -gt 0) {
        $buffer = New-Object byte[] $len
        $offset = 0
        while ($offset -lt $len) {
            $read = $request.InputStream.Read($buffer, $offset, $len - $offset)
            if ($read -le 0) { break }
            $offset += $read
        }
        return $encoding.GetString($buffer, 0, $offset)
    } else {
        $reader = New-Object System.IO.StreamReader($request.InputStream, $encoding)
        return $reader.ReadToEnd()
    }
}

function Send-JsonResponse($response, $statusCode, $obj) {
    $response.StatusCode = $statusCode
    $response.ContentType = "application/json; charset=utf-8"
    $response.Headers.Add("Access-Control-Allow-Origin", "*")
    $response.Headers.Add("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
    $response.Headers.Add("Access-Control-Allow-Headers", "Content-Type")
    $json = $obj | ConvertTo-Json -Depth 5
    $bytes = [System.Text.Encoding]::UTF8.GetBytes($json)
    $response.ContentLength64 = $bytes.Length
    $response.OutputStream.Write($bytes, 0, $bytes.Length)
    $response.OutputStream.Close()
}

while ($listener.IsListening) {
    try {
        $context = $listener.GetContext()
        $request = $context.Request
        $response = $context.Response

        $path = $request.Url.LocalPath

        # Handle CORS Preflight
        if ($request.HttpMethod -eq "OPTIONS") {
            $response.StatusCode = 204
            $response.Headers.Add("Access-Control-Allow-Origin", "*")
            $response.Headers.Add("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
            $response.Headers.Add("Access-Control-Allow-Headers", "Content-Type")
            $response.OutputStream.Close()
            continue
        }

        # API: Status Database
        if ($path -eq "/api/status" -and $request.HttpMethod -eq "GET") {
            $users = @(Get-AllUsers)
            $announcements = @(Get-AllAnnouncements)
            Send-JsonResponse $response 200 @{
                success = $true
                status = "connected"
                database = "database/users.json & database/announcements.json"
                totalUsers = $users.Count
                totalAnnouncements = $announcements.Count
            }
            continue
        }

        # API: Get Announcements
        if ($path -eq "/api/announcements" -and $request.HttpMethod -eq "GET") {
            $announcements = @(Get-AllAnnouncements)
            Send-JsonResponse $response 200 @{
                success = $true
                announcements = $announcements
            }
            continue
        }

        # API: Create Announcement
        if ($path -eq "/api/announcements" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = ConvertFrom-LargeJson $body

            $announcementsList = @(Get-AllAnnouncements)

            $reqJudul = if ($payload.judul) { $payload.judul.ToString().Trim() } else { "" }
            $reqGambar = if ($payload.gambar) { $payload.gambar.ToString().Trim() } else { "" }
            if ([string]::IsNullOrWhiteSpace($reqJudul) -and [string]::IsNullOrWhiteSpace($reqGambar)) {
                Send-JsonResponse $response 400 @{
                    success = $false
                    message = "Judul pengumuman atau Foto/Video wajib diisi!"
                }
                continue
            }

            $maxId = 0
            foreach ($item in $announcementsList) {
                if ($item["id"] -and ([int]$item["id"] -gt $maxId)) {
                    $maxId = [int]$item["id"]
                }
            }
            $newId = $maxId + 1

            $savedGambar = Save-UploadedMediaToAssetsImg $reqGambar $newId
            $newAnn = @{
                id = $newId
                judul = $reqJudul
                kategori = if ($payload.kategori) { $payload.kategori.ToString().Trim() } else { "Umum" }
                prioritas = if ($payload.prioritas) { $payload.prioritas.ToString().Trim() } else { "Normal" }
                jangkauan = if ($payload.jangkauan) { $payload.jangkauan.ToString().Trim() } else { "Departemen Barcode" }
                tanggal = if ($payload.tanggal) { $payload.tanggal.ToString().Trim() } else { (Get-Date).ToString("yyyy-MM-dd") }
                status = if ($payload.status) { $payload.status.ToString().Trim() } else { "Terbit" }
                penulis = if ($payload.penulis) { $payload.penulis.ToString().Trim() } else { "Admin Plant A" }
                views = 0
                ringkasan = if ($payload.ringkasan) { $payload.ringkasan.ToString().Trim() } else { "" }
                isi = if ($payload.isi) { $payload.isi.ToString().Trim() } else { "" }
                lampiran = if ($payload.lampiran) { $payload.lampiran.ToString().Trim() } else { $null }
                gambar = $savedGambar
                createdAt = (Get-Date).ToString("o")
            }

            $announcementsList = @($newAnn) + $announcementsList
            Save-AllAnnouncements $announcementsList

            Send-JsonResponse $response 200 @{
                success = $true
                message = "Pengumuman berhasil disimpan ke database!"
                announcement = $newAnn
            }
            continue
        }

        # API: Delete Announcement
        if ($path -eq "/api/announcements/delete" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = $body | ConvertFrom-Json
            $targetId = if ($payload.id) { [int]$payload.id } else { 0 }

            $announcementsList = @(Get-AllAnnouncements)
            $filtered = @()
            $found = $false
            foreach ($a in $announcementsList) {
                if ($targetId -gt 0 -and $a.id -eq $targetId) {
                    $found = $true
                } else {
                    $filtered += $a
                }
            }

            if ($found) {
                Save-AllAnnouncements $filtered
                Send-JsonResponse $response 200 @{
                    success = $true
                    message = "Pengumuman berhasil dihapus dari database!"
                }
            } else {
                Send-JsonResponse $response 404 @{
                    success = $false
                    message = "Pengumuman tidak ditemukan dalam database."
                }
            }
            continue
        }

        # API: Update Announcement
        if ($path -eq "/api/announcements/update" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = ConvertFrom-LargeJson $body
            $targetId = if ($payload["id"]) { [int]$payload["id"] } else { 0 }

            $announcementsList = @(Get-AllAnnouncements)
            $found = $false
            foreach ($a in $announcementsList) {
                if ($targetId -gt 0 -and [int]$a["id"] -eq $targetId) {
                    $found = $true
                    if ($payload.ContainsKey("views")) { $a["views"] = [int]$payload["views"] }
                    if ($payload.ContainsKey("status")) { $a["status"] = [string]$payload["status"] }
                    if ($payload.ContainsKey("judul")) { $a["judul"] = [string]$payload["judul"] }
                    if ($payload.ContainsKey("isi")) {
                        $a["isi"] = [string]$payload["isi"]
                        $subLen = [Math]::Min(120, $a["isi"].Length)
                        $a["ringkasan"] = $a["isi"].Substring(0, $subLen)
                    }
                    if ($payload.ContainsKey("kategori")) { $a["kategori"] = [string]$payload["kategori"] }
                    if ($payload.ContainsKey("prioritas")) { $a["prioritas"] = [string]$payload["prioritas"] }
                    if ($payload.ContainsKey("jangkauan")) { $a["jangkauan"] = [string]$payload["jangkauan"] }
                    if ($payload.ContainsKey("tanggal")) { $a["tanggal"] = [string]$payload["tanggal"] }
                    if ($payload.ContainsKey("gambar")) {
                        $a["gambar"] = Save-UploadedMediaToAssetsImg ([string]$payload["gambar"]) $targetId
                    }
                }
            }

            if ($found) {
                Save-AllAnnouncements $announcementsList
                Send-JsonResponse $response 200 @{
                    success = $true
                    message = "Pengumuman berhasil diperbarui di database!"
                }
            } else {
                Send-JsonResponse $response 404 @{
                    success = $false
                    message = "Pengumuman tidak ditemukan dalam database."
                }
            }
            continue
        }

        # API: Get Registered Users
        if ($path -eq "/api/users" -and $request.HttpMethod -eq "GET") {
            $users = @(Get-AllUsers)
            $safeUsers = @()
            foreach ($u in $users) {
                $safeUsers += @{
                    id = $u.id
                    nik = $u.nik
                    name = $u.name
                    username = $u.username
                    dept = $u.dept
                    role = $u.role
                    status = $u.status
                }
            }
            Send-JsonResponse $response 200 @{
                success = $true
                users = $safeUsers
            }
            continue
        }

        # API: Register Akun Baru
        if ($path -eq "/api/register" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = $body | ConvertFrom-Json

            $usersList = @(Get-AllUsers)

            $reqNik = if ($payload.nik) { $payload.nik.ToString().Trim() } else { "" }
            $reqUsername = if ($payload.username) { $payload.username.ToString().Trim() } else { "" }
            $reqPassword = if ($payload.password) { $payload.password.ToString() } else { "" }
            $reqName = if ($payload.name) { $payload.name.ToString().Trim() } else { $reqUsername }
            $reqDept = if ($payload.dept) { $payload.dept.ToString().Trim() } else { "Departemen Barcode" }
            $reqRole = if ($payload.role) { $payload.role.ToString().Trim().ToLower() } else { "admin" }
            if ($reqRole -eq "karyawan") { $reqRole = "user" }

            if ([string]::IsNullOrWhiteSpace($reqNik) -or [string]::IsNullOrWhiteSpace($reqUsername) -or [string]::IsNullOrWhiteSpace($reqPassword)) {
                Send-JsonResponse $response 400 @{
                    success = $false
                    message = "NIK, Username, dan Password wajib diisi!"
                }
                continue
            }

            # Cek apakah NIK atau Username sudah ada
            $exists = $usersList | Where-Object { 
                ($_.username -and $_.username.ToString().Trim().ToLower() -eq $reqUsername.ToLower()) -or
                ($_.nik -and $_.nik.ToString().Trim().ToLower() -eq $reqNik.ToLower())
            }

            if ($exists) {
                Send-JsonResponse $response 400 @{
                    success = $false
                    message = "NIK '$reqNik' atau Username '$reqUsername' sudah terdaftar dalam database!"
                }
                continue
            }

            $newId = if ($usersList.Count -gt 0) {
                ($usersList | Measure-Object -Property id -Maximum).Maximum + 1
            } else {
                1
            }

            $newUser = @{
                id = $newId
                nik = $reqNik
                name = $reqName
                username = $reqUsername
                email = "$($reqUsername.ToLower().Replace(' ', '.'))@gt-tires.com"
                dept = $reqDept
                role = $reqRole
                password = $reqPassword
                avatar = "default-avatar.png"
                status = "active"
                createdAt = (Get-Date).ToString("o")
            }

            $usersList += $newUser
            Save-AllUsers $usersList

            Send-JsonResponse $response 200 @{
                success = $true
                message = "Pendaftaran akun baru berhasil disimpan ke database!"
                user = @{
                    id = $newUser.id
                    nik = $newUser.nik
                    name = $newUser.name
                    username = $newUser.username
                    dept = $newUser.dept
                    role = $newUser.role
                }
            }
            continue
        }

        # API: Delete User (Manajemen Pengguna)
        if ($path -eq "/api/users/delete" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = $body | ConvertFrom-Json
            $targetId = if ($payload.id) { [int]$payload.id } else { 0 }
            $targetUsername = if ($payload.username) { $payload.username.ToString().Trim().ToLower() } else { "" }
            $targetNik = if ($payload.nik) { $payload.nik.ToString().Trim().ToLower() } else { "" }

            $usersList = @(Get-AllUsers)
            $filtered = @()
            $found = $false
            foreach ($u in $usersList) {
                $isMatch = $false
                if ($targetId -gt 0 -and $u.id -eq $targetId) {
                    $isMatch = $true
                } elseif ($targetUsername -and $u.username -and $u.username.ToString().Trim().ToLower() -eq $targetUsername) {
                    $isMatch = $true
                } elseif ($targetNik -and $u.nik -and $u.nik.ToString().Trim().ToLower() -eq $targetNik) {
                    $isMatch = $true
                }

                if ($isMatch) {
                    $found = $true
                } else {
                    $filtered += $u
                }
            }

            if ($found) {
                Save-AllUsers $filtered
                Send-JsonResponse $response 200 @{
                    success = $true
                    message = "Akun pengguna berhasil dihapus dari database!"
                }
            } else {
                Send-JsonResponse $response 404 @{
                    success = $false
                    message = "Pengguna tidak ditemukan dalam database."
                }
            }
            continue
        }

        # API: Login
        if ($path -eq "/api/login" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = $body | ConvertFrom-Json

            $loginInput = if ($payload.username) { $payload.username.ToString().Trim() } else { "" }
            $password = if ($payload.password) { $payload.password.ToString() } else { "" }
            $portalRole = if ($payload.portalRole) { $payload.portalRole.ToString().Trim().ToLower() } else { "" }

            $users = @(Get-AllUsers)

            # Cocokkan berdasarkan Username ATAU NIK
            $matchedUser = $users | Where-Object {
                ($_.username -and $_.username.ToString().Trim().ToLower() -eq $loginInput.ToLower()) -or
                ($_.nik -and $_.nik.ToString().Trim().ToLower() -eq $loginInput.ToLower())
            } | Select-Object -First 1

            if (-not $matchedUser) {
                Send-JsonResponse $response 401 @{
                    success = $false
                    message = "Akun atau NIK '$loginInput' tidak terdaftar di database sistem."
                }
                continue
            }

            if ($matchedUser.password -ne $password) {
                Send-JsonResponse $response 401 @{
                    success = $false
                    message = "Password yang dimasukkan salah. Silakan coba lagi."
                }
                continue
            }

            # Tetapkan peran pengguna (admin atau user) sesuai database
            $userRole = if ($matchedUser.role -and $matchedUser.role.ToString().Trim().ToLower() -eq "admin") { "admin" } else { "user" }

            Send-JsonResponse $response 200 @{
                success = $true
                message = "Login berhasil diverifikasi oleh database!"
                user = @{
                    id = $matchedUser.id
                    nik = $matchedUser.nik
                    name = $matchedUser.name
                    username = $matchedUser.username
                    dept = $matchedUser.dept
                    role = $userRole
                    loginAt = (Get-Date).ToString("o")
                }
            }
            continue
        }

        # API: Reset Password (Lupa Password)
        if ($path -eq "/api/reset-password" -and $request.HttpMethod -eq "POST") {
            $body = Get-RequestBody $request
            $payload = $body | ConvertFrom-Json

            $nipInput = if ($payload.nip) { $payload.nip.ToString().Trim() } else { "" }
            if ([string]::IsNullOrWhiteSpace($nipInput) -and $payload.nik) {
                $nipInput = $payload.nik.ToString().Trim()
            }
            if ([string]::IsNullOrWhiteSpace($nipInput) -and $payload.username) {
                $nipInput = $payload.username.ToString().Trim()
            }
            $newPassword = if ($payload.newPassword) { $payload.newPassword.ToString() } else { "" }

            if ([string]::IsNullOrWhiteSpace($nipInput) -or [string]::IsNullOrWhiteSpace($newPassword)) {
                Send-JsonResponse $response 400 @{
                    success = $false
                    message = "NIP dan Password Baru wajib diisi!"
                }
                continue
            }

            if ($newPassword.Length -lt 4) {
                Send-JsonResponse $response 400 @{
                    success = $false
                    message = "Password baru minimal 4 karakter!"
                }
                continue
            }

            $usersList = @(Get-AllUsers)
            $matchedUser = $null
            $updated = $false
            foreach ($u in $usersList) {
                if (($u.nik -and $u.nik.ToString().Trim().ToLower() -eq $nipInput.ToLower()) -or
                    ($u.username -and $u.username.ToString().Trim().ToLower() -eq $nipInput.ToLower())) {
                    $u.password = $newPassword
                    if (-not $matchedUser) {
                        $matchedUser = $u
                    }
                    $updated = $true
                }
            }

            if (-not $updated) {
                Send-JsonResponse $response 404 @{
                    success = $false
                    message = "NIP / NIK '$nipInput' tidak ditemukan dalam database sistem."
                }
                continue
            }

            Save-AllUsers $usersList

            Send-JsonResponse $response 200 @{
                success = $true
                message = "Kata sandi untuk NIP '$nipInput' berhasil diperbarui!"
                user = @{
                    id = $matchedUser.id
                    nik = $matchedUser.nik
                    name = $matchedUser.name
                    username = $matchedUser.username
                    dept = if ($matchedUser.dept) { $matchedUser.dept } else { "GT Barcode & Ops" }
                    role = "admin"
                }
            }
            continue
        }

        # Static File Serving
        $localPath = $path.TrimStart('/')
        if ([string]::IsNullOrEmpty($localPath) -or $localPath -eq "index") {
            $localPath = "index.html"
        } elseif ($localPath -eq "login") {
            $localPath = "login.html"
        } elseif ($localPath -eq "lupa-password" -or $localPath -eq "reset-password") {
            $localPath = "lupa-password.html"
        }
        
        $filePath = Join-Path $baseDir $localPath
        if (-not (Test-Path $filePath -PathType Leaf)) {
            if (Test-Path "$filePath.html" -PathType Leaf) {
                $filePath = "$filePath.html"
            }
        }

        if (Test-Path $filePath -PathType Leaf) {
            $ext = [System.IO.Path]::GetExtension($filePath).ToLower()
            $contentType = switch ($ext) {
                ".html" { "text/html; charset=utf-8" }
                ".css"  { "text/css; charset=utf-8" }
                ".js"   { "application/javascript; charset=utf-8" }
                ".json" { "application/json; charset=utf-8" }
                ".png"  { "image/png" }
                ".jpg"  { "image/jpeg" }
                ".jpeg" { "image/jpeg" }
                ".webp" { "image/webp" }
                ".gif"  { "image/gif" }
                ".svg"  { "image/svg+xml" }
                ".mp4"  { "video/mp4" }
                ".webm" { "video/webm" }
                ".ogg"  { "video/ogg" }
                ".mov"  { "video/quicktime" }
                ".woff2"{ "font/woff2" }
                ".woff" { "font/woff" }
                ".ttf"  { "font/ttf" }
                Default { "application/octet-stream" }
            }
            $response.ContentType = $contentType
            $bytes = [System.IO.File]::ReadAllBytes($filePath)
            $response.ContentLength64 = $bytes.Length
            $response.OutputStream.Write($bytes, 0, $bytes.Length)
        } else {
            $response.StatusCode = 404
            $buf = [System.Text.Encoding]::UTF8.GetBytes("404 Not Found")
            $response.ContentLength64 = $buf.Length
            $response.OutputStream.Write($buf, 0, $buf.Length)
        }
        $response.OutputStream.Close()
    } catch {
        # continue handling requests
    }
}
