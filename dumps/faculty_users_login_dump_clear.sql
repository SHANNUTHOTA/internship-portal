-- Clear faculty dump SQL (users + faculty)
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO users (name, email, password, role, status, approval_status, email_verified_at, approved_at, created_at, updated_at) VALUES
('Dr. A. KALYAN KUMAR','akalyankumar@mictech.ac.in','$2y$12$CQLD5GIZOEylcjnWcnLgCeOtNT4bFmO/eTKUgtUzKj1xkEU4qjcXy','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. A.PRAVEEN','almeidapraveen@mictech.edu.in','$2y$12$aIbn4kTNZrUyitXucLxfx.30XdDRxKdxC3UNht73uZ0Y4Oa1HzXAa','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr.R.V.ARAVIND RAJU','aravindraju@mictech.edu.in','$2y$12$0WTGSt5ry3UKTrCqFckvX.QR1awvLK.Kz9px13F9WCwP0QlQz5Eii','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr G. ASHOK VARDHAN','ashokvardhan@mictech.ac.in','$2y$12$PIA8..47xa95prMJAGB0VumFCL/yiANCEntsMtUvdwFyNJlpFrdey','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. A.VENU GOPAL','avenugopal@mictech.edu.in','$2y$12$LefLNsGp0YACkBi.sulGles2sDCsh06mq50HeO5vU9p1yLX3uBm5y','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr. M. CHANDINI','chandini@mictech.edu.in','$2y$12$Mw7sc5UPw9T5Hn8Bg/Dwf.AxYlHapi7a0NZ9SJtqu1NVq.rrpKbP2','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. P. PURNA CHHANDRAVATHI','chandravathipasupuleti@mictech.edu.in','$2y$12$.E.kZtYYIrOyhqq8CCMElOHaj2wmimqk6lwLQL8zz4vvL5bRRn8PG','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr JOHN WESLY SASIKANTH','dr.johnwesley@mictech.edu.in','$2y$12$6OF/tyYkHIdi/47mbfAsreElO1Espq2CIpmzN9QFD02awYYH/Gh1e','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. E. DURGA REDDY','edurgareddy@mictech.edu.in','$2y$12$P9vQF.RZ8CQzgseG7YUuyehup4jQkIauS3uOlri.4q.SdBNGuESVq','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Ms. G. KAVYA PAVANI','gkavyapavani@mictech.ac.in','$2y$12$PWK./kezIFU/UaMzeGhm0.8O0V.FxNrQMsGINRx5Q0n0T/9PI5P/O','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. T. HARITHA','harithatummala@mictech.edu.in','$2y$12$ic.RaBJjWzeFnNzhR9i3aekCo/BXSWC.xUF07c6OhVAiLJATKze6C','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. I. KISHORE','kishoreimmadisetty@mictech.edu.in','$2y$12$t1AAS42ARNr5gnvvP5T/nugDSzp2yeLo9TdoiQ1muVrFuc0VtfX7q','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. K. MANIPAL','manipalkanchi@mictech.edu.in','$2y$12$qmiKjr6NPwmK0uyJBACUTuazaz2QiR21anvNd.5JmN01Pjhpdgsg2','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. G. NAGENDRA BABU','nagendrag@mictech.ac.in','$2y$12$sQRWdVodnGxkVOBh/.EutO87gASOsrJoZ8uaR6br0oVJeVMhw7aI6','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. P. NAGENDrA','nagendrapasupuleti@mictech.edu.in','$2y$12$UwuMWX0Gj.zX5du3.9rtKOVXs0AiCBUctuPNUExflOhFhR6KWUn..','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. K. NAGINI','naginikotta@mictech.edu.in','$2y$12$SCZtpxm1Dz5B9gPI3X0BZOf6gER5JVWFG4NnGFK16.s4trOpL.Cxe','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('D.DEEPAK(2006)','pitchaiahd@mictech.edu.in','$2y$12$2xYJSA2keSP68/KTfF.D1O29g0s6SGaBJA8jlKBFA5LfL3a06tFZi','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. Y. PRAMELA','prameelayamarthi@mictech.edu.in','$2y$12$51HGW13mVWWWEOAn5H07seqFn8mQ6nkf.boEHBr9.iqm/.Z0Dppju','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr.SK.RAFI AHMED','rafiahamed@mictech.edu.in','$2y$12$HdewttDUDWjUPZwaO7Pm.uyVLR1gvLUBW4KfZvgRFZfrmy2csTZFW','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. B.R.K. SINGH','rksingh@mictech.ac.in','$2y$12$71Pkt1LlbTz.FCGzwU0gx.jsYlF6OTq0WAsawwtLM/K3WQRVn5W5m','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr. G. SAI CHAITANYA KUMAR','saichaitanyakumar@mictech.ac.in','$2y$12$mhJOYUuukU82SiMg8AaN4ejTDNtlSiRU55JKBLdWnpSxZset46bQa','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs. SK. ASHA','shaikaasha@mictech.edu.in','$2y$12$QxzNQILARGWFMoINjg1GZOQ5DElk20dOBSMNwjbxbLB/9L62jZL.W','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. Y. SIVA PRASAD','sivaprasady@mictech.ac.in','$2y$12$ZqG8fGHYkWVYVTaCS3C0keRwUgY6KdTtB2cvXvgyWv7J3JPCHvtlO','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mrs.SK. SIRAJUNNISA','sksirajunnisa@mictech.edu.in','$2y$12$QO6JSHgFH78MsyBmQy6VSOhp9B37RhREfHa1jWSiD5DPYkjg1ty5q','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('MD.ZAKIYA','skzakiya@mictech.edu.in','$2y$12$WUlo7QSsCw4hYAhuf0V7Be5TE2bVDm3FzC2.9uwV8c1.6rby7tdL2','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Dr.S.NAGALAKSHMI(2120)','somanagalakshmi@mictech.edu.in','$2y$12$jqwcFtgVQ6Aa3TUwJYOdiOhyybvwAlf.7M9j1nuk1Kv.mVb5om5SO','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Ms. T. PAVANI','tudumupavani@mictech.edu.in','$2y$12$xryLbW0sJ2g5jfH3bWizROtMcUtGr5D0vEXS4zLwWcimx1LK2VmQG','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. S. VAMSI','vamsis@mictech.ac.in','$2y$12$224YXHDqrz2368/tXjyyzebdMgF85qNS8qxlVc7CnYTiP2/a2A.Fe','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. P. VENKATESWARA RAO','varopagadala@mictech.edu.in','$2y$12$Jm96D65iVaKUV9XmQ.ajYegAJJjWngjiPwR42Jwp2hsVnPMqNhIO2','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Mr. N. VIJAY KUMAR','vijayaknalluri@mictech.edu.in','$2y$12$/nFw15UWlWgnxe/eU7ADyer1T8qOQJWjFZ/r3MHfwytfoGc.2n9ZO','faculty','active','approved',NOW(),NOW(),NOW(),NOW()),
('Ms. V. SAI PRASANNA','vvidasaiprasanna@mictech.edu.in','$2y$12$hApKrsC9b.yijxnLXKlYoeQ8FwkmA9bd0oDHBkk.8JHpXfesXuLsq','faculty','active','approved',NOW(),NOW(),NOW(),NOW())
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password = VALUES(password),
  role = 'faculty',
  status = 'active',
  approval_status = 'approved',
  email_verified_at = NOW(),
  approved_at = NOW(),
  updated_at = NOW();

-- remove existing matching faculty rows
DELETE f FROM faculty f JOIN users u ON u.id=f.user_id WHERE u.email IN ('akalyankumar@mictech.ac.in','almeidapraveen@mictech.edu.in','aravindraju@mictech.edu.in','ashokvardhan@mictech.ac.in','avenugopal@mictech.edu.in','chandini@mictech.edu.in','chandravathipasupuleti@mictech.edu.in','dr.johnwesley@mictech.edu.in','edurgareddy@mictech.edu.in','gkavyapavani@mictech.ac.in','harithatummala@mictech.edu.in','kishoreimmadisetty@mictech.edu.in','manipalkanchi@mictech.edu.in','nagendrag@mictech.ac.in','nagendrapasupuleti@mictech.edu.in','naginikotta@mictech.edu.in','pitchaiahd@mictech.edu.in','prameelayamarthi@mictech.edu.in','rafiahamed@mictech.edu.in','rksingh@mictech.ac.in','saichaitanyakumar@mictech.ac.in','shaikaasha@mictech.edu.in','sivaprasady@mictech.ac.in','sksirajunnisa@mictech.edu.in','skzakiya@mictech.edu.in','somanagalakshmi@mictech.edu.in','tudumupavani@mictech.edu.in','vamsis@mictech.ac.in','varopagadala@mictech.edu.in','vijayaknalluri@mictech.edu.in','vvidasaiprasanna@mictech.edu.in');
DELETE FROM faculty WHERE employee_id IN ('2007','2117','2026','1790','2182','2191','2170','2213','2193','2208','2190','2111','2141','1987','2188','2127','2006','2068','2156','1026','1979','2177','2018','2178','2151','2120','2073','2070','2150','2189','2021');

INSERT INTO faculty (user_id, employee_id, department, designation, qualification, specialization, experience_years, created_at, updated_at) VALUES
((SELECT id FROM users WHERE email='akalyankumar@mictech.ac.in'),'2007','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='almeidapraveen@mictech.edu.in'),'2117','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='aravindraju@mictech.edu.in'),'2026','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='ashokvardhan@mictech.ac.in'),'1790','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='avenugopal@mictech.edu.in'),'2182','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='chandini@mictech.edu.in'),'2191','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='chandravathipasupuleti@mictech.edu.in'),'2170','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='dr.johnwesley@mictech.edu.in'),'2213','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='edurgareddy@mictech.edu.in'),'2193','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='gkavyapavani@mictech.ac.in'),'2208','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='harithatummala@mictech.edu.in'),'2190','ECE','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='kishoreimmadisetty@mictech.edu.in'),'2111','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='manipalkanchi@mictech.edu.in'),'2141','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='nagendrag@mictech.ac.in'),'1987','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='nagendrapasupuleti@mictech.edu.in'),'2188','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='naginikotta@mictech.edu.in'),'2127','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='pitchaiahd@mictech.edu.in'),'2006','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='prameelayamarthi@mictech.edu.in'),'2068','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='rafiahamed@mictech.edu.in'),'2156','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='rksingh@mictech.ac.in'),'1026','ECE','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='saichaitanyakumar@mictech.ac.in'),'1979','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='shaikaasha@mictech.edu.in'),'2177','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='sivaprasady@mictech.ac.in'),'2018','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='sksirajunnisa@mictech.edu.in'),'2178','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='skzakiya@mictech.edu.in'),'2151','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='somanagalakshmi@mictech.edu.in'),'2120','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='tudumupavani@mictech.edu.in'),'2073','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='vamsis@mictech.ac.in'),'2070','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='varopagadala@mictech.edu.in'),'2150','BED','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='vijayaknalluri@mictech.edu.in'),'2189','AI','Faculty',NULL,NULL,NULL,NOW(),NOW()),
((SELECT id FROM users WHERE email='vvidasaiprasanna@mictech.edu.in'),'2021','AI','Faculty',NULL,NULL,NULL,NOW(),NOW());

COMMIT;
