# EC2 ↔ RDS Secure Integration (Private DB Architecture)

## 📌 Project Overview
This project demonstrates secure communication between an EC2 instance and a private Amazon RDS MySQL database inside the same VPC.

The RDS database is NOT publicly accessible and is secured using Security Groups.

This reflects real-world production architecture used in SaaS and cloud-native applications.

---

## 🏗 Architecture

User Browser
     ↓
    EC2 (Public)
     ↓
Private VPC Network (Port 3306)
     ↓
RDS MySQL (Private - No Public Access)

---

## 🔐 Security Model

- RDS Public Access: ❌ Disabled
- Access allowed only via:
  - EC2 Security Group → RDS Security Group
- No internet access to database

This ensures:
- Zero public DB exposure
- VPC-level isolation
- Production-grade security

---

## 🧰 Tech Stack

- Amazon EC2 (Ubuntu)
- Amazon RDS (MySQL)
- Nginx + PHP
- MySQL Client
- VPC Security Groups

---

## 🚀 Features Implemented

- Private RDS deployment
- EC2 to RDS secure connection
- MySQL table creation and testing
- PHP app connecting to RDS
- Data retrieval from RDS

---

## 🧪 Validation Steps

✔ Connected to RDS from EC2  
✔ Created database and tables  
✔ Inserted test data  
✔ Verified private connectivity  

---

## 📂 Project Structure
rds-ec2-integration-project/
│
├── README.md
├── architecture/
│ └── diagram.txt
├── commands/
│ ├── rds-setup.md
│ ├── ec2-setup.md
│ └── mysql-test.md
└── app/

---

## 🎯 Learning Outcomes

- VPC-based database security
- Security group chaining
- Private cloud networking
- Real-world cloud architecture patterns

---

## 💼 Resume Impact

This project demonstrates the ability to design secure, production-grade cloud architectures using AWS networking and managed database services.
