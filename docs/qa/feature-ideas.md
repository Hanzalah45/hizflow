# New feature ideas for home-service teams (15 Dec 2026)
Asked: ChatGPT and Gemini (Browser 1), reviewed by the developer. Checked against what HizFlow already has in code. Nothing here is proven "nobody has it": only that these competitors were not shown to do it. Validate with real customers before advertising any of it as unique.

| Rank | Idea | Why | Effort | Exists already? | Agreed by |
|---|---|---|---|---|---|
| 1 | Emergency fast lane: urgent words (burst pipe, lockout, no heat, pain) shorten the deadline, go to the on-duty person and alert them; if still unanswered, hand to the next person | Emergencies are lost in minutes; ties the core clock to the real job | M | Partly. HizFlow scores these words and escalates a missed deadline, but does not change deadline or owner by urgency. Jobber has urgent call escalation | Gemini, ChatGPT (as "recovery engine"), developer |
| 2 | Area rules: reply deadline and owner by postcode or city zone | Trades and letting agents work by patch | S | Partly. Routing by country exists, not by postcode. Pipedrive and Close have territory routing | Gemini, developer |
| 3 | Lead-capture monitor: warn when a form, channel or inbox stops delivering enquiries | A broken form silently loses leads; makes the missed-lead report trustworthy | M | Partly. Source health exists; not an end-to-end test | ChatGPT, developer |
| 4 | Honest outcome tracking: auto-replied, human-contacted, customer replied, booked | Stops a robot reply counting as a human reply | M | Partly. Reply audit exists | ChatGPT, developer |
| 5 | Morning overdue digest: overdue and near-deadline enquiries per person | Daily nudge without opening the app | S | Partly. A morning next-step email and a Monday report exist; not an overdue list | Gemini, developer |
| 6 | Letting agents: tenant, landlord and contractor under one enquiry | Real agent workflow | L | Not found in the CRMs checked | Gemini |

Dropped: shift-aware deadline pausing (already built: business hours and closed days), photo or video AI quote triage (needs AI claims we cannot back, large), competitor-shopper detector (speculative), native app, dialer (not for a solo build now).
