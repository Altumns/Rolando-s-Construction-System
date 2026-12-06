-- Additive only. Safe to rerun. Does not drop or alter existing data.
USE rcs_system;

CREATE TABLE IF NOT EXISTS suppliers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(160) NOT NULL,
  contact_name VARCHAR(120) NULL,
  phone VARCHAR(40) NULL,
  email VARCHAR(254) NULL,
  address VARCHAR(300) NULL,
  notes VARCHAR(500) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_suppliers_active_name (is_active, name),
  CONSTRAINT chk_suppliers_active CHECK (is_active IN (0, 1))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchase_orders (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  po_number VARCHAR(32) NOT NULL,
  supplier_id BIGINT UNSIGNED NOT NULL,
  status ENUM('draft', 'ordered', 'partial', 'received', 'cancelled') NOT NULL DEFAULT 'draft',
  ordered_at DATETIME NULL,
  expected_at DATE NULL,
  notes VARCHAR(500) NULL,
  created_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_po_number (po_number),
  KEY idx_po_supplier_status (supplier_id, status),
  CONSTRAINT fk_po_supplier FOREIGN KEY (supplier_id)
    REFERENCES suppliers (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_po_user FOREIGN KEY (created_by)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchase_order_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  purchase_order_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  quantity_ordered INT NOT NULL,
  quantity_received INT NOT NULL DEFAULT 0,
  unit_cost DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_poi_po (purchase_order_id),
  KEY idx_poi_product (product_id),
  CONSTRAINT fk_poi_po FOREIGN KEY (purchase_order_id)
    REFERENCES purchase_orders (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_poi_product FOREIGN KEY (product_id)
    REFERENCES products (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_poi_qty CHECK (quantity_ordered > 0 AND quantity_received >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS online_orders (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_number VARCHAR(32) NOT NULL,
  customer_user_id BIGINT UNSIGNED NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(40) NULL,
  customer_email VARCHAR(254) NULL,
  fulfillment ENUM('pickup', 'delivery') NOT NULL DEFAULT 'pickup',
  status ENUM('pending', 'confirmed', 'packing', 'ready', 'out_for_delivery', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  delivery_address VARCHAR(400) NULL,
  notes VARCHAR(500) NULL,
  subtotal DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  vat_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  total DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  tracking_code VARCHAR(40) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_online_order_number (order_number),
  UNIQUE KEY uq_online_tracking (tracking_code),
  KEY idx_online_orders_status (status, created_at),
  KEY idx_online_orders_customer (customer_user_id),
  CONSTRAINT fk_online_orders_user FOREIGN KEY (customer_user_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS online_order_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  product_name VARCHAR(180) NOT NULL,
  sku VARCHAR(64) NOT NULL,
  unit_snapshot VARCHAR(40) NOT NULL DEFAULT 'piece',
  quantity INT NOT NULL,
  unit_price DECIMAL(13,2) NOT NULL,
  line_total DECIMAL(13,2) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ooi_order (order_id),
  KEY idx_ooi_product (product_id),
  CONSTRAINT fk_ooi_order FOREIGN KEY (order_id)
    REFERENCES online_orders (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ooi_product FOREIGN KEY (product_id)
    REFERENCES products (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_ooi_qty CHECK (quantity > 0)
) ENGINE=InnoDB;
