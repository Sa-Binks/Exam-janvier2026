<?php

namespace App\Entity;

use App\Repository\EmpTrainingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmpTrainingRepository::class)]
class EmpTraining
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $emp_no = null;

    #[ORM\Column(length: 5)]
    private ?string $training_code = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmpNo(): ?int
    {
        return $this->emp_no;
    }

    public function setEmpNo(int $emp_no): static
    {
        $this->emp_no = $emp_no;

        return $this;
    }

    public function getTrainingCode(): ?string
    {
        return $this->training_code;
    }

    public function setTrainingCode(string $training_code): static
    {
        $this->training_code = $training_code;

        return $this;
    }
}
