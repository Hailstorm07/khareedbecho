-- Replace Bangladesh seed locations with IGNTU / Amarkantak campus locations.
UPDATE area SET areaname = 'IGNTU Campus' WHERE id = 1;
UPDATE area SET areaname = 'Boys Hostel' WHERE id = 2;
UPDATE area SET areaname = 'Girls Hostel' WHERE id = 3;
UPDATE area SET areaname = 'Faculty Quarters' WHERE id = 4;
UPDATE area SET areaname = 'Amarkantak Town' WHERE id = 5;
UPDATE area SET areaname = 'Lalpur' WHERE id = 6;
UPDATE area SET areaname = 'Nearby Villages' WHERE id = 7;
UPDATE area SET areaname = 'Other (Madhya Pradesh)' WHERE id = 8;
UPDATE subarea SET subareaname = CASE MOD(id, 4)
  WHEN 0 THEN 'Main Gate'
  WHEN 1 THEN 'Academic Block'
  WHEN 2 THEN 'Hostel Gate'
  ELSE 'Campus Pickup Point' END;
