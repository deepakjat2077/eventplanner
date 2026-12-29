-- =====================================================================
--  Wedding / Event Planner Website  —  Database Schema
--  Import this file once in phpMyAdmin (or: mysql -u root -p < database.sql)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `eventplanner`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `eventplanner`;

-- The file is UTF-8. Without this a Windows mysql client imports it in the
-- console code page and mangles characters such as ₹ and —.
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------- admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(120) NOT NULL,
  `email`       VARCHAR(160) NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `role`        ENUM('super','editor') NOT NULL DEFAULT 'editor',
  `last_login`  DATETIME NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- settings
CREATE TABLE IF NOT EXISTS `settings` (
  `skey`   VARCHAR(80) NOT NULL,
  `svalue` TEXT NULL,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- sliders
CREATE TABLE IF NOT EXISTS `sliders` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow`    VARCHAR(120) NULL,
  `title`      VARCHAR(190) NOT NULL,
  `subtitle`   TEXT NULL,
  `image`      VARCHAR(255) NULL,
  `video`      VARCHAR(255) NULL,
  `btn_text`   VARCHAR(60) NULL,
  `btn_link`   VARCHAR(190) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- services
CREATE TABLE IF NOT EXISTS `services` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(190) NOT NULL,
  `slug`        VARCHAR(190) NOT NULL,
  `icon`        VARCHAR(60)  NULL,
  `short_desc`  VARCHAR(400) NULL,
  `description` LONGTEXT NULL,
  `image`       VARCHAR(255) NULL,
  `price_from`  VARCHAR(60) NULL,
  `featured`    TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `status`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_services_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------- gallery categories
CREATE TABLE IF NOT EXISTS `gallery_categories` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `slug`       VARCHAR(120) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_galcat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- gallery
CREATE TABLE IF NOT EXISTS `galleries` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(190) NULL,
  `category_id` INT UNSIGNED NULL,
  `image`       VARCHAR(255) NOT NULL,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `status`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_gal_cat` (`category_id`),
  CONSTRAINT `fk_gal_cat` FOREIGN KEY (`category_id`)
    REFERENCES `gallery_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------- portfolio (real events)
CREATE TABLE IF NOT EXISTS `portfolios` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`         VARCHAR(190) NOT NULL,
  `slug`          VARCHAR(190) NOT NULL,
  `couple_names`  VARCHAR(190) NULL,
  `event_type`    VARCHAR(90)  NULL,
  `venue`         VARCHAR(190) NULL,
  `city`          VARCHAR(120) NULL,
  `event_date`    DATE NULL,
  `guest_count`   VARCHAR(60) NULL,
  `cover_image`   VARCHAR(255) NULL,
  `description`   LONGTEXT NULL,
  `featured`      TINYINT(1) NOT NULL DEFAULT 0,
  `status`        TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portfolio_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `portfolio_images` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` INT UNSIGNED NOT NULL,
  `image`        VARCHAR(255) NOT NULL,
  `sort_order`   INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `ix_pi_portfolio` (`portfolio_id`),
  CONSTRAINT `fk_pi_portfolio` FOREIGN KEY (`portfolio_id`)
    REFERENCES `portfolios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------ testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `event_type` VARCHAR(120) NULL,
  `city`       VARCHAR(120) NULL,
  `photo`      VARCHAR(255) NULL,
  `rating`     TINYINT NOT NULL DEFAULT 5,
  `message`    TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- team
CREATE TABLE IF NOT EXISTS `team` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(120) NOT NULL,
  `designation` VARCHAR(120) NULL,
  `photo`       VARCHAR(255) NULL,
  `bio`         TEXT NULL,
  `instagram`   VARCHAR(190) NULL,
  `linkedin`    VARCHAR(190) NULL,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `status`      TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------- blog
CREATE TABLE IF NOT EXISTS `posts` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(190) NOT NULL,
  `slug`         VARCHAR(190) NOT NULL,
  `category`     VARCHAR(90) NULL,
  `excerpt`      VARCHAR(500) NULL,
  `content`      LONGTEXT NULL,
  `image`        VARCHAR(255) NULL,
  `author`       VARCHAR(120) NULL,
  `meta_title`   VARCHAR(190) NULL,
  `meta_desc`    VARCHAR(300) NULL,
  `published_at` DATE NULL,
  `status`       TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_posts_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------- faqs
CREATE TABLE IF NOT EXISTS `faqs` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question`   VARCHAR(300) NOT NULL,
  `answer`     TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status`     TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------- enquiries
CREATE TABLE IF NOT EXISTS `enquiries` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(160) NULL,
  `phone`      VARCHAR(40) NOT NULL,
  `event_type` VARCHAR(90) NULL,
  `event_date` DATE NULL,
  `city`       VARCHAR(120) NULL,
  `budget`     VARCHAR(90) NULL,
  `message`    TEXT NULL,
  `source`     VARCHAR(60) NULL,
  `ip`         VARCHAR(60) NULL,
  `status`     ENUM('new','contacted','booked','closed') NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_enq_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- newsletter
CREATE TABLE IF NOT EXISTS `subscribers` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email`      VARCHAR(160) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sub_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
--  SEED DATA
-- =====================================================================

-- Login:  admin@eventplanner.test  /  Admin@123
INSERT INTO `admins` (`name`,`email`,`password`,`role`) VALUES
('Site Administrator','admin@eventplanner.test',
 '$2y$10$q.1ZX8os02e1tUcDQq3nte7jsRQ2Yltkl8WwbOqePi8BClAL0cdPS','super')
ON DUPLICATE KEY UPDATE `email`=`email`;

INSERT INTO `settings` (`skey`,`svalue`) VALUES
('site_name','Elegance Events'),
('site_tagline','Wedding & Event Planners'),
('hero_eyebrow','Welcome to Elegance Events'),
('about_short','We are a full-service wedding and event planning studio based in Jaipur, blending Rajasthani heritage with contemporary design. For more than a decade we have crafted celebrations that families remember for a lifetime.'),
('phone','+91 99292 52073'),
('phone_alt','+91 98290 00000'),
('email','hello@eleganceevents.in'),
('whatsapp','919929252073'),
('address','Mahima Trinity Mall, 603, Swej Farm Road, Sodala, Jaipur, Rajasthan 302019'),
('map_embed','https://www.google.com/maps?q=Jaipur&output=embed'),
('facebook','https://facebook.com/'),
('instagram','https://instagram.com/'),
('linkedin','https://linkedin.com/'),
('youtube',''),
('stat_events','650'),
('stat_years','12'),
('stat_cities','24'),
('stat_rating','4.9'),
('meta_title','Elegance Events — Wedding & Event Planners in Jaipur'),
('meta_desc','Award-winning wedding and event planners in Jaipur. Full wedding planning, destination weddings, decor, guest management and entertainment.'),
('footer_about','Creating unforgettable weddings that blend cultural heritage with modern elegance.')
ON DUPLICATE KEY UPDATE `svalue`=VALUES(`svalue`);

INSERT INTO `sliders` (`eyebrow`,`title`,`subtitle`,`btn_text`,`btn_link`,`sort_order`) VALUES
('Welcome to Elegance Events','Your Dream Wedding,<br>Elegantly Crafted','From the first conversation to the last farewell, we design and run celebrations that feel personal, calm and unforgettable.','Plan My Wedding','/contact',1),
('Destination Specialists','Palaces, Forts &<br>Beachside Vows','Rajasthan, Goa, Udaipur or Bali — we handle venues, logistics, travel and every guest, so you only have to show up and celebrate.','View Our Work','/portfolio',2),
('Design Led Celebrations','Decor That Tells<br>Your Story','Bespoke stage design, florals, lighting and tablescapes built around your palette, your culture and your love story.','Explore Services','/services',3);

INSERT INTO `services` (`title`,`slug`,`icon`,`short_desc`,`description`,`price_from`,`featured`,`sort_order`) VALUES
('Full Wedding Planning','full-wedding-planning','rings','End-to-end planning that manages every detail from concept to execution, so the family can actually enjoy the wedding.','<p>Our flagship service. A dedicated planner and on-ground team take ownership of your entire wedding — budgeting, venue selection, vendor contracts, design, timelines, rehearsals and day-of execution.</p><h3>What is included</h3><ul><li>Budget planning and vendor negotiation</li><li>Venue scouting and site visits</li><li>Complete design concept and mood boards</li><li>Vendor management: decor, catering, photography, music, makeup</li><li>Minute-by-minute run sheets for every function</li><li>On-site team for haldi, mehendi, sangeet, pheras and reception</li></ul>','₹4,50,000',1,1),
('Destination Weddings','destination-weddings','palm','Palace, beach and resort weddings with travel, stay and guest logistics completely handled.','<p>We plan destination weddings across Udaipur, Jaipur, Jodhpur, Goa, Kerala, Thailand and Bali. Our team manages the venue, room blocks, airport transfers, local permissions and a guest helpdesk on site.</p><h3>What is included</h3><ul><li>Venue shortlisting and contract negotiation</li><li>Room blocks, guest manifests and welcome kits</li><li>Travel, transfers and in-house guest helpdesk</li><li>Local permissions, licences and sound compliance</li><li>Vendor travel and accommodation coordination</li></ul>','₹8,00,000',1,2),
('Event Design & Decor','event-design-decor','flower','Bespoke stage, floral, lighting and tablescape design built around your palette and culture.','<p>Design is where a wedding becomes yours. We build a complete visual language — colour, texture, florals, fabric, light and print — and execute it consistently across every function.</p><h3>What is included</h3><ul><li>Concept boards and 3D stage renders</li><li>Floral and fabric sourcing</li><li>Architectural and mood lighting design</li><li>Entrance, mandap, stage and tablescape styling</li><li>Signage, invites and printed collateral</li></ul>','₹2,50,000',1,3),
('Guest Management','guest-management','guests','RSVPs, accommodation, transport and a dedicated on-ground helpdesk for every guest.','<p>Large Indian weddings live or die on guest handling. We run a structured RSVP system, allot rooms, schedule transport and keep a staffed helpdesk so no guest is ever left wondering what happens next.</p><h3>What is included</h3><ul><li>Digital RSVP and guest database</li><li>Room allotment and hotel coordination</li><li>Airport and inter-venue transport scheduling</li><li>Welcome kits and in-room hampers</li><li>On-site helpdesk and guest relations team</li></ul>','₹1,20,000',1,4),
('Catering & Menu Planning','catering-menu-planning','dining','Curated menus with specialist chefs — regional, continental, live counters and dietary care.','<p>We build menus with you, not from a template. Regional Rajasthani thalis, Awadhi counters, continental grills, vegan and Jain sections — tasted and signed off before the event.</p><h3>What is included</h3><ul><li>Menu curation with chef consultations</li><li>Private tasting sessions</li><li>Live counters and bar programme</li><li>Jain, vegan, gluten-free and allergy handling</li><li>Service staffing ratios and food timing</li></ul>','₹1,450 per plate',1,5),
('Entertainment Management','entertainment-management','music','Live bands, DJs, folk artists, choreography and celebrity acts, fully produced and compliant.','<p>From Rajasthani folk and qawwali to international DJs and celebrity performances — we book, produce and run the entertainment, including sound, stage, licensing and artist hospitality.</p><h3>What is included</h3><ul><li>Artist curation and booking</li><li>Sangeet choreography and rehearsals</li><li>Sound, lighting and stage production</li><li>Licensing, permissions and curfew compliance</li><li>Artist travel and hospitality</li></ul>','₹85,000',1,6),
('Corporate & Social Events','corporate-social-events','briefcase','Conferences, award nights, product launches, anniversaries and milestone birthdays.','<p>The same planning discipline, applied to business and social events. Venue, branding, AV production, delegate management and flawless run-of-show.</p><h3>What is included</h3><ul><li>Venue and AV production</li><li>Branding, stage and set design</li><li>Delegate registration and management</li><li>Speaker and artist coordination</li><li>Post-event reporting</li></ul>','₹1,75,000',0,7),
('Photography & Films','photography-films','camera','Candid photography, cinematic films, pre-wedding shoots and same-day edits.','<p>We work with a vetted panel of photographers and film-makers matched to your style — documentary, editorial or classic — and manage shot lists, schedules and delivery timelines.</p><h3>What is included</h3><ul><li>Photographer and film crew matching</li><li>Pre-wedding and post-wedding shoots</li><li>Candid, traditional and drone coverage</li><li>Same-day edits and teaser films</li><li>Album design and delivery</li></ul>','₹1,50,000',0,8);

INSERT INTO `gallery_categories` (`name`,`slug`,`sort_order`) VALUES
('Weddings','weddings',1),
('Mehendi & Haldi','mehendi-haldi',2),
('Sangeet',  'sangeet',3),
('Decor & Florals','decor-florals',4),
('Destination','destination',5),
('Corporate','corporate',6);

INSERT INTO `portfolios`
(`title`,`slug`,`couple_names`,`event_type`,`venue`,`city`,`event_date`,`guest_count`,`description`,`featured`) VALUES
('A Palace Wedding in Udaipur','palace-wedding-udaipur','Aditi & Rohan','Destination Wedding','Jagmandir Island Palace','Udaipur','2025-11-18','450','<p>Three days, two islands and a boat baraat. We handled venue contracts, 180 room nights, lake transfers and a full design build in ivory, blush and antique gold.</p>',1),
('Heritage Haveli Celebration','heritage-haveli-celebration','Nidhi & Karan','Wedding','Samode Haveli','Jaipur','2025-02-09','300','<p>A classic Jaipur wedding inside a 300-year-old haveli — marigold and mogra florals, a live qawwali night and a mandap built around the original courtyard arches.</p>',1),
('Beachside Vows in Goa','beachside-vows-goa','Sara & Imran','Destination Wedding','Taj Exotica, Benaulim','Goa','2025-01-24','180','<p>Sunset vows on the sand, a barefoot sangeet and a late-night seafood grill. Intimate guest list, maximum detail.</p>',1),
('Royal Sangeet Night','royal-sangeet-night','Pooja & Varun','Sangeet','Rambagh Palace','Jaipur','2024-12-06','400','<p>A mirrored stage, 24 dancers, a 9-piece live band and a choreographed family medley rehearsed over six weeks.</p>',0),
('Garden Mehendi Brunch','garden-mehendi-brunch','Riya & Aman','Mehendi','Private Farm, Bagru Road','Jaipur','2024-11-22','220','<p>Daytime mehendi in lemon yellow and fuchsia, with chaat counters, folk puppetry and 14 mehendi artists.</p>',0),
('Annual Awards Night','annual-awards-night','Nexa Group','Corporate','Hotel Clarks Amer','Jaipur','2025-03-14','600','<p>Award night for 600 delegates: LED stage, teleprompter run-of-show, delegate registration desks and a post-event highlight film.</p>',0);

INSERT INTO `testimonials` (`name`,`event_type`,`city`,`rating`,`message`,`sort_order`) VALUES
('Aditi & Rohan Mehra','Destination Wedding','Udaipur',5,'We had 450 guests across three days on an island, and not one thing went wrong. The team handled vendors, transfers and even a last-minute weather change without us ever hearing about it. Worth every rupee.',1),
('Nidhi Agarwal','Wedding','Jaipur',5,'My mother is extremely particular and even she was relaxed by the second function. The run sheets, the guest helpdesk, the decor — everything was exactly as promised in the mood board.',2),
('Sara Khan','Destination Wedding','Goa',5,'They talked us out of two expensive ideas that would not have worked and put the money into things we actually remember. Honest planners are rare.',3),
('Girish Naknani','Corporate Event','Jaipur',5,'We have run our awards night with three agencies before. This was the first year the show finished on time and the stage looked like the render.',4),
('Pooja & Varun','Sangeet','Jaipur',5,'The sangeet production was genuinely better than some shows I have paid to watch. Six weeks of rehearsals and they never once made us feel rushed.',5),
('Ritwik Rohilla','Wedding','Jodhpur',5,'Clear pricing, no hidden costs, and a WhatsApp group that actually got replies at 2am. That is the whole review.',6);

INSERT INTO `team` (`name`,`designation`,`bio`,`sort_order`) VALUES
('Meera Sharma','Founder & Lead Planner','Thirteen years and 400+ weddings. Meera personally leads every full-planning mandate.',1),
('Arjun Rathore','Head of Design','Architect turned event designer. Builds the renders you actually get on the day.',2),
('Fatima Sheikh','Guest Experience Lead','Runs RSVPs, room blocks and the on-site helpdesk for weddings up to 800 guests.',3),
('Vikram Joshi','Production Head','Sound, light, stage and safety. Twenty years in live event production.',4);

INSERT INTO `posts` (`title`,`slug`,`category`,`excerpt`,`content`,`author`,`published_at`) VALUES
('Stress-Free Wedding Planning: A 12-Month Timeline','stress-free-wedding-planning-timeline','Planning','The single biggest cause of wedding stress is not money — it is doing the right task at the wrong time. Here is the order we follow.','<p>Most couples start with decor Pinterest boards and leave the guest list for last. That is backwards. The guest count decides the venue, the venue decides the date, and the date decides every vendor you can actually book.</p><h3>12 to 10 months out</h3><p>Fix the budget range and the final guest count. Nothing else can be decided honestly until these two numbers exist on paper.</p><h3>9 to 7 months out</h3><p>Lock the venue and the date. Book photography and the planner. In peak season in Rajasthan, good venues are gone 11 months ahead.</p><h3>6 to 4 months out</h3><p>Design sign-off, catering tasting, outfits, invites and the room-block contract.</p><h3>3 to 1 months out</h3><p>RSVPs close, transport schedules, run sheets, rehearsals and final payments.</p><p>Follow this order and the last month becomes checking, not deciding.</p>','Elegance Events','2025-10-05'),
('How to Personalise Your Wedding Decor Without Overspending','personalise-wedding-decor','Design','Personal does not mean expensive. It means specific. Five changes that cost almost nothing and are remembered for years.','<p>Guests do not remember how many flowers there were. They remember the one thing that was unmistakably about you.</p><h3>1. Choose a palette from something real</h3><p>Your grandmother''s saree, the tiles of your family home, the colour of the city you met in. A palette with a reason reads as intentional.</p><h3>2. Spend on entrance and stage only</h3><p>These are the two areas every photograph and every guest passes through. Reduce elsewhere.</p><h3>3. Use food as decor</h3><p>A regional counter from each family''s hometown does more emotional work than an extra floral wall.</p><h3>4. Hand-written signage</h3><p>Table names drawn from places you have travelled together. Cheap, specific, memorable.</p><h3>5. Reuse across functions</h3><p>A well-built structure can be re-dressed for three functions. Ask your planner to design for reuse from day one.</p>','Elegance Events','2025-09-18'),
('Top 5 Destination Wedding Venues in Rajasthan','top-destination-wedding-venues-rajasthan','Venues','Honest notes on five venues we work with constantly — capacity, cost, and the catch nobody mentions in the brochure.','<p>Every list online says the same five palaces. Here is what actually matters when you are signing the contract.</p><h3>Jagmandir Island Palace, Udaipur</h3><p>Unmatched arrival moment by boat. Budget for the logistics, not just the venue — everything arrives by water.</p><h3>Samode Palace, Jaipur</h3><p>Best value heritage property within 90 minutes of the airport. Sheesh Mahal is the photograph everyone wants.</p><h3>Umaid Bhawan, Jodhpur</h3><p>The most prestigious address in the state and priced accordingly. Strict curfews on outdoor sound.</p><h3>Devi Garh, Delwara</h3><p>Perfect for 120 guests or fewer. Do not try to force 400 people into it.</p><h3>Chomu Palace, Jaipur</h3><p>Large, flexible and friendly on vendor policy — the practical choice for a 500-guest wedding.</p>','Elegance Events','2025-08-27'),
('Guest Management for 500+ Weddings: The System We Use','guest-management-system','Operations','RSVPs, room blocks, transport and a helpdesk. How we stop large weddings from turning into chaos.','<p>Above roughly 250 guests, goodwill stops being enough and you need a system. Ours has four parts.</p><h3>One source of truth</h3><p>A single guest database with side, relationship, arrival, room and transport columns. No parallel lists on anyone''s phone.</p><h3>Room allotment before arrival</h3><p>Every guest knows their hotel and room category before they travel. Elders and families with infants get ground floors.</p><h3>Transport as a timetable</h3><p>Not on-demand cars. A published shuttle schedule between hotels and venues, with a buffer before every function.</p><h3>A staffed helpdesk</h3><p>One desk, one phone number, two people, visible at all times. It absorbs 90% of the questions that would otherwise reach the family.</p>','Elegance Events','2025-07-14');

INSERT INTO `faqs` (`question`,`answer`,`sort_order`) VALUES
('How far in advance should we book a planner?','Ideally 9 to 12 months before the wedding date. For peak-season destination weddings in Rajasthan, 12 to 15 months is realistic because the best venues and photographers are booked that far out.',1),
('How is your fee structured?','For full planning we charge either a flat professional fee or a percentage of the total wedding budget, agreed before we start. Vendor costs are billed at actual with the quotes shared with you — we do not hide commissions inside vendor bills.',2),
('Do you work with vendors we have already chosen?','Yes. If you already have a photographer, decorator or caterer you trust, we manage them alongside our panel. Our job is the outcome, not protecting a vendor list.',3),
('Can you plan a small wedding of 60 to 100 guests?','We do, regularly. Intimate weddings need more design attention, not less, and we have a scaled planning package for them.',4),
('Will the person we meet be the person on the day?','Yes. The planner who pitches your wedding leads it on ground, with a named second-in-charge. We put both names in the contract.',5),
('Do you handle legal and government permissions?','Yes — venue licences, sound permissions, police intimation, drone clearance and local body approvals are part of our scope for destination events.',6);

INSERT INTO `enquiries` (`name`,`email`,`phone`,`event_type`,`event_date`,`city`,`budget`,`message`,`source`) VALUES
('Ananya Gupta','ananya@example.com','+91 98110 11223','Wedding','2026-02-14','Jaipur','₹25-40 Lakh','Looking for full planning for a 350 guest wedding in February.','website'),
('Rahul Verma','rahul@example.com','+91 99200 44556','Destination Wedding','2026-11-21','Udaipur','₹60 Lakh+','Palace wedding, around 250 guests, need venue options first.','website');
