-- =====================================================
-- FAZIRA MAISON - struktur database dan data awal
-- Cara memakai:
--   1. Di pgAdmin buat database kosong bernama: fazira_maison
--   2. Klik kanan database itu > Query Tool
--   3. Buka file ini (atau tempel isinya), lalu jalankan (F5)
-- Catatan: ganti ISI_SANDI_DI_SINI pada bagian paling bawah.
-- =====================================================

CREATE EXTENSION IF NOT EXISTS pgcrypto;

DROP TABLE IF EXISTS cart_items, order_items, orders, product_images, products, categories, users CASCADE;

CREATE TABLE users (
  id            SERIAL PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  phone         VARCHAR(20)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(10)  NOT NULL DEFAULT 'customer'
                CHECK (role IN ('customer', 'admin')),
  created_at    TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE categories (
  id   SERIAL PRIMARY KEY,
  slug VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(50) NOT NULL
);

CREATE TABLE products (
  id          SERIAL PRIMARY KEY,
  category_id INT          NOT NULL REFERENCES categories(id),
  name        VARCHAR(150) NOT NULL,
  description TEXT,
  fabric_note VARCHAR(200),
  price       INT          NOT NULL CHECK (price >= 0),
  old_price   INT,
  stock       INT          NOT NULL DEFAULT 0 CHECK (stock >= 0),
  sizes       VARCHAR(100) NOT NULL DEFAULT 'S,M,L,XL,Custom',
  image       VARCHAR(200),
  badge       VARCHAR(30),
  is_active   BOOLEAN      NOT NULL DEFAULT TRUE,
  created_at  TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE product_images (
  id         SERIAL PRIMARY KEY,
  product_id INT          NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  image      VARCHAR(200) NOT NULL,
  sort_order INT          NOT NULL DEFAULT 0
);

CREATE TABLE cart_items (
  id         SERIAL PRIMARY KEY,
  user_id    INT         NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  product_id INT         NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  size       VARCHAR(20) NOT NULL,
  qty        INT         NOT NULL DEFAULT 1 CHECK (qty > 0),
  selected   BOOLEAN     NOT NULL DEFAULT TRUE,
  UNIQUE (user_id, product_id, size)
);

CREATE TABLE orders (
  id               SERIAL PRIMARY KEY,
  order_code       VARCHAR(20) NOT NULL UNIQUE,
  user_id          INT         NOT NULL REFERENCES users(id),
  total            INT         NOT NULL,
  shipping_address TEXT        NOT NULL,
  status           VARCHAR(20) NOT NULL DEFAULT 'Processing'
                   CHECK (status IN ('Processing', 'In Production', 'Shipped', 'Completed', 'Cancelled')),
  payment_method   VARCHAR(40),
  payment_status   VARCHAR(10) NOT NULL DEFAULT 'Unpaid'
                   CHECK (payment_status IN ('Unpaid', 'Paid')),
  created_at       TIMESTAMP   NOT NULL DEFAULT NOW()
);

CREATE TABLE order_items (
  id           SERIAL PRIMARY KEY,
  order_id     INT          NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id   INT          REFERENCES products(id) ON DELETE SET NULL,
  product_name VARCHAR(150) NOT NULL,
  size         VARCHAR(20)  NOT NULL,
  unit_price   INT          NOT NULL,
  qty          INT          NOT NULL CHECK (qty > 0)
);

CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_orders_user       ON orders(user_id);
CREATE INDEX idx_order_items_order ON order_items(order_id);

-- ===== Data awal: kategori =====
INSERT INTO categories (slug, name) VALUES
  ('gaun',   'Gowns'),
  ('scarf',  'Scarves'),
  ('batik',  'Batik'),
  ('kebaya', 'Kebaya');

-- ===== Data awal: produk =====
INSERT INTO products (category_id, name, description, fabric_note, price, old_price, stock, sizes, image, badge) VALUES
  ((SELECT id FROM categories WHERE slug = 'gaun'),
   'Classic Wedding Gown',
   'A timeless satin wedding gown with a fitted bodice and a flowing skirt. Custom size and color are available through Pre-Order.',
   'Satin fabric | Custom size and color (Pre-Order)', 3500000, NULL, 5, 'S,M,L,XL,Custom', 'wedding.jpg', 'Pre-Order'),

  ((SELECT id FROM categories WHERE slug = 'gaun'),
   'Elegant Evening Gown',
   'A velvet evening gown with a graceful silhouette, made for formal dinners and special occasions.',
   'Velvet fabric | Ready stock', 1800000, 2200000, 8, 'S,M,L,XL,Custom', 'evening.jpg', 'Sale'),

  ((SELECT id FROM categories WHERE slug = 'scarf'),
   'Silk Satin Scarf',
   'A smooth silk satin scarf with a soft sheen, easy to style as a hijab or a neck accessory.',
   'Silk satin | 110 x 110 cm | Ready stock', 185000, NULL, 30, 'One Size', 'scarf.jpg', 'New'),

  ((SELECT id FROM categories WHERE slug = 'scarf'),
   'Floral Voile Scarf',
   'A lightweight voile scarf with a delicate floral print, comfortable for everyday wear.',
   'Voile | 115 x 115 cm | Ready stock', 125000, NULL, 40, 'One Size', 'scarf2.jpg', NULL),

  ((SELECT id FROM categories WHERE slug = 'batik'),
   'Batik Tulis Kawung Dress',
   'A dress made from hand-drawn batik with the classic Kawung motif. Custom size is available through Pre-Order.',
   'Hand-drawn batik | Custom size (Pre-Order)', 950000, NULL, 6, 'S,M,L,XL,Custom', 'batik.jpg', 'Pre-Order'),

  ((SELECT id FROM categories WHERE slug = 'batik'),
   'Batik Parang Outer',
   'A cotton batik outer with the Parang motif, light enough to layer over any outfit.',
   'Cotton batik | Ready stock', 650000, NULL, 15, 'S,M,L,XL,Custom', 'batik2.jpg', 'Best Seller'),

  ((SELECT id FROM categories WHERE slug = 'kebaya'),
   'Modern Brocade Kebaya',
   'A modern kebaya in rich brocade with a tailored cut. Custom size is available.',
   'Brocade fabric | Custom size', 750000, NULL, 12, 'S,M,L,XL,Custom', 'kebaya.jpg', 'Best Seller'),

  ((SELECT id FROM categories WHERE slug = 'kebaya'),
   'Kutubaru Lace Kebaya',
   'A kutubaru-style kebaya in fine French lace. Custom size is available through Pre-Order.',
   'French lace | Custom size (Pre-Order)', 850000, NULL, 10, 'S,M,L,XL,Custom', 'kebaya2.jpg', 'New');

-- ===== Akun admin demo (email: admin@fazira.com, sandi: admin123) =====
INSERT INTO users (name, email, phone, password_hash, role)
VALUES ('Admin', 'admin@fazira.com', '080000000000', crypt('admin123', gen_salt('bf')), 'admin');

-- ===== User khusus aplikasi (dipakai oleh config/db.php) =====
DO $$
BEGIN
  IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'fazira_app') THEN
    CREATE USER fazira_app WITH PASSWORD 'ISI_SANDI_DI_SINI';
  END IF;
  EXECUTE format('GRANT CONNECT ON DATABASE %I TO fazira_app', current_database());
END
$$;

GRANT USAGE ON SCHEMA public TO fazira_app;
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO fazira_app;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO fazira_app;