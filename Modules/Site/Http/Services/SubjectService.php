<?php
namespace Modules\Site\Http\Services;

use Modules\Site\Http\Interface\SubjectInterface;

class SubjectService
{
    protected $subjectRepository;

    public function __construct(SubjectInterface $subjectRepository)
    {
        $this->subjectRepository = $subjectRepository;
    }

    public function getAllSubjects()
    {
        return $this->subjectRepository->all();
    }

    public function findSubjectById($id)
    {
        return $this->subjectRepository->find($id);
    }

    public function createSubject(array $data)
    {
        return $this->subjectRepository->create($data);
    }

    public function updateSubject($id, array $data)
    {
        return $this->subjectRepository->update($id, $data);
    }

    public function deleteSubject($id)
    {
        return $this->subjectRepository->delete($id);
    }

    public function getActiveSubjects($limit = 10)
    {
        return $this->subjectRepository->getActiveSubjects($limit);
    }
}
