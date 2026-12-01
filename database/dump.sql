-- ============================================================
-- PlayPort - dump.sql  (PostgreSQL)
-- Struktur tabel aplikasi + data contoh.
-- Akun uji:  admin@playport.test / Admin123!   (role admin)
--            user@playport.test  / User123!    (role user)
--
-- Pilih SALAH SATU cara menyiapkan database:
--   A) php artisan migrate --seed           (disarankan)
--   B) psql -U postgres -d playport -f database/dump.sql
--      (database 'playport' harus sudah dibuat: createdb -U postgres playport)
-- ============================================================

DROP TABLE IF EXISTS reviews CASCADE;
DROP TABLE IF EXISTS favorites CASCADE;
DROP TABLE IF EXISTS products CASCADE;
DROP TABLE IF EXISTS categories CASCADE;
DROP TABLE IF EXISTS users CASCADE;

CREATE TABLE users (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP(0) NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  role VARCHAR(10) NOT NULL DEFAULT 'user' CHECK (role IN ('admin','user'))
);

CREATE TABLE categories (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
  category_id BIGINT NOT NULL REFERENCES categories (id) ON DELETE CASCADE,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description TEXT NULL,
  cover_image VARCHAR(255) NULL,
  itch_url VARCHAR(255) NULL,
  github_url VARCHAR(255) NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'rilis' CHECK (status IN ('rilis','segera')),
  created_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  controls TEXT NULL,
  screenshots JSON NULL
);

CREATE TABLE favorites (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
  product_id BIGINT NOT NULL REFERENCES products (id) ON DELETE CASCADE,
  created_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (user_id, product_id)
);

CREATE TABLE reviews (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
  product_id BIGINT NOT NULL REFERENCES products (id) ON DELETE CASCADE,
  rating SMALLINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT NULL,
  created_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP(0) NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (user_id, product_id)
);

-- ============================================================
-- DATA CONTOH
-- ============================================================
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'Admin PlayPort', 'admin@playport.test', '$2y$10$kUKKKQJVT5ascKK/mhwqVOgYp4OOXEEY7VUtKK7Wsr30il9g8gFb.', 'admin'),
(2, 'User Uji',       'user@playport.test',  '$2y$10$1pqMDuDptHWLGvFgiMlNfuE3.Y/QJteb67VENs0B.ZDiKhqkuXXMa', 'user');

INSERT INTO categories (id, name, slug) VALUES
(1, 'Puzzle',      'puzzle'),
(2, 'Petualangan', 'petualangan');

-- GANTI link itch.io dan GitHub dengan link gim kelompokmu yang asli.
INSERT INTO products (id, user_id, category_id, title, slug, description, itch_url, github_url, status, controls) VALUES
(1, 1, 1, 'Maze Escape', 'maze-escape',
 'Gim 3D bertema labirin. Temukan jalan keluar, kumpulkan item, dan hindari rintangan sebelum waktu habis.',
 'https://USERNAME.itch.io/maze-escape', 'https://github.com/USERNAME/maze-escape', 'rilis',
 'W A S D = Bergerak, Spasi = Lompat, E = Interaksi, Esc = Jeda'),
(2, 1, 2, 'Maze Escape: Level Pack', 'maze-escape-level-pack',
 'Paket level tambahan dengan labirin baru dan tantangan lebih sulit. Segera hadir.',
 NULL, NULL, 'segera', NULL);

INSERT INTO reviews (user_id, product_id, rating, comment) VALUES
(2, 1, 5, 'Labirinnya seru dan menantang. Ditunggu level barunya!');

SELECT setval(pg_get_serial_sequence('users','id'),      (SELECT MAX(id) FROM users));
SELECT setval(pg_get_serial_sequence('categories','id'), (SELECT MAX(id) FROM categories));
SELECT setval(pg_get_serial_sequence('products','id'),   (SELECT MAX(id) FROM products));
SELECT setval(pg_get_serial_sequence('reviews','id'),    (SELECT MAX(id) FROM reviews));
