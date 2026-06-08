# MODULE 22: CAUSE AND EFFECT
## B1 Intermediate — Passive Voice & Technical Explanations
**Duration:** 4 lessons × 3.5 hours = 14 hours total
**XP Available:** 200 XP (lessons) + 100 XP (quiz) = 300 XP

---

## MODULE OBJECTIVES

By the end of this module, students will be able to:
- Use Passive Voice in Present Simple, Past Simple, and Present Perfect
- Explain technical processes and incidents using passive voice
- Write incident reports, change requests, and post-mortems in English
- Use "by" and "with" to indicate agent and instrument in passive sentences
- Distinguish when to use active vs. passive in professional writing

**Vocabulary target:** 40 words — process vocabulary, incident terminology
**Grammar target:** Passive Voice (all three tenses), by/with, active vs. passive choice

---

## LESSON 22.1 — PASSIVE VOICE: FORM AND USE

### Why Use Passive Voice in IT?

**When the actor is unknown:**
- "The firewall **was misconfigured**." (we don't know who)

**When the actor is less important than the action:**
- "All passwords **must be changed** every 90 days."

**In formal writing** (reports, documentation):
- "The vulnerability **was discovered** during the Q3 audit."
- "The patch **has been applied** to all affected systems."

**Describing processes and procedures:**
- "Data **is encrypted** before transmission."
- "Logs **are stored** for 90 days."

---

### Passive Voice Forms

| Tense | Active | Passive |
|-------|--------|---------|
| Present Simple | "The team monitors the servers." | "The servers **are monitored** by the team." |
| Past Simple | "An attacker exploited the vulnerability." | "The vulnerability **was exploited** by an attacker." |
| Present Perfect | "We have patched all systems." | "All systems **have been patched**." |
| Future (will) | "We will update the firmware." | "The firmware **will be updated**." |
| Modal | "You must encrypt the data." | "The data **must be encrypted**." |

### Formula

**Passive = BE (in correct tense) + Past Participle**

| Tense | BE form | Past Participle |
|-------|---------|----------------|
| Present Simple | is / are | + monitored |
| Past Simple | was / were | + exploited |
| Present Perfect | has/have been | + patched |
| Future | will be | + updated |
| Modal | must/should/can be | + encrypted |

---

### DIALOGUE 22.1 — Incident Post-Mortem Meeting

**Manager:** Can someone explain what happened during the breach?
**Carlos:** Of course. At 11pm, an alert was triggered by the SIEM. The investigation was immediately started by the incident response team.
**Manager:** When was the vulnerability first discovered?
**Ana:** It was first discovered in April during a routine scan. Unfortunately, the patch hadn't been applied yet because it was scheduled for the maintenance window.
**Manager:** So the patch was available but hadn't been deployed?
**Carlos:** Exactly. The patch was released by the vendor three weeks ago. It had been tested, but the deployment window was scheduled for next week.
**Manager:** What was the impact?
**Ana:** About 2,000 records were accessed. No data was exfiltrated, according to our forensic analysis.
**Manager:** What has been done since the incident?
**Carlos:** The vulnerability has been patched. All affected accounts have been reset. The logs have been preserved for the investigation. And a full security review has been commissioned.
**Manager:** Good. Who will the final report be written by?
**Carlos:** It will be written by me and Ana. It'll be sent to you by Friday.

---

## LESSON 22.2 — BY AND WITH

| Preposition | Use | Example |
|-------------|-----|---------|
| **by** | the agent (who did it) | "The system was hacked **by** a nation-state actor." |
| **with** | the instrument or tool | "The attack was carried out **with** a phishing email." |

**More examples:**
- "The server was restarted **by** the on-call engineer."
- "The data was encrypted **with** AES-256."
- "The vulnerability was discovered **by** our pen test team **with** automated scanning tools."

---

## LESSON 22.3 — ACTIVE VS. PASSIVE CHOICE

### When to use ACTIVE:

- When the actor is important: "The CEO approved the budget."
- In conversation (more natural): "I fixed the problem."
- When you want to emphasize WHO did something.

### When to use PASSIVE:

- When the actor is unknown: "The data was deleted."
- In formal reports: "The incident was investigated..."
- When the action is more important than the actor.
- In technical procedures: "Logs are stored for 90 days."

### EXERCISES 22.3

**Exercise A — Transform to passive:**

1. "The engineer configured the VLAN." → **The VLAN was configured by the engineer.**
2. "The team has completed the migration." → **The migration has been completed (by the team).**
3. "Someone deleted the backup files." → **The backup files were deleted.**
4. "Attackers exploited the zero-day vulnerability." → **The zero-day vulnerability was exploited by attackers.**
5. "We will review all access policies." → **All access policies will be reviewed.**
6. "You must encrypt all sensitive data." → **All sensitive data must be encrypted.**

**Exercise B — Passive for procedures (write 5 passive sentences):**
Describe what happens during a standard change management process using passive voice.

Model: "The change request is submitted. It is reviewed by the change advisory board. The change is approved or rejected. If approved, it is scheduled for a maintenance window. The change is implemented and tested. Finally, it is closed in the ticketing system."

---

## LESSON 22.4 — MODULE QUIZ (25 QUESTIONS / 100 POINTS)

**PART 1: Passive Voice — Form (30 pts)**

Transform to passive:
1. "The team monitors all servers." → **All servers are monitored by the team.**
2. "An attacker accessed 5,000 accounts." → **5,000 accounts were accessed by an attacker.**
3. "We have implemented the security patch." → **The security patch has been implemented.**
4. "They will deploy the update tonight." → **The update will be deployed tonight.**
5. "The auditors discovered three critical findings." → **Three critical findings were discovered by the auditors.**
6. "You must encrypt all data at rest." → **All data at rest must be encrypted.**

**PART 2: BY and WITH (20 pts)**

Fill in by or with:
7. "The server was hacked _____ a sophisticated tool." → **with**
8. "The incident was discovered _____ the monitoring team." → **by**
9. "The patch was applied _____ the system administrators." → **by**
10. "The encryption was implemented _____ TLS 1.3." → **with**

**PART 3: Active or Passive? (25 pts)**

Choose active or passive and explain why:
11. Formal report — "The team investigated the incident." 
    → Better passive: **"The incident was investigated..."** (formal report style)
12. Conversation — "We fixed it."
    → Better active: **"We fixed it."** (natural, conversational)
13. Unknown actor — "Someone deleted the database."
    → Better passive: **"The database was deleted."** (unknown who)
14. Important actor — "The CEO approved the budget."
    → Better active: **"The CEO approved..."** (actor is important)
15. Technical procedure — "Engineers encrypt all data."
    → Better passive: **"All data is encrypted."** (procedure description)

**PART 4: Incident Report Writing (25 pts — instructor graded)**
Write a 150-word incident report for the following scenario. Use passive voice throughout.

Scenario: Last Tuesday at 3pm, an unauthorized user accessed the HR database. 450 employee records were visible. The security team detected the intrusion at 3:47pm. The access was blocked at 4:15pm. The vulnerability was a misconfigured API endpoint. The patch was applied by the development team at 6pm.

Instructions: Use passive voice for all actions. Use "was/were + past participle" and "has/have been + past participle" appropriately.

---

**MODULE 22 COMPLETION** — Next: Module 23 — Reporting and Summarizing (Reported Speech)
