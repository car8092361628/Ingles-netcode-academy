# SPECIALIZED MODULE: CLOUD COMPUTING ENGLISH
## Netcode Academy | Tech English Track | B1-C1

---

## MODULE OVERVIEW

**Target Audience**: Cloud engineers, DevOps, architects, cloud administrators
**Prerequisites**: B1 level English minimum
**Duration**: 8 weeks (40 hours)
**Certifications Supported**: AWS SAA, AWS SAP, AZ-900, AZ-104, GCP-ACE

---

## UNIT 1: CLOUD FUNDAMENTALS IN ENGLISH

### 1.1 Cloud Service Models — Complete English Reference

**Explaining IaaS, PaaS, SaaS**:
```
"Let me explain the three fundamental cloud service models 
using a simple analogy: pizza.

With Infrastructure as a Service — IaaS — you rent 
the kitchen. You have virtual machines, storage, and 
networking. You bring your own operating system, 
middleware, runtime, and applications.
It's the most flexible model but requires the most management.
Example: AWS EC2, Azure Virtual Machines, GCP Compute Engine.

With Platform as a Service — PaaS — the kitchen is set up 
for you. You bring your code and data; the provider 
manages everything else: OS, runtime, middleware.
This model accelerates development but reduces control.
Example: AWS Elastic Beanstalk, Azure App Service, Heroku.

With Software as a Service — SaaS — you order the pizza 
delivered. You simply use the application — the provider 
manages everything from infrastructure to the application layer.
You configure it, but you don't manage it.
Example: Microsoft 365, Salesforce, Zoom.

The choice between these models involves trade-offs 
between control and convenience. As you move from 
IaaS to SaaS, you gain convenience but lose control.
The right model depends on your team's capabilities,
your timeline, and your regulatory requirements."
```

### 1.2 AWS Core Services — English Vocabulary and Explanations

**EC2 (Elastic Compute Cloud)**:
```
EXPLAINING EC2 TO A CLIENT:
"Amazon EC2 provides scalable computing capacity in the cloud.
Think of it as renting virtual computers — called instances —
on demand. 

When you launch an EC2 instance, you choose:
- Instance type: determines CPU, memory, storage, and networking.
  For example, a t3.medium provides 2 vCPUs and 4 GB of RAM.
  A c5.4xlarge provides 16 vCPUs and 32 GB — better for 
  compute-intensive workloads.

- Amazon Machine Image (AMI): the operating system template.
  You can choose Amazon Linux, Ubuntu, Windows Server,
  or your own custom image.

- Storage: EBS volumes attached to the instance,
  similar to a hard drive. EBS persists independently 
  of the instance lifecycle.

- Networking: which VPC and subnet, security groups 
  (virtual firewall), and whether to assign a public IP.

EC2 offers multiple pricing models:
On-Demand: pay by the hour or second, no commitment.
Reserved Instances: commit to 1-3 years for up to 72% savings.
Spot Instances: bid on unused capacity — up to 90% savings 
  but can be interrupted.
Savings Plans: flexible commitment with significant savings."

KEY EC2 TERMS:
- instance — virtual server
- AMI (Amazon Machine Image) — template for launching instances
- instance type — defines hardware characteristics
- vCPU — virtual central processing unit
- EBS (Elastic Block Store) — persistent block storage
- security group — stateful firewall for instances
- key pair — SSH access credentials
- Elastic IP — static public IP address
- placement group — controls instance placement
- Auto Scaling Group — automatically adjusts instance count
- load balancer — distributes traffic across instances
- IAM role — permissions assigned to an EC2 instance
```

**S3 (Simple Storage Service)**:
```
EXPLAINING S3:
"Amazon S3 is object storage — you store any type of data 
as objects in containers called buckets. Unlike a file system,
S3 doesn't have directories — it has a flat namespace,
though you can use prefixes to simulate folder structures.

S3 provides virtually unlimited storage. Objects can be 
up to 5 terabytes. Each object has a unique key within its bucket.
You access objects via a URL or API — not through file system operations.

Storage classes allow you to optimise costs:
- S3 Standard: frequently accessed data, high availability
- S3 Standard-IA: infrequently accessed, lower cost, retrieval fee
- S3 Glacier: archival storage, hours to retrieve, very low cost
- S3 Intelligent-Tiering: automatically moves objects between tiers

Key features:
Versioning: keep multiple versions of objects, enabling rollback.
Lifecycle policies: automatically transition or expire objects.
Replication: replicate objects across regions for DR.
Encryption: server-side and client-side encryption.
Access control: bucket policies, ACLs, and IAM policies.
Event notifications: trigger Lambda functions on object events."

KEY S3 TERMS:
- bucket — container for objects (globally unique name)
- object — stored data item (file + metadata + key)
- key — unique identifier for an object within a bucket
- prefix — simulated folder structure
- storage class — tier determining cost and retrieval time
- versioning — keeping multiple versions of objects
- bucket policy — JSON document defining access permissions
- CORS (Cross-Origin Resource Sharing) — web browser access control
- presigned URL — temporary access URL for specific object
- multipart upload — uploading large files in parts
- S3 Transfer Acceleration — faster long-distance uploads
```

---

## UNIT 2: CLOUD ARCHITECTURE CONVERSATIONS

### 2.1 Architecture Discussion (B2-C1 Level)

**Designing a Multi-Tier Architecture**:
```
CONTEXT: Architecture review meeting

Architect: Let's walk through the proposed architecture for 
           the new customer portal. I'll explain the design 
           rationale and we can discuss any concerns.

           We're proposing a three-tier architecture deployed 
           across three availability zones for high availability.
           The tiers are: presentation, application, and data.

           The presentation tier consists of an Application 
           Load Balancer in front of an Auto Scaling Group 
           of EC2 instances running our web servers.
           The ALB distributes incoming HTTPS traffic 
           across the instances and terminates SSL.
           
           Traffic flows from the ALB to the application tier,
           which runs our business logic on containerised 
           microservices in Amazon ECS. We chose containers 
           over bare EC2 for faster deployments and better 
           resource utilisation.

           The data tier comprises an Amazon Aurora cluster 
           in Multi-AZ configuration with one primary and 
           two read replicas. Aurora's storage automatically 
           scales and replicates six ways across three AZs,
           providing us with a recovery point objective 
           of effectively zero for storage failures.

Security: How are you handling network isolation?

Architect: Great question. We've designed a defence-in-depth 
           approach. The VPC is divided into public and private 
           subnets across each AZ. Only the load balancer 
           sits in the public subnet — it has a public IP.
           The application and database tiers are in 
           private subnets with no internet-facing exposure.
           
           Internet access for the private subnets 
           goes through NAT Gateways in the public subnets.
           Security groups are configured with least privilege —
           each tier only allows traffic from the tier above it.
           
           We're also implementing AWS WAF on the ALB 
           to protect against common web exploits.

CTO: What's the disaster recovery strategy?

Architect: We're targeting an RTO of 4 hours and RPO of 15 minutes.
           We'll achieve this through:
           - Multi-AZ deployment for fault tolerance within a region
           - Cross-region replication of S3 data to us-west-2
           - Aurora global database for near-zero-RPO regional failover
           - Infrastructure-as-Code with Terraform for rapid 
             environment recreation
           - Automated failover testing quarterly

Manager: What's the estimated monthly cost?

Architect: Based on our projected traffic of 50,000 daily active users,
           we're estimating approximately $8,500 per month.
           That breaks down roughly as: compute $3,200,
           database $2,800, data transfer $1,500, 
           and other services $1,000.
           That's about 30% less than running equivalent 
           on-premises infrastructure when you factor in 
           hardware, data centre, and operational costs.
```

### 2.2 Cloud Migration Discussion
```
CONTEXT: Presenting cloud migration strategy to IT team

"Thank you all for joining. Today I want to walk you through 
our cloud migration strategy for the next 18 months.

We're using the '6 R's' framework to categorise our workloads:

Retire: 20% of our applications are at end-of-life and 
        won't be migrated — we'll simply decommission them.
        This immediately reduces our infrastructure footprint.

Retain: 15% of workloads have compliance or latency requirements 
        that make cloud migration unsuitable in the near term.
        These stay on-premises for now.

Rehost — also called 'lift-and-shift': 30% of workloads 
         will be moved to cloud with minimal changes.
         This is the fastest path to cloud — we simply 
         replicate the server in AWS EC2.
         It doesn't immediately optimise for cloud, but 
         it gets us out of the data centre on schedule.

Replatform — 'lift-tinker-and-shift': 20% of workloads 
            will make targeted optimisations without 
            full re-architecture. For example, moving 
            from self-managed MySQL to Amazon RDS removes 
            operational overhead without rewriting code.

Refactor — re-architecting for cloud-native: 10% of our 
           most critical, high-traffic applications will 
           be redesigned to leverage cloud-native services:
           microservices, serverless, managed services.
           This requires the most effort but delivers 
           the greatest long-term benefit.

Repurchase: 5% of workloads — mainly HR and collaboration tools —
            will be replaced with SaaS alternatives.
            Why manage on-premises email when we can use 
            Microsoft 365?

Our migration sequence prioritises lower-risk workloads first.
We'll begin with dev/test environments — this gives our 
teams experience with cloud operations before we touch production.
Development environments go first in months one and two.
Production workloads begin migration in month four,
following a validated playbook."
```

---

## UNIT 3: DEVOPS AND CONTAINERS VOCABULARY

### 3.1 Kubernetes English Reference

**Explaining Kubernetes Core Concepts**:
```
"Kubernetes — often abbreviated as K8s — is a container 
orchestration platform that automates the deployment,
scaling, and management of containerised applications.

Let me explain the key components:

A cluster is the top-level construct — it consists of 
a control plane and worker nodes. Think of the control 
plane as the brain of the cluster, and the worker nodes 
as the muscle — they run your application workloads.

Within the control plane:
The API server is the gateway — all communication goes 
through it. When you run 'kubectl' commands, you're 
talking to the API server.
The scheduler assigns pods to nodes based on resource 
availability and constraints.
The controller manager runs controllers that maintain 
the desired state of the cluster.
etcd is the distributed key-value store that holds 
all cluster state.

On the worker nodes:
The kubelet is the agent that ensures containers are 
running in their pods as specified.
kube-proxy handles network routing for services.
The container runtime — typically containerd — 
runs the actual containers.

Key Kubernetes objects:
Pod: the smallest deployable unit, containing one or 
     more containers that share network and storage.
Deployment: manages a set of identical pods, 
            handles rolling updates and rollbacks.
Service: provides a stable network endpoint for 
         a group of pods (they can come and go).
ConfigMap: stores non-sensitive configuration data.
Secret: stores sensitive data (credentials, keys).
Namespace: provides isolation within a cluster.
Ingress: manages external HTTP/S access to services."
```

**Kubectl Command Language**:
```
DESCRIBING KUBERNETES COMMANDS IN ENGLISH:

"To get an overview of the cluster health, I'll run:
kubectl get nodes — this shows me all nodes and their status"

"Let me check what's running in the production namespace:
kubectl get pods -n production"

"If a pod is failing, I'll describe it to see events:
kubectl describe pod [pod-name] -n production
This shows me detailed information including the events 
log, which usually reveals why a pod is crash-looping."

"To stream logs from a container:
kubectl logs -f [pod-name] -c [container-name] -n production
The -f flag means 'follow' — I'll see new log lines 
as they appear, useful for real-time debugging."

"If I need to troubleshoot from inside a running container:
kubectl exec -it [pod-name] -- /bin/bash
This gives me an interactive shell inside the container."

"To apply a configuration change:
kubectl apply -f deployment.yaml
Kubernetes will compare the desired state in the file 
with the current state and make the necessary changes."

"To scale a deployment:
kubectl scale deployment/[name] --replicas=5 -n production
This immediately adjusts the number of running pods."
```

---

## UNIT 4: CLOUD CERTIFICATIONS — EXAM LANGUAGE

### 4.1 AWS SAA-C03 Question Types and Language

**Understanding Exam Language**:
```
MOST COMMON QUESTION PATTERNS:

"MOST cost-effective" → Think Reserved Instances, Spot, 
                         Graviton, S3 appropriate storage class
"HIGHEST availability" → Multi-AZ, multi-region, Auto Scaling
"LOWEST latency" → CloudFront, Global Accelerator, same region
"LEAST operational overhead" → Managed services (RDS > EC2+MySQL)
"MOST secure" → Principle of least privilege, encryption, 
                 no public access, VPC endpoints
"MOST scalable" → Serverless, Auto Scaling, managed services

ELIMINATION STRATEGY:
- Eliminate options that are NOT possible (syntax errors)
- Eliminate options that are correct but not MOST/BEST/LEAST
- Between two remaining, consider operational complexity and cost
- Look for scope clues: "with minimal changes" = lift-and-shift
```

**Sample Question Analysis**:
```
QUESTION: "A company has a web application running on a single EC2 
instance. The application experiences high traffic during business 
hours and low traffic at night. The company wants to reduce costs 
while maintaining performance. Which solution should a solutions 
architect recommend?"

ANALYSIS:
Keywords: "single EC2 instance" → no scaling, wasteful at night
          "high traffic during business hours" → needs to scale up
          "low traffic at night" → should scale down
          "reduce costs" → cost optimisation required
          "maintaining performance" → can't sacrifice performance

Answer options typically include:
A) Move to Reserved Instance — (WRONG: doesn't solve scaling)
B) Implement Auto Scaling Group with EC2 instances — (CORRECT: scales 
   dynamically, can use Spot for non-critical hours)
C) Move to Lambda — (possible but requires rewrite: overhead mentioned)
D) Add more EC2 instances manually — (WRONG: manual = not scalable)

CORRECT: B — Auto Scaling Group dynamically adjusts capacity 
         based on demand, reducing cost during off-peak hours.
```

---

## UNIT 5: CLOUD DOCUMENTATION WRITING

### 5.1 Cloud Architecture Decision Record (ADR)

```
ARCHITECTURE DECISION RECORD
Title: Migration from Self-Managed MySQL to Amazon Aurora
Status: Accepted
Date: [Date]
Authors: [Names]

CONTEXT AND PROBLEM STATEMENT
Our MySQL database is currently self-managed on EC2. 
This requires significant operational effort for patching,
backups, replication, and failover management. 
We are evaluating managed database alternatives.

DECISION DRIVERS
- Reduce operational overhead for database administration
- Improve availability (target: 99.99% SLA)
- Maintain MySQL compatibility (we cannot rewrite queries)
- Minimise migration risk and downtime
- Cost optimisation

CONSIDERED OPTIONS
Option 1: Continue with self-managed MySQL on EC2
Option 2: Migrate to Amazon RDS MySQL
Option 3: Migrate to Amazon Aurora MySQL-compatible

DECISION OUTCOME
Chosen option: Option 3 — Amazon Aurora MySQL-compatible

JUSTIFICATION
Aurora offers MySQL compatibility (no application changes required)
while providing significantly better performance (up to 5x MySQL),
automated storage scaling, and built-in high availability 
with Multi-AZ support and up to 15 read replicas.

Aurora's automated backups with continuous backup to S3 and 
point-in-time recovery meet our RPO requirements.

Although Aurora costs more than RDS MySQL (~20% premium),
the reduction in DBA operational effort (estimated 10 hours/week)
justifies the additional cost.

CONSEQUENCES

Positive:
- 99.99% availability SLA from AWS
- Automated failover (typically <30 seconds)
- No manual backup management
- Auto-scaling storage (no pre-provisioning required)
- Improved read performance via read replicas

Negative:
- Higher cost than self-managed MySQL
- Some Aurora-specific limitations (few MySQL features not supported)
- Vendor lock-in to AWS (mitigated by MySQL compatibility)

MIGRATION PLAN
1. Provision Aurora cluster in staging environment
2. Test application compatibility (2 weeks)
3. Migrate development and test databases
4. Validate performance and functionality
5. Production migration with AWS Database Migration Service
6. Estimated downtime for final cutover: <30 minutes (maintenance window)
```

---

## CLOUD ENGLISH ASSESSMENT

**Part 1: Vocabulary (40 questions)**
- AWS/Azure/GCP service identification
- Cloud architecture terminology
- Kubernetes and container vocabulary

**Part 2: Comprehension (20 questions)**
- Read architecture documentation and answer questions
- Identify correct AWS solution for given scenarios

**Part 3: Communication**
- Explain a cloud service to a non-technical executive (oral, 3 minutes)
- Write an architecture decision record (250 words)

**Total: 100 points | Pass: 75%**
