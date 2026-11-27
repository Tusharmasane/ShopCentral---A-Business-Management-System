CREATE TABLE `categories` (
  `categories_id` int(11) NOT NULL,
  `categories_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `categories`
  ADD PRIMARY KEY (`categories_id`);

ALTER TABLE `categories`
  MODIFY `categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;



CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_mobile` varchar(255),
  `customer_email` varchar(255),
  `customer_address` varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


CREATE TABLE `unit` (
  `unit_id` int(11) NOT NULL,
  `unit_name` varchar(255) NOT NULL,
  `unit_short` varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `unit`
  ADD PRIMARY KEY (`unit_id`);

ALTER TABLE `unit`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

INSERT INTO `unit` (`unit_name`, `unit_short`) VALUES
('None','None'),
('Bags','Bag'),
('Bottles','btl'),
('Box','Box'),
('Bundles','Bdl'),
('Cans','Can'),
('Cartons','Ctn'),
('Dozens','Dzn'),
('Grammes','Gm'),
('Kilograms','Kg'),
('Litre','Ltr'),
('Meters','Mtr'),
('Mililitre','Ml'),
('Numbers','Nos'),
('Packs','Pac'),
('Pairs','Prs'),
('Pieces','Pcs'),
('Quintal','Qtl'),
('Rolls','Rol'),
('Square Feet','Sqf'),
('Square Meters','Sq,'),
('Tablets','Tbs');


CREATE TABLE `gst` (
  `gst_id` int(11) NOT NULL,
  `gst_name` varchar(255) NOT NULL,
  `gst_per` varchar(255),
  `gst_type` int(11)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `gst`
  ADD PRIMARY KEY (`gst_id`);

ALTER TABLE `gst`
  MODIFY `gst_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

INSERT INTO `gst` (`gst_name`, `gst_per`,`gst_type`) VALUES
('None','None',0),
('IGST @0%','0',1),
('GST @0%','0',2),
('IGST @0.25%','0.25',1),
('GST @0.25%','0.25',2),
('IGST @3%','3',1),
('GST @3%','3',2),
('IGST @5%','5',1),
('GST @5%','5',2),
('IGST @12%','12',1),
('GST @12%','12',2),
('IGST @18%','18',1),
('GST @18%','18',2),
('IGST @28%','28',1),
('GST @28%','28',2);



CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `categories_id` int(11),
  `product_HSN` varchar(255),
  `product_code` varchar(255),
  `unit_id` int(11),
  `product_saleprice` varchar(255),
  `product_purchaseprice` varchar(255),
  `gst_id` int(11)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `product`
ADD `product_actualPrice` varchar(255);

ALTER TABLE `product`
ADD `product_gstPer` varchar(255);

ALTER TABLE `product`
ADD `product_gstAmt` varchar(255);

ALTER TABLE `product`
ADD `product_sgst` varchar(255);

ALTER TABLE `product`
ADD `product_cgst` varchar(255);

ALTER TABLE `product`
ADD `product_igst` varchar(255);




CREATE TABLE `invoice` (
  `invoice_id` int(11) NOT NULL,
  `invoice_date` DATE NOT NULL,
  `customer_id` int(11),
  `totalQnty` varchar(255),
  `subtotal` varchar(255),
  `SGST` varchar(255),
  `CGST` varchar(255),
  `discount_per` varchar(255),
  `discount_amt` varchar(255),
  `grand_total` varchar(255),
  `AmtWords` varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoice_id`);

ALTER TABLE `invoice`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;





CREATE TABLE `invoice_items` (
  `invoice_items_id` int(11) NOT NULL,
  `invoice_id` int(11),
  `product_id` int(11),
  `product_code` varchar(255),
  `product_name` varchar(255),
  `product_qnty` varchar(255),
  `product_price` varchar(255),
  `product_unit` varchar(255),
  `product_gstPer` varchar(255),
  `product_gstAmt` varchar(255),
  `product_Amt` varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`invoice_items_id`);

ALTER TABLE `invoice_items`
  MODIFY `invoice_items_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `users` (`user_id`, `username`, `password`, `email`) VALUES
(1, 'admin', 'aa7f019c326413d5b8bcad4314228bcd33ef557f5d81c7cc977f7728156f4357', 'admin@gmail.com');