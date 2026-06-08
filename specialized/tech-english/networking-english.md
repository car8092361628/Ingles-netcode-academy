# SPECIALIZED MODULE: NETWORKING ENGLISH
## Netcode Academy | Tech English Track | B1-C1

---

## MODULE OVERVIEW

**Target Audience**: Network engineers, CCNA/CCNP candidates, IT infrastructure professionals
**Prerequisites**: B1 level English minimum
**Duration**: 8 weeks (40 hours)
**Certifications Supported**: CCNA, CCNP, CompTIA Network+

---

## UNIT 1: NETWORKING FUNDAMENTALS IN ENGLISH

### 1.1 The OSI Model — Complete English Explanation

**The Seven Layers (English Mnemonic: "Please Do Not Throw Sausages Pizza Away")**:

| Layer | Name | Spanish | Function |
|-------|------|---------|----------|
| 7 | Application | Aplicación | User interface, HTTP, HTTPS, FTP, SMTP |
| 6 | Presentation | Presentación | Data formatting, encryption, compression |
| 5 | Session | Sesión | Session establishment, maintenance, termination |
| 4 | Transport | Transporte | End-to-end communication, TCP/UDP |
| 3 | Network | Red | Logical addressing, routing, IP |
| 2 | Data Link | Enlace de datos | Physical addressing (MAC), switching |
| 1 | Physical | Físico | Bits, cables, signals |

**How to explain OSI in a presentation**:
```
"Let me walk you through the OSI model, which provides 
a conceptual framework for understanding how different 
network protocols interact.

The model is divided into seven distinct layers, each 
with a specific role. At the foundation — layer one, 
the Physical layer — we're dealing with raw bit transmission
over physical media: copper cables, fiber optics, 
wireless signals.

Moving up to layer two, the Data Link layer handles 
node-to-node data transfer and physical addressing 
through MAC addresses. This is where Ethernet operates.

Layer three, the Network layer, is responsible for 
logical addressing and routing — this is where IP 
comes in. Routers operate at this layer.

The Transport layer, layer four, ensures reliable 
end-to-end communication. TCP provides reliable, 
connection-oriented service, while UDP offers 
faster, connectionless transmission.

Layers five through seven — Session, Presentation, 
and Application — handle higher-level functions 
including session management, data formatting, 
and the user-facing protocols like HTTP and SMTP."
```

### 1.2 TCP/IP — Key Terms and Explanations

**Describing the TCP Three-Way Handshake**:
```
"The TCP connection establishment process is known as 
the three-way handshake. Here's how it works:

First, the client sends a SYN packet to the server,
indicating it wants to establish a connection.
This synchronizes the sequence numbers.

Second, the server responds with a SYN-ACK packet,
acknowledging the client's SYN and sending its own.

Finally, the client sends an ACK back to the server,
acknowledging the server's SYN.

At this point, the TCP connection is established 
and bidirectional data transfer can begin."

SYN → SYN-ACK → ACK

In troubleshooting: "Are we seeing a complete three-way handshake,
or is the SYN-ACK not arriving? Let me run a Wireshark capture
to verify the handshake is completing successfully."
```

**TCP vs. UDP — Comparison Explanation**:
```
"Let me compare TCP and UDP in terms of their key characteristics.

TCP — Transmission Control Protocol:
- Connection-oriented: a connection must be established before data transfer
- Reliable: guarantees delivery and order of packets
- Uses acknowledgements, sequence numbers, and retransmission
- Built-in flow control and congestion control
- Higher overhead, but ensures data integrity
- Used for: web traffic (HTTP/HTTPS), email (SMTP), file transfer (FTP)

UDP — User Datagram Protocol:
- Connectionless: no handshake required
- Best-effort delivery: no guarantee of delivery or order
- Lower overhead, faster transmission
- No built-in error recovery
- Suitable when speed is prioritized over reliability
- Used for: streaming media, VoIP, DNS queries, online gaming

The choice between TCP and UDP depends on the application's 
requirements. For example, in a VoIP deployment, we typically
use UDP because a brief packet loss is less disruptive than 
the delay introduced by TCP retransmissions."
```

---

## UNIT 2: ROUTING AND SWITCHING VOCABULARY

### 2.1 Routing Protocols — English Descriptions

**OSPF (Open Shortest Path First)**:
```
DEFINITION: "OSPF is a link-state interior gateway routing protocol 
             that uses Dijkstra's shortest path first algorithm to 
             calculate the optimal path to each destination."

EXPLANATION FOR PRESENTATION:
"OSPF works by having each router maintain a complete map of the 
network topology — what we call the Link State Database or LSDB.
Routers share information about their directly connected links 
through Link State Advertisements, or LSAs.

The key advantage of OSPF is its rapid convergence — when a 
topology change occurs, OSPF propagates the change quickly 
and recalculates routes efficiently.

OSPF divides large networks into areas to improve scalability.
Area 0, known as the backbone area, is mandatory and all 
other areas must connect to it."

KEY TERMS:
- area (área) — logical grouping of OSPF routers
- DR/BDR (Designated Router/Backup) — elected on multi-access networks
- Hello packets — used to discover and maintain neighbor relationships
- SPF algorithm — calculates shortest path
- metric/cost — based on bandwidth (100 Mbps / interface bandwidth)
- convergence — state when all routers have consistent view of topology
- adjacency — OSPF neighbor relationship
- LSA (Link State Advertisement) — topology information
- LSDB (Link State Database) — complete map of the network
```

**BGP (Border Gateway Protocol)**:
```
DEFINITION: "BGP is the routing protocol of the internet, used to 
             exchange routing information between autonomous systems."

EXPLANATION:
"BGP is fundamentally different from OSPF and EIGRP. While those 
are interior gateway protocols — meaning they operate within a 
single organisation's network — BGP is an exterior gateway protocol
designed for routing between different autonomous systems.

An autonomous system, or AS, is a collection of networks under 
a single administrative control, identified by a unique AS number.
Internet service providers and large organisations each have their own AS.

BGP routers exchange routing information through BGP UPDATE messages,
sharing reachability information about networks. BGP's path selection
is based on multiple attributes, including AS-PATH length, local 
preference, and MED values.

The most important thing to understand about BGP is that it's a 
policy-based routing protocol — network administrators can control 
which paths are preferred based on business relationships and policies."

KEY TERMS:
- AS (Autonomous System) — collection of networks with single admin
- AS number — unique identifier for each AS
- eBGP — BGP between different autonomous systems
- iBGP — BGP within the same autonomous system
- BGP peer / neighbor — BGP speaker we exchange routes with
- prefix — network address + prefix length (e.g., 192.168.0.0/24)
- route advertisement — announcing a prefix to BGP peers
- AS-PATH — list of AS numbers a route has traversed
- next-hop — IP address of the next router in the path
- local preference — used to prefer routes within an AS
- MED (Multi-Exit Discriminator) — suggests preferred entry point
- route reflector — reduces iBGP full-mesh requirement
- confederation — divides an AS into sub-AS for scalability
```

### 2.2 VLANs and Switching — English Guide

**Explaining VLANs to a Client**:
```
"A VLAN, or Virtual Local Area Network, allows us to logically 
segment a physical network into multiple separate broadcast domains.

Imagine your company has three departments: HR, Finance, and IT.
Without VLANs, all their traffic would be on the same network
segment — everyone could potentially see each other's traffic,
and a broadcast storm in one department would affect everyone.

With VLANs, we assign each department to a separate VLAN.
VLAN 10 for HR, VLAN 20 for Finance, VLAN 30 for IT.
Now each department is isolated from the others.

For communication between VLANs, we need inter-VLAN routing,
which we can implement with a Layer 3 switch or a router.
This is commonly known as 'router-on-a-stick' when using 
a router with subinterfaces.

The benefits are significant: improved security, better 
performance through reduced broadcast domains, and 
greater administrative flexibility."

KEY VLAN TERMS:
- trunk port — carries multiple VLANs using 802.1Q tagging
- access port — belongs to a single VLAN (end devices)
- native VLAN — untagged VLAN on a trunk (default VLAN 1)
- VLAN tag — 802.1Q header added to frames on trunk links
- STP (Spanning Tree Protocol) — prevents switching loops
- PVST+ (Per-VLAN Spanning Tree) — Cisco version of STP
- MAC address table — maps MAC addresses to ports
- flooding — forwarding to all ports (unknown destination MAC)
- unicast — one-to-one communication
- broadcast — one-to-all communication
- multicast — one-to-many communication
```

---

## UNIT 3: NETWORK SECURITY VOCABULARY

### 3.1 Firewall Technologies

**Types of Firewalls — English Explanation**:
```
"There are several types of firewalls, each with different 
capabilities and appropriate use cases.

Packet filtering firewalls, the earliest type, operate at 
Layer 3 and 4, making decisions based on IP addresses, 
ports, and protocols. They're fast but lack context — 
they can't distinguish between legitimate and malicious 
traffic that uses the same port.

Stateful inspection firewalls, or stateful packet filters, 
maintain a state table that tracks the state of active 
connections. They can determine whether incoming packets 
are part of an established, legitimate connection.
This provides significantly better security than 
simple packet filtering.

Application layer firewalls, also called proxy firewalls 
or next-generation firewalls, inspect traffic at Layer 7.
They can understand application protocols like HTTP,
analyse content, detect malware, and enforce application-specific
policies. Next-generation firewalls typically include 
features like deep packet inspection, intrusion prevention,
application awareness, and SSL inspection."

KEY TERMS:
- ACL (Access Control List) — defines permit/deny rules
- rule base — collection of firewall rules
- stateful inspection — tracking connection state
- deep packet inspection (DPI) — analysing packet payload
- SSL/TLS inspection — decrypting and inspecting encrypted traffic
- application awareness — identifying Layer 7 applications
- threat intelligence feed — real-time threat data
- geo-blocking — blocking traffic from specific countries
- DMZ (Demilitarized Zone) — semi-trusted network zone
- egress filtering — controlling outbound traffic
- ingress filtering — controlling inbound traffic
```

### 3.2 VPN Technologies — English Reference

**Explaining Site-to-Site VPN**:
```
"A site-to-site VPN creates an encrypted tunnel between 
two or more office locations over the internet.

Let me walk you through how it works. At each site, 
we deploy a VPN gateway device — this could be a 
dedicated VPN appliance, a firewall with VPN capability, 
or a router. The gateways authenticate each other using
either pre-shared keys or digital certificates.

Once authenticated, they negotiate encryption parameters
using the IKE protocol — Internet Key Exchange.
This establishes the Security Association, or SA,
which defines the encryption algorithms, hashing 
algorithms, and key lifetime to be used.

The actual data is then transmitted through an 
IPsec tunnel. Each packet is encrypted and 
encapsulated before transmission, and decrypted 
at the remote gateway.

For redundancy, we typically implement two VPN tunnels
per site — primary and backup. If the primary fails,
traffic automatically fails over to the backup."

KEY VPN TERMS:
- IKE (Internet Key Exchange) — key management protocol
- Phase 1 — authentication, establishes management channel
- Phase 2 — establishes data channel (IPsec SA)
- pre-shared key (PSK) — shared secret for authentication
- digital certificate — PKI-based authentication
- encryption (e.g., AES-256) — algorithm for data protection
- hashing (e.g., SHA-256) — integrity verification
- tunnel mode — entire packet encrypted (site-to-site)
- transport mode — only payload encrypted (host-to-host)
- split tunneling — only specific traffic goes through VPN
- full tunneling — all traffic through VPN
- Dead Peer Detection (DPD) — monitors tunnel availability
```

---

## UNIT 4: TROUBLESHOOTING DIALOGUES

### 4.1 Network Troubleshooting Scenarios

**Scenario 1: Network Outage Investigation**
```
CONTEXT: Emergency call — office cannot access internet

NOC: NOC, this is James speaking.
Engineer: James, this is Carlos from the Bogotá office.
          We've completely lost internet connectivity. 
          Everything happened about 20 minutes ago.
NOC: Understood. Let me pull up your site. Can you 
     confirm the physical connections are all showing 
     as up on the router?
Engineer: Yes, all physical interfaces are showing up/up.
NOC: Good. Can you ping the default gateway from 
     your workstation?
Engineer: Ping to 10.1.1.1 is successful, 
          round trip time about 2ms.
NOC: Okay, so you have local connectivity. 
     Can you ping 8.8.8.8?
Engineer: Negative. Request timing out.
NOC: Right. So we're losing connectivity at or beyond 
     the gateway. Let me check the routing table 
     on your edge router. Can you give me access?
Engineer: Yes, one moment... You should be in now.
NOC: Thank you. Running show ip route... 
     I see the issue. The default route is missing.
     It looks like the BGP session dropped.
     I can see the BGP neighbor is in an Idle state.
Engineer: What caused it?
NOC: Looking at the logs... The upstream carrier 
     appears to have reset the session on their end.
     I'm going to bring up the backup circuit 
     while we investigate further. Switching 
     over to secondary ISP now.
Engineer: Connectivity is restored! 
NOC: Confirmed. Now let me contact the carrier 
     about the primary circuit...
```

**Scenario 2: Wireless Network Issue**
```
CONTEXT: Client reporting wifi problems

Support: IT Support, Ana speaking.
User: Hi Ana, I'm having trouble connecting to the wifi.
      I can see the network but it won't let me connect.
Support: Hello! I can help you with that. 
         What error message are you seeing?
User: It says "Authentication failed."
Support: Okay. Is this happening on just your device
         or have you checked with other people?
User: Just mine. My colleague next to me has no problem.
Support: That's helpful. Is your device company-managed
         or a personal device?
User: It's my personal phone. I also use it for work.
Support: I see. Are you using the guest wifi network
         or the corporate wifi?
User: The corporate one — NETCODE-CORP.
Support: Okay, so NETCODE-CORP uses 802.1X authentication
         with your domain credentials. Personal devices
         need to be enrolled in our MDM system first.
         Have you completed the BYOD enrollment?
User: I don't think so. How do I do that?
Support: I'll send you a step-by-step guide right now.
         In the meantime, if you need internet access,
         you can use our guest network: NETCODE-GUEST.
         The password is on the notice board near reception.
User: Perfect! Thank you so much.
Support: You're welcome! Just follow the guide and you'll 
         be set up properly by the end of the day.
```

---

## UNIT 5: NETWORK DOCUMENTATION ENGLISH

### 5.1 Writing Network Documentation

**Change Request Template**:
```
CHANGE REQUEST
Change ID: CHG-2026-[NUMBER]
Requested by: [Name, Title]
Date: [Date]
Priority: [Emergency / High / Medium / Low]

DESCRIPTION OF CHANGE
[Clear description of what change is being made]

BUSINESS JUSTIFICATION
[Why is this change necessary? What problem does it solve?]

TECHNICAL DETAILS
Current Configuration:
[Describe existing state]

Proposed Configuration:
[Describe target state with specific commands/config if applicable]

Systems Affected:
- [List all affected systems]

Estimated Downtime: [Duration or "None expected"]
Maintenance Window: [Date and time]

ROLLBACK PLAN
If the change causes unexpected issues, the rollback procedure is:
1. [Step 1]
2. [Step 2]
3. [Estimated time to rollback: X minutes]

TESTING PLAN
The following tests will confirm successful implementation:
1. [Test 1: how to verify]
2. [Test 2: how to verify]
3. [Test 3: how to verify]

SUCCESS CRITERIA
The change is considered successful when:
- [Criterion 1]
- [Criterion 2]

RISK ASSESSMENT
Risk Level: [Low / Medium / High]
Risk Description: [What could go wrong?]
Mitigation: [How are risks mitigated?]

Approvals Required: [Names/Roles]
```

**Network Topology Description (for documentation)**:
```
NETWORK TOPOLOGY DOCUMENTATION
Site: [Location]
Document Version: 1.0
Last Updated: [Date]

OVERVIEW
The [Site Name] network implements a three-tier hierarchical 
architecture comprising core, distribution, and access layers.
The design provides redundancy at all critical points and 
supports up to [number] users.

CORE LAYER
The core consists of two Cisco Catalyst 9500 switches configured
in a VSS (Virtual Switching System) pair, providing a single 
logical chassis for management and forwarding. Each core switch 
provides uplinks to the distribution layer via 40 Gbps fiber 
connections. Layer 3 routing terminates at this layer.

DISTRIBUTION LAYER
The distribution layer comprises four Cisco Catalyst 9300 
switches, arranged in two pairs. Each pair serves one 
physical wing of the building. Distribution switches provide 
inter-VLAN routing, QoS marking, and security policy enforcement.
Uplinks to core are 10 Gbps.

ACCESS LAYER
Access layer switches (Cisco Catalyst 2960-X series) are deployed 
in each wiring closet. These provide 1 Gbps access to end user 
devices and are configured as purely Layer 2 devices.
PoE capability supports IP phones and wireless access points.

IP ADDRESSING SCHEME
[Table: VLAN name, VLAN ID, Network, Gateway, DHCP scope]

ROUTING
Interior routing uses OSPFv2 within Area 0.
BGP is used for internet connectivity with two upstream providers.
```

---

## EXERCISES — NETWORKING ENGLISH

### Exercise Set 1: Vocabulary (50 questions)

**Match the term with its definition**:
1. Router ___
2. Switch ___
3. Firewall ___
4. Load balancer ___
5. DHCP server ___

a. Distributes incoming traffic across multiple servers
b. Assigns IP addresses automatically to devices
c. Forwards packets between different networks (Layer 3)
d. Connects devices within a network (Layer 2)
e. Controls network access based on security rules

**Answers**: 1-c, 2-d, 3-e, 4-a, 5-b

### Exercise Set 2: Conversation Completion (20 questions)

Fill in the blanks with the correct technical term:
1. "The server is not responding to ___." (ping requests)
2. "Can you check the ___ table to see which port that MAC is on?" (MAC address)
3. "The BGP ___ has gone down." (neighbor/session)
4. "We need to configure a static ___ for that device." (route)
5. "The firewall is blocking traffic on ___ 443." (port)

### Exercise Set 3: Sentence Transformation (30 questions)

Rewrite using technical English vocabulary:
1. "Something is wrong with the connection between the routers."
   → "There appears to be a ___ in the BGP ___."

2. "The system that gives out IP addresses stopped working."
   → "The ___ server has become ___."

3. "We need to stop that type of traffic from entering the network."
   → "We need to ___ that traffic at the ___."

4. "The backup connection should start working when the main one fails."
   → "The ___ link should ___ automatically if the primary fails."

**Answers**:
1. disruption / session/peering/adjacency
2. DHCP / unresponsive/unavailable/down
3. block/filter / firewall/perimeter/edge
4. secondary/backup / failover/kick in/activate
