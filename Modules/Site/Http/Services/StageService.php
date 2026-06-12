<?php
namespace Modules\Site\Http\Services;

use Modules\Site\Http\Interface\StageInterface;

class StageService
{
    protected $stageRepository;

    public function __construct(StageInterface $stageRepository)
    {
        $this->stageRepository = $stageRepository;
    }

    public function getAllStages()
    {
        return $this->stageRepository->all();
    }

    public function findStageById($id)
    {
        return $this->stageRepository->find($id);
    }

    public function createStage(array $data)
    {
        return $this->stageRepository->create($data);
    }

    public function updateStage($id, array $data)
    {
        return $this->stageRepository->update($id, $data);
    }

    public function deleteStage($id)
    {
        return $this->stageRepository->delete($id);
    }

    public function getActiveStages($limit = 10)
    {
        return $this->stageRepository->getActiveStages();
    }
}
