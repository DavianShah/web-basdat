-- Seed data contoh dari laporan Fase 3 (dikoreksi)
BEGIN;
TRUNCATE TABLE audit_log, app_user, maintenance, alat, fasilitas, transaksi_keuangan, sponsor, kpi, penugasan, proyek, kompetisi, software_engineer, electrical_engineer, mechanical_engineer, member, divisi RESTART IDENTITY CASCADE;

INSERT INTO divisi VALUES
('D01','Drone VTOL'),
('D02','Racing Plane'),
('D03','Ground Robot'),
('D04','Underwater ROV'),
('D05','Humanoid Robot');

INSERT INTO member (nim,nama,tanggalgabung,nohp,divisi_id,nim_mentor) VALUES
('M0403251029','Muhammad Davian Shah','2025-09-01','081210000001','D01',NULL),
('M0403251082','M. Raisza Zamzami','2025-09-01','081210000002','D02',NULL),
('M0403251131','M. Azzikra Al Buchori','2025-09-01','081210000003','D03',NULL),
('M0403251001','Raka Pratama','2025-09-10','081210000004','D01','M0403251029'),
('M0403251002','Dina Putri','2025-09-12','081210000005','D02','M0403251082'),
('M0403251003','Bayu Nugroho','2025-09-15','081210000006','D01','M0403251029'),
('M0403251004','Fajar Siddiq','2025-10-01','081210000007','D03','M0403251131'),
('M0403251005','Siti Aminah','2025-10-05','081210000008','D04','M0403251029'),
('M0403251006','Budi Santoso','2025-10-10','081210000009','D05','M0403251131'),
('M0403251007','Nadia Vega','2026-01-15','081210000010','D02','M0403251002'),
('M0403251008','Andi Wijaya','2026-01-20','081210000011','D03','M0403251004'),
('M0403251009','Reza Rahadian','2026-02-01','081210000012','D04','M0403251005'),
('M0403251010','Tia Ivanka','2026-02-10','081210000013','D05','M0403251006'),
('M0403251011','Ilham Ramadhan','2026-02-15','081210000014','D01','M0403251001'),
('M0403251012','Putri Marino','2026-02-20','081210000015','D03','M0403251131');

INSERT INTO software_engineer VALUES
('M0403251029','Python, ROS2, Computer Vision'),
('M0403251001','C++, ArduPilot, Autonomous Navigation'),
('M0403251004','C++, SLAM, Path Planning'),
('M0403251007','Python, Ground Control Station UI'),
('M0403251010','Rust, Embedded Linux, Kinematics');

INSERT INTO electrical_engineer VALUES
('M0403251082','PCB Design KiCad, Telemetry RF'),
('M0403251003','Power Distribution, Wiring Harness, BMS'),
('M0403251005','Waterproof Sensor Integration, Sonar'),
('M0403251008','STM32 Firmware, Motor Driver BLDC'),
('M0403251011','ESC Calibration, LiPo Battery Management');

INSERT INTO mechanical_engineer VALUES
('M0403251131','Rancang Bangun Chassis, CAD SolidWorks'),
('M0403251002','Desain Airframe, Komposit Carbon Fiber'),
('M0403251006','Desain Servo Bracket, Kinematika Humanoid'),
('M0403251009','Desain Hull Kedap Air, 3D Printing'),
('M0403251012','Suspensi dan Drivetrain, Machining CNC');

INSERT INTO kompetisi VALUES
('K01','KRTI 2026','2026-10-15'),
('K02','KRI 2026','2026-07-20'),
('K03','SAUVC 2026','2026-05-10'),
('K04','RoboCup Humanoid League 2026','2026-08-25'),
('K05','Indonesia Ground Robot Contest 2026','2026-09-12');

INSERT INTO proyek VALUES
('P01','VTOL-A','K01'),
('P02','VTOL-B','K02'),
('P03','RP-1','K02'),
('P04','ROV-Nautilus','K03'),
('P05','HR-Garuda','K04');

INSERT INTO penugasan VALUES
('M0403251001','P01','Programmer','2026-01-10'),
('M0403251001','P02','Navigasi','2026-02-01'),
('M0403251002','P03','Struktur','2026-01-20'),
('M0403251003','P01','Wiring','2026-01-10'),
('M0403251029','P01','Ketua Tim','2026-01-05'),
('M0403251082','P03','Telemetri','2026-01-20'),
('M0403251011','P02','Power System','2026-02-01'),
('M0403251005','P04','Sensor Bawah Air','2026-02-10'),
('M0403251009','P04','Desain Hull','2026-02-10'),
('M0403251010','P05','Kinematika','2026-03-01'),
('M0403251006','P05','Mekanik Lengan','2026-03-01');

INSERT INTO kpi VALUES
('M0403251029','2026-03',95.50),
('M0403251131','2026-03',94.25),
('M0403251082','2026-03',93.00),
('M0403251002','2026-03',90.50),
('M0403251001','2026-03',88.00),
('M0403251003','2026-03',86.75),
('M0403251001','2026-04',89.50),
('M0403251002','2026-04',91.00);

INSERT INTO sponsor VALUES
('S01','PT Dirgantara Nusantara Teknik'),
('S02','Bank Mitra Bogor'),
('S03','PT Elektrindo Sejahtera'),
('S04','Yayasan Pendidikan Teknologi'),
('S05','CV Mekatronika Prima');

INSERT INTO transaksi_keuangan VALUES
('T001','in',15000000,'2026-01-05','P01','S01'),
('T002','out',4500000,'2026-02-10','P01',NULL),
('T003','in',12000000,'2026-01-12','P02','S02'),
('T004','out',5800000,'2026-02-25','P02',NULL),
('T005','in',10000000,'2026-01-20','P03','S03'),
('T006','out',3200000,'2026-03-01','P03',NULL),
('T007','in',20000000,'2026-02-01','P04','S04'),
('T008','in',5000000,'2026-03-10','P01','S05');

INSERT INTO fasilitas VALUES
('F01','Lab Riset UAV & Aerodinamika'),
('F02','Workshop Manufaktur & Mekanik'),
('F03','Lab Sistem Tertanam & PCB'),
('F04','Arena Uji Ground Robot'),
('F05','Kolam Uji Wahana Air');

INSERT INTO alat VALUES
('A001','Wind Tunnel Portable Tester','F01'),
('A002','3D Printer Bambu Lab X1 Carbon','F02'),
('A003','CNC Router 3-Axis Mini','F02'),
('A004','Digital Solder Station Hakko FX-88BD','F03'),
('A005','Oscilloscope Rigol 100MHz','F03');

INSERT INTO maintenance VALUES
('F01','2026-01-15','Kalibrasi sensor aliran udara dan pembersihan ruang uji UAV'),
('F02','2026-02-01','Penggantian nozzle 3D printer dan pelumasan rel CNC'),
('F03','2026-02-18','Pengecekan instalasi grounding meja solder'),
('F04','2026-03-05','Perbaikan karpet lintasan arena uji'),
('F05','2026-03-12','Pengurasan air kolam dan pembersihan filter sirkulasi');

-- Akun demo (password: admin123 / pemimpin123)
INSERT INTO app_user (email, password_hash, role, nim, is_active, proyek_id) VALUES
('admin@robotic.club', crypt('admin123', gen_salt('bf')), 'ADMIN', NULL, TRUE, NULL),
('pemimpin@robotic.club', crypt('pemimpin123', gen_salt('bf')), 'PEMIMPIN', 'M0403251029', TRUE, 'P01');

COMMIT;