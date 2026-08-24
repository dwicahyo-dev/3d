# Morphling 3D (Domain-Driven Design) - GitHub Copilot Instructions

This repository uses **Morphling 3D**, a Domain-Driven Design (DDD) framework for Laravel that enforces a 4-layer architecture.

When generating, suggesting, or completing code, adhere strictly to the following rules:

---

## 1. Directory & Layer Organization

All modular code lives inside `modules/{ModuleName}/` following a strict 4-layer structure:

- `Application/`: DTOs (`DTOs/`), Use Cases (`UseCases/`).
- `Domain/`: Entities (`Entities/`), Value Objects (`ValueObjects/`), Enums (`Enums/`), Domain Services (`Services/`), Repository Interfaces (`Repositories/`).
- `Infrastructure/`: Eloquent Models (`Models/`), Repository Implementations (`Repositories/`), Mappers (`Mappers/`), Providers, Migrations, Factories, Seeders.
- `Delivery/`: Controllers (`Controllers/Web`, `Controllers/Api/v1`), Form Requests (`Requests/`), API Resources (`Resources/`), Routes (`Routes/`), Views (`Views/`).

---

## 2. Strict Architectural Rules

1. **Domain Layer Insulation**:
   - Files in `Domain/` must be pure PHP classes.
   - Do **NOT** import `Illuminate\Database\Eloquent\*` or call `DB::table()` inside Domain Entities, Value Objects, or Domain Services.
   - Business logic, validation constraints, and invariants must live in Domain Entities or Value Objects.

2. **Application Layer Rules**:
   - DTOs (`Application/DTOs/`) must be `readonly` classes with a static `fromArray(array $data): self` factory method.
   - Use Cases (`Application/UseCases/`) coordinate data flow using a **Fetch → Act → Persist** sequence.
   - Use Cases interact only with Domain Repository Interfaces, never concrete Eloquent models directly.

3. **Delivery Layer Rules**:
   - Controllers map incoming request payloads into DTOs, invoke the appropriate Use Case, and return API Resources or Blade Views.
   - Never put business logic, validation rules, or database queries inside Controllers.

4. **Infrastructure Layer Rules**:
   - Repository implementations in `Infrastructure/Repositories/` implement the interface from `Domain/Repositories/`.
   - Use Mappers (`Infrastructure/Mappers/`) to convert between Eloquent models and Domain entities.

---

## 3. Artisan Command Namespaces

Always use `3d:*` command names when referencing or generating code commands:

- Module creation: `php artisan 3d:new {ModuleName}`
- Application components: `php artisan 3d:make-dto`, `php artisan 3d:make-usecase`
- Domain components: `php artisan 3d:make-entity`, `php artisan 3d:make-vo`, `php artisan 3d:make-enum`, `php artisan 3d:make-interface`, `php artisan 3d:make-service`
- Infrastructure components: `php artisan 3d:make-model`, `php artisan 3d:make-repo`, `php artisan 3d:make-mapper`, `php artisan 3d:make-migration`
- Delivery components: `php artisan 3d:make-controller`, `php artisan 3d:make-request`, `php artisan 3d:make-resource`, `php artisan 3d:make-view`

---

## 4. Coding Conventions

### Data Transfer Object (DTO)
```php
namespace Modules\Order\Application\DTOs;

readonly class OrderDto
{
    public function __construct(
        public string $customerId,
        public array $items,
        public float $totalAmount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customerId: $data['customer_id'],
            items: $data['items'] ?? [],
            totalAmount: (float) ($data['total_amount'] ?? 0),
        );
    }
}
```

### Use Case
```php
namespace Modules\Order\Application\UseCases;

use Modules\Order\Application\DTOs\OrderDto;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;

class CreateOrderUseCase
{
    public function __construct(
        private readonly OrderRepositoryInterface $repository
    ) {}

    public function execute(OrderDto $dto): mixed
    {
        // 1. Fetch / Instantiate Domain Entity
        // 2. Execute Domain logic on entity
        // 3. Save via Repository Interface contract
        return $this->repository->createFromDto($dto);
    }
}
```
