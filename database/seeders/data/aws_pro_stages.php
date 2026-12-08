<?php

/*
 * The 10 stages of the Professional AWS Cloud Engineer diploma (course slug: aws-pro),
 * from "Cloud Engineer Diploma - AWS - Senior Academy 2026.pdf".
 *
 * The PDF's roadmap names the 10 stages; its 20 lectures (each with a lab) are placed in
 * them in order, so Phase 1 (lectures 1 – 12) is stages 1 – 7 and Phase 2 (13 – 20) is 8 – 10.
 *   lectures  → each lecture's title, then its topics
 *   hands_on  → the lab of each lecture
 *   case_study → the capstone scenario (lecture 20)
 * The PDF names no mentor labs, exams, interviews or recorded parts of its own, so those stay empty.
 */

return [
    [
        'title' => 'Cloud Essentials & Foundations',
        'week_label' => 'Phase 1 · Lecture 1',
        'icon' => 'cloud',
        'lectures' => [
            'Lecture 1: Cloud Economics & Infrastructure',
            'Cloud evolution: IaaS, PaaS & SaaS',
            'The 6 Advantages of Cloud',
            'AWS Global Infrastructure: Regions, AZs, Local Zones & Edge Locations',
            'Security Baseline: The Shared Responsibility Model',
        ],
        'hands_on' => [
            'Lab 1 · Account Governance & Budgeting: root account hardening (MFA), IAM admin users and AWS Budgets with automated email alerts',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 1,
    ],
    [
        'title' => 'Core Infrastructure (Compute & Storage)',
        'week_label' => 'Phase 1 · Lecture 2',
        'icon' => 'layers',
        'lectures' => [
            'Lecture 2: The Core Building Blocks (Compute & Storage)',
            'Compute: virtualization basics & EC2 instance families',
            'Introduction to Containerization (ECS / EKS)',
            'Storage Essentials: Object (S3), Block (EBS) & Network File Systems (EFS)',
            'Automation: Infrastructure as Code (IaC) via CloudFormation',
        ],
        'hands_on' => [
            'Lab 2 · Hybrid Storage & Web Deployment: a Linux web server via User Data, S3 static hosting and an EFS volume mounted across multiple instances',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 2,
    ],
    [
        'title' => 'Networking & Identity Management',
        'week_label' => 'Phase 1 · Lecture 3',
        'icon' => 'lock',
        'lectures' => [
            'Lecture 3: Virtual Private Cloud (VPC) & Identity',
            'Networking: CIDR notation & Subnetting (Public / Private)',
            'Route Tables, Internet Gateways (IGW) & NAT Gateways',
            'Identity (IAM): Policies (JSON structure), Roles vs. Users',
            'The Principle of Least Privilege',
        ],
        'hands_on' => [
            'Lab 3 · The Secure Perimeter: a custom VPC built from scratch, with IAM Roles letting EC2 talk to S3 without hardcoded credentials',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 3,
    ],
    [
        'title' => 'High Availability & Scaling',
        'week_label' => 'Phase 1 · Lecture 4',
        'icon' => 'chart',
        'lectures' => [
            'Lecture 4: Elasticity & High Availability',
            'Scaling: Vertical vs. Horizontal',
            'Auto Scaling Groups (ASG) lifecycle & dynamic scaling policies',
            'Load Balancing: Application (ALB) vs. Network Load Balancers (NLB)',
        ],
        'hands_on' => [
            'Lab 4 · Self-Healing Infrastructure: a fleet of instances that scales automatically and replaces unhealthy nodes based on traffic load',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 4,
    ],
    [
        'title' => 'Database Mastery & Global Content Delivery',
        'week_label' => 'Phase 1 · Lectures 5 – 7',
        'icon' => 'globe',
        'lectures' => [
            'Lecture 5: Advanced Data Storage & Management',
            'S3 Deep Dive: storage classes (Intelligent-Tiering, Glacier), Lifecycle policies & Versioning',
            'EBS Optimization: GP3 vs. IO2 performance & Snapshot management',
            'Lecture 6: Database Strategies (SQL & NoSQL)',
            'Relational (RDS): Multi-AZ for High Availability & Read Replicas for performance',
            'Aurora Global Database',
            'Non-Relational: DynamoDB architecture (Partition keys, TTL) & DAX in-memory acceleration',
            'Lecture 7: Edge Services & Global Traffic',
            'DNS: Route 53 Routing Policies (Latency, Failover, Geoproximity)',
            'Content Delivery: CloudFront CDN caching & WAF (Web Application Firewall) protection',
        ],
        'hands_on' => [
            'Lab 5 · Data Lifecycle Automation: Cross-Region Replication (CRR) and automated transition of data to long-term archival storage',
            'Lab 6 · Database Resilience: a Multi-AZ Aurora cluster and a simulated failover to observe application continuity',
            'Lab 7 · Global Content Acceleration: CloudFront for a website with Route 53 health checks that redirect traffic during regional outages',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 5,
    ],
    [
        'title' => 'Serverless & Application Integration',
        'week_label' => 'Phase 1 · Lecture 8',
        'icon' => 'pipeline',
        'lectures' => [
            'Lecture 8: Serverless & Event-Driven Design',
            'Compute: AWS Lambda execution environments & triggers',
            'Messaging: SQS (Decoupling), SNS (Pub/Sub) & EventBridge',
            'API Management: Amazon API Gateway',
        ],
        'hands_on' => [
            'Lab 8 · Serverless Microservices: an automated "Contact Us" workflow where API Gateway triggers Lambda, which sends a notification via SNS and logs to DynamoDB',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 6,
    ],
    [
        'title' => 'Governance & Security Operations',
        'week_label' => 'Phase 1 · Lectures 9 – 12',
        'icon' => 'shield',
        'lectures' => [
            'Lecture 9: Governance, Monitoring & Security',
            'Visibility: CloudWatch (Logs, Metrics, Dashboards) & CloudTrail (Audit)',
            'Compliance: AWS Config & KMS (Key Management Service) for envelope encryption',
            'Lecture 10: The Well-Architected Framework',
            'The 6 Pillars: Operational Excellence, Security, Reliability, Performance Efficiency, Cost Optimization & Sustainability',
            'Lecture 11: Migration & Hybrid Connectivity',
            'Tools: AWS DMS (Database Migration Service), Snowball Edge & DataSync',
            'Connectivity: Site-to-Site VPN vs. AWS Direct Connect',
            'Lecture 12: Certification Workshop',
            'AWS Certified Cloud Practitioner & Solutions Architect – Associate: exam patterns, practice questions & time management strategies',
        ],
        'hands_on' => [
            'Lab 9 · Security Operations Center (SOC) Lite: a dashboard that monitors unauthorized API calls, and sensitive S3 data encrypted with CMKs',
            'Lab 10 · Architecture Audit: reviewing a "Legacy" cloud setup, finding its bottlenecks and redesigning it to meet Well-Architected standards',
            'Lab 11 · Live Migration: simulating an on-premise to cloud database migration using AWS DMS with minimal downtime',
            'Lab 12 · Architecture Audit: an exam-style review of a "Legacy" cloud setup against Well-Architected standards',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 7,
    ],
    [
        'title' => 'Enterprise Governance & Advanced Networking',
        'week_label' => 'Phase 2 · Lectures 13 – 14',
        'icon' => 'building',
        'lectures' => [
            'Lecture 13: Enterprise Governance & Multi-Account Strategy',
            'Concepts: AWS Organizations, Organizational Units (OUs) & Service Control Policies (SCPs)',
            'Landing Zones: AWS Control Tower & centralized logging',
            'Lecture 14: Advanced Networking & Private Connectivity',
            'Interconnectivity: Transit Gateway (TGW) for hub-and-spoke models',
            'Security: VPC Endpoints (Interface vs. Gateway) & PrivateLink',
        ],
        'hands_on' => [
            'Lab 13 · Organizational Guardrails: a multi-account structure with SCPs that restrict specific AWS regions and high-cost services',
            'Lab 14 · The Enterprise Hub: connecting multiple VPCs across different accounts with a Transit Gateway and private access to S3',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 8,
    ],
    [
        'title' => 'Migration, Automation & Business Continuity',
        'week_label' => 'Phase 2 · Lectures 15 – 17',
        'icon' => 'refresh',
        'lectures' => [
            'Lecture 15: Mass Migration & Application Modernization',
            'Strategy: The 7 Rs of Migration (Rehost, Replatform, Refactor, etc.)',
            'Modernization: AWS Application Migration Service (MGN) & App2Container',
            'Lecture 16: Business Continuity & Disaster Recovery (DR)',
            'DR Patterns: Backup & Restore, Pilot Light, Warm Standby & Multi-Site Active-Active',
            'RTO / RPO: defining and meeting recovery objectives',
            'Lecture 17: Infrastructure as Code (IaC) at Scale',
            'Advanced IaC: CloudFormation StackSets for multi-account deployment & AWS CDK (Cloud Development Kit)',
            'Operations: Systems Manager (SSM) for patch management & automation',
        ],
        'hands_on' => [
            'Lab 15 · Large Scale Rehosting: a coordinated migration of multiple servers from a simulated on-premise environment to AWS',
            'Lab 16 · Regional Failover: a "Warm Standby" architecture across two regions and a tested 1-click recovery',
            'Lab 17 · Global Stack Deployment: StackSets deploying a standardized security baseline across three AWS accounts simultaneously',
        ],
        'lab' => null,
        'case_study' => null,
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 9,
    ],
    [
        'title' => 'Professional Security & Capstone Synthesis',
        'week_label' => 'Phase 2 · Lectures 18 – 20',
        'icon' => 'rocket',
        'lectures' => [
            'Lecture 18: Advanced Security & Cost Intelligence',
            'Threat Detection: GuardDuty, Security Hub & Amazon Macie (Data Privacy)',
            'Cost Management: AWS Cost Explorer & Cost & Usage Reports (CUR)',
            'Lecture 19: Training Day: Solutions Architect Professional',
            'Breaking down AWS Certified Solutions Architect – Professional "Wall of Text" questions, multi-tier logic & enterprise scenarios',
            'Lecture 20: Capstone Workshop: "The Global Enterprise Transformation"',
        ],
        'hands_on' => [
            'Lab 18 · Automated Incident Response: a Lambda function that isolates an EC2 instance automatically when GuardDuty detects a brute-force attack',
        ],
        'lab' => null,
        'case_study' => 'The Global Enterprise Transformation: a retail company with a legacy on-premise data center migrates to AWS globally, with 99.99% availability, strict PCI-DSS compliance and a multi-account structure for Dev / Test / Prod. '
            .'Phase 1 (Design): a full architecture diagram with Multi-Region VPCs, Transit Gateway and RDS Aurora Global. '
            .'Phase 2 (Implementation): deploying the core network with CloudFormation. '
            .'Phase 3 (Security): SCPs to prevent "Shadow IT" and WAF against web attacks. '
            .'Phase 4 (Testing): simulating a Region failure and observing the failover. '
            .'Final Delivery: a presentation of the solution\'s cost, security and scalability.',
        'is_exam' => false,
        'is_self_paced' => false,
        'sort_order' => 10,
    ],
];
