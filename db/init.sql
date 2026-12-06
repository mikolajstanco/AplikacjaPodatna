CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password) VALUES
  ('Meow', 'Jamniki15'),
  ('admin', 'admin123'),
  ('kasia', 'kasia'),
  ('tomek', 'tomek');

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  author VARCHAR(100) NOT NULL,
  body TEXT,
  attachment VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (author, body) VALUES
  ('admin', 'Witajcie na Tablicy! Piszcie co u Was. 👋'),
  ('kasia', 'Ktoś poleci dobrą kawiarnię w centrum?'),
  ('tomek', 'Właśnie skończyłem projekt — w końcu weekend.'),
  ('Meow', 'Hej, czy ktoś zna jakieś dobre miejsce na spacer z psem?');
