# MODULE 29: WRITING FOR WORK
## B1 Intermediate — Professional Documents and Reports
**Duration:** 4 lessons × 3.5 hours = 14 hours total
**XP Available:** 200 XP (lessons) + 100 XP (quiz) = 300 XP

---

## MODULE OBJECTIVES

By the end of this module, students will be able to:
- Write professional emails at B1+ level (formal/semi-formal register)
- Write structured incident reports in English
- Write change requests and technical documentation
- Use linking words and paragraph structure for professional writing
- Avoid common Spanish interference errors in written English

**Vocabulary target:** 50 professional writing vocabulary items
**Grammar target:** Paragraph structure, linking words, formal register signals, passive in reports

---

## LESSON 29.1 — PROFESSIONAL EMAIL — B1 LEVEL

### Email Register Upgrade (A2 → B1)

| A2 Register | B1 Upgrade |
|-------------|-----------|
| "Hi, I have a problem." | "I am writing to report an issue that requires urgent attention." |
| "The server is broken." | "The server appears to be experiencing a critical failure." |
| "Please fix it ASAP." | "I would be grateful if this could be addressed as a priority." |
| "Thanks." | "Thank you for your prompt attention to this matter." |
| "Sorry for the problem." | "I apologize for any inconvenience this may have caused." |

### Formal Register Signals

| Informal | Formal |
|---------|--------|
| get | obtain / receive |
| find out | determine / ascertain |
| make sure | ensure |
| ask | request / enquire |
| check | verify / review |
| tell | inform / advise / notify |
| fix | resolve / rectify |
| use | utilize / employ |
| need | require |
| now | currently / at present |

### B1 Email: Reporting an Issue

```
Subject: Urgent: Critical Vulnerability in Production Firewall

Dear Mr. Martín,

I am writing to inform you of a critical security vulnerability that was 
discovered during routine maintenance this morning.

The vulnerability, which affects our perimeter firewall, could allow 
unauthorized access to the production network if exploited. 
Our security team identified the issue at 09:45 and immediately isolated 
the affected system.

I would like to recommend the following course of action:
1. Emergency patching to be scheduled for tonight at 23:00
2. A temporary access control list to be applied in the interim
3. A full security review to be conducted this week

I am available to discuss this further at your convenience.

Please do not hesitate to contact me if you require any additional information.

Best regards,
Carlos García
Senior Network Security Engineer
carlosgarcia@company.com | +52 55 1234 5678
```

---

## LESSON 29.2 — INCIDENT REPORT STRUCTURE

### Professional Incident Report Template

```
INCIDENT REPORT

Incident ID:    INC-2025-1127
Date:           November 27, 2025
Reported by:    Carlos García, Sr. Network Engineer
Severity:       Critical (P1)
Status:         Resolved

────────────────────────────────────────────────
1. INCIDENT SUMMARY
   A brief (2-3 sentence) summary of what happened.

2. TIMELINE
   [Time] — [Event]
   [Time] — [Event]
   [Time] — [Event]
   [Time] — Issue resolved.

3. ROOT CAUSE
   Description of the underlying cause.

4. IMPACT
   - Services affected: [list]
   - Users affected: [number]
   - Duration: [X hours Y minutes]
   - Business impact: [description]

5. RESOLUTION
   Description of how the issue was resolved.

6. CORRECTIVE ACTIONS
   - [Action 1] — Owner: [Name] — Due: [Date]
   - [Action 2] — Owner: [Name] — Due: [Date]

7. LESSONS LEARNED
   [What can be improved to prevent recurrence?]
────────────────────────────────────────────────
```

### Model Incident Report (Complete)

```
INCIDENT REPORT

Incident ID:    INC-2025-1127
Date:           November 27, 2025, 23:15
Reported by:    Carlos García, Sr. Network Engineer
Severity:       Critical (P1)
Status:         Resolved

────────────────────────────────────────────────
1. INCIDENT SUMMARY
At 23:15 on November 27, the main e-commerce platform became unavailable 
to all users. The outage was caused by a database connection pool exhaustion 
following an unexpected traffic spike. Service was fully restored at 01:47.

2. TIMELINE
23:15 — SIEM alert triggered: API response time exceeded 10 seconds.
23:22 — On-call engineer paged. Initial investigation began.
23:35 — Database connection pool confirmed at 100% capacity.
23:48 — Traffic shaping applied to reduce load on database.
00:15 — Emergency connection pool expansion approved and implemented.
01:47 — Full service restored. All systems operating normally.

3. ROOT CAUSE
The root cause was identified as insufficient database connection pool 
capacity during high traffic events. A promotional campaign launched 
at 23:00 generated 3x normal traffic. The connection pool limit of 200 
was reached within 15 minutes.

4. IMPACT
- Services affected: E-commerce platform, customer portal
- Users affected: Approximately 15,000 active sessions
- Duration: 2 hours 32 minutes
- Business impact: Estimated revenue loss of $45,000

5. RESOLUTION
The immediate resolution involved applying traffic shaping and expanding 
the database connection pool from 200 to 500 connections. A database 
replica was also promoted to handle read traffic, reducing load on the 
primary instance by approximately 40%.

6. CORRECTIVE ACTIONS
- Implement auto-scaling for database connections — Owner: Luis Ramos — 
  Due: December 10
- Conduct pre-campaign load testing — Owner: Ana López — Due: December 5
- Update alert thresholds for traffic spikes — Owner: Carlos García — 
  Due: December 3

7. LESSONS LEARNED
This incident highlighted the need for pre-event capacity planning 
whenever a promotional campaign is launched. The monitoring thresholds 
for database connection usage were set too high and did not provide 
adequate advance warning.
```

---

## LESSON 29.3 — LINKING WORDS FOR PROFESSIONAL WRITING

### Essential Linking Words by Function

| Function | Linking Word | Example |
|----------|-------------|---------|
| **Add information** | Furthermore, In addition, Moreover | "The firewall was misconfigured. **Furthermore**, the monitoring alerts were not set up." |
| **Contrast** | However, Nevertheless, Despite this | "The patch was available. **However**, it had not been applied." |
| **Cause** | As a result, Therefore, Consequently | "The disk failed. **As a result**, the server went offline." |
| **Concession** | Although, Even though, Despite | "**Although** the firewall was active, the attack succeeded." |
| **Example** | For example, For instance, Such as | "Several vulnerabilities were found, **such as** CVE-2025-1234 and CVE-2025-5678." |
| **Sequence** | Firstly, Subsequently, Finally | "**Firstly**, the patch was applied. **Subsequently**, the system was rebooted." |
| **Summary** | In summary, In conclusion, To summarize | "**In conclusion**, the incident was caused by human error." |
| **Condition** | Provided that, As long as, On condition that | "The change will proceed **provided that** approval is received." |

---

## LESSON 29.4 — MODULE QUIZ (25 QUESTIONS / 100 POINTS)

**PART 1: Register Upgrade (25 pts)**

Upgrade the informal phrase to formal register:
1. "fix it" → **resolve it / rectify the issue**
2. "find out the cause" → **determine / ascertain the root cause**
3. "please check" → **please verify / please review**
4. "tell the manager" → **inform / notify the manager**
5. "make sure it works" → **ensure it is functioning correctly**

**PART 2: Incident Report Language (25 pts)**

Fill in the correct section for each piece of information:
6. "The outage lasted 3 hours and affected 5,000 users." → **4. IMPACT**
7. "The root cause was a misconfigured DNS server." → **3. ROOT CAUSE**
8. "At 02:30, the database was restored." → **2. TIMELINE**
9. "Future deployments should be tested in staging." → **7. LESSONS LEARNED**
10. "The database team will implement automated backups by Dec 10." → **6. CORRECTIVE ACTIONS**

Write one sentence for each section of an incident report (3 pts each):
11. SUMMARY → Model: **"On November 15, the primary server was offline for 2 hours due to a disk failure."**
12. ROOT CAUSE → Model: **"The root cause was a failed SSD that had not been replaced despite multiple warnings."**
13. IMPACT → Model: **"300 users were unable to access the system for 2 hours."**
14. RESOLUTION → Model: **"The issue was resolved by replacing the failed disk and restoring from backup."**
15. LESSONS LEARNED → Model: **"Disk health monitoring should be reviewed monthly to prevent similar incidents."**

**PART 3: Linking Words (25 pts)**

Fill in the correct linking word:
16. "The patch was applied. _____, the system continued to crash." → **However**
17. "The disk failed. _____, the server went offline." → **As a result / Consequently**
18. "_____ the firewall was active, the attacker gained access." → **Although / Even though**
19. "The system will be upgraded, _____ budget is approved." → **provided that**
20. "_____, the patch was applied. _____, the server was restarted." → **Firstly / Subsequently**

**PART 4: Writing (25 pts — instructor graded)**
Write a professional email (100-120 words) informing your manager about a scheduled maintenance window. Use:
- At least 3 formal register words
- At least 2 linking words
- Passive voice at least once
- Professional format (subject, greeting, body, close)

---

**MODULE 29 COMPLETION** — Next: Module 30 — B1 Level Review and Final Exam
