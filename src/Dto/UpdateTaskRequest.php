<?php
namespace App\Dto;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UpdateTaskRequest"
)]
class UpdateTaskRequest
{
    #[OA\Property(example: "Updated task")]
    public ?string $name = null;

    #[OA\Property(example: "Updated description")]
    public ?string $description = null;

    #[OA\Property(example: true)]
    public ?bool $isDone = null;
}