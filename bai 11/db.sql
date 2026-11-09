-- câu lệnh tạo database 
-- create database + ten database

create database if not exists netflix;

-- nguoi_dung
    id int;--key
    ten_dang_nhap varchar(50) ;
    mat_khau varchar(30);
    email varchar(50);
    so_dien_thoai varchar(10);

-- phim
    id int;--key
    ten_phim varchar(100);
    thoi_luong int;
    nam int;
    gioi_thieu varchar(500);
    
    
-- dao_dien

-- the_loai

-- dien_vien

-- quoc_gia

use netflix;