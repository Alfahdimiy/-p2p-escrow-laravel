# 🤝 P2P Asset Exchange Escrow — Secure Laravel Backend

A high-performance PHP/Laravel backend simulating a peer-to-peer (P2P) asset exchange. This platform features a robust, multi-step escrow state machine, automated timeout queue jobs, and strict financial audit logging to ensure trustless, secure transactions between counterparties.

## 🛠️ System Architecture

This backend is designed with strict adherence to ACID database properties to guarantee that financial states are never left in a fragmented or inconsistent status during an escrow lifecycle.

* **State Machine Management:** Escrow transactions flow through strict, predefined database states (e.g., `Pending` ➔ `Funded` ➔ `Locked` ➔ `Released` or `Disputed`). State transitions are locked behind secure database transactions.
* **Automated Background Workers:** Laravel Queue Jobs handle asynchronous tasks like escrow timeouts. If a buyer fails to confirm payment within a designated time window, the queue automatically triggers a cancellation and safely unlocks the seller's assets.
* **Immutable Audit Trails:** Every financial action creates an immutable log entry, creating a strict audit trail for dispute resolution and financial tracking.

## ✨ Key Features

* **Secure Escrow Lifecycle:** Multi-step verification ensuring assets are safely locked before counterparties are instructed to proceed with off-platform payments.
* **Timeout Queue Jobs:** Automated background workers (via Redis/Database queues) that monitor active trades and penalize or cancel abandoned escrows.
* **Strict Database Transactions:** Utilizing Laravel's `DB::transaction()` to ensure that complex multi-table updates either fully commit or completely roll back on failure.
* **Financial Audit Logging:** A robust schema designed to record every state change, transaction hash, and user action for maximum transparency.
* **RESTful API Design:** Clean, documented, and secure API endpoints ready to be consumed by any modern frontend (React, Vue, or Next.js).

## 💻 Tech Stack

* **Framework:** Laravel (PHP 8+)
* **Database:** MySQL / PostgreSQL (Robust relational schema design)
* **Queues & Background Jobs:** Redis / Laravel Horizon (Timeout and notification handling)
* **Testing:** PHPUnit (Feature and Unit testing for financial logic)

## 🚀 Quick Start (Local Development)

Follow these steps to spin up the backend environment and background workers locally.

### 1. Clone the Repository
```bash
git clone [https://github.com/Alfahdimiy/p2p-escrow-laravel.git](https://github.com/Alfahdimiy/p2p-escrow-laravel.git)
cd p2p-escrow-laravel
