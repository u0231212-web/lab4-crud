CREATE TABLE `Стадіон` (
  `stadium_id` int PRIMARY KEY,
  `name` varchar(100),
  `capacity` int
);

CREATE TABLE `Team` (
  `team_id` int PRIMARY KEY,
  `name` varchar(100),
  `city` varchar(100),
  `stadium_id` int
);

CREATE TABLE `Season` (
  `season_id` int PRIMARY KEY,
  `year` varchar(20)
);

CREATE TABLE `player` (
  `player_id` int PRIMARY KEY,
  `first_name` varchar(50),
  `last_name` varchar(50),
  `position` varchar(30),
  `team_id` int
);

CREATE TABLE `Match` (
  `match_id` int PRIMARY KEY,
  `season_id` int,
  `home_team_id` int,
  `away_team_id` int,
  `stadium_id` int,
  `match_date` datetime,
  `home_score` int,
  `away_score` int
);

CREATE TABLE `Match_event` (
  `event_id` int PRIMARY KEY,
  `match_id` int,
  `player_id` int,
  `event_type` varchar(20),
  `minute` int
);

ALTER TABLE `Team` ADD FOREIGN KEY (`stadium_id`) REFERENCES `Стадіон` (`stadium_id`);

ALTER TABLE `player` ADD FOREIGN KEY (`team_id`) REFERENCES `Team` (`team_id`);

ALTER TABLE `Match` ADD FOREIGN KEY (`season_id`) REFERENCES `Season` (`season_id`);

ALTER TABLE `Match` ADD FOREIGN KEY (`home_team_id`) REFERENCES `Team` (`team_id`);

ALTER TABLE `Match` ADD FOREIGN KEY (`away_team_id`) REFERENCES `Team` (`team_id`);

ALTER TABLE `Match` ADD FOREIGN KEY (`stadium_id`) REFERENCES `Стадіон` (`stadium_id`);

ALTER TABLE `Match_event` ADD FOREIGN KEY (`match_id`) REFERENCES `Match` (`match_id`);

ALTER TABLE `Match_event` ADD FOREIGN KEY (`player_id`) REFERENCES `player` (`player_id`);
