Create Database: `guideway`

CREATE TABLE customer (
  id INT PRIMARY KEY AUTO_INCREMENT,
  fname VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  city VARCHAR(50) NOT NULL,
  phone VARCHAR(15) NOT NULL
);

INSERT INTO customer (fname, password, email, city, phone) VALUES
('admin', 'Adm123', 'admintms@gmail.com', 'Honnavar', '8971046276'),
('Ganesh', 'Gane1234', 'ganeshravinaik2001@gmail.com', 'Honnavar', '8971046276'),
('Aditya', 'Adi12389', 'adityag45@gmail.com', 'Manglore', '8574968283'),
('Kiran', 'AJkiran1', 'kiranaj56@gmail.com', 'Honnavar', '7586949199'),
('Prasad', 'Pra23444', 'prasad24@gmail.com', 'Honnavar', '7485961256'),
('Mahesh', 'Mahi1233', 'maheshmm@gmail.com', 'Kumta', '9978488656'),


CREATE TABLE hotels (
  hid INT PRIMARY KEY AUTO_INCREMENT,
  hname VARCHAR(100) NOT NULL,
  hphone VARCHAR(15) NOT NULL,
  hcity VARCHAR(50) NOT NULL
  hpickup_city VARCHAR(50) DEFAULT NULL;
);

INSERT INTO hotels (hname, hphone, hcity) VALUES
('Kathmandu Grand Hotel', '9801122334', 'Kathmandu'),
('Everest View Lodge', '9812345678', 'Kathmandu'),
('Sudurpaschim Retreat', '9856677889', 'Sudurpaschim'),
('Karnali Riverside Inn', '9865544332', 'Karnali'),
('Lumbini Peace Hotel', '9844112233', 'Lumbini'),
('Pokhara Lakeside Resort', '9811223344', 'Pokhara'),
('Mountain View Hotel', '9822334455', 'Pokhara');

CREATE TABLE guide (
  gid INT PRIMARY KEY AUTO_INCREMENT,
  gname VARCHAR(50) NOT NULL,
  gemail VARCHAR(100) NOT NULL,
  gphone VARCHAR(15) NOT NULL,
  gcity VARCHAR(50) NOT NULL
);

INSERT INTO guide (gname, gemail, gphone, gcity) VALUES
('Mahesh Thapa', 'mahesh.thapa@gmail.com', '9845123456', 'Kathmandu'),
('Sita Rana', 'sita.rana@gmail.com', '9845234567', 'Kathmandu'),
('Ramesh Koirala', 'ramesh.koirala@gmail.com', '9845345678', 'Sudurpaschim'),
('Anita Gurung', 'anita.gurung@gmail.com', '9845456789', 'Sudurpaschim'),
('Prakash Shrestha', 'prakash.shrestha@gmail.com', '9845567890', 'Karnali'),
('Bikash Rai', 'bikash.rai@gmail.com', '9845678901', 'Lumbini'),
('Maya Sharma', 'maya.sharma@gmail.com', '9845789012', 'Pokhara'),
('Suman Bhandari', 'suman.bhandari@gmail.com', '9845890123', 'Koshi'),
('Rita Tamang', 'rita.tamang@gmail.com', '9845901234', 'Gandaki'),
('Binod Yadav', 'binod.yadav@gmail.com', '9845012345', 'Chitwan'),
('Anil KC', 'anil.kc@gmail.com', '9845123098', 'Sagarmatha'),
('Nisha Thapa', 'nisha.thapa@gmail.com', '9845123099', 'Janaki'),
('Rajesh Lama', 'rajesh.lama@gmail.com', '9845123100', 'Pokhara'),
('Sabita Rai', 'sabita.rai@gmail.com', '9845123101', 'Gandaki');

CREATE TABLE places (
  pid INT PRIMARY KEY AUTO_INCREMENT,
  pname VARCHAR(100) NOT NULL,
  pcity VARCHAR(50) NOT NULL
);

INSERT INTO places (pname, pcity) VALUES
('Pashupatinath Temple', 'Kathmandu'),
('Badhi Malika', 'Sudurpaschim'),
('Rara Lake', 'Karnali'),
('Lumbini Garden', 'Lumbini'),
('Fewa Lake', 'Pokhara');

CREATE TABLE information (
  id INT PRIMARY KEY AUTO_INCREMENT,
  pname VARCHAR(100) NOT NULL,
  pdescription TEXT NOT NULL,
  pi_main VARCHAR(255) NOT NULL,
  pi1 VARCHAR(255) DEFAULT NULL,
  pi2 VARCHAR(255) DEFAULT NULL,
  pi3 VARCHAR(255) DEFAULT NULL,
);

CREATE TABLE login (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user VARCHAR(50) NOT NULL,
    pass VARCHAR(50) NOT NULL,
    date_time DATETIME NOT NULL
);

INSERT INTO login (user, pass, date_time) VALUES
('admin', 'ad123', '2026-02-22 10:00:00'),
('Ganesh', 'Gane1234', '2026-02-22 10:15:00'),
('Aditya', 'Adi12389', '2026-02-22 10:30:00'),
('Kiran', 'AJkiran1', '2026-02-22 10:45:00'),
('Prasad', 'Pra23444', '2026-02-22 11:00:00'),
('Mahesh', 'Mahi1233', '2026-02-22 11:15:00');

CREATE TABLE feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    feedbk TEXT NOT NULL
);

INSERT INTO feedback (name, email, feedbk) VALUES
('Ganesh', 'ganeshravinaik2001@gmail.com', 'Great website, very easy to use!'),
('Aditya', 'adityag45@gmail.com', 'I found the guide details very helpful.'),
('Kiran', 'kiranaj56@gmail.com', 'Booking hotels was very smooth.'),
('Prasad', 'prasad24@gmail.com', 'Could add more images of destinations.'),
('Mahesh', 'maheshmm@gmail.com', 'Loved the guides section, very informative.'),
('Nishchay', 'nishibhatt234@gmail.com', 'User interface is clean and simple.');