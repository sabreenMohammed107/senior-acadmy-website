<?php

/*
 * Curriculum of the Professional AWS Cloud Engineer diploma (course slug: aws-pro),
 * from "Cloud Engineer Diploma - AWS - Senior Academy 2026.pdf".
 *
 * stages:   each of the PDF's 20 lectures is a stage (its topics as the agenda, its lab as
 *           the Mentor Lab), then the final interview. Lectures 1 – 12 are the "Practitioner & Associate" phase, 13 – 20 the "Architect Professional" phase.
 *           No Hands-on Practice and no Case Study.
 * projects: the one final project (the capstone of lecture 20).
 */

$stage = fn (string $title, string $week, string $icon, array $lectures, ?string $lab, int $order) => [
    'title' => $title,
    'week_label' => $week,
    'icon' => $icon,
    'lectures' => $lectures,
    'hands_on' => null,
    'lab' => $lab,
    'case_study' => null,
    'is_exam' => false,
    'is_self_paced' => false,
    'sort_order' => $order,
];

return [
    'stages' => [
        $stage('Cloud Economics & Infrastructure', 'Practitioner & Associate · Lecture 1', 'cloud', [
            'Cloud evolution: IaaS, PaaS & SaaS',
            'The 6 Advantages of Cloud',
            'AWS Global Infrastructure: Regions, AZs, Local Zones & Edge Locations',
            'Security Baseline: The Shared Responsibility Model',
        ], 'Account Governance & Budgeting: root account hardening (MFA), IAM admin users and AWS Budgets with automated email alerts.', 1),

        $stage('The Core Building Blocks (Compute & Storage)', 'Practitioner & Associate · Lecture 2', 'layers', [
            'Compute: virtualization basics & EC2 instance families',
            'Introduction to Containerization (ECS / EKS)',
            'Storage Essentials: Object (S3), Block (EBS) & Network File Systems (EFS)',
            'Automation: Infrastructure as Code (IaC) via CloudFormation',
        ], 'Hybrid Storage & Web Deployment: deploying a Linux web server via User Data, configuring S3 for static hosting and mounting an EFS volume across multiple instances.', 2),

        $stage('Virtual Private Cloud (VPC) & Identity', 'Practitioner & Associate · Lecture 3', 'lock', [
            'Networking: CIDR notation & Subnetting (Public / Private)',
            'Route Tables, Internet Gateways (IGW) & NAT Gateways',
            'Identity (IAM): Policies (JSON structure), Roles vs. Users',
            'The Principle of Least Privilege',
        ], 'The Secure Perimeter: building a custom VPC from scratch and using IAM Roles to allow EC2 to S3 communication without hardcoded credentials.', 3),

        $stage('Elasticity & High Availability', 'Practitioner & Associate · Lecture 4', 'chart', [
            'Scaling: Vertical vs. Horizontal',
            'Auto Scaling Groups (ASG) lifecycle & dynamic scaling policies',
            'Load Balancing: Application (ALB) vs. Network Load Balancers (NLB)',
        ], 'Self-Healing Infrastructure: designing a fleet of instances that automatically scales and replaces unhealthy nodes based on traffic load.', 4),

        $stage('Advanced Data Storage & Management', 'Practitioner & Associate · Lecture 5', 'upload', [
            'S3 Deep Dive: storage classes (Intelligent-Tiering, Glacier)',
            'S3 Lifecycle policies & Versioning',
            'EBS Optimization: GP3 vs. IO2 performance characteristics',
            'EBS Snapshot management',
        ], 'Data Lifecycle Automation: implementing Cross-Region Replication (CRR) and automated transition of data to long-term archival storage.', 5),

        $stage('Database Strategies (SQL & NoSQL)', 'Practitioner & Associate · Lecture 6', 'layers', [
            'Relational (RDS): Multi-AZ for High Availability & Read Replicas for performance',
            'Aurora Global Database',
            'Non-Relational: DynamoDB architecture (Partition keys, TTL)',
            'DAX for in-memory acceleration',
        ], 'Database Resilience: deploying a Multi-AZ Aurora cluster and simulating a failover to observe application continuity.', 6),

        $stage('Edge Services & Global Traffic', 'Practitioner & Associate · Lecture 7', 'globe', [
            'DNS: Route 53 Routing Policies (Latency, Failover, Geoproximity)',
            'Content Delivery: CloudFront CDN caching',
            'WAF (Web Application Firewall) protection',
        ], 'Global Content Acceleration: setting up CloudFront for a website with Route 53 health checks to redirect traffic during regional outages.', 7),

        $stage('Serverless & Event-Driven Design', 'Practitioner & Associate · Lecture 8', 'pipeline', [
            'Compute: AWS Lambda execution environments & triggers',
            'Messaging: SQS (Decoupling), SNS (Pub/Sub) & EventBridge',
            'API Management: Amazon API Gateway',
        ], 'Serverless Microservices: an automated "Contact Us" workflow where API Gateway triggers Lambda, which sends a notification via SNS and logs to DynamoDB.', 8),

        $stage('Governance, Monitoring & Security', 'Practitioner & Associate · Lecture 9', 'shield', [
            'Visibility: CloudWatch (Logs, Metrics, Dashboards)',
            'CloudTrail (Audit)',
            'Compliance: AWS Config',
            'KMS (Key Management Service) for envelope encryption',
        ], 'Security Operations Center (SOC) Lite: building a dashboard to monitor unauthorized API calls and encrypting sensitive S3 data using CMKs.', 9),

        $stage('The Well-Architected Framework', 'Practitioner & Associate · Lecture 10', 'check', [
            'Strategic Design: deep dive into the 6 Pillars',
            'Operational Excellence, Security & Reliability',
            'Performance Efficiency, Cost Optimization & Sustainability',
        ], 'Architecture Audit: reviewing a "Legacy" cloud setup, identifying bottlenecks and redesigning it to meet Well-Architected standards.', 10),

        $stage('Migration & Hybrid Connectivity', 'Practitioner & Associate · Lecture 11', 'refresh', [
            'Tools: AWS DMS (Database Migration Service)',
            'Snowball Edge & DataSync',
            'Connectivity: Site-to-Site VPN vs. AWS Direct Connect',
        ], 'Live Migration: simulating an on-premise to cloud database migration using AWS DMS with minimal downtime.', 11),

        $stage('Certification Workshop', 'Practitioner & Associate · Lecture 12', 'award', [
            'Review of AWS Certified Cloud Practitioner & Solutions Architect – Associate exam patterns',
            'Practice questions',
            'Time management strategies',
        ], 'Architecture Audit: an exam-style review of a "Legacy" cloud setup, identifying bottlenecks and redesigning it to meet Well-Architected standards.', 12),

        $stage('Enterprise Governance & Multi-Account Strategy', 'Architect Professional · Lecture 13', 'building', [
            'Concepts: AWS Organizations & Organizational Units (OUs)',
            'Service Control Policies (SCPs)',
            'Landing Zones: AWS Control Tower & centralized logging',
        ], 'Organizational Guardrails: setting up a multi-account structure and applying SCPs to restrict specific AWS regions and high-cost services.', 13),

        $stage('Advanced Networking & Private Connectivity', 'Architect Professional · Lecture 14', 'branch', [
            'Interconnectivity: Transit Gateway (TGW) for hub-and-spoke models',
            'Security: VPC Endpoints (Interface vs. Gateway)',
            'PrivateLink',
        ], 'The Enterprise Hub: connecting multiple VPCs across different accounts using a Transit Gateway and establishing private access to S3.', 14),

        $stage('Mass Migration & Application Modernization', 'Architect Professional · Lecture 15', 'upload', [
            'Strategy: The 7 Rs of Migration (Rehost, Replatform, Refactor, etc.)',
            'Modernization: AWS Application Migration Service (MGN)',
            'App2Container',
        ], 'Large Scale Rehosting: executing a coordinated migration of multiple servers from a simulated on-premise environment to AWS.', 15),

        $stage('Business Continuity & Disaster Recovery (DR)', 'Architect Professional · Lecture 16', 'clock', [
            'DR Patterns: Backup & Restore, Pilot Light',
            'Warm Standby & Multi-Site Active-Active',
            'RTO / RPO: defining and meeting recovery objectives',
        ], 'Regional Failover: configuring a "Warm Standby" architecture across two regions and testing a 1-click recovery.', 16),

        $stage('Infrastructure as Code (IaC) at Scale', 'Architect Professional · Lecture 17', 'terminal', [
            'Advanced IaC: CloudFormation StackSets for multi-account deployment',
            'AWS CDK (Cloud Development Kit)',
            'Operations: Systems Manager (SSM) for patch management & automation',
        ], 'Global Stack Deployment: using StackSets to deploy a standardized security baseline across three different AWS accounts simultaneously.', 17),

        $stage('Advanced Security & Cost Intelligence', 'Architect Professional · Lecture 18', 'search', [
            'Threat Detection: GuardDuty & Security Hub',
            'Amazon Macie (Data Privacy)',
            'Cost Management: AWS Cost Explorer & Cost & Usage Reports (CUR)',
        ], 'Automated Incident Response: creating a Lambda function that automatically isolates an EC2 instance if GuardDuty detects a brute-force attack.', 18),

        $stage('Training Day: Solutions Architect Professional', 'Architect Professional · Lecture 19', 'book', [
            'Breaking down AWS Certified Solutions Architect – Professional "Wall of Text" questions',
            'Multi-tier logic',
            'Enterprise scenarios',
        ], null, 19),

        $stage('Capstone Workshop: "The Global Enterprise Transformation"', 'Architect Professional · Lecture 20', 'rocket', [
            'Module: Practical Synthesis',
            'Phase 1 (Design): a complete architecture diagram with Multi-Region VPCs, Transit Gateway & RDS Aurora Global',
            'Phase 2 (Implementation): deploying the core network using CloudFormation',
            'Phase 3 (Security): SCPs to prevent "Shadow IT" & WAF against web attacks',
            'Phase 4 (Testing): simulating a Region failure and observing the failover behavior',
            'Final Delivery: a presentation of the solution\'s cost, security & scalability features',
        ], null, 20),

        $stage('Final One-to-One Interview', 'Final Interview', 'users', [
            'Introduction & Technical Overview',
            'AWS Architecture & System Design Discussion',
            'Live Troubleshooting Scenarios',
            'Direct Feedback & Assessment',
        ], null, 21),
    ],

    'projects' => [
        [
            'title' => 'The Global Enterprise Transformation',
            'type' => 'Final Project',
            'icon' => 'globe',
            'description' => 'شركة retail عندها data center قديم on-premise ومحتاجة تنتقل لـ AWS عالميًا: 99.99% availability، التزام كامل بـ PCI-DSS، و multi-account لـ Dev / Test / Prod. بتصمم الـ architecture (Multi-Region VPCs و Transit Gateway و Aurora Global)، تبني الشبكة بـ CloudFormation، تأمّنها بـ SCPs و WAF، تختبر سقوط Region كامل، وتعرض التكلفة والأمان وقابلية التوسع.',
            'tools' => ['VPC', 'Transit Gateway', 'Aurora Global', 'CloudFormation', 'SCPs', 'WAF', 'Route 53'],
            'sort_order' => 1,
        ],
    ],
];
