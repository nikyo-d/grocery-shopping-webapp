USE assignment1;

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `product_id` int(10) NOT NULL PRIMARY KEY,
  `product_name` varchar(30) DEFAULT NULL,
  `unit_price` float(8,2) DEFAULT NULL,
  `unit_quantity` varchar(15) DEFAULT NULL,
  `in_stock` int(10) unsigned DEFAULT NULL
);

-- Records of products

INSERT INTO `products` VALUES (1001, 'Dim Sims', 12.00, '1.5kg', 300);
INSERT INTO `products` VALUES (1002, 'Chicken Nuggets', 13.50, '1kg', 450);
INSERT INTO `products` VALUES (1003, 'Frozen Pizza', 5.99, '500g', 250);
INSERT INTO `products` VALUES (1004, 'Beef Lasagne', 4.99, '260g', 250);
INSERT INTO `products` VALUES (1005, 'Frozen Mixed Veggies', 5.50, '500g', 800);
INSERT INTO `products` VALUES (1006, 'Frozen Broccoli', 5.99, '500g', 250);
INSERT INTO `products` VALUES (1007, 'Frozen Peas', 2.20, '500g', 600);
INSERT INTO `products` VALUES (1008, 'Frozen Corn', 4.30, '1kg', 500);
INSERT INTO `products` VALUES (1009, 'Ice Cream', 12.00, '1L', 350);
INSERT INTO `products` VALUES (1010, 'Frozen Apple Pie', 5.50, '450g', 400);
INSERT INTO `products` VALUES (1011, 'Frozen Chesse Cake', 7.25, '350g', 200);
INSERT INTO `products` VALUES (1012, 'Gelato', 5.49, '1L', 300);
INSERT INTO `products` VALUES (2001, 'Strawberries', 4.99, '250g', 500);
INSERT INTO `products` VALUES (2002, 'Blueberries', 6.50, '125g', 300);
INSERT INTO `products` VALUES (2003, 'Bananas', 0.86, '1/ea', 100);
INSERT INTO `products` VALUES (2004, 'Apples', 1.03, '1/ea', 300);
INSERT INTO `products` VALUES (2005, 'Broccoli', 2.00, '1 Pack', 700);
INSERT INTO `products` VALUES (2006, 'Carrots', 1.70, '1.5kg', 600);
INSERT INTO `products` VALUES (2007, 'Tomatoes', 0.99, '1/ea', 500);
INSERT INTO `products` VALUES (2008, 'Lettuce', 4.50, '1/ea', 400);
INSERT INTO `products` VALUES (2009, 'Chicken Breast', 11.99, '1kg', 200);
INSERT INTO `products` VALUES (2010, 'Beef Steak', 18.00, '300g', 150);
INSERT INTO `products` VALUES (2011, 'Pork Chops', 23.50, '1.3kg', 180);
INSERT INTO `products` VALUES (2012, 'Lamb Cutlets', 40.50, '500g', 300);
INSERT INTO `products` VALUES (3001, 'Dishwashing Liquid', 3.25, '500ml', 600);
INSERT INTO `products` VALUES (3002, 'Sponges', 6.50, '8/Pack', 500);
INSERT INTO `products` VALUES (3003, 'Floor Cleaner', 6.75, '500ml', 300);
INSERT INTO `products` VALUES (3004, 'Glass Cleaner', 4.90, '500ml', 350);
INSERT INTO `products` VALUES (3005, 'Paper Towels', 5.00, '2 Rolls', 450);
INSERT INTO `products` VALUES (3006, 'Aluminium Foil', 4.60, '20m', 400);
INSERT INTO `products` VALUES (3007, 'Kitchen Bags', 4.50, '1 Roll', 250);
INSERT INTO `products` VALUES (3008, 'Chopping Boards', 2.80, '110g', 300);
INSERT INTO `products` VALUES (3009, 'Toilet Paper', 8.00, '8 Rolls', 500);
INSERT INTO `products` VALUES (3010, 'Body Wash', 13.20, '500ml', 300);
INSERT INTO `products` VALUES (3011, 'Laundry Detergent', 20.00, '2L', 200);
INSERT INTO `products` VALUES (3012, 'Fabric Softener', 5.80, '1L', 250);
INSERT INTO `products` VALUES (4001, 'Orange Juice', 3.99, '2L', 400);
INSERT INTO `products` VALUES (4002, 'Apple Juice', 3.50, '2L', 350);
INSERT INTO `products` VALUES (4003, 'Grape Juice', 4.20, '2L', 300);
INSERT INTO `products` VALUES (4004, 'Mixed Fruit Juice', 4.00, '2L', 300);
INSERT INTO `products` VALUES (4005, 'Coca Cola', 4.00, '2L', 800);
INSERT INTO `products` VALUES (4006, 'Pepsi', 3.90, '2L', 700);
INSERT INTO `products` VALUES (4007, 'Sprite', 2.95, '1.25L', 650);
INSERT INTO `products` VALUES (4008, 'Fanta', 2.95, '1.25L', 650);
INSERT INTO `products` VALUES (4009, 'Ground Coffee', 6.50, '200g', 300);
INSERT INTO `products` VALUES (4010, 'Espresso Capsules', 8.99, '10/Pack', 250);
INSERT INTO `products` VALUES (4011, 'Instant Coffee', 20.50, '200g', 300);
INSERT INTO `products` VALUES (4012, 'Coffee Beans', 27.00, '1kg', 200);
INSERT INTO `products` VALUES (5001, 'Dry Dog Food', 20.00, '3kg', 300);
INSERT INTO `products` VALUES (5002, 'Wet Dog Food', 2.50, '100g', 400);
INSERT INTO `products` VALUES (5003, 'Dog Toy', 4.99, '1 pack', 350);
INSERT INTO `products` VALUES (5004, 'Dog Treats', 4.50, '90g', 300);
INSERT INTO `products` VALUES (5005, 'Dry Cat Food', 26.50, '2kg', 250);
INSERT INTO `products` VALUES (5006, 'Wet Cat Food', 1.80, '400g', 300);
INSERT INTO `products` VALUES (5007, 'Cat Litter', 11.00, '15l', 200);
INSERT INTO `products` VALUES (5008, 'Cat Treats', 3.75, '1 Pack', 250);
INSERT INTO `products` VALUES (5009, 'Bird Seed', 10.20, '5kg', 500);
INSERT INTO `products` VALUES (5010, 'Fish Flakes', 3.60, '50g', 500);
INSERT INTO `products` VALUES (5011, 'Pet Shampoo', 25.00, '236ml', 200);
INSERT INTO `products` VALUES (5012, 'Pet Brush', 4.00, '1/ea', 1000);


ALTER TABLE products ADD COLUMN IF NOT EXISTS category VARCHAR(30);


UPDATE products SET category = CASE
    -- Frozen (1001-1012)
    WHEN product_id BETWEEN 1001 AND 1004 THEN 'frozen-meal'
    WHEN product_id BETWEEN 1005 AND 1008 THEN 'frozen-veggies'
    WHEN product_id BETWEEN 1009 AND 1012 THEN 'frozen-snacks'
    
    -- Fresh (2001-2012)
    WHEN product_id BETWEEN 2001 AND 2004 THEN 'fresh-fruit'
    WHEN product_id BETWEEN 2005 AND 2008 THEN 'fresh-vegetable'
    WHEN product_id BETWEEN 2009 AND 2012 THEN 'fresh-meat'
    
    -- Household (3001-3012)
    WHEN product_id BETWEEN 3001 AND 3004 THEN 'household-cleaning'
    WHEN product_id BETWEEN 3005 AND 3008 THEN 'household-kitchen'
    WHEN product_id BETWEEN 3009 AND 3012 THEN 'household-toiletries'
    
    -- Beverages (4001-4012)
    WHEN product_id BETWEEN 4001 AND 4004 THEN 'beverages-juice'
    WHEN product_id BETWEEN 4005 AND 4008 THEN 'beverages-softdrinks'
    WHEN product_id BETWEEN 4009 AND 4012 THEN 'beverages-coffee'
    
    -- Pet (5001-5012)
    WHEN product_id BETWEEN 5001 AND 5004 THEN 'pet-dog'
    WHEN product_id BETWEEN 5005 AND 5008 THEN 'pet-cat'
    WHEN product_id BETWEEN 5009 AND 5012 THEN 'pet-other'
END;


SELECT product_id, product_name, category FROM products ORDER BY product_id;