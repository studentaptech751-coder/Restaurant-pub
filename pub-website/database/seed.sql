

-- =====================================================================
--  Schema complete. Next: import database/seed.sql
-- =====================================================================

-- =====================================================================
--  THE BLACK HART — Premium Pub Website
--  File:    database/seed.sql
--  Purpose: Demo data + default admin + settings — Step 2
--  NOTE:    Import database.sql FIRST, then this file.
--
--  DEFAULT ADMIN LOGIN:
--      username: admin
--      password: password
--  To change it later, generate a new hash:
--      php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"
-- =====================================================================

USE `blackhart`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;


-- =====================================================================
-- ADMINS  (bcrypt hash below = "password")
-- =====================================================================
INSERT INTO `admins`
  (`id`,`username`,`password_hash`,`full_name`,`email`,`role`,`status`) VALUES
(1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Head Bartender','admin@theblackhart.com','super_admin','active');


-- =====================================================================
-- SETTINGS  (site identity / branding)
-- =====================================================================
INSERT INTO `settings` (`setting_key`,`setting_value`) VALUES
('pub_name','The Black Hart'),
('tagline','Where Great Nights Begin.'),
('logo','assets/images/logo/logo.png'),
('phone','+1 (555) 214-8890'),
('email','hello@theblackhart.com'),
('address','42 Ravenscroft Lane, Old Town District'),
('city','Old Town District'),
('currency','$'),
('footer_text','An independent house of fine drink and good company since 1987.'),
('social_facebook','#'),
('social_instagram','#'),
('social_x','#'),
('social_tiktok','#'),
('reservation_min_guests','1'),
('reservation_max_guests','20'),
('reservation_notice','For parties larger than 20, please call us directly.'),
('google_verification',''),
('map_directions_url','https://www.google.com/maps/search/?api=1&query=The+Black+Hart+42+Ravenscroft+Lane');


-- =====================================================================
-- MENU CATEGORIES  (explicit IDs for stable foreign keys)
-- =====================================================================
INSERT INTO `menu_categories`
  (`id`,`name`,`slug`,`description`,`icon`,`sort_order`,`status`) VALUES
(1,'Beer','beer','Draught, craft and bottle','bi-cup-straw',1,'active'),
(2,'Cocktails','cocktails','Shaken, stirred, smoked','bi-stars',2,'active'),
(3,'Wine','wine','Red, white and sparkling','bi-flower1',3,'active'),
(4,'Whiskey','whiskey','Rare malts and reserves','bi-gem',4,'active'),
(5,'Spirits','spirits','Gin, rum, tequila and vodka','bi-lightning-charge',5,'active'),
(6,'Starters','starters','Small plates to share','bi-egg-fried',6,'active'),
(7,'Burgers','burgers','Stacked and smashed','bi-circle-half',7,'active'),
(8,'Pub Classics','pub-classics','Time-honoured favourites','bi-house-heart',8,'active'),
(9,'Grill','grill','Over open flame','bi-fire',9,'active'),
(10,'Desserts','desserts','Sweet endings','bi-cake2',10,'active');


-- =====================================================================
-- MENU ITEMS
-- =====================================================================
INSERT INTO `menu_items`
  (`category_id`,`name`,`slug`,`description`,`price`,`image`,`is_featured`,`sort_order`) VALUES
-- Beer
(1,'Black Hart Signature Stout','signature-stout','Silky dark stout, roasted barley, velvet finish',7.50,NULL,1,1),
(1,'Hazy Horizon IPA','hazy-horizon-ipa','Juicy New England IPA, citrus and pine',6.80,NULL,0,2),
(1,'Belgian Golden Ale','belgian-golden-ale','Bright abbey ale, honeyed spice',7.20,NULL,0,3),
(1,'Classic Pilsner','classic-pilsner','Crisp, clean, ice cold',6.00,NULL,0,4),
(1,'Salted Caramel Porter','salted-caramel-porter','Smooth porter with toffee depth',7.00,NULL,0,5),
-- Cocktails
(2,'The Black Hart Old Fashioned','black-hart-old-fashioned','Barrel aged bourbon, demerara, smoked orange',14.00,'assets/images/menu/old-fashioned.jpg',1,1),
(2,'Smoked Maple Negroni','smoked-maple-negroni','Gin, Campari, sweet vermouth, maple smoke',13.50,NULL,0,2),
(2,'Gold Rush Whiskey Sour','gold-rush-whiskey-sour','Bourbon, honey, fresh lemon, silky foam',13.00,NULL,0,3),
(2,'Midnight Espresso Martini','midnight-espresso-martini','Vodka, coffee liqueur, double espresso',13.50,'assets/images/menu/espresso-martini.jpg',1,4),
(2,'Bramble Berry Gin Fizz','bramble-berry-gin-fizz','Botanical gin, blackberry, soda lift',12.50,NULL,0,5),
-- Wine
(3,'House Cabernet Sauvignon','house-cabernet','Full bodied, dark fruit, soft oak',9.50,NULL,0,1),
(3,'Buttered Chardonnay','buttered-chardonnay','Rich, creamy, stone fruit',9.00,NULL,0,2),
(3,'Prosecco Brut','prosecco-brut','Fine bubbles, green apple',8.50,NULL,0,3),
(3,'Pinot Noir Reserve','pinot-noir-reserve','Silky red cherry, forest floor',11.00,NULL,0,4),
-- Whiskey
(4,'18 Year Single Malt','eighteen-single-malt','Sherry cask, dried fruit, long warmth',16.00,'assets/images/menu/single-malt.jpg',1,1),
(4,'Bourbon Barrel Aged','bourbon-barrel','Vanilla, caramel, gentle smoke',12.00,NULL,0,2),
(4,'Irish Pot Still','irish-pot-still','Creamy, orchard fruit, spice',11.50,NULL,0,3),
(4,'Peated Islay Dram','peated-islay','Sea salt, peat smoke, medicinal depth',15.00,NULL,0,4),
-- Spirits
(5,'Small Batch Gin','small-batch-gin','Juniper forward, citrus peel',10.00,NULL,0,1),
(5,'Aged Rum','aged-rum','Molasses, banana, warm spice',10.50,NULL,0,2),
(5,'Silver Tequila','silver-tequila','Crisp agave, pepper snap',9.50,NULL,0,3),
(5,'Premium Vodka','premium-vodka','Five times distilled, ice cold',9.00,NULL,0,4),
-- Starters
(6,'Beer Battered Calamari','beer-battered-calamari','Golden rings, lemon aioli',11.00,NULL,0,1),
(6,'Loaded Hart Nachos','loaded-hart-nachos','Cheddar, jalapeno, smoked salsa',12.50,'assets/images/menu/nachos.jpg',1,2),
(6,'Crispy Pork Belly Bites','pork-belly-bites','Sticky glaze, apple slaw',12.00,NULL,0,3),
(6,'Garlic Parmesan Wings','garlic-parmesan-wings','Tossed, herbed, house ranch',11.50,NULL,0,4),
-- Burgers
(7,'The Black Hart Smash Burger','black-hart-smash-burger','Double patty, aged cheddar, hart sauce',16.50,'assets/images/menu/smash-burger.jpg',1,1),
(7,'Smoked BBQ Bacon Burger','bbq-bacon-burger','Crispy bacon, onion rings, bourbon glaze',17.00,NULL,0,2),
(7,'Truffle Mushroom Swiss','truffle-mushroom-swiss','Field mushroom, truffle mayo',17.50,NULL,0,3),
(7,'Crispy Chicken Burger','crispy-chicken-burger','Buttermilk fried, slaw, pickles',15.50,NULL,0,4),
-- Pub Classics
(8,'Fish and Chips','fish-and-chips','Beer battered cod, triple cooked chips',16.00,NULL,0,1),
(8,'Bangers and Mash','bangers-and-mash','Pork sausages, onion gravy',15.00,NULL,0,2),
(8,'Beef and Ale Pie','beef-and-ale-pie','Slow braised, puff lid, garden peas',16.50,'assets/images/menu/beef-pie.jpg',1,3),
(8,'Ploughman''s Board','ploughmans-board','Cheese, ham, pickles, crusty bread',14.50,NULL,0,4),
-- Grill
(9,'Ribeye Steak 300g','ribeye-300g','Char grilled, pepper butter',29.00,'assets/images/menu/ribeye.jpg',1,1),
(9,'Char Grilled Lamb Chops','lamb-chops','Mint chimichurri',26.00,NULL,0,2),
(9,'Half Chicken Peri','half-chicken-peri','Flame licked, citrus spice',19.50,NULL,0,3),
(9,'Grilled Salmon Fillet','grilled-salmon','Lemon butter, greens',22.00,NULL,0,4),
-- Desserts
(10,'Sticky Toffee Pudding','sticky-toffee-pudding','Warm sponge, toffee sauce, vanilla',8.50,'assets/images/menu/toffee-pudding.jpg',1,1),
(10,'Baileys Chocolate Cheesecake','baileys-cheesecake','Rich, boozy, cocoa base',8.00,NULL,0,2),
(10,'Salted Caramel Brownie','salted-caramel-brownie','Gooey centre, caramel drizzle',7.50,NULL,0,3),
(10,'Affogato','affogato','Espresso over vanilla gelato',6.50,NULL,0,4);


-- =====================================================================
-- EVENTS  (future-dated relative to 2026-08-08)
-- =====================================================================
INSERT INTO `events`
  (`title`,`slug`,`description`,`event_date`,`event_time`,`end_time`,`image`,`location`,`event_type`,`is_featured`,`status`) VALUES
('Thursday Quiz League','thursday-quiz-league','Six rounds of sharp trivia. Winner drinks free.',
 '2026-08-13','19:30:00','22:00:00',NULL,'Main Hall','quiz_night',0,'published'),
('Live Acoustic Fridays','live-acoustic-fridays','Intimate sets from local songwriters by the fire.',
 '2026-08-14','20:00:00','23:00:00','assets/images/events/acoustic.jpg','The Snug','live_music',0,'published'),
('DJ Night: Neon Nights','dj-night-neon-nights','Resident DJs spinning disco, funk and house till late.',
 '2026-08-15','21:00:00','01:30:00','assets/images/events/neon.jpg','Main Hall','dj_night',1,'published'),
('Karaoke Takeover','karaoke-takeover','Private booths, big sound, bigger courage.',
 '2026-08-21','20:00:00','23:30:00',NULL,'The Loft','karaoke',0,'published'),
('Premier League Derby Night','derby-night','Big screens, big pints, bigger rivalry.',
 '2026-08-22','17:30:00','20:00:00',NULL,'Main Hall','sports_night',0,'published'),
('Sunday Roast and Jazz','sunday-roast-jazz','Slow roasted lunch with a live jazz trio.',
 '2026-08-23','13:00:00','16:00:00',NULL,'Main Hall','live_music',0,'published'),
('Stand Up Comedy Evening','stand-up-comedy','A sharp lineup of touring comics. Expect heckles.',
 '2026-08-28','20:00:00','22:30:00','assets/images/events/comedy.jpg','The Snug','comedy_night',1,'published'),
('Whiskey Tasting Masterclass','whiskey-masterclass','Guided flight of five rare malts with our keeper.',
 '2026-09-05','18:00:00','20:00:00','assets/images/events/whiskey.jpg','The Cellar','special_event',1,'published');


-- =====================================================================
-- GALLERY  (placeholder paths — frontend shows styled fallback)
-- =====================================================================
INSERT INTO `gallery` (`title`,`description`,`image`,`category`,`sort_order`,`status`) VALUES
('The Main Bar','Backlit bottles and brass rails','assets/images/gallery/g-01.jpg','interior',1,'active'),
('Gold Detail','Hand gilded mirror above the hearth','assets/images/gallery/g-02.jpg','interior',2,'active'),
('Signature Old Fashioned','Smoked orange, barrel aged','assets/images/gallery/g-03.jpg','drinks',3,'active'),
('Craft Beer Flight','Four pours, one board','assets/images/gallery/g-04.jpg','drinks',4,'active'),
('Smash Burger Close Up','Aged cheddar, hart sauce','assets/images/gallery/g-05.jpg','food',5,'active'),
('Over the Coals','The open flame grill at work','assets/images/gallery/g-06.jpg','food',6,'active'),
('Saturday Night Crowd','The room at full tilt','assets/images/gallery/g-07.jpg','events',7,'active'),
('Live Band on Stage','Acoustic Fridays in session','assets/images/gallery/g-08.jpg','events',8,'active'),
('Friends Toasting','Good company, raised glasses','assets/images/gallery/g-09.jpg','people',9,'active'),
('Bartender at Work','Precision behind the stick','assets/images/gallery/g-10.jpg','people',10,'active');


-- =====================================================================
-- OPENING HOURS
-- =====================================================================
INSERT INTO `opening_hours` (`day`,`open_time`,`close_time`,`is_closed`,`note`) VALUES
('monday',NULL,NULL,1,'Closed'),
('tuesday','16:00:00','23:00:00',0,NULL),
('wednesday','16:00:00','23:00:00',0,NULL),
('thursday','16:00:00','00:00:00',0,'Quiz from 7:30pm'),
('friday','12:00:00','01:00:00',0,'Kitchen until 10pm'),
('saturday','12:00:00','01:00:00',0,'Kitchen until 10pm'),
('sunday','12:00:00','22:00:00',0,'Roast until 4pm');


-- =====================================================================
-- CUSTOMERS  (sample)
-- =====================================================================
INSERT INTO `customers` (`id`,`name`,`email`,`phone`,`notes`) VALUES
(1,'Eleanor Vance','eleanor.v@example.com','+1 555 0101','Prefers the snug.'),
(2,'Marcus Thorne','marcus.t@example.com','+1 555 0102',NULL),
(3,'Sophie Laurent','sophie.l@example.com','+1 555 0103','Regular at quiz nights.'),
(4,'Daniel Reyes','daniel.r@example.com','+1 555 0104',NULL);


-- =====================================================================
-- RESERVATIONS  (mixed statuses for admin demo)
-- =====================================================================
INSERT INTO `reservations`
  (`customer_id`,`name`,`email`,`phone`,`reservation_date`,`reservation_time`,`guests`,`special_request`,`status`) VALUES
(1,'Eleanor Vance','eleanor.v@example.com','+1 555 0101','2026-08-14','20:00:00',2,'Window table if possible.','confirmed'),
(2,'Marcus Thorne','marcus.t@example.com','+1 555 0102','2026-08-15','21:00:00',4,'Near the DJ for Neon Nights.','pending'),
(3,'Sophie Laurent','sophie.l@example.com','+1 555 0103','2026-08-13','19:00:00',6,'Quiz team booking.','confirmed'),
(4,'Daniel Reyes','daniel.r@example.com','+1 555 0104','2026-08-21','20:30:00',3,NULL,'pending'),
(NULL,'Priya Nair','priya.n@example.com','+1 555 0105','2026-08-02','19:00:00',2,'Celebrating an anniversary.','completed');


-- =====================================================================
-- REVIEWS  (five approved + one pending for admin demo)
-- =====================================================================
INSERT INTO `reviews` (`customer_id`,`name`,`rating`,`title`,`content`,`status`) VALUES
(1,'Eleanor Vance',5,'The best Old Fashioned in town','Warm room, perfect pour, staff who remember your name. This is my pub now.','approved'),
(2,'Marcus Thorne',5,'Neon Nights is unmissable','DJs were superb and the atmosphere was electric. Book early.','approved'),
(3,'Sophie Laurent',4,'Great quiz, great pints','Quiz was sharp and the loaded nachos are dangerous. Will return.','approved'),
(4,'Daniel Reyes',5,'Ribeye done right','Char grilled to perfection and the pepper butter is something else.','approved'),
(NULL,'Amara Kone',4,'Cosy and characterful','A proper hideaway with a serious whiskey list.','approved'),
(NULL,'Jonas Petersen',5,'Found our new local','Warm welcome, live music, and a sticky toffee pudding I still think about.','pending');


-- =====================================================================
-- CONTACT MESSAGES  (sample)
-- =====================================================================
INSERT INTO `contact_messages` (`name`,`email`,`phone`,`subject`,`message`,`is_read`) VALUES
('Harriet Cole','harriet.c@example.com','+1 555 0201','Private hire','Can we book the cellar for a birthday of 18 on the 12th of September?',0),
('Owen Blake','owen.b@example.com',NULL,'Supplier enquiry','We roast small batch coffee and would love to talk about your espresso.',0),
('Mia Tanaka','mia.t@example.com','+1 555 0203','Vegan options','Do you have plant based mains on the grill menu?',1);


-- =====================================================================
-- SEO SETTINGS  (per page)
-- =====================================================================
INSERT INTO `seo_settings`
  (`page`,`meta_title`,`meta_description`,`meta_keywords`,`robots`) VALUES
('home','The Black Hart — Where Great Nights Begin','Premium pub with craft drinks, open flame grill, live music and private events.',
 'pub, bar, cocktails, live music, whiskey','index,follow'),
('about','Our Story — The Black Hart','The history and philosophy behind The Black Hart, an independent house of fine drink since 1987.',
 'about, history, pub story','index,follow'),
('menu','Menu — The Black Hart','Explore beers, cocktails, whiskey, burgers and grill classics at The Black Hart.',
 'menu, drinks, food, cocktails','index,follow'),
('events','Events — The Black Hart','Live music, DJ nights, quiz league, karaoke and special tastings. See what is on.',
 'events, live music, quiz, dj','index,follow'),
('gallery','Gallery — The Black Hart','Step inside The Black Hart — the bar, the grill, the crowd and the nights.',
 'gallery, photos, pub','index,follow'),
('reservations','Book a Table — The Black Hart','Reserve your table at The Black Hart. Secure your night in seconds.',
 'reservations, booking, table','index,follow'),
('contact','Contact — The Black Hart','Get in touch with The Black Hart. Find us, call us, or send a message.',
 'contact, location, phone','index,follow'),
('reviews','Reviews — The Black Hart','What our guests say about The Black Hart.',
 'reviews, ratings, testimonials','index,follow'),
('404','Page Not Found — The Black Hart','The page you are looking for has wandered off. Head back to The Black Hart.',
 NULL,'noindex,follow');


SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
--  Seed complete.  Login at /admin/  →  admin / password
-- =====================================================================