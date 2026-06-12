-- Faculty login dump from provided sheet screenshot
SET NAMES utf8mb4;
START TRANSACTION;

DROP TEMPORARY TABLE IF EXISTS tmp_faculty_login;
CREATE TEMPORARY TABLE tmp_faculty_login (
  email VARCHAR(255) NOT NULL PRIMARY KEY,
  faculty_name VARCHAR(255) NOT NULL,
  employee_id VARCHAR(50) NOT NULL,
  department VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tmp_faculty_login (email, faculty_name, employee_id, department, password_hash) VALUES
('akalyankumar@mictech.ac.in','Dr. A. KALYAN KUMAR','2007','AI','$2y$12$n8bMZfVtSlih2PO3xMlV7OsSidzWE5PfIIG.yI6bNXw2scNihTghi'),
('almeidapraveen@mictech.edu.in','Mr. A.PRAVEEN','2117','BED','$2y$12$sUHi3JIPoMfSUOlmRI7m/OP3HVFsnqgr.DJB6rHZkvrZobuQNCUlO'),
('aravindraju@mictech.edu.in','Dr.R.V.ARAVIND RAJU','2026','BED','$2y$12$P837cAlfyA2OPxaQRfPXKehiXWJdWlNgNUnJs5XMm.TpWFl8h7Ls2'),
('ashokvardhan@mictech.ac.in','Dr G. ASHOK VARDHAN','1790','BED','$2y$12$CaSwF762nv1kjfOaqN5h/.j1VzlP4tn/TvvtDyzbpFWTIc40XspNS'),
('avenugopal@mictech.edu.in','Mr. A.VENU GOPAL','2182','BED','$2y$12$NDwcFo.nSdAiYDt2tuEQu.1BRX6mk7ZV44dk85xhylOVXR5kMzV7K'),
('chandini@mictech.edu.in','Dr. M. CHANDINI','2191','AI','$2y$12$xqUn.V5AiQ3NYCFHIzqjCO9MQV29ERu13bQUKmIq1an7yzAZw/bYi'),
('chandravathipasupuleti@mictech.edu.in','Mrs. P. PURNA CHHANDRAVATHI','2170','AI','$2y$12$Q9r88qpdBPSp7Q/72Y.nW.bgXz2JCSnm00WN6rAFdk8SUZ4DFSfgW'),
('dr.johnwesley@mictech.edu.in','Dr JOHN WESLY SASIKANTH','2213','BED','$2y$12$7yNdegS4eApJphvhtaNwf.WYbpM0PZq.0HMqpd0xG2oWHw2EOz6YS'),
('edurgareddy@mictech.edu.in','Mr. E. DURGA REDDY','2193','AI','$2y$12$nEiQztySYMBPWRatmA7q8uUmoLDeUJQi6W6GNbgTzpYpERkjNgNxq'),
('gkavyapavani@mictech.ac.in','Ms. G. KAVYA PAVANI','2208','AI','$2y$12$7vQ64GtkqUqGzwlPPrWUuOuUDbvxqMxkbmOvsA8xgUTFt0fjMFgV2'),
('harithatummala@mictech.edu.in','Mrs. T. HARITHA','2190','ECE','$2y$12$dF3nqb2fSe/vgsBTwZsnAu2Cfq1hrF/ZebrNoBnWxvFU8vGPEIWvW'),
('kishoreimmadisetty@mictech.edu.in','Mr. I. KISHORE','2111','BED','$2y$12$jg9xgloTzIXa5j2vEEkgH.b/Z8V3Hj08jteUQhiIdkUlnjKabWA/u'),
('manipalkanchi@mictech.edu.in','Mr. K. MANIPAL','2141','AI','$2y$12$yG28HSVhI46WqGPcBpKlE.1anez8zVqQSmXmXA9quOoQm9.S6ZqYC'),
('nagendrag@mictech.ac.in','Mr. G. NAGENDRA BABU','1987','AI','$2y$12$iUDzGW31RXay6.7i468gTOexK1My1aP2y8SFSctZo.NnRfc3vbgTG'),
('nagendrapasupuleti@mictech.edu.in','Mrs. P. NAGENDrA','2188','AI','$2y$12$XTcVlcoLzh9wF5Vtp21IQOT16IxOhV3gD.Tfa6Ptu0WjTyyEmo7T6'),
('naginikotta@mictech.edu.in','Mrs. K. NAGINI','2127','BED','$2y$12$.bwOtAKSC5gB.Z3n9wExlundO1KS5Enq6Jb90r8SAB4uxkN3ObsdW'),
('pitchaiahd@mictech.edu.in','D.DEEPAK(2006)','2006','BED','$2y$12$gT9NYzeATTFYSBK0/PDKt.a7yUAuReO427phZOxbcj4TKGryRBVu6'),
('prameelayamarthi@mictech.edu.in','Mrs. Y. PRAMELA','2068','AI','$2y$12$AmpwY/9rLagRZE3focPSwOzSNqlrkCzuovFc5dMSExnwW2anWQZQW'),
('rafiahamed@mictech.edu.in','Dr.SK.RAFI AHMED','2156','BED','$2y$12$oQKfu.5lL38k/MXg/jO6AeAqzHPjHA0esfFgjwHrem6Khn2PFCj9i'),
('rksingh@mictech.ac.in','Mr. B.R.K. SINGH','1026','ECE','$2y$12$GOr64LzEaHXJ3TILTwRN1u3uEmnUUyHAK60bBEh2LBxl.MLp9/0MK'),
('saichaitanyakumar@mictech.ac.in','Dr. G. SAI CHAITANYA KUMAR','1979','AI','$2y$12$Ga6.4nt7Pd7smy5KKmgWv.l.jMwbyQ16q1WXtJ1mmjx7nIxQUMeWO'),
('shaikaasha@mictech.edu.in','Mrs. SK. ASHA','2177','AI','$2y$12$He.zwSx7DbW3LXUbWciD.ezx/.ztvmGPYuBRSaYVz2g.GqNdR1vFa'),
('sivaprasady@mictech.ac.in','Mr. Y. SIVA PRASAD','2018','AI','$2y$12$PJ40QOHuS7PMSZHjsvqKwuC4t37.0H5EKoEERg.F844G4TRnFVskq'),
('sksirajunnisa@mictech.edu.in','Mrs.SK. SIRAJUNNISA','2178','AI','$2y$12$.qQmgYaP.zqPIh2GCligcOgEraU7GzSLzO11FCVUHpcoJ/t7wlW/e'),
('skzakiya@mictech.edu.in','MD.ZAKIYA','2151','BED','$2y$12$GYI46XXFPpifdLjy/KlSA.mVBS0mqgTOKsIUfLN1klJRUna/8bRei'),
('somanagalakshmi@mictech.edu.in','Dr.S.NAGALAKSHMI(2120)','2120','BED','$2y$12$ILuBAf1yt2EpCFmIGov.QOCmLIyXo38Bv27mQbhyiFRtDzKAGPrHi'),
('tudumupavani@mictech.edu.in','Ms. T. PAVANI','2073','AI','$2y$12$C91KrFKnLDkigv96Lw8HdeghlvUMlho0OxAO4yspwd4vqmm4Olw7O'),
('vamsis@mictech.ac.in','Mr. S. VAMSI','2070','AI','$2y$12$94ptnpbtKPdiMl4nja1Jk.p8WNmJ5HH.L89L.9jHFeRbjQP3hkj2O'),
('varopagadala@mictech.edu.in','Mr. P. VENKATESWARA RAO','2150','BED','$2y$12$ePFYv6WjDHacLBiljoysF.4Ybv727SPWZYGgJPgostWRJB4swfZ3i'),
('vijayaknalluri@mictech.edu.in','Mr. N. VIJAY KUMAR','2189','AI','$2y$12$3LmN0zpEcp4gyqzERslJXu0ZR9WE008Zs.iCNKvghufemuCLUep4C'),
('vvidasaiprasanna@mictech.edu.in','Ms. V. SAI PRASANNA','2021','AI','$2y$12$IRbJd54QI3d.z89VizzOWud9lFGHOpQNfwR0DVSiLoH1b63PWgsFC');

-- Upsert users as faculty
INSERT INTO users (name, email, password, role, status, approval_status, email_verified_at, approved_at, created_at, updated_at)
SELECT faculty_name, email, password_hash, 'faculty', 'active', 'approved', NOW(), NOW(), NOW(), NOW() FROM tmp_faculty_login
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password = VALUES(password),
  role = 'faculty',
  status = 'active',
  approval_status = 'approved',
  email_verified_at = NOW(),
  approved_at = NOW(),
  updated_at = NOW();

-- Remove conflicting faculty rows for same user
DELETE f
FROM faculty f
INNER JOIN users u ON u.id = f.user_id
INNER JOIN tmp_faculty_login t ON t.email = u.email;

-- Remove conflicting faculty rows for same employee_id
DELETE f
FROM faculty f
INNER JOIN tmp_faculty_login t ON t.employee_id = f.employee_id;

-- Insert fresh faculty profiles
INSERT INTO faculty (user_id, employee_id, department, designation, qualification, specialization, experience_years, created_at, updated_at)
SELECT u.id, t.employee_id, t.department, 'Faculty', NULL, NULL, NULL, NOW(), NOW()
FROM tmp_faculty_login t
INNER JOIN users u ON u.email = t.email;

DROP TEMPORARY TABLE IF EXISTS tmp_faculty_login;
COMMIT;
