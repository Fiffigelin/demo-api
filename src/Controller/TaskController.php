<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

use App\Entity\Task;
use App\Dto\CreateTaskRequest;
use App\Dto\UpdateTaskRequest;
use App\Repository\TaskRepository;
use App\Service\TaskService;

#[Route('/tasks')]
final class TaskController extends AbstractController
{
 public function __construct(
        private TaskService $taskService,
        private TaskRepository $taskRepository,
        private EntityManagerInterface $em
    ) {}

    #[Route('', methods: ['POST'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/CreateTaskRequest")
    )]
    public function create(
        #[MapRequestPayload] CreateTaskRequest $dto
    ): JsonResponse {
        $task = $this->taskService->create($dto);

        return $this->json($task, 201);
    }

    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->json($this->taskRepository->findAll());
    }

    #[Route('/{id}', methods: ['GET'])]
    public function get(Task $task): JsonResponse
    {
        return $this->json($task);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function put(
        Task $task,
        #[MapRequestPayload] UpdateTaskRequest $dto
    ): JsonResponse {
        $this->taskService->put($task, $dto);
        $this->em->flush();

        return $this->json($task);
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function patch(
        Task $task,
        #[MapRequestPayload] UpdateTaskRequest $dto
    ): JsonResponse {
        $this->taskService->patch($task, $dto);
        $this->em->flush();

        return $this->json($task);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Task $task): JsonResponse
    {
        $this->taskService->delete($task);

        return $this->json(null, 204);
    }
}
