# SPECIALIZED MODULE: CYBERSECURITY ENGLISH
## Netcode Academy | Tech English Track | B2-C1

---

## MODULE OVERVIEW

**Target Audience**: SOC analysts, security engineers, incident responders, pen testers
**Prerequisites**: B2 level English
**Duration**: 10 weeks (50 hours)
**Certifications Supported**: CISSP, CEH, OSCP, CompTIA Security+

---

## UNIT 1: THREAT LANDSCAPE VOCABULARY

### 1.1 Threat Actor Taxonomy

**Describing Threat Actors**:
```
NATION-STATE ACTORS (APT Groups):
"Advanced Persistent Threat actors, commonly known as APTs,
are sophisticated threat groups typically sponsored or directed
by nation-states. They are characterized by:
- Long-term objectives (intelligence gathering, sabotage)
- Significant resources and technical capability
- Patience — they maintain persistence for months or years
- Custom tooling and zero-day exploits
- Specific, often geopolitical, targets"

VOCABULARY:
- sophisticated threat actor — atacante avanzado
- state-sponsored — patrocinado por el estado
- advanced persistent threat (APT) — amenaza persistente avanzada
- espionage — espionaje
- intellectual property theft — robo de propiedad intelectual
- critical infrastructure — infraestructura crítica
- attribution — atribución (identifying the attacker)
- false flag operation — operación de bandera falsa

CYBERCRIMINAL GROUPS:
"Financially motivated cybercriminal groups operate as 
criminal enterprises. They typically deploy ransomware,
conduct Business Email Compromise (BEC) fraud, or 
sell access to compromised networks.
Unlike APTs, they prioritize financial gain over 
long-term persistence."

VOCABULARY:
- ransomware-as-a-service (RaaS) — ransomware como servicio
- affiliate model — modelo de afiliados
- cryptocurrency — criptomoneda
- money laundering — lavado de dinero
- ransom demand — demanda de rescate
- decryption key — clave de descifrado
- initial access broker — intermediario de acceso inicial

HACKTIVISTS:
"Hacktivist groups are motivated by ideological, political,
or social causes rather than financial gain. They typically
conduct operations designed to publicise their message:
website defacement, data leaks, or denial-of-service attacks."

VOCABULARY:
- ideologically motivated — motivado ideológicamente
- website defacement — desfiguración de sitio web
- data leak — filtración de datos
- DDoS (Distributed Denial of Service) — ataque de denegación de servicio

INSIDER THREATS:
"Insider threats present a unique challenge because they 
already have legitimate access to systems and may have 
detailed knowledge of defenses. We categorise insiders as:
- Malicious insiders: intentionally causing harm
- Negligent insiders: causing harm through carelessness
- Compromised insiders: legitimate users whose accounts 
  have been taken over by external actors"
```

### 1.2 Attack Methodology — MITRE ATT&CK Framework

**Explaining the Cyber Kill Chain**:
```
"The Cyber Kill Chain, developed by Lockheed Martin,
provides a framework for understanding the stages of 
a cyberattack. Understanding each phase helps defenders
identify opportunities for detection and disruption.

Phase 1 — Reconnaissance:
The attacker gathers information about the target.
This includes passive reconnaissance (open source intelligence,
OSINT) and active reconnaissance (port scanning, service 
enumeration). The attacker maps the attack surface before 
making any hostile moves.

Phase 2 — Weaponization:
The attacker develops or obtains a weapon — a malicious 
payload tailored to exploit a specific vulnerability in 
the target environment. This might be a custom exploit,
a modified piece of malware, or a weaponized document.

Phase 3 — Delivery:
The weapon is delivered to the target. Common delivery 
mechanisms include phishing emails, drive-by downloads,
USB drops, or exploitation of internet-facing services.

Phase 4 — Exploitation:
The weapon executes and exploits a vulnerability in 
the target system. This could be a software vulnerability,
a misconfiguration, or human error.

Phase 5 — Installation:
The attacker installs a persistent mechanism to maintain 
access. This might be a backdoor, a web shell, or 
modification of legitimate system components.

Phase 6 — Command and Control:
The attacker establishes a communication channel 
back to their infrastructure, enabling remote control 
of compromised systems.

Phase 7 — Actions on Objectives:
The attacker achieves their goals: data exfiltration,
ransomware deployment, sabotage, or establishing 
persistence for future operations."
```

---

## UNIT 2: INCIDENT RESPONSE COMMUNICATION

### 2.1 SOC Communication Language

**Alert Triage Communication**:
```
CONTEXT: SOC analyst discussing an alert with team lead

Analyst: Hey, I've got an interesting alert here. 
         I'm seeing multiple failed authentication attempts 
         against our VPN concentrator from an external IP.
         About 200 attempts in the last 5 minutes.
Team Lead: What's the source IP? Any threat intel on it?
Analyst: Source is 185.220.x.x. Running it through 
         our threat intel feeds now. Yeah, that IP is 
         flagged across multiple sources — associated 
         with credential stuffing campaigns.
Team Lead: Have any of the attempts been successful?
Analyst: Negative so far. All returning authentication failure.
         But the rate is still climbing.
Team Lead: Okay. Immediate mitigation: block that IP at the 
           perimeter. How many unique usernames are they trying?
Analyst: Running that query now... About 300 unique usernames.
         Looks like a credential dump — they're targeting 
         email addresses that appeared in recent breaches.
Team Lead: So it's a credential stuffing attack. Mitigation:
           block the source IP range, implement rate limiting
           on the VPN portal, and force password resets 
           for the targeted accounts. Get started on 
           blocking and let me know when it's done.
           Also initiate an IOC pull — there may be 
           infrastructure associated with this campaign.
Analyst: On it. I'll also cross-reference our other 
         perimeter logs to see if the same infrastructure
         is targeting any other services.
Team Lead: Good call. Keep me posted.
```

**Escalation Language**:
```
STANDARD ESCALATION PHRASES:
"I'm escalating this to [Priority Level/Person] because..."
"This requires immediate attention from..."
"I'm unable to resolve this within my authorization level."
"Based on the indicators I'm seeing, this appears to be..."
"I recommend we move this to a P1 incident immediately."

PRIORITY LEVELS (common terminology):
P1 / SEV1 / Critical — Business-critical systems down, active breach
P2 / SEV2 / High — Significant impact, resolution required urgently
P3 / SEV3 / Medium — Partial impact, resolution required within hours
P4 / SEV4 / Low — Minimal impact, resolution within 24-48 hours

FORMAL ESCALATION STATEMENT:
"This is a formal P1 escalation. At [TIME] on [DATE], 
our monitoring systems detected [SPECIFIC ANOMALY].
Initial investigation indicates [FINDINGS].
Impact assessment: [AFFECTED SYSTEMS/USERS/DATA].
I have taken the following immediate containment actions: [ACTIONS].
I am escalating to [TEAM/PERSON] for [REASON].
I recommend immediate activation of [INCIDENT RESPONSE PROCEDURE]."
```

### 2.2 Incident Report Writing

**Executive Incident Summary (for non-technical audience)**:
```
INCIDENT EXECUTIVE SUMMARY
Incident ID: INC-2026-001
Date: [Date]
Severity: Critical (P1)
Status: Resolved

WHAT HAPPENED
On [date], at approximately [time], our Security Operations 
Center detected unusual file encryption activity across 
our corporate file servers. The activity was identified 
as a ransomware infection, which had spread from an 
initial point of entry to affect [number] servers 
across [number] locations.

BUSINESS IMPACT
- [Number] file servers were affected
- [Percentage]% of employees were unable to access 
  shared files for approximately [duration]
- Customer-facing services were unaffected
- No evidence that data was exfiltrated prior to encryption
- Estimated business disruption cost: [amount]

HOW WE RESPONDED
Our incident response team immediately isolated affected 
systems to prevent further spread. We engaged our 
cybersecurity incident response retainer and initiated 
forensic investigation. Systems were restored from 
verified clean backups within [timeframe].

HOW IT HAPPENED
Forensic analysis indicates the infection originated 
from a phishing email received by an employee on [date].
The email contained a malicious attachment that, when 
opened, installed malware which subsequently propagated 
through the network.

WHAT WE ARE DOING TO PREVENT RECURRENCE
We are implementing the following improvements:
1. Enhanced email filtering with sandboxing capability
2. Mandatory security awareness training for all staff
3. Extended EDR deployment to all endpoints
4. Improved network segmentation to limit lateral movement
5. Immutable backup infrastructure to ensure recovery capability

CURRENT STATUS
All affected systems have been fully restored. 
The investigation is ongoing. We will provide 
a comprehensive post-incident report within 30 days.
```

---

## UNIT 3: PENETRATION TESTING COMMUNICATION

### 3.1 Scope and Rules of Engagement

**Penetration Test Scope Agreement (English)**:
```
PENETRATION TEST SCOPE OF WORK

ENGAGEMENT TYPE: External Network Penetration Test
CLIENT: [Client Name]
TESTING FIRM: Netcode Security
DATES: [Start Date] to [End Date]
POINT OF CONTACT: [Name], [Title] — [Phone] — [Email]

IN SCOPE
The following systems and services are authorised for testing:
- All internet-facing IP addresses within [IP range]
- Web applications hosted at: [domain list]
- External email infrastructure
- VPN entry points

OUT OF SCOPE — Do NOT test the following:
- Internal network systems (no internal network access provided)
- Third-party hosted services not owned by the client
- Production database servers (may be tested only with written 
  approval at time of testing)
- Any system not explicitly listed above

RULES OF ENGAGEMENT
1. Testing may only be conducted between 08:00 and 20:00 
   local time on weekdays, unless emergency testing 
   is explicitly authorised.
2. If a critical vulnerability (CVSS 9.0+) is discovered 
   that presents immediate risk, testing must pause 
   and the client must be notified immediately.
3. All discovered vulnerabilities are to be documented 
   but NOT exploited beyond initial proof-of-concept.
4. No data is to be exfiltrated from client systems.
5. Social engineering attacks require separate, 
   explicit written authorisation.

GET-OUT-OF-JAIL-FREE LETTER
Testers must carry this document at all times and present 
it to law enforcement if questioned about testing activities.
[Emergency contact: Security Director — [Phone]]
```

**Vulnerability Report Writing**:
```
FINDING: SQL INJECTION IN LOGIN PORTAL
Severity: CRITICAL (CVSS 9.8)
Finding ID: VULN-001

DESCRIPTION
A SQL injection vulnerability was identified in the username 
field of the web application login portal at [URL].
This vulnerability allows an unauthenticated attacker to 
bypass authentication controls, extract data from the 
underlying database, and in certain conditions, 
execute operating system commands on the database server.

REPRODUCTION STEPS
1. Navigate to: [URL]
2. Enter the following payload in the username field:
   ' OR '1'='1
3. Enter any value in the password field
4. Observe that authentication is bypassed successfully
5. Evidence: [Screenshot reference]

IMPACT
An attacker exploiting this vulnerability could:
- Access any user account without credentials
- Extract all data from the user database, including 
  personally identifiable information and password hashes
- Modify or delete database records
- Execute arbitrary OS commands (if MSSQL xp_cmdshell is enabled)

AFFECTED SYSTEMS
- Primary application server: app01.client.com
- Database server (via application): db01.internal

RECOMMENDED REMEDIATION
Immediate (within 24 hours):
- Implement parameterised queries or stored procedures 
  for all database interactions
- If immediate code fix is not possible, implement 
  a web application firewall (WAF) as a temporary measure

Short-term (within 1 week):
- Conduct a comprehensive code review for similar 
  SQL injection vulnerabilities across the entire application
- Implement least-privilege database accounts 
  (application user should not have DBA privileges)

Long-term (within 1 month):
- Implement an application security testing programme 
  in the software development lifecycle (SAST/DAST)
- Conduct security awareness training for development team

REFERENCES
- OWASP SQL Injection: https://owasp.org/www-community/attacks/SQL_Injection
- CWE-89: Improper Neutralisation of Special Elements used in SQL Commands
- CVSSv3.1 Vector: CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:H/A:H

EVIDENCE
[Attach screenshots and/or tool output]
```

---

## UNIT 4: CLOUD SECURITY VOCABULARY

**Cloud Security Terms and Usage**:
```
SHARED RESPONSIBILITY MODEL:
"One of the most important concepts in cloud security is 
the shared responsibility model. The cloud provider is 
responsible for security OF the cloud, while the customer 
is responsible for security IN the cloud.

The cloud provider secures the underlying infrastructure:
physical security, hypervisor, network controls between 
tenants. The customer is responsible for everything else:
data classification and protection, identity and access 
management, application security, and network configuration.

Many organisations misunderstand this model and assume 
the cloud provider handles all security. This misconception 
leads to misconfigurations and data exposure."

KEY CLOUD SECURITY TERMS:
- misconfiguration — incorrect cloud resource configuration
  (most common cause of cloud data breaches)
- publicly exposed S3 bucket — AWS storage exposed to internet
- over-permissive IAM role — excessive cloud permissions
- resource-based policy — permissions attached to cloud resource
- identity-based policy — permissions attached to user/role
- cross-account access — accessing resources across AWS accounts
- VPC (Virtual Private Cloud) — isolated cloud network
- security group — cloud firewall (stateful)
- NACL (Network ACL) — subnet-level filtering (stateless)
- CloudTrail — AWS API activity logging
- GuardDuty — AWS threat detection service
- Security Hub — AWS security findings aggregation
- AWS Inspector — vulnerability assessment for EC2/containers
- CSPM (Cloud Security Posture Management) — continuous config assessment
```

---

## UNIT 5: CYBERSECURITY PRESENTATIONS

### 5.1 Security Awareness Presentation (for non-technical staff)

**Script: Phishing Awareness**
```
[SLIDE 1: Introduction]
"Good morning everyone. Today I'd like to talk about 
one of the most significant threats our organisation 
faces: phishing. Phishing attacks are responsible for 
the majority of data breaches globally, and they succeed
because they target human psychology rather than technology.

[SLIDE 2: What is Phishing?]
Phishing is an attempt by attackers to trick you into 
revealing sensitive information — passwords, financial data,
or personal information — by pretending to be someone 
or something you trust.

The name is a play on the word 'fishing' — attackers 
cast a wide net hoping someone will take the bait.
More targeted attacks are called 'spear phishing' — 
where the attacker specifically targets you by name 
and uses information they've gathered about you 
to make the email seem more convincing.

[SLIDE 3: How to Spot a Phishing Email]
Let me show you the warning signs. There are four 
things I want you to check for every time.

First: Urgency. Phishing emails create a sense of 
emergency. 'Your account will be suspended in 24 hours!'
'Immediate action required!' Attackers want you to 
act before you think.

Second: Sender. Look carefully at the sender's email address.
Not the display name — anyone can change that to 
'Microsoft Support' — but the actual email address.
Does it match the organisation it claims to be from?

Third: Links. Before you click any link, hover over it
to see the actual URL. Does it match what you'd expect?
Phishing links often use small spelling variations:
'micros0ft.com' or 'netcode-support.ru'

Fourth: Attachments. Unexpected attachments are red flags.
Even if the sender appears legitimate, if you weren't 
expecting a file, verify with the sender before opening.

[SLIDE 4: What to Do]
If you receive a suspicious email:
Do NOT click links or open attachments.
Do NOT reply or call any number in the email.
DO report it using the 'Report Phishing' button in Outlook.
DO contact IT if you're unsure.

If you accidentally clicked something:
Stay calm. Immediately call IT at extension 4444.
Don't try to fix it yourself — it may make things worse.
The sooner you report, the faster we can respond.

[SLIDE 5: Q&A]
Thank you for your attention. Are there any questions?
Remember: Think before you click. When in doubt, report."
```

---

## CYBERSECURITY ENGLISH ASSESSMENT

**Part 1: Technical Vocabulary (30 questions)**
Match, multiple choice, fill-in covering all vocabulary from Units 1-4

**Part 2: Communication Skills (20 questions)**
- Identify appropriate escalation language
- Choose correct register for different audiences
- Correct errors in formal security communications

**Part 3: Writing Tasks**
- Task A: Write an executive summary of a security incident (200 words)
- Task B: Write a finding description for a vulnerability (150 words)

**Part 4: Comprehension**
- Read a threat intelligence report and answer questions
- Listen to a SOC call and take notes

**Total: 100 points | Pass: 75%** (Specialist module — not a level exam)
