#!/usr/bin/env bash
# Regresi lengkap via curl. Admin + pemimpin, 12 entitas, kasus constraint.
H="http://localhost:8000"
PASS=0; FAIL=0
ok(){ PASS=$((PASS+1)); echo "PASS  $1"; }
no(){ FAIL=$((FAIL+1)); echo "FAIL  $1"; }

# ---- login admin ----
JA=$(mktemp); T=$(curl -s -c "$JA" $H/login | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JA" -c "$JA" -o /dev/null --data-urlencode "csrf=$T" --data-urlencode "email=admin@robotic.club" --data-urlencode "password=admin123" $H/login
tokA(){ base=${1%%/*}; curl -s -b "$JA" $H/$base | grep -oP 'name="csrf" value="\K[^"]+' | head -1; }
postA(){ e=$1; shift; T=$(tokA "$e"); args=(); for kv in "$@"; do args+=(--data-urlencode "$kv"); done; curl -s -b "$JA" "${args[@]}" --data-urlencode "csrf=$T" $H/$e; }
# ---- login pemimpin ----
JP=$(mktemp); T=$(curl -s -c "$JP" $H/login | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JP" -c "$JP" -o /dev/null --data-urlencode "csrf=$T" --data-urlencode "email=pemimpin@robotic.club" --data-urlencode "password=pemimpin123" $H/login
tokP(){ base=${1%%/*}; curl -s -b "$JP" $H/$base | grep -oP 'name="csrf" value="\K[^"]+' | head -1; }
postP(){ e=$1; shift; T=$(tokP "$e"); args=(); for kv in "$@"; do args+=(--data-urlencode "$kv"); done; curl -s -b "$JP" "${args[@]}" --data-urlencode "csrf=$T" $H/$e; }

db(){ docker exec robotic-club-postgres psql -U postgres -d robotic_club -tAc "$1"; }

echo "===== ADMIN CRUD 12 ENTITAS ====="
# divisions
postA divisions divisi_id=QA1 nama=QA_Divisi >/dev/null
[ "$(db "SELECT count(*) FROM divisi WHERE divisi_id='QA1'")" = "1" ] && ok "divisions create" || no "divisions create"
postA divisions/update divisi_id=QA1 nama=QA_Divisi_Edit >/dev/null
[ "$(db "SELECT namadivisi FROM divisi WHERE divisi_id='QA1'")" = "QA_Divisi_Edit" ] && ok "divisions update" || no "divisions update"
postA divisions/delete divisi_id=QA1 >/dev/null
[ "$(db "SELECT count(*) FROM divisi WHERE divisi_id='QA1'")" = "0" ] && ok "divisions delete" || no "divisions delete"
# members
postA members nim=QA000000011 nama=QA_Member divisi_id=D01 tanggal=2026-01-01 >/dev/null
[ "$(db "SELECT count(*) FROM member WHERE nim='QA000000011'")" = "1" ] && ok "members create" || no "members create"
postA members/update nim=QA000000011 nama=QA_Member_Edit divisi_id=D01 tanggal=2026-01-01 nohp=089900000001 >/dev/null
[ "$(db "SELECT nama FROM member WHERE nim='QA000000011'")" = "QA_Member_Edit" ] && ok "members update" || no "members update"
postA members/delete nim=QA000000011 >/dev/null
[ "$(db "SELECT count(*) FROM member WHERE nim='QA000000011'")" = "0" ] && ok "members delete" || no "members delete"
# competitions
postA competitions kompetisi_id=QA1 nama=QA_Komp tanggal=2026-06-01 >/dev/null
[ "$(db "SELECT count(*) FROM kompetisi WHERE kompetisi_id='QA1'")" = "1" ] && ok "competitions create" || no "competitions create"
postA competitions/update kompetisi_id=QA1 nama=QA_Komp_Edit tanggal=2026-06-01 >/dev/null
[ "$(db "SELECT namakompetisi FROM kompetisi WHERE kompetisi_id='QA1'")" = "QA_Komp_Edit" ] && ok "competitions update" || no "competitions update"
# projects
postA projects proyek_id=QA1 nama=QA_Proj kompetisi_id=QA1 >/dev/null
[ "$(db "SELECT count(*) FROM proyek WHERE proyek_id='QA1'")" = "1" ] && ok "projects create" || no "projects create"
postA projects/update proyek_id=QA1 nama=QA_Proj_Edit kompetisi_id=QA1 >/dev/null
[ "$(db "SELECT namaproyek FROM proyek WHERE proyek_id='QA1'")" = "QA_Proj_Edit" ] && ok "projects update" || no "projects update"
# transactions
postA transactions transaksi_id=QA01 jenis=in jumlah=1000 tanggal=2026-06-01 proyek_id=QA1 sponsor_id=S01 >/dev/null
[ "$(db "SELECT count(*) FROM transaksi_keuangan WHERE transaksi_id='QA01'")" = "1" ] && ok "transactions create" || no "transactions create"
postA transactions/update transaksi_id=QA01 jenis=in jumlah=2000 tanggal=2026-06-01 proyek_id=QA1 sponsor_id=S01 >/dev/null
[ "$(db "SELECT jumlah FROM transaksi_keuangan WHERE transaksi_id='QA01'")" = "2000.00" ] && ok "transactions update" || no "transactions update"
# sponsors
postA sponsors sponsor_id=QA1 nama=QA_Sponsor >/dev/null
[ "$(db "SELECT count(*) FROM sponsor WHERE sponsor_id='QA1'")" = "1" ] && ok "sponsors create" || no "sponsors create"
postA sponsors/update sponsor_id=QA1 nama=QA_Sponsor_Edit >/dev/null
[ "$(db "SELECT namasponsor FROM sponsor WHERE sponsor_id='QA1'")" = "QA_Sponsor_Edit" ] && ok "sponsors update" || no "sponsors update"
# facilities
postA facilities fasilitas_id=QA1 nama=QA_Fas >/dev/null
[ "$(db "SELECT count(*) FROM fasilitas WHERE fasilitas_id='QA1'")" = "1" ] && ok "facilities create" || no "facilities create"
postA facilities/update fasilitas_id=QA1 nama=QA_Fas_Edit >/dev/null
[ "$(db "SELECT namafasilitas FROM fasilitas WHERE fasilitas_id='QA1'")" = "QA_Fas_Edit" ] && ok "facilities update" || no "facilities update"
# tools
postA tools alat_id=QA01 nama=QA_Alat fasilitas_id=QA1 >/dev/null
[ "$(db "SELECT count(*) FROM alat WHERE alat_id='QA01'")" = "1" ] && ok "tools create" || no "tools create"
postA tools/update alat_id=QA01 nama=QA_Alat_Edit fasilitas_id=QA1 >/dev/null
[ "$(db "SELECT namaalat FROM alat WHERE alat_id='QA01'")" = "QA_Alat_Edit" ] && ok "tools update" || no "tools update"
# maintenance
postA maintenance fasilitas_id=QA1 tanggal=2026-06-01 keterangan=QA_Ket >/dev/null
[ "$(db "SELECT count(*) FROM maintenance WHERE fasilitas_id='QA1' AND tanggalmaintenance='2026-06-01'")" = "1" ] && ok "maintenance create" || no "maintenance create"
postA maintenance/update fasilitas_id=QA1 tanggal=2026-06-01 keterangan=QA_Ket_Edit >/dev/null
[ "$(db "SELECT keterangan FROM maintenance WHERE fasilitas_id='QA1' AND tanggalmaintenance='2026-06-01'")" = "QA_Ket_Edit" ] && ok "maintenance update" || no "maintenance update"
# kpi + assignment need a real member (seed M0403251012)
postA kpi nim=M0403251012 periode=2026-09 nilaikpi=80 >/dev/null
[ "$(db "SELECT count(*) FROM kpi WHERE nim='M0403251012' AND periode='2026-09'")" = "1" ] && ok "kpi create" || no "kpi create"
postA kpi/update nim=M0403251012 periode=2026-09 nilaikpi=85 >/dev/null
[ "$(db "SELECT nilaikpi FROM kpi WHERE nim='M0403251012' AND periode='2026-09'")" = "85.00" ] && ok "kpi update" || no "kpi update"
postA assignments nim=M0403251012 proyek_id=QA1 role=QA_Role tanggal=2026-06-01 >/dev/null
[ "$(db "SELECT count(*) FROM penugasan WHERE nim='M0403251012' AND proyek_id='QA1'")" = "1" ] && ok "assignments create" || no "assignments create"
postA assignments/update nim=M0403251012 proyek_id=QA1 role=QA_Role_Edit tanggal=2026-06-01 >/dev/null
[ "$(db "SELECT role FROM penugasan WHERE nim='M0403251012' AND proyek_id='QA1'")" = "QA_Role_Edit" ] && ok "assignments update" || no "assignments update"
# engineers (composite type+nim) - need a member that is not yet an engineer; create a dedicated one
postA members nim=QAENG000001 nama=QA_Engineer divisi_id=D01 tanggal=2026-06-01 >/dev/null
postA engineers type=software nim=QAENG000001 keahlian=QA_Keahlian >/dev/null
[ "$(db "SELECT count(*) FROM software_engineer WHERE nim='QAENG000001'")" = "1" ] && ok "engineers create" || no "engineers create"
postA engineers/update type=software nim=QAENG000001 keahlian=QA_Keahlian_Edit >/dev/null
[ "$(db "SELECT keahlian FROM software_engineer WHERE nim='QAENG000001'")" = "QA_Keahlian_Edit" ] && ok "engineers update" || no "engineers update"
postA engineers/delete type=software nim=QAENG000001 >/dev/null
[ "$(db "SELECT count(*) FROM software_engineer WHERE nim='QAENG000001'")" = "0" ] && ok "engineers delete" || no "engineers delete"
postA members/delete nim=QAENG000001 >/dev/null
# cleanup remaining admin QA rows (respect FK order)
postA assignments/delete nim=M0403251012 proyek_id=QA1 >/dev/null
postA kpi/delete nim=M0403251012 periode=2026-09 >/dev/null
postA transactions/delete transaksi_id=QA01 >/dev/null
postA maintenance/delete fasilitas_id=QA1 tanggal=2026-06-01 >/dev/null
postA tools/delete alat_id=QA01 >/dev/null
postA projects/delete proyek_id=QA1 >/dev/null
postA facilities/delete fasilitas_id=QA1 >/dev/null
postA sponsors/delete sponsor_id=QA1 >/dev/null
postA competitions/delete kompetisi_id=QA1 >/dev/null

echo "===== KASUS CONSTRAINT (admin) ====="
postA members nim=QA000000022 nama=SelfM divisi_id=D01 nim_mentor=QA000000022 >/dev/null
grep -q "Mentor tidak boleh sama dengan member" /dev/null 2>/dev/null
msg=$(curl -s -b "$JA" $H/members | grep -oP 'flash-error">[^<]*' | tail -1)
echo "$msg" | grep -q "sama dengan member\|NIM" && ok "mentor=self ditolak ($msg)" || no "mentor=self ($msg)"
postA transactions transaksi_id=QA02 jenis=out jumlah=100 tanggal=2026-06-01 proyek_id=P01 sponsor_id=S01 >/dev/null
curl -s -b "$JA" $H/transactions | grep -q "Sponsor hanya boleh diisi untuk transaksi masuk" && ok "sponsor pada out ditolak" || no "sponsor pada out"
postA transactions transaksi_id=QA03 jenis=in jumlah=0 tanggal=2026-06-01 proyek_id=P01 sponsor_id=S01 >/dev/null
curl -s -b "$JA" $H/transactions | grep -q "Jumlah harus lebih dari 0" && ok "jumlah<=0 ditolak" || no "jumlah<=0"
postA kpi nim=M0403251001 periode=2026-10 nilaikpi=120 >/dev/null
curl -s -b "$JA" $H/kpi | grep -q "antara 0 dan 100" && ok "KPI 120 ditolak" || no "KPI 120"
postA kpi nim=M0403251001 periode=2026-13 nilaikpi=50 >/dev/null
curl -s -b "$JA" $H/kpi | grep -q "YYYY-MM" && ok "KPI periode 2026-13 ditolak" || no "KPI periode 2026-13"
postA divisions divisi_id=D01 nama=DUP >/dev/null
curl -s -b "$JA" $H/divisions | grep -q "sudah dipakai" && ok "duplikat kode divisi ditolak" || no "duplikat kode divisi"
postA divisions/delete divisi_id=D01 >/dev/null
curl -s -b "$JA" $H/divisions | grep -q "masih dipakai oleh member" && ok "hapus divisi berisi member ditolak" || no "hapus divisi berisi member"
postA projects/delete proyek_id=P01 >/dev/null
curl -s -b "$JA" $H/projects | grep -q "masih dipakai oleh transaksi" && ok "hapus proyek berisi trx ditolak" || no "hapus proyek berisi trx"
# dup member nim
postA members nim=M0403251001 nama=DUP divisi_id=D01 tanggal=2026-01-01 >/dev/null
curl -s -b "$JA" $H/members | grep -q "NIM sudah dipakai" && ok "duplikat NIM member ditolak" || no "duplikat NIM member"

echo "===== SEARCH / FILTER / PAGINASI ====="
[ "$(curl -s -b "$JA" "$H/members" | grep -c 'data-toggle="#mem-edit')" = "10" ] && ok "members paginasi hal1=10" || no "members paginasi hal1"
[ "$(curl -s -b "$JA" "$H/members?page=2" | grep -c 'data-toggle="#mem-edit')" = "5" ] && ok "members paginasi hal2=5" || no "members paginasi hal2"
[ "$(curl -s -b "$JA" "$H/members?peran=software" | grep -c 'data-toggle="#mem-edit')" = "5" ] && ok "members filter peran=software" || no "members filter peran"
curl -s -b "$JA" "$H/members?q=Bayu" | grep -q "Bayu" && ok "members search q" || no "members search q"
[ "$(curl -s -b "$JA" "$H/transactions?jenis=in" | grep -c 'pill-in')" = "5" ] && ok "transactions filter jenis=in" || no "transactions filter jenis"

echo "===== LAPORAN ====="
curl -s -b "$JA" $H/reports | grep -q "Member per Divisi" && ok "reports render admin" || no "reports render admin"

echo "===== PEMIMPIN SCOPE ====="
[ "$(curl -s -b "$JP" $H/members | grep -c '0812')" = "0" ] && ok "pemimpin nohp tersembunyi" || no "pemimpin nohp tersembunyi"
curl -s -b "$JP" $H/transactions | grep -qE "P0[2-5]" && no "pemimpin lihat proyek lain" || ok "pemimpin hanya P01 di transaksi"
# coba pakai ID transaksi proyek lain
postP transactions/update transaksi_id=T003 jenis=in jumlah=999 tanggal=2026-01-12 proyek_id=P01 sponsor_id=S02 >/dev/null
[ "$(db "SELECT jumlah FROM transaksi_keuangan WHERE transaksi_id='T003'")" = "12000000.00" ] && ok "pemimpin tak bisa ubah trx P02" || no "pemimpin ubah trx P02"
nc=$(curl -s -b "$JP" $H/reports | grep -c 'data-label="Saldo"'); [ "$nc" = "1" ] && ok "reports pemimpin hanya P01" || no "reports pemimpin cakupan"
# kpi pemimpin hanya member P01
curl -s -b "$JP" $H/kpi | grep -qF "M0403251002" && no "pemimpin lihat KPI non-P01" || ok "pemimpin KPI hanya P01"

echo "===== KEAMANAN ====="
curl -s -D - -o /dev/null $H/login | grep -qi "x-frame-options: DENY" && ok "X-Frame-Options" || no "X-Frame-Options"
curl -s -D - -o /dev/null $H/login | grep -qi "x-content-type-options: nosniff" && ok "nosniff" || no "nosniff"
curl -s -D - -o /dev/null $H/login | grep -qi "referrer-policy: same-origin" && ok "Referrer-Policy" || no "Referrer-Policy"
# cookie flags
curl -s -D - -o /dev/null $H/login >/dev/null; JA2=$(mktemp); curl -s -c "$JA2" -o /dev/null $H/login; grep -i "PHPSESSID" "$JA2" | grep -qi "HttpOnly" && ok "cookie HttpOnly" || no "cookie HttpOnly"
# CSRF rejection
curl -s -b "$JA" -o /dev/null --data-urlencode "divisi_id=QZ1" --data-urlencode "nama=NoCSRF" $H/divisions -w "%{http_code}" | grep -q "403" && ok "POST tanpa CSRF ditolak 403" || no "POST tanpa CSRF"
# SQL injection di filter
curl -s -b "$JA" "$H/members?q=%27%3B%20DROP%20TABLE%20member%3B--" -o /tmp/sqli.html -w "%{http_code}" | grep -q "200" && ok "search q injeksi aman" || no "search q injeksi"
[ "$(db "SELECT count(*) FROM member")" = "15" ] && ok "member tetap 15 setelah injeksi" || no "member berubah setelah injeksi"
curl -s -b "$JA" "$H/members?divisi=D01%27%3B--" -o /dev/null -w "%{http_code}" | grep -q "200" && ok "filter divisi injeksi aman" || no "filter divisi injeksi"

echo ""
echo "RINGKASAN: PASS=$PASS FAIL=$FAIL"
