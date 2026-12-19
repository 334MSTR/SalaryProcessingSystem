<?php

//initialize and create database
 
//connection variables
$Server = "localhost";
$port = 3307;
$username = "root";
$password = "";
$database = "";

//connect to Mariadb
$conn = mysqli_connect($Server, $username, $password, $database, $port);

//check connection
if(!$conn){
    echo "Connection not successful";
}

//create db
$sql = "CREATE DATABASE IF NOT EXISTS salarysystemdb";
mysqli_select_db($conn, "salarysystemdb");


//create the tables

//EMPLOYEE TABLE
$sql = "CREATE TABLE IF NOT EXISTS employeetb(
   employeeID INT AUTO_INCREMENT,
   firstName VARCHAR(20) NOT NULL,
   lastName VARCHAR(20) NOT NULL,
   phoneNumber VARCHAR(20),
   department VARCHAR(100) NOT NULL,
   basicSalary DECIMAL(10,2) NOT NULL,
   dateHired DATE NOT NULL,

    PRIMARY KEY(employeeID)
)";
mysqli_query($conn, $sql); 

//PAYROLL
$sql = "CREATE TABLE IF NOT EXISTS payrolltb(
    payrollID INT AUTO_INCREMENT PRIMARY KEY,
    employeeID INT NOT NULL,
    payPeriod DATE NOT NULL,
    basicSalary DECIMAL(10,2) NOT NULL,
    allowances DECIMAL(10,2) DEFAULT 0.00,
    grossSalary DECIMAL(10,2) NOT NULL,
    totalDeductions DECIMAL(10,2) DEFAULT 0.00,
    netSalary DECIMAL(10,2),

    FOREIGN KEY(employeeID)
    REFERENCES employeetb(employeeID)
    ON DELETE RESTRICT

)";
mysqli_query($conn, $sql);

//DEDUCTION
$sql = "CREATE TABLE IF NOT EXISTS deductiontb(
    deductionID INT AUTO_INCREMENT PRIMARY KEY,
    deductionName VARCHAR(100) NOT NULL,
    deductionRate DECIMAL(10,2) DEFAULT 0.00
)";
mysqli_query($conn, $sql);

//PAYROLL DEDUCTIONS
$sql = "CREATE TABLE IF NOT EXISTS payrolldeductionstb(
    ID INT AUTO_INCREMENT PRIMARY KEY,
    payrollID INT NOT NULL,
    deductionID INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,

    FOREIGN KEY(payrollID)
    REFERENCES payrolltb(payrollID)
    ON DELETE CASCADE,

    FOREIGN KEY(deductionID)
    REFERENCES deductiontb(deductionID)
    ON DELETE RESTRICT
)";
mysqli_query($conn, $sql);

mysqli_close($conn);
?>