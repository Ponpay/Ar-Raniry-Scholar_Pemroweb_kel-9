#!/bin/bash
# Uji matriks hak akses Ar-Raniry Scholar (admin, mahasiswa, guest)
BASE=http://127.0.0.1:8002
JAR=/tmp/scholar-$1.jar
PASS=0; FAIL=0

kode(){ # $1=deskripsi $2=expected $3=method $4=url $5=data(optional)
  if [ -n "$5" ]; then
    R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X "$3" -d "$5" "$BASE$4")
  else
    R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X "$3" "$BASE$4")
  fi
  if [ "$R" = "$2" ]; then PASS=$((PASS+1)); echo "  OK  [$R] $1"
  else FAIL=$((FAIL+1)); echo "GAGAL [$R != $2] $1"; fi
}

ambil_csrf(){ curl -s -b "$JAR" -c "$JAR" "$BASE$1" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }

login(){ # $1=email
  rm -f "$JAR"
  T=$(ambil_csrf /login)
  RC=$(curl -s -o /dev/null -w "%{http_code} %{redirect_url}" -b "$JAR" -c "$JAR" -X POST -d "_token=$T&email=$1&password=password" "$BASE/login")
  echo "  [login $1 -> $RC]"
}

echo "=== TAMU (belum login) ==="
kode "GET /            -> 200" 200 GET /
kode "GET /login        -> 200" 200 GET /login
kode "GET /register     -> 200" 200 GET /register
kode "GET /beranda      -> 302 (login dulu)" 302 GET /beranda
kode "GET /admin/dashboard -> 302" 302 GET /admin/dashboard
kode "GET /beasiswa/1   -> 302" 302 GET /beasiswa/1
kode "GET /profil       -> 302" 302 GET /profil
kode "GET /beasiswa (CRUD admin) -> 302" 302 GET /beasiswa

echo "=== MAHASISWA ==="
login "240705201@student.ar-raniry.ac.id"
kode "GET /beranda      -> 200" 200 GET /beranda
kode "GET /profil       -> 200" 200 GET /profil
kode "GET /beasiswa/1 (detail) -> 200" 200 GET /beasiswa/1
kode "GET /admin/dashboard -> 403 (dilarang)" 403 GET /admin/dashboard
kode "GET /beasiswa (CRUD admin) -> 403" 403 GET /beasiswa
kode "GET /beasiswa/create   -> 403" 403 GET /beasiswa/create
kode "GET /mahasiswa (list admin) -> 403" 403 GET /mahasiswa
T=$(ambil_csrf /beranda)
kode "POST /logout      -> 302" 302 POST /logout "_token=$T"

echo "=== MAHASISWA: draf tidak terlihat ==="
login "240705201@student.ar-raniry.ac.id"
D=$(curl -s -b "$JAR" "$BASE/beranda" | grep -ci "draf" )
echo "  (info: kata 'draf' di beranda mhs: $D)"

echo "=== ADMIN ==="
login "admin@ar-raniry.ac.id"
kode "GET /admin/dashboard -> 200" 200 GET /admin/dashboard
kode "GET /beasiswa (daftar kelola) -> 200" 200 GET /beasiswa
kode "GET /beasiswa/create -> 200" 200 GET /beasiswa/create
kode "GET /beasiswa/1/edit -> 200" 200 GET /beasiswa/1/edit
kode "GET /mahasiswa (daftar mhs) -> 200" 200 GET /mahasiswa
kode "GET /admin/beasiswa/1 (pratinjau) -> 200" 200 GET /admin/beasiswa/1
kode "GET /beranda (halaman mhs) -> 403" 403 GET /beranda
kode "GET /profil -> 403" 403 GET /profil

echo "=== ADMIN: CRUD nyata (buat -> toggle -> update -> hapus) ==="
T=$(ambil_csrf /beasiswa/create)
R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X POST \
  -d "_token=$T&nama=Uji-Cakap&penyelenggara=Tim Uji&deskripsi=Uji CRUD otomatis&jenis=internal&semester_min=3&semester_max=8&ipk_min=3.0&kuota=5&tenggat=2027-02-01&status=draft" \
  "$BASE/beasiswa")
if [ "$R" = "302" ]; then PASS=$((PASS+1)); echo "  OK  [$R] POST /beasiswa (buat draf)"
else FAIL=$((FAIL+1)); echo "GAGAL [$R] POST /beasiswa"; fi

ID=$(curl -s -b "$JAR" "$BASE/beasiswa" | grep -A2 "Uji-Cakap" | grep -o "beasiswa/[0-9]*/edit" | head -1 | grep -o "[0-9]*")
echo "  id draf uji: $ID"

T=$(ambil_csrf /beasiswa)
R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X POST "$BASE/beasiswa/$ID/toggle")
if [ "$R" = "302" ]; then PASS=$((PASS+1)); echo "  OK  [$R] toggle draf->terbit"
else FAIL=$((FAIL+1)); echo "GAGAL [$R] toggle"; fi

T=$(ambil_csrf "/beasiswa/$ID/edit")
R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X POST \
  -d "_method=PUT&_token=$T&nama=Uji-Cakap-Edit&penyelenggara=Tim Uji&deskripsi=Uji CRUD otomatis v2&jenis=eksternal&semester_min=2&semester_max=10&ipk_min=2.75&kuota=8&tenggat=2027-03-01&status=terbit" \
  "$BASE/beasiswa/$ID")
if [ "$R" = "302" ]; then PASS=$((PASS+1)); echo "  OK  [$R] PUT update"
else FAIL=$((FAIL+1)); echo "GAGAL [$R] PUT update"; fi

T=$(ambil_csrf /beasiswa)
R=$(curl -s -o /dev/null -w "%{http_code}" -b "$JAR" -c "$JAR" -X POST -d "_method=DELETE&_token=$T" "$BASE/beasiswa/$ID")
if [ "$R" = "302" ]; then PASS=$((PASS+1)); echo "  OK  [$R] DELETE hapus"
else FAIL=$((FAIL+1)); echo "GAGAL [$R] DELETE"; fi

kode "verifikasi terhapus -> 404" 404 GET "/admin/beasiswa/$ID"

echo ""
echo "================ HASIL: $PASS OK, $FAIL GAGAL ================"
