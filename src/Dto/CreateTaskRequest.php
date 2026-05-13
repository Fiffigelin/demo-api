<?php
namespace App\Dto;
use OpenApi\Attributes as OA;

#[OA\Schema(
      schema: "CreateTaskRequest",
    required: ["name"]
)]
class CreateTaskRequest
{
    #[OA\Property(example: "Test task")]
    public string $name;

    #[OA\Property(example: "Description")]
    public ?string $description = null;

    #[OA\Property(example: false)]
    public bool $isDone = false;
}
