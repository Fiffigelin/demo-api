<?php

namespace App\Service;

use App\Dto\CreateTaskRequest;
use App\Dto\UpdateTaskRequest;
use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;

class TaskService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function create(CreateTaskRequest $dto): Task
    {
        $task = $this->mapCreateDtoToEntity($dto);

        $this->em->persist($task);
        $this->em->flush();

        return $task;
    }

    public function put(Task $task, UpdateTaskRequest $dto): Task
    {
      $task->setName($dto->name);
      $task->setDescription($dto->description);
      $task->setIsDone($dto->isDone);

      return $task;
    }

    public function patch(Task $task, UpdateTaskRequest $dto): Task
    {
      if($dto->name !== null) {
        $task->setName($dto->name);
      }

      if($dto->description !== null) {
        $task->setDescription($dto->description);
      }

      if($dto->isDone !== null) {
        $task->setIsDone($dto->isDone);
      }

      return $task;
    }

    public function delete(Task $task): void
    {
      $this->em->remove($task);
      $this->em->flush();
    }

    private function mapCreateDtoToEntity(CreateTaskRequest $dto): Task
    {
      $task = new Task();
      
      $task->setName($dto->name);
      $task->setDescription($dto->description);
      $task->setIsDone($dto->isDone);
      $task->setCreatedAt(new \DateTimeImmutable());

      return $task;
    }
}