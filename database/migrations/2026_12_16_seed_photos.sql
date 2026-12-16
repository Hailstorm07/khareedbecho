-- Assign downloaded sample photos to seeded listings (see images/SEED_IMAGE_CREDITS.txt).
UPDATE product SET image='seed-fridge.jpg' WHERE title LIKE '%Freeze%' OR title LIKE '%Fridge%' OR title LIKE '%Refrigerator%';
UPDATE product SET image='seed-tv.jpg' WHERE title LIKE '%TV%';
UPDATE product SET image='seed-camera.jpg' WHERE title LIKE '%Camera%';
UPDATE product SET image='seed-phone.jpg' WHERE title LIKE '%iPhone%' OR title LIKE '%phpne%' OR title LIKE '%Galaxy%' OR title LIKE '%samsung%';
UPDATE product SET image='seed-books.jpg' WHERE categoryid=1 AND title NOT LIKE '%DVD%' AND title NOT LIKE '%Spider%' AND title NOT LIKE '%Hugo%';
UPDATE product SET image='seed-dvd.jpg' WHERE title LIKE '%DVD%' OR title LIKE '%Spider%';
UPDATE product SET image='seed-saree.jpg' WHERE title LIKE '%Saree%' OR title LIKE '%Lahenga%' OR title LIKE '%Lehenga%';
UPDATE product SET image='seed-kurta.jpg' WHERE title LIKE '%Panjabi%' OR title LIKE '%Suit%';
UPDATE product SET image='seed-motorcycle.jpg' WHERE title LIKE '%Yamaha%' OR title LIKE '%Yahama%' OR title LIKE '%Honda%';
UPDATE product SET image='seed-car.jpg' WHERE title LIKE '%BMW%' OR title LIKE '%Ford%' OR title LIKE '%Toyta%' OR title LIKE '%Toyota%';
UPDATE product SET image='seed-house.jpg' WHERE title LIKE '%House%' OR title LIKE '%Flat%';
UPDATE product SET image='seed-earbuds.jpg' WHERE title LIKE '%Buds%' OR title LIKE '%Earbud%';
