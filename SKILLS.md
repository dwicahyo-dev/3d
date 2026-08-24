# AI Agent Skill: Morphling 3D (Domain-Driven Design)

This document is the master **AI Agent Skill & Architectural Guide** for AI agents (Antigravity, Claude, ChatGPT, Cursor, Copilot, etc.) working on projects built with **Morphling 3D** (`morphling-dev/3d`).

---

## 1. Skill Capabilities & Core Responsibilities

When assigned to build, refactor, debug, or extend a Morphling 3D application, the AI agent must be able to:

1. **Scaffold Modules & Components** using the correct `3d:*` Artisan generators.
2. **Enforce 4-Layer Boundaries** (Delivery → Application → Domain → Infrastructure).
3. **Prevent Layer Violations** (e.g. leaking Eloquent/DB into Domain, placing business rules in Controllers).
4. **Implement Clean Data Flow** (`Request → DTO → UseCase → Domain Entity → Repository Interface → Mapper → Eloquent`).
5. **Write Idiomatic Pest Unit & Feature Tests** tailored for each layer.

---

## 2. Morphling 3D Architecture Overview

Every feature in Morphling 3D is organized into isolated modules under `modules/{ModuleName}/`:

```text
modules/
└── {ModuleName}/
    ├── Application/
    │   ├── DTOs/               # Readonly Data Transfer Objects (fromArray)
    │   └── UseCases/           # Flow orchestrators (Fetch → Act → Persist)
    ├── Domain/
    │   ├── Entities/           # Core business entities with invariants & methods
    │   ├── ValueObjects/       # Immutable domain values (e.g. OrderStatus, Money)
    │   ├── Enums/              # Domain state & status enums
    │   ├── Repositories/       # Repository Interfaces (contracts only — no implementation)
    │   └── Services/           # Multi-entity domain business logic services
    ├── Infrastructure/
    │   ├── Models/             # Laravel Eloquent ORM models (extends BaseModel)
    │   ├── Repositories/       # Eloquent-based Repository implementations
    │   ├── Mappers/            # Domain Entity <-> Eloquent Model converters
    │   ├── Providers/          # Module ServiceProvider (auto-registered)
    │   ├── Migrations/         # Database migration files
    │   ├── Seeders/            # Database seeders
    │   ├── Factories/          # Eloquent model factories (for tests)
    │   └── Events/ Jobs/ Notifications/ External/ Observers/
    └── Delivery/
        ├── Controllers/        # HTTP Handlers: Web/ and Api/v1/
        ├── Requests/           # FormRequest validation classes
        ├── Resources/          # API JSON response transformers
        ├── Routes/             # Route files: api.php and web.php
        └── Views/              # Blade templates (index.blade.php)
```

---

## 3. Data Flow Diagram

```text
[ HTTP Client / Browser ]
           │
           │ Sends HTTP Payload (JSON / Form POST)
           ▼
┌─────────────────────────────────────────────────────────┐
│ 1. DELIVERY LAYER                                       │
│    FormRequest validates and sanitizes payload          │
│    Controller maps validated array → DTO                │
│    Controller calls UseCase::execute($dto)              │
└──────────────────────────┬──────────────────────────────┘
                           │ Passes strongly-typed DTO
                           ▼
┌─────────────────────────────────────────────────────────┐
│ 2. APPLICATION LAYER                                    │
│    UseCase orchestrates Fetch → Act → Persist           │
│    Injects and calls Domain Repository Interface        │
│    Never contains business rules directly               │
└──────────────────────────┬──────────────────────────────┘
                           │ Calls Domain Entity methods
                           ▼
┌─────────────────────────────────────────────────────────┐
│ 3. DOMAIN LAYER                                         │
│    Entity enforces business invariants & state changes  │
│    (Pure PHP — ZERO Laravel/DB/Eloquent dependencies)   │
│    ValueObjects ensure type safety & immutability       │
└──────────────────────────┬──────────────────────────────┘
                           │ Implements Repository Interface
                           ▼
┌─────────────────────────────────────────────────────────┐
│ 4. INFRASTRUCTURE LAYER                                 │
│    EloquentRepository fetches DB records via Eloquent   │
│    Mapper::toDomain() converts Model → Entity           │
│    Mapper::toPersistence() converts Entity → array      │
│    Saves to Database                                    │
└─────────────────────────────────────────────────────────┘
```

---

## 4. Complete CLI Command Reference

Always use the official `3d:*` Artisan commands to scaffold components. **Never create files manually from scratch.**

| Goal | Command | Example |
| :--- | :--- | :--- |
| **New Module (full 4-layer scaffold)** | `php artisan 3d:new {ModuleName}` | `php artisan 3d:new Order` |
| **List Modules** | `php artisan 3d:list` | `php artisan 3d:list` |
| **Discover Modules** | `php artisan 3d:discover` | `php artisan 3d:discover` |
| **Delete Module** | `php artisan 3d:delete {ModuleName}` | `php artisan 3d:delete Order` |
| **Make DTO** | `php artisan 3d:make-dto {Name} {Module}` | `php artisan 3d:make-dto OrderDto Order` |
| **Make Use Case** | `php artisan 3d:make-usecase {Name} {Module}` | `php artisan 3d:make-usecase GetOrderListUseCase Order` |
| **Make Entity** | `php artisan 3d:make-entity {Name} {Module}` | `php artisan 3d:make-entity OrderEntity Order` |
| **Make Value Object** | `php artisan 3d:make-vo {Name} {Module}` | `php artisan 3d:make-vo OrderStatus Order` |
| **Make Enum** | `php artisan 3d:make-enum {Name} {Module}` | `php artisan 3d:make-enum OrderStatusEnum Order` |
| **Make Repository Interface** | `php artisan 3d:make-interface {Name} {Module}` | `php artisan 3d:make-interface OrderRepositoryInterface Order` |
| **Make Domain Service** | `php artisan 3d:make-service {Name} {Module}` | `php artisan 3d:make-service OrderDomainService Order` |
| **Make Eloquent Model** | `php artisan 3d:make-model {Name} {Module}` | `php artisan 3d:make-model OrderModel Order` |
| **Make Repository Impl.** | `php artisan 3d:make-repo {Name} {Module}` | `php artisan 3d:make-repo EloquentOrderRepository Order` |
| **Make Mapper** | `php artisan 3d:make-mapper {Name} {Module}` | `php artisan 3d:make-mapper OrderMapper Order` |
| **Make Migration** | `php artisan 3d:make-migration {Name} {Module}` | `php artisan 3d:make-migration create_orders_table Order` |
| **Make Factory** | `php artisan 3d:make-factory {Name} {Module}` | `php artisan 3d:make-factory OrderFactory Order` |
| **Make Seeder** | `php artisan 3d:make-seeder {Name} {Module}` | `php artisan 3d:make-seeder OrderSeeder Order` |
| **Make Provider** | `php artisan 3d:make-provider {Module}` | `php artisan 3d:make-provider Order` |
| **Make Controller (Web)** | `php artisan 3d:make-controller {Name} {Module}` | `php artisan 3d:make-controller Web/OrderController Order` |
| **Make Controller (API)** | `php artisan 3d:make-controller {Name} {Module} --ver=v1` | `php artisan 3d:make-controller Api/v1/OrderController Order --ver=v1` |
| **Make Form Request** | `php artisan 3d:make-request {Name} {Module}` | `php artisan 3d:make-request CreateOrderRequest Order` |
| **Make API Resource** | `php artisan 3d:make-resource {Name} {Module}` | `php artisan 3d:make-resource OrderResource Order` |
| **Make Route file** | `php artisan 3d:make-route {Name} {Module}` | `php artisan 3d:make-route api Order --ver=v1` |
| **Make Blade View** | `php artisan 3d:make-view {Name} {Module}` | `php artisan 3d:make-view index Order` |

---

## 5. Layer-by-Layer Code Patterns & Examples

These examples are based on the actual Morphling 3D stub templates used by the generators.

---

### Layer 1 — Domain Layer (Core Business Logic)

The Domain layer must be **pure PHP only**. No `use Illuminate\...` imports in Entities, Value Objects, or Enums.

#### 5.1 Domain Entity

```php
// Generated by: php artisan 3d:make-entity OrderEntity Order
// File: modules/Order/Domain/Entities/OrderEntity.php

namespace Modules\Order\Domain\Entities;

class OrderEntity
{
    public function __construct(
        public int|string|null $id = null,
        public ?string $name = null,
        public ?string $status = null,
        public ?\DateTimeInterface $createdAt = null,
        public ?\DateTimeInterface $updatedAt = null
    ) {}

    public function getId(): int|string|null
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setName(?string $name): void
    {
        if (is_null($name) || trim($name) === '') {
            throw new \InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function markAsActive(): void
    {
        $this->status = 'active';
    }

    public function markAsPending(): void
    {
        $this->status = 'pending';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'status'     => $this->status,
            'created_at' => $this->createdAt?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
        ];
    }
}
```

#### 5.2 Value Object

```php
// Generated by: php artisan 3d:make-vo OrderStatus Order
// File: modules/Order/Domain/ValueObjects/OrderStatus.php

namespace Modules\Order\Domain\ValueObjects;

use InvalidArgumentException;

readonly class OrderStatus
{
    public string $value;

    private const ALLOWED_VALUES = ['active', 'inactive', 'pending', 'archived'];

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    private function validate(string $value): void
    {
        if (empty($value)) {
            throw new InvalidArgumentException('Status cannot be empty.');
        }
        if (!in_array($value, self::ALLOWED_VALUES, true)) {
            throw new InvalidArgumentException(
                sprintf('Invalid status value "%s". Allowed values: %s.', $value, implode(', ', self::ALLOWED_VALUES))
            );
        }
    }

    public function equals(OrderStatus $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
```

#### 5.3 Domain Enum

```php
// Generated by: php artisan 3d:make-enum OrderStatusEnum Order
// File: modules/Order/Domain/Enums/OrderStatusEnum.php

namespace Modules\Order\Domain\Enums;

enum OrderStatusEnum: string
{
    case PENDING  = 'pending';
    case ACTIVE   = 'active';
    case INACTIVE = 'inactive';
    case DELETED  = 'deleted';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::PENDING  => 'Waiting for Process',
            self::ACTIVE   => 'Currently Active',
            self::INACTIVE => 'Non-Active',
            self::DELETED  => 'Archived/Deleted',
        };
    }
}
```

#### 5.4 Repository Interface (Domain Contract)

```php
// Generated by: php artisan 3d:make-interface OrderRepositoryInterface Order
// File: modules/Order/Domain/Repositories/OrderRepositoryInterface.php

namespace Modules\Order\Domain\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Order\Domain\Entities\OrderEntity;

interface OrderRepositoryInterface
{
    public function findById(int|string $id): ?OrderEntity;
    public function all(): array;
    public function allAsCollection(): Collection;
    public function list(
        ?string $status = null,
        ?int $limit = null,
        ?string $search = null,
        array $columns = ['*'],
        ?string $orderBy = null,
        string $direction = 'asc'
    ): Collection;
    public function findBy(array $conditions): Collection;
    public function findOneBy(array $conditions): ?OrderEntity;
    public function paginate(int $perPage = 15, array $conditions = []): LengthAwarePaginator;
    public function save(OrderEntity $entity): bool;
    public function update(int|string $id, array $data): bool;
    public function delete(int|string $id): bool;
    public function forceDelete(int|string $id): bool;
    public function restore(int|string $id): bool;
    public function exists(array $conditions): bool;
    public function count(array $conditions = []): int;
}
```

---

### Layer 2 — Application Layer (Orchestration)

#### 5.5 Data Transfer Object (DTO)

```php
// Generated by: php artisan 3d:make-dto OrderDto Order
// File: modules/Order/Application/DTOs/OrderDto.php

namespace Modules\Order\Application\DTOs;

readonly class OrderDto
{
    public function __construct(
        public ?string $status = null,
        public int $limit = 10,
        public ?string $search = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['status'] ?? null,
            isset($data['limit']) ? (int) $data['limit'] : 10,
            $data['search'] ?? null
        );
    }
}
```

#### 5.6 Use Case

```php
// Generated by: php artisan 3d:make-usecase GetOrderListUseCase Order
// File: modules/Order/Application/UseCases/GetOrderListUseCase.php

namespace Modules\Order\Application\UseCases;

use Modules\Shared\Application\UseCases\BaseUseCase;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;

class GetOrderListUseCase extends BaseUseCase
{
    public function __construct(
        protected OrderRepositoryInterface $repository
    ) {
        // Dependency injected via interface for decoupling
    }

    public function execute(mixed $dto = null): array
    {
        // UseCase: Fetch → Return
        // Business rules (e.g. filtering by status) are expressed via DTO, applied via repo
        $orders = $this->repository->list(
            status: $dto->status,
            limit:  $dto->limit,
            search: $dto->search
        );

        return [
            'is_success' => true,
            'message'    => 'Data retrieved successfully',
            'data'       => $orders,
        ];
    }
}
```

---

### Layer 3 — Infrastructure Layer (Persistence & Adapters)

#### 5.7 Eloquent Model

```php
// Generated by: php artisan 3d:make-model OrderModel Order
// File: modules/Order/Infrastructure/Models/OrderModel.php

namespace Modules\Order\Infrastructure\Models;

use Modules\Shared\Infrastructure\Models\BaseModel;
use Modules\Order\Infrastructure\Database\Factories\OrderFactory;

class OrderModel extends BaseModel
{
    protected $table = 'orders';

    protected static function newFactory()
    {
        return OrderFactory::new();
    }

    protected $fillable = [
        'name',
        'status',
    ];

    protected $casts = [
        // 'is_active' => 'boolean',
    ];
}
```

#### 5.8 Mapper

```php
// Generated by: php artisan 3d:make-mapper OrderMapper Order
// File: modules/Order/Infrastructure/Mappers/OrderMapper.php

namespace Modules\Order\Infrastructure\Mappers;

use Modules\Order\Domain\Entities\OrderEntity;

class OrderMapper
{
    /**
     * Convert an Eloquent Model (or raw object) → Domain Entity.
     */
    public static function toDomain(object $raw): OrderEntity
    {
        return new OrderEntity(
            $raw->id ?? null,
            $raw->name ?? null,
            $raw->status ?? null,
            isset($raw->created_at) ? new \DateTime($raw->created_at) : null,
            isset($raw->updated_at) ? new \DateTime($raw->updated_at) : null
        );
    }

    /**
     * Convert a Domain Entity → array for Eloquent persistence.
     */
    public static function toPersistence(OrderEntity $entity): array
    {
        return [
            'id'         => $entity->getId(),
            'name'       => $entity->getName(),
            'status'     => $entity->getStatus(),
            'created_at' => $entity->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $entity->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }
}
```

#### 5.9 Eloquent Repository Implementation

```php
// Generated by: php artisan 3d:make-repo EloquentOrderRepository Order
// File: modules/Order/Infrastructure/Repositories/EloquentOrderRepository.php

namespace Modules\Order\Infrastructure\Repositories;

use Illuminate\Support\Collection;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\Entities\OrderEntity;
use Modules\Order\Infrastructure\Models\OrderModel;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function __construct(protected OrderModel $model) {}

    protected function query()
    {
        return $this->model->newQuery();
    }

    public function findById(int|string $id): ?OrderEntity
    {
        $record = $this->query()->find($id);
        return $record ? $record->toDomain() : null;
    }

    public function list(
        ?string $status = null,
        ?int $limit = null,
        ?string $search = null,
        array $columns = ['*'],
        ?string $orderBy = null,
        string $direction = 'asc'
    ): Collection {
        $query = $this->query();

        if ($status !== null) {
            $query->where('status', $status);
        }
        if ($search !== null) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($orderBy !== null) {
            $query->orderBy($orderBy, $direction);
        }
        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get($columns)->map(fn($model) => $model->toDomain());
    }

    public function save(OrderEntity $entity): bool
    {
        $model = new OrderModel($entity->toArray());
        return $model->save();
    }

    public function update(int|string $id, array $data): bool
    {
        $model = $this->query()->find($id);
        return $model ? $model->update($data) : false;
    }

    public function delete(int|string $id): bool
    {
        $model = $this->query()->find($id);
        return $model ? $model->delete() !== false : false;
    }

    // ... all(), allAsCollection(), findBy(), findOneBy(), paginate(), forceDelete(), restore(), exists(), count()
    // All follow the same pattern: query → map(toDomain())
}
```

---

### Layer 4 — Delivery Layer (HTTP I/O)

#### 5.10 Web Controller

```php
// Generated by: php artisan 3d:make-controller Web/OrderController Order
// File: modules/Order/Delivery/Controllers/Web/OrderController.php

namespace Modules\Order\Delivery\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return view('order::index');
    }

    public function store(Request $request)
    {
        // Map $request → DTO → UseCase::execute($dto)
    }

    public function show(Request $request, $id)
    {
        // UseCase::execute($id)
    }

    public function update(Request $request, $id)
    {
        // Map $request → DTO → UseCase::execute($dto)
    }

    public function destroy(Request $request, $id)
    {
        // UseCase::execute($id)
    }
}
```

#### 5.11 API Controller (Full CRUD)

```php
// Generated by: php artisan 3d:make-controller Api/v1/OrderController Order --ver=v1
// File: modules/Order/Delivery/Controllers/Api/v1/OrderController.php

namespace Modules\Order\Delivery\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Modules\Shared\Infrastructure\Constants\HttpStatus;
use Modules\Shared\Infrastructure\Helpers\ApiResponse;
use Modules\Shared\Infrastructure\Transformers\PaginationTransformer;
use Modules\Order\Application\DTOs\CreateOrderDTO;
use Modules\Order\Application\DTOs\GetOrderListDTO;
use Modules\Order\Application\UseCases\CreateOrderUseCase;
use Modules\Order\Application\UseCases\GetOrderListUseCase;
use Modules\Order\Application\UseCases\GetOrderDetailUseCase;
use Modules\Order\Delivery\Requests\V1\CreateOrderRequest;
use Modules\Order\Delivery\Requests\V1\GetOrderListRequest;
use Modules\Order\Delivery\Resources\V1\OrderResource;

class OrderController extends Controller
{
    public function __construct(
        protected GetOrderListUseCase   $listUseCase,
        protected GetOrderDetailUseCase $detailUseCase,
        protected CreateOrderUseCase    $createUseCase,
    ) {}

    public function index(GetOrderListRequest $request): JsonResponse
    {
        $dto    = GetOrderListDTO::fromArray($request->validated());
        $result = $this->listUseCase->execute($dto);

        return ApiResponse::success(
            data:    OrderResource::collection($result['data']->items()),
            message: $result['message'],
            meta:    PaginationTransformer::transform($result['data'])
        );
    }

    public function show(int $id): JsonResponse
    {
        try {
            $result = $this->detailUseCase->execute($id);

            return ApiResponse::success(
                data:    new OrderResource($result['data']),
                message: $result['message']
            );
        } catch (ModelNotFoundException $e) {
            return ApiResponse::error($e->getMessage(), HttpStatus::NOT_FOUND->value);
        }
    }

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $dto    = CreateOrderDTO::fromArray($request->validated());
        $result = $this->createUseCase->execute($dto);

        return ApiResponse::success(
            data:    new OrderResource($result['data']),
            message: $result['message'],
            code:    HttpStatus::CREATED->value
        );
    }
}
```

---

## 6. Implementation Workflow for AI Agents

When asked to implement a new feature in Morphling 3D, follow this exact sequence:

### Step 1: Scaffold the Module
```bash
php artisan 3d:new {ModuleName}
```
This generates all 4 layers with boilerplate files automatically.

### Step 2: Define Domain Entity & Repository Contract
- Customize `Domain/Entities/{Module}Entity.php` — add business-specific properties and domain methods.
- Define contracts in `Domain/Repositories/{Module}RepositoryInterface.php` — add only the methods needed.

### Step 3: Create DTOs & Use Cases
- Add `Application/DTOs/{Name}Dto.php` — typed `readonly` class with `fromArray()` factory.
- Add `Application/UseCases/{Name}UseCase.php` — thin orchestrator, inject `RepositoryInterface`, call domain methods.

### Step 4: Implement Infrastructure
- Customize `Infrastructure/Models/{Module}Model.php` — set `$table`, `$fillable`, `$casts`.
- Implement `Infrastructure/Repositories/Eloquent{Module}Repository.php` — satisfy the Domain interface.
- Implement `Infrastructure/Mappers/{Module}Mapper.php` — `toDomain()` and `toPersistence()` conversions.
- Write `Infrastructure/Migrations/` — define DB schema.

### Step 5: Build Delivery Layer
- Create `Delivery/Requests/` — FormRequest with `rules()` for validation.
- Customize Controller — inject UseCases, call `DtoClass::fromArray($request->validated())`, return `ApiResponse` or view.
- Register routes in `Delivery/Routes/api.php` or `web.php`.

---

## 7. Anti-Patterns & Strict Rules Checklist

| Anti-Pattern ❌ | Correct Pattern ✅ |
| :--- | :--- |
| Writing DB queries in Controllers | Controller → UseCase → Repository Interface |
| Importing Eloquent in Domain Entities | Domain Entities use pure PHP properties only |
| Passing `$request` directly into Use Cases | Convert `$request->validated()` → DTO in Controller |
| Returning Eloquent Models from API Controllers | Return `OrderResource::make($entity)` |
| Placing business logic/branching in Use Cases | Delegate invariants to Domain Entity methods |
| Calling `Order::find()` in a Use Case | Inject `OrderRepositoryInterface`, call `findById()` |
| Creating files manually without generators | Always use `php artisan 3d:make-*` commands |

---

## 8. Testing Strategy for AI Agents

Morphling 3D uses **Pest** for all testing. Tests are separated by layer concerns.

### 8.1 Domain Unit Tests — Test Entity Invariants (No DB)
```php
// tests/Unit/Domain/OrderEntityTest.php

it('marks an order as active', function () {
    $entity = new \Modules\Order\Domain\Entities\OrderEntity(id: 1, status: 'pending');
    $entity->markAsActive();

    expect($entity->isActive())->toBeTrue();
    expect($entity->getStatus())->toBe('active');
});

it('throws when name is empty', function () {
    $entity = new \Modules\Order\Domain\Entities\OrderEntity();
    $entity->setName('');
})->throws(\InvalidArgumentException::class, 'Name cannot be empty.');
```

### 8.2 Application Unit Tests — Mock Repositories
```php
// tests/Unit/Application/GetOrderListUseCaseTest.php
use Modules\Order\Application\UseCases\GetOrderListUseCase;
use Modules\Order\Application\DTOs\OrderDto;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;

it('returns order list from repository', function () {
    $repo = Mockery::mock(OrderRepositoryInterface::class);
    $repo->shouldReceive('list')->once()->andReturn(collect([]));

    $useCase = new GetOrderListUseCase($repo);
    $dto     = OrderDto::fromArray(['status' => 'active', 'limit' => 5]);
    $result  = $useCase->execute($dto);

    expect($result['is_success'])->toBeTrue();
});
```

### 8.3 Feature Endpoint Tests — Full HTTP Pipeline
```php
// tests/Feature/OrderTest.php

it('returns 200 with order list', function () {
    $this->getJson('/api/v1/orders')
         ->assertStatus(200)
         ->assertJsonStructure(['data', 'message']);
});

it('creates an order and returns 201', function () {
    $this->postJson('/api/v1/orders', ['name' => 'Test Order'])
         ->assertStatus(201)
         ->assertJsonPath('data.name', 'Test Order');
});
```

### 8.4 Generator Feature Tests — Verify File Output
```php
// tests/Feature/ComponentMakeTest.php

it('generates a valid DTO file', function () {
    $this->artisan('3d:make-dto', ['name' => 'OrderDto', 'module' => 'Order'])
         ->assertExitCode(0);

    $file = $this->app->basePath('modules/Order/Application/DTOs/OrderDto.php');
    expect($file)->toBeFile();

    $content = file_get_contents($file);
    expect($content)->toContain('readonly class OrderDto');
    expect($content)->toContain('fromArray');
});
```
