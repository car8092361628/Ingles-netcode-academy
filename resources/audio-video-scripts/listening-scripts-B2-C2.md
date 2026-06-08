# LISTENING SCRIPTS: B2-C2 LEVELS
## Netcode Academy — Audio/Video Transcripts for Listening Practice
**Purpose:** Authentic listening materials for B2-C2 classroom use, LMS audio, and AI speech synthesis

---

# B2 SCRIPTS

## Script B2-L-001: Board Presentation — Security Investment Proposal
**Level:** B2 | **Duration:** ~5 minutes | **Format:** Formal presentation monologue

---

*"Good morning, everyone. I appreciate the board's time today. I'm here to make the case for a significant increase in our cybersecurity investment — specifically, for a three-year programme to implement Zero Trust architecture across our infrastructure.*

*Let me start with the business case. Last year, the average cost of a data breach in our industry was $4.45 million. That figure includes direct costs — forensics, notification, legal fees — but also indirect costs: reputational damage, regulatory fines, and the operational disruption of a prolonged incident response. Our current security posture, if I'm being direct with you, would not prevent the majority of the attack patterns we're seeing in the sector.*

*What I'm proposing is not a reactive investment. Zero Trust is a proactive architecture that changes the fundamental assumptions of our security model. Instead of assuming that everything inside our network perimeter is trustworthy, Zero Trust verifies every access request — regardless of where it comes from. The practical result is a dramatic reduction in the blast radius of any successful breach.*

*The investment I'm requesting is $2.8 million over three years. I want to be transparent about what that buys: in year one, we restructure our identity and access management layer. In year two, we implement microsegmentation of our core infrastructure. In year three, we deploy continuous monitoring and behavioural analytics across all endpoints.*

*I'm not asking you to take my word for the return on this investment. I've included in your board pack an independent risk assessment from a third-party firm, which models the expected reduction in breach probability and quantifies the financial benefit over a five-year horizon. Their conclusion is that the expected value of this investment is positive — significantly positive — under all but the most pessimistic scenarios.*

*What I need from you today is approval in principle to proceed with detailed planning, and a commitment to bring the final proposal back to the board for formal sign-off at the August meeting.*

*I welcome your questions."*

---

**Comprehension questions:**
1. What architecture is the CISO proposing?
2. What was the average cost of a data breach mentioned?
3. What are the three phases of the investment plan?
4. What document has the CISO included in the board pack?
5. What specifically does the CISO need from the board today?

**Answer key:**
1. Zero Trust architecture
2. $4.45 million
3. Year 1: identity/access management; Year 2: microsegmentation; Year 3: continuous monitoring/behavioural analytics
4. Independent risk assessment from a third-party firm
5. Approval in principle + commitment to bring final proposal to August board meeting

---

## Script B2-L-002: Post-Incident Review Meeting
**Level:** B2 | **Duration:** ~5 minutes | **Format:** Meeting dialogue (4 speakers)

---

***Ana (CISO):** Right, let's get started. The purpose of today's post-incident review is not to assign blame, but to understand what happened and make sure it doesn't happen again. Carlos, can you walk us through the timeline?*

***Carlos (Incident Lead):** Of course. At 14:23 on the 15th, our SIEM generated an alert for anomalous authentication activity on the finance department's shared service account. The initial alert was rated medium severity by the automated triage system.*

***Ana:** And what happened from there?*

***Carlos:** The alert went into the standard queue and was picked up by Luis at 15:47 — that's 84 minutes after the initial detection. By the time Luis escalated it to Tier 2, the attacker had already moved laterally to two additional systems.*

***Luis (Security Analyst):** I want to add some context here. At the time I picked up the alert, there were 34 other tickets in the queue, and the automated severity rating gave no indication that this was above routine. The runbook for medium-severity authentication alerts doesn't require immediate escalation.*

***Ana:** That's an important point, and I want to make clear — this is a systemic issue, not an individual one. The question is: why did an alert that turned out to be a significant intrusion get rated as medium severity?*

***María (Threat Intelligence):** The reason is that the attacker used valid credentials — credentials from a previous breach that were for sale on a darknet forum. The initial authentication pattern didn't trigger the high-severity rules because there was no brute-force indicator. The account showed a login from an unusual location, but that happens legitimately with our remote workforce.*

***Ana:** So the detection rules weren't tuned for credential-stuffing attacks using previously breached credentials.*

***María:** Correct. And this is becoming the dominant attack vector in our sector. The 2024 Verizon Data Breach Investigations Report shows that over 80% of financially motivated attacks now involve stolen credentials.*

***Carlos:** We've already drafted three immediate recommendations. First, we review all authentication-related detection rules to add velocity checks and geographic anomaly scoring. Second, we cross-reference our user credential database against HaveIBeenPwned and force password resets for any accounts with compromised credentials. Third, we reduce the target response time for medium-severity alerts from 90 minutes to 30 minutes.*

***Ana:** Good. What's the status of the affected systems?*

***Carlos:** Both additional systems have been isolated and are going through forensic analysis. Preliminary findings suggest no data was exfiltrated, but we won't have a definitive answer until the forensics are complete — probably 48 hours.*

***Ana:** OK. I'll need a full written PIR report by end of day Friday. And María — can you brief the Threat Intelligence lead on the credential-stuffing pattern? I want to make sure this is on our threat model for the next quarter.*

***María:** Already in progress.*

***Ana:** Thank you, everyone. Let's move to action owners.*

---

**Comprehension questions:**
1. What was the initial severity rating of the alert, and why is this significant?
2. How long did it take for the alert to be picked up?
3. Why did the attacker's access not trigger a high-severity alert?
4. What percentage of financially motivated attacks now involve stolen credentials?
5. Name TWO of the three immediate recommendations.

---

# C1 SCRIPTS

## Script C1-L-001: Executive Strategy Discussion — AI in Security
**Level:** C1 | **Duration:** ~6 minutes | **Format:** Dialogue (3 speakers)

---

***Ana (CISO):** I want to open this discussion with a provocation. We've spent the last two years investing in AI-based security tooling. We've added behavioural analytics to our SIEM, we've deployed an AI-based email security gateway, and we're piloting machine-learning-driven vulnerability prioritisation. My question to both of you is: are we actually more secure, or are we just generating more data?*

***Luis (Head of Architecture):** That's a fair challenge. My honest assessment is that we're somewhere between the two. The behavioural analytics has genuinely improved our detection fidelity — we're catching things we would have missed with signature-based rules alone. But I'd argue we haven't sufficiently addressed the governance side. We're making more decisions faster, but we haven't asked hard questions about which decisions should remain in human hands.*

***María (Head of Risk):** I'd go further than that. The risk I'm most concerned about isn't what the AI misses — it's what it gets right in ways we don't fully understand. When the behavioural analytics flags an insider threat, and that flag influences an HR investigation, and ultimately someone's employment — that's a consequential decision. And our ability to explain why the model flagged that individual is, frankly, limited.*

***Ana:** That's the explainability problem, and it's not unique to us. But I think your point raises something more fundamental about how we've positioned these tools internally. We've described them to the business as objective, as superior to human judgement. And in doing so, we've created an organisational context where questioning the AI output requires courage that most analysts don't feel they have.*

***Luis:** That's a cultural issue that's going to be very hard to unwind once it's established. And the concerning thing is, the vendors have every incentive to reinforce it. The sales narrative is always about replacing human complexity with machine precision.*

***María:** Which is why I keep coming back to governance. We need a framework that's explicit about which categories of decision the AI informs versus which it makes. That distinction needs to be documented, communicated, and audited. Right now it's implicit — and implicit accountability is no accountability.*

***Ana:** I agree. Let me propose a working group: you two plus the Head of Legal and one board-level non-executive. I want a governance charter drafted within sixty days. The charter should define: categories of AI-assisted vs AI-decided actions; escalation paths for contested AI outputs; quarterly review requirements; and a process for challenging AI decisions without professional risk to the challenger.*

***Luis:** That's achievable. The harder part will be getting the board to formally adopt it. In my experience, boards are comfortable approving AI investment. They're considerably less comfortable being told they're accountable for AI governance.*

***Ana:** Then that's exactly the conversation we need to have. The accountability vacuum at board level isn't a technical problem — it's a leadership problem. And if this organisation has a breach that's traceable to an AI governance failure, we will wish we had this charter in place.*

***María:** Agreed. We'll start with a scoping document by end of next week.*

---

**Comprehension questions:**
1. What is Ana's opening provocation/challenge?
2. What specific risk does María identify beyond "what the AI misses"?
3. What cultural problem does Ana identify in how AI tools have been positioned?
4. What four elements does Ana want the governance charter to include?
5. What obstacle does Luis identify for board adoption of the charter?

---

## Script C1-L-002: Industry Conference Panel — The Future of the CISO Role
**Level:** C1 | **Duration:** ~5 minutes | **Format:** Panel discussion (moderator + 2 panelists)

---

***Moderator:** The CISO role has undergone a remarkable transformation over the past decade — from technical lead to, in many organisations, a board-level executive with direct risk accountability. My first question to both panelists: is this transformation complete, or are we still in the middle of it?*

***Panelist 1 (Elena):** I'd argue we're in the middle of it — and the transformation isn't linear. In the organisations that have done this well, the CISO has genuine influence at the strategic level and reports directly to the CEO or board. But in the majority of organisations, the CISO is still reporting to the CTO or CFO, which creates a structural conflict of interest. You can't simultaneously be the person responsible for securing a system and subordinate to the person responsible for delivering it on schedule.*

***Panelist 2 (David):** I'd add a dimension to that. The transformation isn't just structural — it's also cognitive. The CISO role now requires a fluency in business language, risk language, financial language that wasn't part of the job description fifteen years ago. The CISOs who are struggling in board-level conversations aren't struggling because they lack technical depth. They're struggling because they haven't made the translation from threat landscape to business impact.*

***Moderator:** Elena, you've written extensively about the CISO's accountability dilemma. Can you explain what you mean by that?*

***Elena:** The dilemma, in brief, is this: the CISO is now held accountable for outcomes — breaches, compliance failures, reputational damage — but often lacks the authority to prevent them. Decisions about patching windows, technical debt, investment in legacy system remediation — these are routinely made above the CISO's level, without adequate input from the CISO, and in direct conflict with what the CISO has recommended. When the breach occurs, the CISO is the most visible individual to hold accountable.*

***David:** Which is having a chilling effect on the talent pool. I've spoken to a number of senior security professionals who are actively avoiding the CISO role because the accountability-authority gap is simply not worth the personal exposure. The median tenure of a CISO is now under two years — largely because the role is structured for failure.*

***Moderator:** What structural changes would you recommend?*

***Elena:** Direct reporting line to the board — non-negotiable. Formal authority over decisions that have material security implications, with a documented escalation path when that authority is overruled. And, critically, a mutual accountability framework: if the board overrules the CISO's recommendation and the predicted harm occurs, the accountability should be shared.*

***David:** I'd add investment in what I call 'translation infrastructure' — the analytical and communication support that allows a CISO to present risk in financial terms to a board. Most CISOs are doing this translation manually, in their own time, without dedicated support. That's not a sustainable model.*

***Moderator:** We're almost out of time, but I want to end with a forward-looking question. In five years, will the CISO role look fundamentally different?*

***Elena:** Yes — and I think it will bifurcate. In mature organisations, you'll see something closer to a Chief Risk Officer who owns cyber risk as one dimension of enterprise risk. In less mature organisations, the CISO will still be fighting for a seat at the table.*

***David:** I think the defining variable will be the next major breach. Every major regulatory and governance shift in this space has followed a significant high-profile incident. The next one will likely accelerate the structural changes we're discussing.*

---

# C2 SCRIPTS

## Script C2-L-001: CISO Testimony — Parliamentary/Congressional Hearing
**Level:** C2 | **Duration:** ~6 minutes | **Format:** Formal testimony (monologue with Q&A element)

---

*"Chair, distinguished members of the committee: I am grateful for the opportunity to address you today on what I believe to be among the most consequential governance questions facing our industry.*

*My testimony will address three themes: the current state of enterprise AI security governance; the structural impediments to improvement; and the legislative framework I believe is necessary to address them.*

*On the current state: enterprise deployment of AI in security-critical functions has substantially outpaced the development of governance frameworks to oversee those functions. This is not, I would emphasise, a critique of the technology itself — the analytical capabilities of modern AI-based security systems represent a genuine advance in our ability to detect and respond to sophisticated threats. It is, rather, a critique of the institutional conditions under which these systems are being deployed.*

*The core problem is one of accountability diffusion. When an AI system makes a consequential decision — flagging a network anomaly, escalating an incident, generating a risk score that influences a business decision — the accountability for that decision is distributed across multiple parties: the vendor who built the model, the engineer who configured it, the analyst who acted on its output, and the executive who approved its deployment. In practice, this means no single party bears clear accountability, which creates powerful incentives against rigorous governance.*

*On structural impediments: I would identify three. First, the commercial incentive structure of the security vendor market actively discourages governance investment. Vendors are rewarded for capability claims, not for governance transparency. The organisations best positioned to demand governance accountability — large enterprises with significant procurement leverage — have not, in the main, chosen to exercise that leverage.*

*Second, there is a significant skills gap at board level. The governance of AI risk requires a substantive understanding of how these systems work, where they fail, and what oversight mechanisms are appropriate. That understanding is rare at board level, and the result is that boards tend to defer to technical teams on decisions that have fundamental governance implications.*

*Third, and most structurally significant: the current liability framework does not create sufficient incentive for governance investment. An organisation that deploys an ungoverned AI system and suffers a breach as a result faces regulatory consequences that are, in most jurisdictions, insufficiently calibrated to the governance failure that caused it. The breach is the regulatory event; the governance failure that made the breach inevitable is not.*

*On the legislative framework I would recommend: I would propose three elements. A mandatory AI governance charter requirement for organisations deploying AI in security-critical functions. A board-level accountability standard that makes directors personally liable for governance failures that directly contribute to harm. And a vendor transparency obligation requiring AI security vendors to disclose model documentation, known failure modes, and testing methodologies to their enterprise customers.*

*I recognise that these are not modest proposals. I would invite the committee's scrutiny of each one, and I remain committed to working with this committee and with the relevant regulatory agencies to develop a framework that is both effective and proportionate.*

*Thank you."*

---

**Comprehension tasks:**

1. Identify the three structural impediments the witness describes. (3 pts)
2. What does the witness mean by "accountability diffusion"? (2 pts)
3. What three elements constitute the witness's legislative proposal? (3 pts)
4. The witness says the commercial incentive structure "actively discourages governance investment." Explain this claim. (3 pts)
5. What criticism does the witness make of the current liability framework? (2 pts)
6. Identify TWO examples of hedging language used in the testimony. (2 pts) → **"I would emphasise" / "I believe" / "I would identify" / "I would propose" / "I remain committed"**

---

## Script C2-L-002: Philosophical Discussion — Technology and Organisational Trust
**Level:** C2 | **Duration:** ~5 minutes | **Format:** Academic discussion (2 speakers)

---

***Speaker A:** I want to revisit something you said earlier about trust — specifically, whether trust in AI systems is a category error. The conventional framing is that AI earns trust the same way human systems earn trust: through demonstrated reliability, through transparency, through accountability. But I'm not sure that's right.*

***Speaker B:** Go on.*

***Speaker A:** The problem is that human trust is relational — it's embedded in a context of mutual obligation, vulnerability, and the possibility of betrayal. When I trust a colleague, I'm placing myself in a position of vulnerability in the expectation that they will not exploit it. The possibility of betrayal is what makes trust meaningful. An AI system cannot betray you in any morally significant sense. So what we're calling 'trust in AI' is actually something else — reliability, predictability, perhaps calibration. But not trust.*

***Speaker B:** That's a philosophically interesting distinction, but I'm not sure it's practically useful. Whether we call it trust or calibrated reliability, the operational question is the same: on what basis do we delegate consequential decisions to AI systems? And I'd argue the answer to that question is structurally identical regardless of whether we're talking about a human or a machine — it comes down to transparency, track record, and the existence of meaningful accountability mechanisms.*

***Speaker A:** But here's where the distinction matters practically: if we treat AI reliability as analogous to human trust, we tend to manage it the same way — through relationship, through escalating delegation as the track record builds. And that's dangerous, because it obscures the specific ways in which AI failure modes differ from human failure modes. An experienced analyst has localised failures — they make mistakes on specific cases, for identifiable reasons, and those mistakes tend to be visible in context. An AI system can have catastrophic systematic failures that produce plausible outputs for a very long time before they surface.*

***Speaker B:** That's a real distinction, and I think it argues for something we agree on: AI governance needs to be explicitly designed around the failure modes of AI systems, not borrowed wholesale from frameworks designed for human accountability. The question is whether organisations are actually doing that, or whether they're taking the path of least resistance and treating AI governance as a subset of their existing risk framework.*

***Speaker A:** The evidence, I'm afraid, suggests the latter. Which is why I keep returning to the legislative argument. In the absence of external pressure, the institutional inertia toward governance-by-analogy is overwhelming.*

---

*Total audio/video scripts: A1-B1 file (7 scripts, ~20 min) + B2-C2 file (6 scripts, ~32 min) = 13 scripts, ~52 minutes total listening material*
