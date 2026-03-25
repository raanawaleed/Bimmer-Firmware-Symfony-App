<?php

namespace App\Service;

use App\Entity\AuditLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class AuditLogger
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security
    ) {}

    public function log(string $action, string $entity, array $data): void
    {
        $user = $this->security->getUser();

        $log = new AuditLog();
        $log->setAction($action);
        $log->setEntityName($entity);
        $log->setData($data);
        $log->setUserEmail($user?->getUserIdentifier() ?? 'anonymous');

        $this->em->persist($log);
        $this->em->flush();
    }
}
