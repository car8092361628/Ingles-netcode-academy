# MODULE 27: RIGHT AND WRONG
## B1 Intermediate — Modal Deduction & Certainty
**Duration:** 4 lessons × 3.5 hours = 14 hours total
**XP Available:** 200 XP (lessons) + 100 XP (quiz) = 300 XP

---

## MODULE OBJECTIVES

By the end of this module, students will be able to:
- Use MUST, MIGHT, COULD, CAN'T for deduction about the present
- Express degrees of certainty in professional and technical contexts
- Use deduction language in incident investigation and troubleshooting
- Distinguish between obligation MUST and deduction MUST
- Write clear, nuanced conclusions in technical reports

**Vocabulary target:** 35 words — investigation, certainty, evidence vocabulary
**Grammar target:** Modal deduction (must/might/could/can't + infinitive), certainty spectrum

---

## LESSON 27.1 — MODAL DEDUCTION: THE CERTAINTY SPECTRUM

### Positive Deduction

| Modal | Certainty | Example |
|-------|-----------|---------|
| **must** | 95%+ sure | "The logs show 3 failed logins from the same IP. It **must be** a brute force attack." |
| **should** | 80% (expected) | "The patch was applied last night. The vulnerability **should be** gone." |
| **might / may** | 50% possible | "The high CPU usage **might be** caused by a rogue process." |
| **could** | 30-50% possible | "It **could be** a hardware issue or a software conflict." |

### Negative Deduction

| Modal | Certainty | Example |
|-------|-----------|---------|
| **can't / cannot** | 95%+ NOT | "The server **can't be** the source — it was offline at the time." |
| **shouldn't** | Expected not to be | "The firewall **shouldn't** allow this traffic." |
| **might not / may not** | Possibly not | "It **might not be** the router — let's check the switch first." |

### MUST vs. MUST (Obligation vs. Deduction)

| Function | Signal | Example |
|----------|--------|---------|
| **Obligation** | rule, policy | "You **must** update your password." |
| **Deduction** | logical conclusion | "The logs **must** show the attacker's IP." |

**Context makes it clear which meaning:**
- "You **must** be the new engineer." (deduction — I'm guessing based on evidence)
- "You **must** sign in at reception." (obligation — it's a rule)

---

### DIALOGUE 27.1 — Incident Investigation

*Security team investigating an intrusion*

**Ana:** OK. The logs show unauthorized access at 3:47am. What do we know?
**Carlos:** The attacker used a valid admin credential. They **must have** obtained it somehow.
**Ana:** Could it be a phishing attack?
**Carlos:** It **might be**. We had a phishing simulation last month. But it **could also be** credential stuffing — the password was quite simple.
**Ana:** The access came from an IP in Eastern Europe. It **can't be** one of our staff — everyone was offline at that time.
**Carlos:** Right. And they accessed only the financial database — not HR, not operations. The attack **must be** targeted. This **can't be** a random attack.
**Ana:** I agree. The pattern **must indicate** a specific interest in our financial data.
**Carlos:** The entry point was the admin portal. The attacker **must have known** the URL — it's not publicly listed.
**Ana:** So they **might have** inside information, or they **could have** done OSINT on our company.
**Carlos:** Either way, this **can't be** an amateur. We're dealing with a sophisticated threat actor.

---

## LESSON 27.2 — DEDUCTION IN TROUBLESHOOTING

### Technical Deduction Language

| Evidence | Deduction |
|----------|-----------|
| "The CPU is at 98%." | "There **must be** a runaway process." |
| "The latency jumped 10x." | "There **must be** congestion on the network." |
| "The authentication failed 100 times in 5 minutes." | "This **can't be** a human user — it **must be** an automated tool." |
| "The error log is empty." | "The application **might not be** writing logs correctly." |
| "The service started working after the reboot." | "The problem **could have been** a memory leak." |

### DIALOGUE 27.2 — Root Cause Analysis Discussion

**Carlos:** OK, let's figure out what happened. The application crashed at midnight.
**Luis:** The error message says "Out of memory." The application **must have** run out of RAM.
**Carlos:** That's possible. But it **might be** a memory leak rather than a sizing issue. Has this happened before?
**Luis:** Not recently. So it **can't be** a configuration problem that was always there.
**Carlos:** You're right. It **must be** something that changed. Was there a deployment yesterday?
**Luis:** Yes — we deployed a new feature at 5pm.
**Carlos:** That **must be** the cause then. The new code **might have** introduced a memory leak.
**Luis:** Should we roll back?
**Carlos:** We **could** roll back, but we **should** first confirm the theory. Can you run a memory profiler?
**Luis:** Sure. Give me 10 minutes... Yes — there it is. The new module **must be** retaining objects in memory. Classic memory leak.
**Carlos:** So the root cause **can't be** anything else at this point. Let's patch it.

---

## LESSON 27.3 — CERTAINTY IN WRITTEN REPORTS

### Writing Conclusions with Appropriate Certainty

**Certain conclusion:**
"The evidence strongly suggests that this **must be** a targeted attack. The attacker **must have** had prior knowledge of the system architecture."

**Uncertain/hedged conclusion:**
"While the IP address **might indicate** an external threat actor, we **cannot rule out** the possibility of compromised credentials."

**Eliminating possibilities:**
"Based on the timestamps, the attack **cannot have originated** from our internal network, as all staff systems were offline."

### Report Language: Levels of Certainty

| Certainty level | Language |
|----------------|----------|
| Certain | "The evidence confirms that..." / "must be" |
| Very likely | "The evidence strongly suggests..." / "almost certainly" |
| Possible | "It is possible that..." / "might be" / "could be" |
| Unlikely | "It seems unlikely that..." / "might not be" |
| Ruled out | "The evidence rules out..." / "cannot be" |

---

## LESSON 27.4 — MODULE QUIZ (25 QUESTIONS / 100 POINTS)

**PART 1: Modal Deduction — Choose (25 pts)**

Choose the correct modal:
1. "There are 500 failed login attempts. This _____ be a brute force attack." (certain)
   → **must**

2. "The disk is 99% full. Performance _____ be affected." (likely)
   → **must / should**

3. "The IP address is from Antarctica. That _____ be a real user." (impossible)
   → **can't**

4. "The error _____ be caused by a configuration issue or a software bug." (two possibilities)
   → **could**

5. "She works on Saturdays. She _____ be very dedicated." (positive deduction)
   → **must**

**PART 2: Deduction vs. Obligation (20 pts)**

Identify: is MUST obligation or deduction?
6. "You must log all changes in the ITSM system." → **Obligation**
7. "He must be tired — he's been on call for 24 hours." → **Deduction**
8. "All staff must complete security training." → **Obligation**
9. "The server must be the bottleneck — everything else is fine." → **Deduction**
10. "This can't be a coincidence." → **Deduction** (can't = negative certainty)

**PART 3: Troubleshooting Deductions (30 pts)**

Write a deduction for each situation:
11. CPU is at 100% and there was a new deployment 2 hours ago.
    → Model: **"The new deployment must have introduced a performance issue."**

12. The firewall is blocking a port that should be open.
    → Model: **"Someone must have changed the firewall policy."**

13. The same IP address appears in 5 different attack logs.
    → Model: **"This can't be a coincidence — this must be a coordinated attack."**

14. The system was down but came back automatically after 10 minutes.
    → Model: **"There might have been a temporary resource shortage, or it could be a watchdog timer restart."**

15. Authentication logs show logins from two countries simultaneously.
    → Model: **"The credentials must have been stolen — one person can't be in two places at once."**

**PART 4: Writing (25 pts — instructor graded)**
Write a 100-word incident analysis paragraph using modal deduction language. Scenario: An unusual spike in network traffic occurred at 2am on a Sunday, originating from 5 internal workstations that should have been offline. Write your analysis of what could/might/must have happened.

Use: must be / can't be / might be / could be — at least one each.

---

**MODULE 27 COMPLETION** — Next: Module 28 — Tech Talks (Presentations and Explanation)
