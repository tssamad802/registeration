CREATE TABLE users (
id int(11) PRIMARY KEY AUTO_INCREMENT,
name varchar(255) NOT NULL,
email varchar(255) NOT NULL,
`password` varchar(255) NOT NULL,
created_at timestamp DEFAULT CURRENT_DATE
);

CREATE TABLE token (
id int(11) PRIMARY KEY AUTO_INCREMENT,
token int(255) NOT NULL,
created_at timestamp DEFAULT CURRENT_DATE
);