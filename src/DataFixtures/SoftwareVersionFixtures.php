<?php

namespace App\DataFixtures;

use App\Entity\SoftwareVersion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SoftwareVersionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/../../softwareversions.json'), true);

        foreach ($data as $item) {
            $sv = new SoftwareVersion();
            $sv->setName($item['name']);
            $sv->setSystemVersion($item['system_version']);
            $sv->setSystemVersionAlt($item['system_version_alt']);
            $sv->setLink($item['link']);
            $sv->setSt($item['st'] ?: null);
            $sv->setGd($item['gd'] ?: null);
            $sv->setLatest($item['latest']);

            $manager->persist($sv);
        }

        $manager->flush();
    }
}
