-- Safe to run more than once. There is intentionally no default Owner account.
USE rcs_system;

INSERT IGNORE INTO categories (name, slug, description) VALUES
  ('Masonry & Blocks', 'masonry-blocks', 'Hollow blocks, cement, and masonry materials.'),
  ('Cement & Sand', 'cement-sand', 'Cement, sand, and aggregate supplies.'),
  ('Power & Hand Tools', 'power-hand-tools', 'Construction tools and accessories.'),
  ('Steel & Rebar', 'steel-rebar', 'Steel bars, wire, and reinforcement products.'),
  ('Plumbing & PVC', 'plumbing-pvc', 'Pipes, fittings, and plumbing supplies.'),
  ('Electrical', 'electrical', 'Electrical supplies and hardware.'),
  ('Lumber & Plywood', 'lumber-plywood', 'Lumber, plywood, and sheet materials.'),
  ('Roofing', 'roofing', 'Roof sheets, fasteners, and accessories.'),
  ('Paint & Finishes', 'paint-finishes', 'Paint, coatings, and finishing supplies.');

-- Sample catalog with VAT-exclusive Philippine Peso prices. INSERT IGNORE keeps
-- existing products and their prices intact when this seed is run again.
INSERT IGNORE INTO products
  (category_id, sku, name, description, unit, cost_price, selling_price, reorder_level)
SELECT c.id, p.sku, p.name, p.description, p.unit, p.cost_price, p.selling_price, p.reorder_level
FROM (
  SELECT 'masonry-blocks' AS category_slug, 'MASON-CHB4' AS sku, '4-inch Concrete Hollow Block' AS name,
    'Standard 4-inch concrete hollow block for partition walls.' AS description, 'piece' AS unit, 18.00 AS cost_price, 25.00 AS selling_price, 100 AS reorder_level
  UNION ALL SELECT 'masonry-blocks', 'MASON-CHB6', '6-inch Concrete Hollow Block', 'Standard 6-inch concrete hollow block for exterior and load-bearing walls.', 'piece', 25.00, 34.00, 100
  UNION ALL SELECT 'cement-sand', 'CEM-40KG', 'Portland Cement 40kg', 'General-purpose Portland cement in a 40kg bag.', 'bag', 245.00, 285.00, 30
  UNION ALL SELECT 'cement-sand', 'SAND-WASHED', 'Washed Sand', 'Washed construction sand for concrete and masonry.', 'sack', 42.00, 55.00, 50
  UNION ALL SELECT 'cement-sand', 'AGG-GRAVEL', 'Crushed Gravel 3/4 inch', 'Clean 3/4-inch crushed aggregate for concrete.', 'sack', 48.00, 62.00, 40
  UNION ALL SELECT 'steel-rebar', 'STEEL-RB10', 'Deformed Rebar 10mm x 6m', 'Grade 40 deformed reinforcing bar, 6 meters long.', 'piece', 155.00, 185.00, 40
  UNION ALL SELECT 'steel-rebar', 'STEEL-RB12', 'Deformed Rebar 12mm x 6m', 'Grade 40 deformed reinforcing bar, 6 meters long.', 'piece', 225.00, 265.00, 30
  UNION ALL SELECT 'steel-rebar', 'STEEL-TWIRE', 'Tie Wire #16', 'Annealed tie wire for rebar work.', 'kg', 78.00, 98.00, 20
  UNION ALL SELECT 'lumber-plywood', 'LUMB-PLY12', 'Ordinary Plywood 1/2 inch', '4 x 8 ft ordinary plywood sheet for formwork and general use.', 'sheet', 520.00, 620.00, 10
  UNION ALL SELECT 'lumber-plywood', 'LUMB-2X2', 'Lumber 2 x 2 x 8 ft', 'Kiln-dried construction lumber for framing and bracing.', 'piece', 115.00, 145.00, 20
  UNION ALL SELECT 'roofing', 'ROOF-GI08', 'Corrugated GI Sheet 8 ft', 'Pre-painted galvanized iron roofing sheet, 8 feet long.', 'sheet', 390.00, 470.00, 10
  UNION ALL SELECT 'roofing', 'ROOF-SCREW', 'Roofing Screw with Washer', 'Self-drilling roofing screw with rubber washer.', 'piece', 2.50, 4.00, 200
  UNION ALL SELECT 'plumbing-pvc', 'PVC-2IN-3M', 'PVC Pipe 2 inch x 3m', 'Sanitary PVC pipe, 2-inch diameter and 3 meters long.', 'length', 185.00, 235.00, 15
  UNION ALL SELECT 'plumbing-pvc', 'PVC-ELBOW2', 'PVC Elbow 2 inch', '90-degree sanitary PVC elbow fitting, 2-inch diameter.', 'piece', 22.00, 32.00, 30
  UNION ALL SELECT 'electrical', 'ELEC-THHN-2', 'THHN Wire 2.0mm', 'Copper THHN building wire, 2.0mm, sold by the meter.', 'meter', 18.00, 25.00, 100
  UNION ALL SELECT 'electrical', 'ELEC-OUTLET', 'Convenience Outlet Duplex', 'Standard 2-gang convenience outlet with faceplate.', 'piece', 58.00, 78.00, 20
  UNION ALL SELECT 'power-hand-tools', 'TOOL-HAMMER', 'Claw Hammer 16 oz', 'General-purpose steel claw hammer with fiberglass handle.', 'piece', 185.00, 245.00, 8
  UNION ALL SELECT 'power-hand-tools', 'TOOL-TROWEL', 'Mason Trowel 8 inch', 'Hardened steel bricklaying trowel with wooden handle.', 'piece', 95.00, 135.00, 10
  UNION ALL SELECT 'paint-finishes', 'PAINT-WHITE4L', 'Interior Latex Paint White 4L', 'Water-based interior latex paint, flat white, 4-liter can.', 'can', 520.00, 650.00, 8
  UNION ALL SELECT 'paint-finishes', 'PAINT-BRUSH2', 'Paint Brush 2 inch', 'General-purpose paint brush with synthetic bristles.', 'piece', 38.00, 55.00, 15
) AS p
JOIN categories c ON c.slug = p.category_slug;

-- Seed starting quantities only for newly added catalog items.
INSERT IGNORE INTO inventory (product_id, quantity)
SELECT id,
  CASE sku
    WHEN 'MASON-CHB4' THEN 500 WHEN 'MASON-CHB6' THEN 350
    WHEN 'CEM-40KG' THEN 80 WHEN 'SAND-WASHED' THEN 120 WHEN 'AGG-GRAVEL' THEN 100
    WHEN 'STEEL-RB10' THEN 60 WHEN 'STEEL-RB12' THEN 45 WHEN 'STEEL-TWIRE' THEN 35
    WHEN 'LUMB-PLY12' THEN 25 WHEN 'LUMB-2X2' THEN 50
    WHEN 'ROOF-GI08' THEN 30 WHEN 'ROOF-SCREW' THEN 500
    WHEN 'PVC-2IN-3M' THEN 40 WHEN 'PVC-ELBOW2' THEN 100
    WHEN 'ELEC-THHN-2' THEN 200 WHEN 'ELEC-OUTLET' THEN 50
    WHEN 'TOOL-HAMMER' THEN 20 WHEN 'TOOL-TROWEL' THEN 25
    WHEN 'PAINT-WHITE4L' THEN 18 WHEN 'PAINT-BRUSH2' THEN 40
  END AS quantity
FROM products
WHERE sku IN (
  'MASON-CHB4', 'MASON-CHB6', 'CEM-40KG', 'SAND-WASHED', 'AGG-GRAVEL',
  'STEEL-RB10', 'STEEL-RB12', 'STEEL-TWIRE', 'LUMB-PLY12', 'LUMB-2X2',
  'ROOF-GI08', 'ROOF-SCREW', 'PVC-2IN-3M', 'PVC-ELBOW2', 'ELEC-THHN-2',
  'ELEC-OUTLET', 'TOOL-HAMMER', 'TOOL-TROWEL', 'PAINT-WHITE4L', 'PAINT-BRUSH2'
);

INSERT IGNORE INTO settings (setting_key, setting_value, description) VALUES
  ('currency_code', 'PHP', 'Store currency code.'),
  ('currency_symbol', '₱', 'Store currency symbol.'),
  ('vat_rate', '12.00', 'VAT percentage. Product prices are VAT-exclusive.'),
  ('store_name', 'Rolando Construction Supply', 'Business name shown on receipts.');
