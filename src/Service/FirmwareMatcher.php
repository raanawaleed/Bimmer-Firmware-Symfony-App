<?php

namespace App\Service;

use App\Repository\SoftwareVersionRepository;

class FirmwareMatcher
{
    public function __construct(private SoftwareVersionRepository $repo) {}

    public function match(string $version, string $hwVersion): array
    {
        // SAME LOGIC FROM YOUR CONTROLLER

        $patternST = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternGD = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';

        $patternLCI_CIC = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_NBT = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_EVO = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

        $stBool = false;
        $gdBool = false;
        $isLCI = false;
        $lciHwType = '';

        if (preg_match($patternST, $hwVersion)) $stBool = true;
        if (preg_match($patternGD, $hwVersion)) $gdBool = true;

        if (preg_match($patternLCI_CIC, $hwVersion)) {
            $isLCI = true;
            $lciHwType = 'CIC';
            $stBool = true;
        } elseif (preg_match($patternLCI_NBT, $hwVersion)) {
            $isLCI = true;
            $lciHwType = 'NBT';
            $gdBool = true;
        } elseif (preg_match($patternLCI_EVO, $hwVersion)) {
            $isLCI = true;
            $lciHwType = 'EVO';
            $gdBool = true;
        }

        $version = ltrim($version, 'vV');

        $rows = $this->repo->findAll();

        foreach ($rows as $row) {
            if (strcasecmp($row->getSystemVersionAlt(), $version) === 0) {

                $isLCIEntry = str_starts_with($row->getName(), 'LCI');

                if ($isLCI !== $isLCIEntry) continue;

                if ($isLCI && stripos($row->getName(), $lciHwType) === false) continue;

                if ($row->isLatest()) {
                    return ['msg' => 'Your system is upto date!'];
                }

                return [
                    'msg' => 'The latest version is available',
                    'link' => $row->getLink(),
                    'st' => $stBool ? $row->getSt() : '',
                    'gd' => $gdBool ? $row->getGd() : ''
                ];
            }
        }

        return ['error' => 'Software not found'];
    }
}
