#!/usr/bin/env bash
# QA HTTP test harness (lead-run). Logs in as admin, then exercises CRUD/validation.
H="http://localhost:8000"
JAR=$(mktemp)
P(){ echo; echo "===== $1 ====="; }

curl -s -c "$JAR" "$H/login" >/dev/null
TOKEN=$(curl -s -b "$JAR" -c "$JAR" "$H/login" | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "login_status=%{http_code} loc=%{redirect_url}\n" \
  --data-urlencode "csrf=$TOKEN" --data-urlencode "email=admin@robotic.club" --data-urlencode "password=admin123" "$H/login"

# helper: get fresh csrf from a page, then POST form data
tok(){ curl -s -b "$JAR" "$H/$1" | grep -oP 'name="csrf" value="\K[^"]+' | head -1; }
# post: page path, then key=value pairs
post(){ page="$1"; shift; T=$(tok "$page"); args=(); for kv in "$@"; do args+=(--data-urlencode "$kv"); done
  curl -s -b "$JAR" -o /tmp/body.html -w "%{http_code} loc=%{redirect_url}" "${args[@]}" --data-urlencode "csrf=$T" "$H/$page"; }

P "AUTH-02 dashboard after login"
curl -s -b "$JAR" -o /dev/null -w "dashboard_status=%{http_code}\n" "$H/dashboard"

P "AUTH-04 wrong password (fresh jar)"
JAR2=$(mktemp); curl -s -c "$JAR2" "$H/login" >/dev/null
T2=$(curl -s -b "$JAR2" "$H/login" | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JAR2" -c "$JAR2" -o /dev/null -w "badlogin_status=%{http_code} loc=%{redirect_url}\n" \
  --data-urlencode "csrf=$T2" --data-urlencode "email=admin@robotic.club" --data-urlencode "password=WRONG" "$H/login"
curl -s -b "$JAR2" -o /dev/null -w "after_bad_dashboard=%{http_code} loc=%{redirect_url}\n" "$H/dashboard"

P "AUTH-05 protected no session"
curl -s -o /dev/null -w "projects_nosession=%{http_code} loc=%{redirect_url}\n" "$H/projects"

P "AUTH-06 logout"
curl -s -b "$JAR" -o /dev/null -w "logout_status=%{http_code} loc=%{redirect_url}\n" -X POST "$H/logout"
curl -s -b "$JAR" -o /dev/null -w "after_logout_dashboard=%{http_code} loc=%{redirect_url}\n" "$H/dashboard"

# re-login for the rest
curl -s -c "$JAR" "$H/login" >/dev/null
TOKEN=$(curl -s -b "$JAR" "$H/login" | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JAR" -c "$JAR" -o /dev/null --data-urlencode "csrf=$TOKEN" --data-urlencode "email=admin@robotic.club" --data-urlencode "password=admin123" "$H/login"

P "SEC-01 POST no csrf"
curl -s -b "$JAR" -o /dev/null -w "nocsrf_status=%{http_code} loc=%{redirect_url}\n" --data-urlencode "kompetisi_id=ZK1" --data-urlencode "nama=NoCSRF" --data-urlencode "tanggal=2026-01-01" "$H/competitions"

P "SEC-02 POST wrong csrf"
curl -s -b "$JAR" -o /dev/null -w "badcsrf_status=%{http_code} loc=%{redirect_url}\n" --data-urlencode "csrf=DEADBEEF" --data-urlencode "kompetisi_id=ZK1" --data-urlencode "nama=BadCSRF" --data-urlencode "tanggal=2026-01-01" "$H/competitions"

P "CRUD-KOM-01 create valid kompetisi"
post competitions kompetisi_id=ZK9 nama=ZTempComp tanggal=2026-09-01; echo
curl -s -b "$JAR" "$H/competitions" | grep -c "ZTempComp" | xargs echo "ZTempComp_in_list="

P "CRUD-KOM-02 duplicate nama+tanggal (uq_kompetisi)"
post competitions kompetisi_id=ZK8 nama=KRTI\ 2026 tanggal=2026-10-15; echo
grep -oP 'message[^>]*>[^<]*|Kompetisi[^<]*|sudah ada[^<]*' /tmp/body.html | head -1

P "CRUD-KOM-03 delete kompetisi used by proyek (RESTRICT)"
T=$(tok competitions); curl -s -b "$JAR" -o /tmp/body.html -w "del_k01_status=%{http_code} loc=%{redirect_url}\n" --data-urlencode "csrf=$T" --data-urlencode "kompetisi_id=K01" "$H/competitions/delete"
grep -oP 'masih dipakai[^<]*|error[^>]*>[^<]*' /tmp/body.html | head -1

P "CRUD-DIV create + dup"
post divisions divisi_id=ZD9 nama=ZTempDiv; echo
curl -s -b "$JAR" "$H/divisions" | grep -c "ZTempDiv" | xargs echo "ZTempDiv_in_list="
post divisions divisi_id=ZD8 nama=Drone\ VTOL; echo " (dup name)"
grep -oP 'sudah[^<]*|digunakan[^<]*|error[^>]*>[^<]*' /tmp/body.html | head -1

P "CRUD-DIV-03 delete divisi with member (RESTRICT)"
T=$(tok divisions); curl -s -b "$JAR" -o /tmp/body.html -w "del_d01_status=%{http_code} loc=%{redirect_url}\n" --data-urlencode "csrf=$T" --data-urlencode "divisi_id=D01" "$H/divisions/delete"

P "CRUD-TRX-03 sponsor on OUT (chk_sponsor_out)"
post transactions transaksi_id=ZT99 jenis=out jumlah=5000 tanggal=2026-09-01 proyek_id=P01 sponsor_id=S01; echo
grep -oP 'Sponsor hanya[^<]*|masuk[^<]*' /tmp/body.html | head -1
echo "ZT99_in_db:"; docker exec robotic-club-postgres psql -U postgres -d robotic_club -tAc "SELECT count(*) FROM transaksi_keuangan WHERE transaksi_id='ZT99';"

P "CRUD-TRX-04 jumlah=0 (chk_jumlah)"
post transactions transaksi_id=ZT98 jenis=in jumlah=0 tanggal=2026-09-01 proyek_id=P01; echo
grep -oP 'lebih dari 0[^<]*|Jumlah[^<]*' /tmp/body.html | head -1

P "CRUD-TRX valid IN with sponsor"
post transactions transaksi_id=ZT97 jenis=in jumlah=7777 tanggal=2026-09-02 proyek_id=P01 sponsor_id=S01; echo
echo "ZT97_in_db:"; docker exec robotic-club-postgres psql -U postgres -d robotic_club -tAc "SELECT jumlah FROM transaksi_keuangan WHERE transaksi_id='ZT97';"

P "CRUD-KPI-02 nilaikpi 150 (chk_nilaikpi)"
post kpi nim=M0403251001 periode=2026-09 nilaikpi=150; echo
grep -oP '0[–-]100[^<]*|Nilai[^<]*|0-100[^<]*' /tmp/body.html | head -1
echo "kpi_150_in_db:"; docker exec robotic-club-postgres psql -U postgres -d robotic_club -tAc "SELECT count(*) FROM kpi WHERE nim='M0403251001' AND periode='2026-09';"

P "CRUD-KPI-03 periode bad (chk_periode)"
post kpi nim=M0403251001 periode=2026-13 nilaikpi=50; echo
grep -oP 'YYYY-MM[^<]*|periode[^<]*|format[^<]*' /tmp/body.html | head -1

P "BIZ-01 mentor=self (chk_mentor) via form"
post members nim=Z002 nama=Selfy tanggal=2026-09-01 nohp=0812999999 divisi_id=D01 nim_mentor=Z002; echo
grep -oP 'diri sendiri[^<]*|Mentor[^<]*' /tmp/body.html | head -1
echo "Z002_in_db:"; docker exec robotic-club-postgres psql -U postgres -d robotic_club -tAc "SELECT count(*) FROM member WHERE nim='Z002';"

P "CRUD-ENG-02 disjoint: M0403251029 already SE -> try EE"
post engineers nim=M0403251029 type=ee keahlian=xx; echo
grep -oP 'peran engineer lain[^<]*|sudah[^<]*|peran lain[^<]*' /tmp/body.html | head -1

P "RPT-04 friendly error check (no SQLSTATE leak)"
grep -oP 'SQLSTATE|pgsql|Trace|Exception' /tmp/body.html | head -1 | sed 's/^/leak=/'
echo "done"
