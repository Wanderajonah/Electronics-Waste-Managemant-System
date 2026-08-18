INSERT INTO users(name,email,phone,password,role,status) VALUES
('System Administrator','admin@ewms.test','0700000001','$2y$12$qvJNEc42DFCaA.FcB4cUuuCziV6IUrIZGJXT5rpC1hemKyoqdZVH2','admin','active'),
('Green Cycle Ltd','recycler@ewms.test','0700000002','$2y$12$qvJNEc42DFCaA.FcB4cUuuCziV6IUrIZGJXT5rpC1hemKyoqdZVH2','recycler','active'),
('David Collector','driver@ewms.test','0700000003','$2y$12$qvJNEc42DFCaA.FcB4cUuuCziV6IUrIZGJXT5rpC1hemKyoqdZVH2','driver','active'),
('Jane Citizen','jane@ewms.test','0700000004','$2y$12$qvJNEc42DFCaA.FcB4cUuuCziV6IUrIZGJXT5rpC1hemKyoqdZVH2','citizen','active');
INSERT INTO drivers(user_id,name,phone,status,vehicle) VALUES(3,'David Collector','0700000003','available','UGA 123E - Electric Van');
INSERT INTO recyclers(user_id,company_name,email,phone,location,status) VALUES(2,'Green Cycle Ltd','recycler@ewms.test','0700000002','Kampala Industrial Area','active');
INSERT INTO pickup_requests(user_id,device_type,description,quantity,pickup_address,pickup_date,status,assigned_driver) VALUES(4,'Laptop','Old university laptops',3,'Makerere University, Kampala',CURDATE(),'approved',1),(4,'Mobile Phones','Damaged phones',12,'Kyambogo University, Kampala',CURDATE(),'assigned',1);
INSERT INTO collections(pickup_id,driver_id,recycler_id,confirmation_status,notes) VALUES(2,1,1,'pending','Delivery scheduled for today.');
INSERT INTO notifications(recipient,title,message) VALUES(1,'Pickup approved','Pickup #1 has been approved.'),(2,'Incoming delivery','Pickup #2 is on its way to your facility.');
