# EC2 Setup

## Install Dependencies
sudo apt update
sudo apt install mysql-client nginx php php-mysql -y

## Connect to RDS
mysql -h <RDS-ENDPOINT> -u admin -p
