<?php

namespace App\DataFixtures;

use App\Entity\SoftwareVersion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SoftwareVersionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = json_decode(file_get_contents(__DIR__ . '/../../softwareversions.json'), true);

        foreach ($data as $item) {
            $sv = new SoftwareVersion();
            $sv->setName($item['name']);
            $sv->setSystemVersion($item['system_version']);
            $sv->setSystemVersionAlt($item['system_version_alt']);
            $sv->setLink($item['link']);
            $sv->setSt($item['st'] ?: null);
            $sv->setGd($item['gd'] ?: null);
            $sv->setLatest($item['latest']);

            $sv->setHardwareType($this->detectHardwareType($item));

            $manager->persist($sv);
        }

        $manager->flush();
    }

    private function detectHardwareType(array $item): string
    {
        $name = strtolower($item['name'] ?? '');

        if (str_contains($name, 'evo')) {
            return 'EVO';
        }

        if (str_contains($name, 'cic')) {
            return 'CIC';
        }

        if (str_contains($name, 'nbt')) {
            return 'NBT';
        }

        // fallback (safe default)
        return 'NBT';
    }
}
