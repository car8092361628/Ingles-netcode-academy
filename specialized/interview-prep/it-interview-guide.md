# SPECIALIZED MODULE: IT JOB INTERVIEW PREPARATION
## Netcode Academy | Professional English Track | B1-C2

---

## MODULE OVERVIEW

**Target**: IT professionals interviewing for roles in English
**Level Required**: B1 minimum | B2-C1 recommended for senior roles
**Duration**: 6 weeks (30 hours)
**Roles Covered**: Network Engineer, Security Engineer, Cloud Engineer,
                   DevOps Engineer, SOC Analyst, IT Manager, CTO

---

## UNIT 1: INTERVIEW STRUCTURE AND LANGUAGE

### 1.1 Types of IT Interviews

**1. Technical Screening (Phone/Video — 30-60 minutes)**
```
PURPOSE: Initial filter to verify claimed skills
FORMAT: HR or recruiter asking technical questions
COMMON QUESTIONS:
- "What is your experience with [technology]?"
- "Can you explain [technical concept] to me?"
- "What was your most challenging technical project?"

LANGUAGE TIPS:
- Speak clearly and confidently
- Ask for clarification if needed: "Just to make sure I understand 
  the question — are you asking about...?"
- Don't bluff — it's better to say "I don't have experience with that 
  specifically, but I'm familiar with [related technology]"
```

**2. Technical Assessment (Practical Test)**
```
PURPOSE: Hands-on skills verification
FORMAT: Coding challenge, network lab, troubleshooting scenario
USEFUL PHRASES:
"Can I ask a clarifying question before I start?"
"I'm going to think through this out loud, if that's okay."
"My initial approach would be to... then I would..."
"I'm not 100% certain about this, but here's my reasoning..."
"In a production environment, I would also consider..."
"Is there a specific constraint I should be aware of?"
```

**3. Behavioral Interview (STAR Method)**
```
PURPOSE: Assess soft skills and past behavior
FORMAT: "Tell me about a time when..."
STAR METHOD:
S - Situation: Set the scene. Where? When? What was the context?
T - Task: What were you responsible for doing?
A - Action: What specific steps did YOU take? (Use "I", not "we")
R - Result: What was the outcome? Quantify if possible.
```

**4. Executive/Cultural Interview**
```
PURPOSE: Assess fit with company culture and leadership potential
FORMAT: Discussion about career goals, values, management style
LANGUAGE: More formal, strategic, big-picture thinking
```

---

## UNIT 2: COMMON INTERVIEW QUESTIONS & MODEL ANSWERS

### Category 1: Tell Me About Yourself (Opening)

**STRUCTURE**: Current role → Key experience → Relevant skills → Why this role
**LENGTH**: 90 seconds to 2 minutes maximum
**TONE**: Confident, concise, relevant

**Model Answer — Network Engineer**:
```
"I'm a network engineer with seven years of experience, 
currently leading infrastructure operations for a financial 
services firm in Bogotá with 2,000 users across five sites.

My background is in enterprise networking — I've worked 
extensively with Cisco and Fortinet equipment, and I led 
our SD-WAN migration two years ago, which reduced our 
WAN costs by 40% while improving performance.

More recently, I've been expanding into cloud networking,
specifically AWS and Azure connectivity, which is where 
I see the industry heading. I hold my CCNP Enterprise 
and I'm currently studying for my AWS Networking Specialty.

I'm interested in this role because [Company] is doing 
exactly the kind of hybrid cloud work I'm passionate about,
and I see a real opportunity to contribute from day one 
while continuing to grow in a team with strong technical depth."

WHY THIS WORKS:
✓ Specific numbers (7 years, 2,000 users, 5 sites, 40% savings)
✓ Technology mentioned (Cisco, Fortinet, SD-WAN, AWS, Azure)
✓ Career trajectory clear (expanding into cloud)
✓ Certifications mentioned
✓ Company-specific interest
✓ Under 2 minutes
```

**Model Answer — Cybersecurity Analyst**:
```
"I'm a cybersecurity analyst with five years of experience,
currently working in the SOC of a multinational retailer 
where I handle level 2 and 3 incident response.

My speciality is threat hunting and malware analysis.
I've been involved in responding to three significant 
security incidents over the past two years — including 
a ransomware attack where I was part of the containment 
and eradication team. That experience taught me a lot 
about adversary techniques and gave me deep hands-on 
experience with SIEM platforms and EDR tools.

I hold my CompTIA Security+, and I recently completed 
my GIAC GCIA certification in intrusion analysis.

I'm looking to join a more proactive security team — 
one that invests in threat intelligence and red/blue 
team exercises. From what I've read, your security 
programme is moving in exactly that direction, 
and I'd love to be part of that evolution."
```

### Category 2: Behavioral Questions (STAR Format)

**Q: "Tell me about a time you resolved a critical technical issue under pressure."**

**Model Answer (Network Incident)**:
```
"SITUATION: About eight months ago, at 11pm on a Friday,
our production environment went completely offline. 
We're an e-commerce company, so Friday night is peak traffic.
The on-call team couldn't identify the root cause.

TASK: I was called in as senior network engineer. 
My responsibility was to restore connectivity as 
quickly as possible while preserving evidence for 
post-incident analysis.

ACTION: I started by isolating variables systematically.
Physical layer checked — everything up. I pulled the 
logs from the core switches and noticed unusual MAC 
flapping on one specific port, causing a spanning 
tree topology change that was destabilizing the network.

I identified a faulty cable on a trunk link between 
two distribution switches — it was intermittently 
passing traffic, causing STP to constantly reconverge.
I physically replaced the cable and configured 
PortFast and BPDUguard on access ports as immediate 
preventive measure.

RESULT: Network was fully restored in 23 minutes.
We documented the full incident. As a follow-up, 
I implemented automatic STP monitoring alerts in 
our NMS, so we'd catch similar issues within seconds.
That incident also led us to replace all patch cables 
in our data centre over the next quarter — we found 
three more with intermittent failures."

WHY THIS WORKS:
✓ Specific timeframe and context
✓ Clear role definition (I, not we)
✓ Systematic troubleshooting approach
✓ Technical detail demonstrates expertise
✓ Quantified result (23 minutes)
✓ Added preventive action shows initiative
```

**Q: "Describe a situation where you had to explain a technical concept to a non-technical stakeholder."**

**Model Answer**:
```
"SITUATION: Last year, our CFO wanted to understand why 
we needed to spend $200,000 on firewall upgrades.
She was sceptical — the current firewalls 'seemed to be 
working fine.' I needed to explain the security risk 
in a way that resonated with someone focused on financials.

TASK: Convince the CFO of the urgency without technical jargon.

ACTION: I prepared a brief — not a technical presentation,
but a business case. I led with a single data point: 
the average cost of a data breach in our industry 
is $4.2 million. Then I explained that our firewalls 
were end-of-life, meaning the vendor no longer 
provided security patches. I used an analogy: 
'Imagine we knew the locks on our office doors 
were broken and the manufacturer refused to fix them.
We'd replace the locks immediately, regardless of cost.'

I quantified the risk: without the upgrade, 
we had an unmitigated vulnerability affecting 
our PCI compliance — which could result in 
card processing privileges being suspended.
That got her attention.

RESULT: The CFO approved the budget that afternoon
and actually asked me to present the risk assessment 
to the board the following month — she wanted them 
to understand the security posture of the company.
That presentation led to a 35% increase in the 
security budget for the following year."

KEY PHRASES USED:
"I led with..." / "I quantified..." / "I used an analogy..."
"That got her attention."
"The result was..." + specific outcome + follow-on impact
```

**Q: "Tell me about a project you're proud of."**

**Model Answer (Cloud Migration)**:
```
"I'm particularly proud of a cloud migration I led 
18 months ago for a healthcare company.

The company was running entirely on-premises, 
on aging hardware with no disaster recovery capability.
They'd experienced a storage failure that caused 
8 hours of downtime — which in healthcare, 
has direct patient impact. Leadership was finally 
committed to change but the technical complexity 
was significant: HIPAA compliance requirements,
legacy applications, limited IT staff, and 
a tight 9-month deadline.

I designed a phased migration to AWS, starting with 
non-critical systems to build team confidence 
and refine our process. I worked with our compliance 
team to ensure every AWS service we used met HIPAA 
requirements — using services like AWS Macie for 
data classification and AWS Config for compliance monitoring.

The most complex part was migrating the electronic 
health records system, which couldn't have any downtime.
We implemented a parallel environment, ran both systems 
simultaneously for 30 days, then cut over during a 
planned maintenance window with instant rollback capability.

The migration completed on schedule. The client's 
infrastructure costs decreased by 28%, their RTO 
improved from 8 hours to under 30 minutes, and they 
now have continuous compliance monitoring.

That project also earned my team a Customer Excellence 
Award from the company, which I'm genuinely proud of 
because it reflected the team's extraordinary effort."
```

### Category 3: Technical Questions

**Q: "How does OSPF elect a Designated Router?"**

**Model Answer**:
```
"On a multi-access network — like an Ethernet segment — 
OSPF elects a Designated Router to reduce the number 
of adjacencies and LSA flooding.

The election process uses two criteria:
First, OSPF priority — the router with the highest 
priority becomes the DR. Default priority is 1. 
Setting priority to 0 makes a router ineligible.

If priorities are equal — which is common with default 
configurations — the router with the highest Router ID 
wins. The Router ID is either explicitly configured 
or defaults to the highest loopback IP, or failing that,
the highest physical interface IP.

A Backup Designated Router, or BDR, is also elected —
the router with the second-highest priority or Router ID.
The BDR takes over if the DR fails.

One important point: the DR/BDR election is not preemptive.
If a new router with a higher priority joins the segment,
it doesn't immediately become DR — it has to wait until 
the current DR fails. This is important for network stability."
```

**Q: "What would you check first if a user says 'the internet is slow'?"**

**Model Answer (Systematic Approach)**:
```
"I'd approach this systematically, starting with the 
most common causes and eliminating variables.

First, I'd verify the scope: is it just this user, 
just this site, or is it affecting multiple users?
I'd check our monitoring dashboard immediately — 
if there's a broader issue, that saves significant 
troubleshooting time.

If it's isolated to the user:
- I'd check their workstation: is it resource-constrained?
  High CPU or memory usage can feel like internet slowness.
- Check the application: is it all internet, or specific sites?
- Run a speed test from their workstation versus another device 
  on the same segment.

If it's site-wide:
- Check our internet circuit utilisation — are we near bandwidth capacity?
- Check QoS policies — is traffic being correctly prioritised?
- Check the ISP: are there alerts on their status page?
- Check DNS: slow DNS resolution can appear as slow internet.
- Run traceroutes to identify where latency is introduced.

If multiple sites are affected:
- Check WAN links between sites
- Review BGP routing — has something changed?
- Contact our MPLS/SD-WAN provider.

I'd document everything as I go so I can report back 
with a clear timeline and root cause, even if I resolve 
it quickly."
```

---

## UNIT 3: ASKING GREAT QUESTIONS

**Questions to ask the interviewer at B1-B2 level**:
```
ABOUT THE ROLE:
"What does a typical day look like for someone in this position?"
"What are the main priorities for this role in the first 90 days?"
"What does success look like in this role after 12 months?"
"What are the biggest technical challenges the team is facing?"
"How is performance measured and reviewed?"

ABOUT THE TEAM:
"How is the team structured? Who would I be working most closely with?"
"What's the team's current tech stack / infrastructure?"
"How does the team handle knowledge sharing and professional development?"
"What's the on-call schedule like?"

ABOUT THE COMPANY:
"Where is the company heading in terms of technology investment?"
"How does the IT/security team's work support the broader business strategy?"
"What are the opportunities for growth and advancement?"
"Does the company support certifications and continuing education?"

ABOUT THE CULTURE:
"How would you describe the team culture?"
"How does the company support work-life balance?"
"Is remote or hybrid work available for this role?"
```

**Questions NOT to ask (avoid these)**:
```
✗ "How much does it pay?" (wait until they bring it up, or until offer stage)
✗ "How many sick days do I get?"
✗ "Can I work from home all the time?" (saves for later)
✗ "What does your company actually do?" (do your research first)
✗ Questions answered on their website
✗ "When will I get promoted?"
```

---

## UNIT 4: SALARY NEGOTIATION IN ENGLISH

### 4.1 Discussing Compensation Professionally

**When asked about salary expectations**:
```
AVOID GIVING A NUMBER FIRST — USE THESE PHRASES:

"I'd love to understand the full compensation package 
before discussing a specific number. What range have 
you budgeted for this position?"

"Based on my research for this role and experience level 
in this market, I was expecting a range of [X to Y]. 
Does that align with your budget?"

"I'm open to the right opportunity — compensation is 
just one part of the decision. What's the band for this role?"
```

**When making a counter-offer**:
```
"Thank you for the offer. I'm genuinely excited about 
this opportunity. I was hoping we could discuss the 
base salary — my research and experience suggest 
[X amount] would be more appropriate. 
Is there flexibility there?"

"The offer is very close to what I was expecting. 
The one area I'd like to revisit is the base salary.
Given my [specific certification/experience/achievement],
I believe [amount] better reflects the value I'd bring.
Could we look at closing that gap?"

"I really want to make this work. If the base salary 
can't move, is there any flexibility on the signing bonus,
additional PTO, or the performance review timeline?"
```

---

## UNIT 5: ROLE-SPECIFIC INTERVIEW PREPARATION

### Network Engineer Interview Pack

**Top 20 Technical Questions — Network Engineer**:

1. Explain the difference between OSPF and BGP, and when you'd use each.
2. How does STP prevent loops, and what are its limitations?
3. What is the difference between VLAN and VxLAN?
4. Explain NAT and its relationship to IPv4 address exhaustion.
5. What is the difference between SD-WAN and traditional WAN?
6. How does HSRP/VRRP provide gateway redundancy?
7. What is MPLS, and why is it used in service provider networks?
8. Explain the TCP three-way handshake.
9. How does DNS work, and what's the resolution process?
10. What is the difference between a hub, switch, and router?
11. Explain QoS and how you'd prioritise voice traffic.
12. What is subnetting? Can you subnet 192.168.10.0/24 into 4 equal subnets?
13. How does IPsec VPN work at a high level?
14. What is the difference between 802.1Q trunking and access ports?
15. Explain link aggregation (LACP/802.3ad) and its benefits.
16. What is BGP route reflector and why is it used?
17. How would you troubleshoot a network where users can't access the internet?
18. What is the difference between half-duplex and full-duplex?
19. Explain the concept of network convergence.
20. What experience do you have with network monitoring tools?

### Security Engineer Interview Pack

**Top 20 Questions — Security Engineer**:
1. Explain the CIA triad and give an example of each.
2. What is the difference between authentication and authorisation?
3. Explain how TLS/HTTPS works.
4. What is a man-in-the-middle attack and how do you prevent it?
5. What is the OWASP Top 10, and which vulnerability is most critical?
6. Explain SQL injection and how to prevent it.
7. What is the difference between IDS and IPS?
8. How does a WAF differ from a traditional firewall?
9. Explain public key infrastructure (PKI).
10. What is multi-factor authentication and why is it important?
11. Explain the concept of defence in depth.
12. What is a zero-trust architecture?
13. How would you respond to a ransomware incident?
14. What is penetration testing and how does it differ from vulnerability scanning?
15. Explain GDPR compliance requirements for security.
16. What is SIEM and how does it work?
17. Describe your incident response experience.
18. What is social engineering and how do you protect against it?
19. Explain privilege escalation and how to prevent it.
20. How do you stay current with the threat landscape?

### Cloud Engineer Interview Pack

**Top 20 Questions — Cloud Engineer**:
1. Explain the difference between IaaS, PaaS, and SaaS with examples.
2. What is the shared responsibility model?
3. How does auto scaling work in AWS?
4. What is the difference between horizontal and vertical scaling?
5. Explain the concept of high availability and fault tolerance.
6. What is the difference between RTO and RPO?
7. How does S3 differ from EBS?
8. Explain VPCs, subnets, security groups, and NACLs.
9. What is an IAM role and how does it differ from an IAM user?
10. How does CloudFront work and when would you use it?
11. What is Infrastructure as Code and why is it important?
12. Explain the concept of serverless computing.
13. What is Kubernetes and what problem does it solve?
14. How do you manage secrets in a cloud environment?
15. What are the key differences between AWS and Azure?
16. Explain cloud cost optimisation strategies.
17. What is a multi-cloud strategy and its pros/cons?
18. How does database replication work in the cloud?
19. Explain DevOps and the CI/CD pipeline.
20. What experience do you have with Terraform or CloudFormation?

---

## ASSESSMENT: MOCK INTERVIEW

**Full Mock Interview Simulation**:
1. Opening (Tell me about yourself) — 2 minutes
2. Technical questions — 3 questions, 5 minutes each
3. Behavioral questions (STAR) — 2 questions, 4 minutes each
4. Your questions for the interviewer — 3-5 questions
5. Closing (salary discussion overview) — 2 minutes

**Evaluation Rubric**:
| Criteria | Excellent (25) | Good (20) | Adequate (15) | Needs Work (10) |
|----------|---------------|-----------|---------------|-----------------|
| Technical Accuracy | Precise, detailed | Mostly correct | Some errors | Significant gaps |
| Communication Clarity | Very clear, structured | Mostly clear | Somewhat unclear | Confusing |
| STAR Method | Perfect structure | Good structure | Partial | Not used |
| Language Fluency | Highly fluent | Mostly fluent | Frequent pauses | Difficult to follow |
| Confidence | Very confident | Confident | Somewhat nervous | Very nervous |

**Total: 125 points | Level equivalents**:
- 110-125: Excellent — Ready for senior roles
- 90-109: Good — Ready for most positions
- 70-89: Adequate — Practice more specific areas
- Below 70: Needs significant preparation
