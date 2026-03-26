<?php

namespace App\Controller\Admin;

use App\Entity\SoftwareVersion;
use App\Service\AuditLogger;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

class SoftwareVersionCrudController extends AbstractCrudController
{
    public function __construct(
        private AuditLogger $auditLogger
    ) {}

    public static function getEntityFqcn(): string
    {
        return SoftwareVersion::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Software Version')
            ->setEntityLabelInPlural('Software Versions')
            ->setSearchFields(['name', 'systemVersion', 'systemVersionAlt'])
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Firmware Name')
                ->setHelp('Example: LCI NBT, CIC, EVO'),

            TextField::new('systemVersion', 'System Version')
                ->setHelp('Original system version'),

            TextField::new('systemVersionAlt', 'Version (Used for Matching)')
                ->setHelp('IMPORTANT: Must match user input (e.g. 3.3.5)'),

            TextareaField::new('link', 'Firmware Download Link'),

            TextareaField::new('st', 'ST Package Link')
                ->setRequired(false),

            TextareaField::new('gd', 'GD Package Link')
                ->setRequired(false),

            BooleanField::new('latest', 'Is Latest Version')
                ->setHelp('Mark TRUE if this is the latest firmware'),
        ];
    }

    /**
     * CREATE
     */
    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        parent::persistEntity($entityManager, $entityInstance);

        $this->auditLogger->log(
            'CREATE',
            'SoftwareVersion',
            [
                'name' => $entityInstance->getName(),
                'version' => $entityInstance->getSystemVersionAlt(),
                'link' => $entityInstance->getLink()
            ]
        );
    }

    /**
     * UPDATE
     */
    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        parent::updateEntity($entityManager, $entityInstance);

        $this->auditLogger->log(
            'UPDATE',
            'SoftwareVersion',
            [
                'id' => $entityInstance->getId(),
                'version' => $entityInstance->getSystemVersionAlt()
            ]
        );
    }

    /**
     * DELETE
     */
    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        parent::deleteEntity($entityManager, $entityInstance);

        $this->auditLogger->log(
            'DELETE',
            'SoftwareVersion',
            [
                'id' => $entityInstance->getId()
            ]
        );
    }
    
}
