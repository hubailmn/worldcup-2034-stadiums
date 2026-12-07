CREATE DATABASE IF NOT EXISTS stadiums2034 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stadiums2034;

CREATE TABLE IF NOT EXISTS stadiums (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  city VARCHAR(50) NOT NULL,
  capacity INT NOT NULL,
  status VARCHAR(50) NOT NULL,
  rounds VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO stadiums (id, name, city, capacity, status, rounds, description, image) VALUES
(1, 'King Salman International Stadium', 'Riyadh', 92760, 'Early works tendered', 'Opening match, Group stage, Round of 32, Round of 16, Quarter-final, Semi-final, Final', 'The stadium design incorporates landscaping into the roof. MEED reported in November 2026 that early works had been tendered. The bid proposes this venue for the opening match and final.', 'images/stadium-01-king-salman.jpg'),
(2, 'King Fahad Sports City Stadium', 'Riyadh', 70200, 'Redevelopment', 'Group stage, Round of 32, Round of 16, Quarter-final, Semi-final', 'The redevelopment expands the existing Riyadh stadium while retaining its tent-inspired design. Saudi Binladin Group lists the project as under construction.', 'images/stadium-02-king-fahd.jpg'),
(3, 'Prince Mohammed bin Salman Stadium', 'Riyadh', 46979, 'Under construction', 'Group stage, Round of 32, Round of 16, Third-place match', 'Construction is under way at the cliffside site in Qiddiya. Contracts for the mechanical systems and exterior facade were announced in 2026.', 'images/stadium-03-prince-mohammed.jpg'),
(4, 'New Murabba Stadium', 'Riyadh', 46010, 'Reported under review', 'Group stage, Round of 32', 'The proposed exterior draws on the bark of the local acacia tree. Semafor reported in October 2026 that the venue could be removed from a revised proposal.', 'images/stadium-04-new-murabba.jpg'),
(5, 'ROSHN Stadium', 'Riyadh', 46000, 'Reported under review', 'Group stage, Round of 32', 'The original design puts a crystalline stadium bowl around a central plaza. Semafor reported in October 2026 that the venue could be removed from a revised proposal.', 'images/stadium-05-roshn.jpg'),
(6, 'Prince Faisal bin Fahd Sports City Stadium', 'Riyadh', 46865, 'Upgrade tender', 'Group stage, Round of 32', 'The bid places the venue in a landscaped park. MEED reported in November 2026 that contractors had submitted bids for upgrades.', 'images/stadium-06-prince-faisal.jpg'),
(7, 'South Riyadh Stadium', 'Riyadh', 47060, 'Planned', 'Group stage, Round of 32', 'A new stadium in the south of Riyadh inspired by Salmani architecture. After the World Cup a football club will use it.', 'images/stadium-07-south-riyadh.jpg'),
(8, 'King Saud University Stadium', 'Riyadh', 46319, 'Existing (renovation)', 'Group stage, Round of 32', 'An existing stadium at King Saud University. It will be made bigger to host World Cup matches.', 'images/stadium-08-king-saud.jpg'),
(9, 'King Abdullah Sports City Stadium', 'Jeddah', 58432, 'Existing (renovation)', 'Group stage, Round of 32, Round of 16, Quarter-final', 'It opened in 2014 and is known as "The Shining Jewel". It will be upgraded for the World Cup.', 'images/stadium-09-king-abdullah.jpg'),
(10, 'Qiddiya Coast Stadium', 'Jeddah', 46096, 'Reported under review', 'Group stage, Round of 32, Round of 16', 'The proposed design for this Red Sea venue takes its shape from a crowd wave. Semafor reported in October 2026 that the venue could be removed from a revised proposal.', 'images/stadium-10-qiddiya-coast.jpg'),
(11, 'Jeddah Central Development Stadium', 'Jeddah', 45794, 'Under construction', 'Group stage, Round of 32', 'The stadium design draws on historic Jeddah. The developer reported construction progress in November 2026 and lists the stadium within the first phase, targeted for the end of 2027.', 'images/stadium-11-jeddah-central.jpg'),
(12, 'King Abdullah Economic City Stadium', 'Jeddah', 45700, 'Reported under review', 'Group stage, Round of 32', 'The proposed design takes inspiration from coral on the Red Sea coast. Semafor reported in October 2026 that the venue could be removed from a revised proposal.', 'images/stadium-12-kaec.jpg'),
(13, 'Aramco Stadium', 'Al Khobar', 46096, 'Under construction', 'Group stage, Round of 32, Round of 16', 'The coastal design takes inspiration from the Arabian Gulf. Aramco targets operation in 2026 and describes its seating capacity as around 47,000. The separate World Cup bid figure is shown below.', 'images/stadium-13-aramco.jpg'),
(14, 'King Khalid University Stadium', 'Abha', 45428, 'Upgrade tender', 'Group stage, Round of 32, Round of 16', 'The existing university stadium is in Abha. MEED reported in November 2026 that contractors had submitted bids to expand and upgrade the venue.', 'images/stadium-14-king-khalid.jpg'),
(15, 'NEOM Stadium', 'NEOM', 46010, 'Reported on hold', 'Group stage, Round of 32, Round of 16, Quarter-final', 'The bid placed an elevated stadium inside The Line. Reuters reported in October 2026 that plans for this venue had been put on hold.', 'images/stadium-15-neom.jpg')
ON DUPLICATE KEY UPDATE id = stadiums.id;

-- Refresh the original starter data where the fields being updated still match the starter.
UPDATE stadiums SET status = 'Early works tendered', description = 'The stadium design incorporates landscaping into the roof. MEED reported in November 2026 that early works had been tendered. The bid proposes this venue for the opening match and final.'
WHERE id = 1 AND status = 'Planned' AND description = 'A new stadium in the north of Riyadh. Its design is inspired by the land of Riyadh and brings nature onto the roof. It will host the opening match and the final.';
UPDATE stadiums SET name = 'King Fahad Sports City Stadium', status = 'Redevelopment', description = 'The redevelopment expands the existing Riyadh stadium while retaining its tent-inspired design. Saudi Binladin Group lists the project as under construction.'
WHERE id = 2 AND name = 'King Fahd Sports City Stadium' AND status = 'Existing (renovation)' AND description = 'One of the most famous stadiums in Riyadh. Its roof looks like a traditional tent. It will be renovated and made bigger.';
UPDATE stadiums SET status = 'Reported under review', description = 'The proposed exterior draws on the bark of the local acacia tree. Semafor reported in October 2026 that the venue could be removed from a revised proposal.'
WHERE id = 4 AND status = 'Planned' AND description = 'A new stadium in the New Murabba area of Riyadh. Its design is inspired by the bark of the local talh tree.';
UPDATE stadiums SET status = 'Reported under review', description = 'The original design puts a crystalline stadium bowl around a central plaza. Semafor reported in October 2026 that the venue could be removed from a revised proposal.'
WHERE id = 5 AND status = 'Planned' AND description = 'A new stadium with a shining crystal shape around a central square. People can visit it on non-match days too.';
UPDATE stadiums SET status = 'Upgrade tender', description = 'The bid places the venue in a landscaped park. MEED reported in November 2026 that contractors had submitted bids for upgrades.'
WHERE id = 6 AND status = 'Under construction' AND description = 'A stadium inspired by Salmani architecture. It is inside a park with green areas and sports facilities.';
UPDATE stadiums SET status = 'Reported under review', description = 'The proposed design for this Red Sea venue takes its shape from a crowd wave. Semafor reported in October 2026 that the venue could be removed from a revised proposal.'
WHERE id = 10 AND status = 'Planned' AND description = 'A new stadium on the Red Sea coast. Its shape is inspired by the wave that fans make in the stands.';
UPDATE stadiums SET status = 'Reported under review', description = 'The proposed design takes inspiration from coral on the Red Sea coast. Semafor reported in October 2026 that the venue could be removed from a revised proposal.'
WHERE id = 12 AND status = 'Planned' AND description = 'A new stadium in King Abdullah Economic City on the Red Sea coast. Its shape is inspired by coral.';
UPDATE stadiums SET description = 'The coastal design takes inspiration from the Arabian Gulf. Aramco targets operation in 2026 and describes its seating capacity as around 47,000. The separate World Cup bid figure is shown below.'
WHERE id = 13 AND description = 'A new stadium in Al Khobar near the Arabian Gulf. Its design is inspired by the movement of the sea.';
UPDATE stadiums SET status = 'Upgrade tender', description = 'The existing university stadium is in Abha. MEED reported in November 2026 that contractors had submitted bids to expand and upgrade the venue.'
WHERE id = 14 AND status = 'Existing (renovation)' AND description = 'An existing stadium in Abha in the mountains of Asir. It will be made bigger for the World Cup.';
UPDATE stadiums SET status = 'Reported on hold', description = 'The bid placed an elevated stadium inside The Line. Reuters reported in October 2026 that plans for this venue had been put on hold.'
WHERE id = 15 AND status = 'Planned' AND description = 'A planned stadium inside The Line in NEOM. It will be more than 350 meters above the ground.';

UPDATE stadiums SET status = 'Under construction', description = 'Construction is under way at the cliffside site in Qiddiya. Contracts for the mechanical systems and exterior facade were announced in 2026.'
WHERE id = 3 AND status = 'Planned' AND description = 'A new stadium in Qiddiya with views of the Tuwaiq cliffs. Its outside walls are made of glass and metal.';
UPDATE stadiums SET description = 'The stadium design draws on historic Jeddah. The developer reported construction progress in November 2026 and lists the stadium within the first phase, targeted for the end of 2027.'
WHERE id = 11 AND description = 'Part of the Jeddah Central project. Its design mixes the old houses of historic Jeddah with modern building.';

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  stadium_id INT NOT NULL,
  visit_date DATE NOT NULL,
  UNIQUE (user_id, stadium_id, visit_date),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (stadium_id) REFERENCES stadiums(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
