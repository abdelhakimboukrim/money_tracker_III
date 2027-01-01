-- Active: 1797939810771@@127.0.0.1@3307
DROP DATABASE if EXISTS money_manager_III; 
CREATE DATABASE money_manager_III;
use money_manager_III ;


CREATE TABLE users (
    id int PRIMARY KEY auto_increment,
    firstName varchar(50) not NULL, 
    lastName  varchar(50) not NULL
);


alter Table users  

    add COLUMN email varchar(100) UNIQUE not null,
    add column password_hash varchar(100) not NULL
    

;



create Table categories (
    id int PRIMARY key AUTO_INCREMENT,
    name int ,
    about varchar(100),
    createdBy int not null 


);



ALTER table categories

    add constraint Foreign Key (createdBy) REFERENCES users(id),
    MODIFY name varchar(50) NOT NULL  ,
    add constraint double_unique UNIQUE(name,createdBy)
;

 

create table transactions (
    id int PRIMARY key AUTO_INCREMENT,
    description varchar(100),
    date date not null ,
    amount int not null check(amount>0),
    type varchar(50) not null CHECK (type IN ('income', 'expense')),
    madeBy int not null  ,
    categoryId int not null,
    
    FOREIGN key(categoryId) REFERENCES categories(id),
    FOREIGN key(madeBy) REFERENCES users(id)
    
);



insert into users (`firstName`,lastName,email,password_hash)  VALUES
('demo','dema', 'demo@gmail.com','demopass');



INSERT into categories (name,about,`createdBy`) VALUES
('Food', 'Groceries, restaurants and coffee',1),
('Transport', 'Fuel, taxi, bus and tram',1),
('Housing', 'Rent, water, electricity and internet',1),
('Health', 'Doctor, pharmacy and health insurance',1),
('Salary', 'Monthly salary ',1),
('Side Husles', 'Money from other saurces ',1),
('Savings', 'Money set aside',1); 




insert into transactions (Amount , Description, type, Date ,categoryId,madeBy )
VALUES

(8000.00, 'Monthly salary September',      'income',  '2026-09-01', 5,1),
(3000.00, 'Monthly rent',                 'expense', '2026-09-02', 3,1),
(450.00,  'Groceries at the market',      'expense', '2026-09-05', 1,1),
(400.00,  'Fuel',                         'expense', '2026-09-08', 2,1),
(15.00,   'Coffee with friends',          'expense', '2026-09-12', 1,1),
(1200.00, 'Freelance website project',     'income',  '2026-09-18', 6,1),
(220.00,  'Electricity and water bill',   'expense', '2026-09-20', 3,1),
(120.00,  'Pharmacy',                     'expense', '2026-09-24', 4,1),


(8000.00, 'Monthly salary October',        'income',  '2026-10-01', 5,1),
(3000.00, 'Monthly rent',                 'expense', '2026-10-02', 3,1),
(380.00,  'Groceries at the supermarket', 'expense', '2026-10-06', 1,1),
(60.00,   'Taxi to the train station',    'expense', '2026-10-06', 2,1),
(350.00,  'Doctor appointment',           'expense', '2026-10-13', 4,1),
(300.00,  'Internet subscription',        'expense', '2026-10-15', 3,1),
(850.00,  'Freelance logo design',         'income',  '2026-10-22', 6,1),
(85.00,   'Lunch at a restaurant',        'expense', '2026-10-25', 1,1),
(410.00,  'Fuel',                         'expense', '2026-10-28', 2,1),


(8000.00, 'Monthly salary November',       'income',  '2026-11-01', 5,1),
(3000.00, 'Monthly rent',                 'expense', '2026-11-02', 3,1),
(520.00,  'Groceries for the month',      'expense', '2026-11-04', 1,1),
(18.00,   'Coffee',                       'expense', '2026-11-07', 1,1),
(200.00,  'Monthly bus pass',             'expense', '2026-11-10', 2,1),
(1500.00, 'Freelance mobile app work',     'income',  '2026-11-14', 6,1),
(240.00,  'Electricity and water bill',   'expense', '2026-11-19', 3,1),
(95.00,   'Pharmacy',                     'expense', '2026-11-23', 4,1),
(420.00,  'Fuel',                         'expense', '2026-11-27', 2,1),
(3400.00, 'Annual health insurance',      'expense', '2026-11-29', 4,1),


(8000.00, 'Monthly salary December',    'income',  '2026-12-01', 5,1),
(3000.00, 'Monthly rent',     'expense', '2026-12-02', 3,1),
(410.00,  'Groceries at the market',      'expense', '2026-12-04', 1,1),
(45.00,   'Taxi',   'expense', '2026-12-06', 2,1),
(600.00,  'Freelance translation job',     'income',  '2026-12-09', 6,1),
(300.00,  'Internet subscription',     'expense', '2026-12-10', 3,1),
(130.00,  'Dinner with family',      'expense', '2026-12-12', 1,1),
(200.00,  'Monthly bus pass',    'expense', '2026-12-13', 2,1),
(180.00,  'Dentist visit',      'expense', '2026-12-14', 4,1);






