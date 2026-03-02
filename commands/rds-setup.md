# RDS Setup Commands / Steps

1. Create MySQL RDS (Free Tier)
2. Disable public access
3. Create security group: rds-sg
4. Allow inbound:
   - Type: MySQL (3306)
   - Source: EC2 Security Group

Copy endpoint after creation.
