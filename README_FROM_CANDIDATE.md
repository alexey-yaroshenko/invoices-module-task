# README from Candidate

Welcome! This document outlines the key architectural decisions, trade-offs, and rationale behind the implementation of this technical task.

---

## 🎯 Main Focus

The primary emphasis of this solution is placed on **Clean Architecture**, **Domain-Driven Design (DDD)**, and **CQRS**. The assignment was treated not merely as a basic CRUD implementation, but as an autonomous `Invoices` module with a well-defined Bounded Context, a protected domain layer, and a scalable foundation.

---

## 🏗 Architecture & Key Decisions

### 1. Domain Model & Invariants (`Modules/Invoices/Domain`)
* **`Invoice` Aggregate**: Acts as the sole entry point for modifying invoice state. Status transitions (e.g., from `DRAFT` to `SENDING`) are strictly encapsulated within Aggregate methods (e.g., `markAsSending()`).
* **Value Objects (`MoneyAmount`, `Quantity`, `InvoiceProductLines`)**:
  * Enforce data validity directly at the domain level.
  * The `InvoiceProductLines` collection encapsulates total price calculation logic (`calculateTotalPrice`) and state hydration.
  * `MoneyAmount` models monetary values and enforces non-trivial business rules (e.g., preventing negative values).
* **Domain Events & Decoupling**: State transitions and notification triggers are structured with asynchronous execution and loose coupling between modules in mind.

### 2. Idempotency & State Transitions
* The `markAsSending()` method verifies the Aggregate's current status before applying state changes.
* Re-triggering dispatch for an invoice that is already sent or currently sending is blocked at the domain rule level (`InvalidInvoiceStatusTransitionException`), preventing duplicate operations and redundant emails to customers.

### 3. Command Query Responsibility Segregation (CQRS)
* The invoice sending workflow (`SendInvoice`) is designed as a **Command/UseCase**: it interacts with the Aggregate via the domain repository, executes transactional mutations, and invokes external ports.
* Data retrieval (`GetInvoice`) is isolated into a separate UseCase/Query scenario, allowing for future read-side optimizations that bypass complex Aggregate reconstruction.

### 4. Cross-Module Communication (Ports & Adapters)
* The `Invoices` module is completely decoupled from external infrastructure services (including email/notification dispatch).
* Interaction occurs via the `InvoiceSenderInterface` port. The concrete implementation (adapter) is injected via the Laravel DI container, allowing seamless transport swaps (SMTP, Queues, 3rd-party SaaS) without altering core business logic.

---

## 🧪 Testing Strategy

The test suite is structured across distinct layers and objectives:

1. **Domain Unit Tests (`Tests/Unit/Invoices/Domain`)**:
   * `InvoiceTest`: Validates Aggregate invariants, status transitions, and domain exceptions when business rules are violated (e.g., attempting to send an invoice with no product lines).
   * `InvoiceProductLinesTest`: Verifies total price calculation accuracy, collection behavior via `DataProvider` sets, and unit price positivity invariants.
2. **Application Unit Tests (`Tests/Unit/Invoices/Application`)**:
   * `SendInvoiceTest`: Isolates UseCase execution using mocks for `InvoiceRepositoryInterface` and `InvoiceSenderInterface`. Ensures transactional persistence and notification side-effects are aborted upon domain errors.
3. **Feature / Integration Tests (`Tests/Feature/Invoices/UI/Http`)**:
   * `InvoiceControllerTest`: Covers the HTTP layer, routing integrity, response status codes (`201 Created`), and FormRequest input validation rules (`ValidationException` on invalid payloads).

---

## ⚖️ Trade-offs & Future Improvements (Technical Debt)

To remain within a reasonable development timeframe, certain non-critical mechanisms were deliberately simplified:

1. **Error Handling & Custom HTTP Responses**:
   * A global Exception Handler was not configured to format domain exceptions into a standardized JSON response format (e.g., RFC 7807 / Problem Details). A few edge cases rely on standard `ValidationException` or `InvalidArgumentException` rather than dedicated domain-specific classes.
2. **Persistence & ORM Mapping**:
   * Aggregate reconstruction currently uses a `reconstitute` pattern via state DTOs (`InvoiceState`). In a production setting, mapping between Eloquent models and Domain Entities should be extracted into dedicated Infrastructure Hydrators / Mappers.
3. **Asynchronous Test Assertions**:
   * HTTP-level integration tests prioritize contract validation and status code responses over full end-to-end database persistence verification.

---

I look forward to discussing these choices and architectural details further during the technical interview!