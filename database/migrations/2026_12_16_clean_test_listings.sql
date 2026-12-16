-- Clean seeded test listings (2026-12-16)
-- Removes the junk listing and replaces "This is test..." seed
-- descriptions / typo titles with presentable copy.

DELETE FROM product WHERE title = 'sssssssssss';

UPDATE product SET title = 'Canon Camera' WHERE title = 'Cannon Camera';
UPDATE product SET title = 'iPhone 7' WHERE title = 'I phpne 7';
UPDATE product SET title = 'Toyota Camry' WHERE title = 'Toyta';
UPDATE product SET title = 'Plasma TV' WHERE title = 'PlazmaTV';
UPDATE product SET title = 'Yamaha 150' WHERE title = 'Yahama 150';
UPDATE product SET title = 'Samsung Galaxy S8' WHERE title LIKE 'samsung-galaxy-s8%';
UPDATE product SET title = 'Hamlet by William Shakespeare' WHERE title LIKE 'Hamlet%';

UPDATE product SET description = 'Singer refrigerator in good working condition. Cooling is fast and even, ideal for a hostel room or small family. Pickup from campus.' WHERE title = 'Singer Freeze';
UPDATE product SET description = 'LG refrigerator, well maintained and energy efficient. Selling because of relocation. Pickup from campus.' WHERE title = 'LG Freeze';
UPDATE product SET description = 'Walton refrigerator in neat condition with spacious freezer compartment. Pickup from campus.' WHERE title = 'Walton Freeze';
UPDATE product SET description = 'Sony television with clear picture and sound. Perfect for a hostel room. Remote included.' WHERE title = 'Sony TV';
UPDATE product SET description = 'LED television in good condition, bright display and all ports working. Remote included.' WHERE title = 'LED TV';
UPDATE product SET description = 'Plasma television with vivid colours, suitable for movies and sports. Remote included.' WHERE title = 'Plasma TV';
UPDATE product SET description = 'Canon camera in working condition, good for photography practice and campus events. Battery and charger included.' WHERE title = 'Canon Camera';
UPDATE product SET description = 'Camera in working condition, suitable for beginners learning photography.' WHERE title = 'Camera';
UPDATE product SET description = 'iPhone 7 in good condition, battery health decent, no cracks on screen. Charger included.' WHERE title = 'iPhone 7';
UPDATE product SET description = 'Samsung Galaxy S8 in good condition with clear display and working fingerprint sensor.' WHERE title = 'Samsung Galaxy S8';
UPDATE product SET description = 'Designer saree, worn only a few times, in excellent condition.' WHERE title = 'Saree';
UPDATE product SET description = 'Traditional panjabi in good condition, comfortable festive wear.' WHERE title = 'Panjabi';
UPDATE product SET description = 'Suit pant in neat condition, ready to wear.' WHERE title = 'Suit Pant';
UPDATE product SET description = 'Lehenga in good condition, suitable for festive occasions.' WHERE title = 'Lahenga';
UPDATE product SET description = 'Hugo Boss fragrance, lightly used.' WHERE title = 'Hugo';
UPDATE product SET description = 'Spider-Man collectible for fans, in good condition.' WHERE title = 'Spider man';
UPDATE product SET description = 'Movie DVD in playable condition.' WHERE title = 'Movie DVD';
UPDATE product SET description = 'Ford GT model car for collectors, in good condition.' WHERE title = 'Ford_GT';
UPDATE product SET description = 'Toyota Camry in running condition, papers clear. Contact seller for a test drive.' WHERE title = 'Toyota Camry';
UPDATE product SET description = 'House available near campus. Contact seller for location and visit details.' WHERE title = 'House';
UPDATE product SET description = 'Flat available on rent near campus, suitable for students. Contact seller for rent and deposit details.' WHERE title = 'Rent A Flat';
UPDATE product SET description = 'Hamlet by William Shakespeare. Paperback in good condition, no missing pages.' WHERE title = 'Hamlet by William Shakespeare';

-- Any remaining test-copy descriptions get a neutral line.
UPDATE product SET description = 'Item in good condition. Contact the seller for more details and pickup location.'
WHERE description LIKE '%This is test%' OR description LIKE '%this is test%';
