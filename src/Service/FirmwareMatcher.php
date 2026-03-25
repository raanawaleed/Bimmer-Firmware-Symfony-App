<?php

namespace App\Service;

use App\Repository\SoftwareVersionRepository;

class FirmwareMatcher
{
    public function __construct(
        private SoftwareVersionRepository $repo
    ) {}

    public function match(?string $version, ?string $hwVersion): array
    {
        if (empty($version)) {
            return ['msg' => 'Version is required'];
        }

        if (empty($hwVersion)) {
            return ['msg' => 'HW Version is required'];
        }

        // PATTERNS (EXACT COPY FROM LEGACY)
        $patternST = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternGD = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';

        $patternLCI_CIC = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_NBT = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_EVO = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

        $hwVersionBool = false;
        $stBool = false;
        $gdBool = false;
        $isLCI = false;
        $lciHwType = '';

        if (preg_match($patternST, $hwVersion)) {
            $hwVersionBool = true;
            $stBool = true;
        }

        if (preg_match($patternGD, $hwVersion)) {
            $hwVersionBool = true;
            $gdBool = true;
        }

        if (preg_match($patternLCI_CIC, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'CIC';
            $stBool = true;
        } elseif (preg_match($patternLCI_NBT, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'NBT';
            $gdBool = true;
        } elseif (preg_match($patternLCI_EVO, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'EVO';
            $gdBool = true;
        }

        if (!$hwVersionBool) {
            return [
                'versionExist' => false,
                'msg' => 'There was a problem identifying your software. Contact us for help.',
                'link' => '',
                'st' => '',
                'gd' => ''
            ];
        }

        // CLEAN VERSION
        if (str_starts_with(strtolower($version), 'v')) {
            $version = substr($version, 1);
        }

        $rows = $this->repo->findAll();

        foreach ($rows as $row) {

            if (strcasecmp($row->getSystemVersionAlt(), $version) === 0) {

                $isLCIEntry = str_starts_with($row->getName(), 'LCI');

                if ($isLCI !== $isLCIEntry) continue;

                if ($isLCI && stripos($row->getName(), $lciHwType) === false) continue;

                if ($row->isLatest()) {
                    return [
                        'versionExist' => true,
                        'msg' => 'Your system is upto date!',
                        'link' => '',
                        'st' => '',
                        'gd' => ''
                    ];
                }

                return [
                    'versionExist' => true,
                    'msg' => 'The latest version of software is ' . ($isLCI ? 'v3.4.4' : 'v3.3.7'),
                    'link' => $row->getLink(),
                    'st' => $stBool ? $row->getSt() : '',
                    'gd' => $gdBool ? $row->getGd() : ''
                ];
            }
        }

        return [
            'versionExist' => false,
            'msg' => 'There was a problem identifying your software. Contact us for help.',
            'link' => '',
            'st' => '',
            'gd' => ''
        ];
    }

    public function preview(array $data): array
    {
        $hwType = $this->detectHardwareType($data['hardwareType'] ?? '');

        if (!$hwType) {
            return [
                'valid' => false,
                'message' => 'Invalid hardware type format'
            ];
        }

        if (empty($data['systemVersionAlt'])) {
            return [
                'valid' => false,
                'message' => 'Version is required'
            ];
        }

        return [
            'valid' => true,
            'message' => 'Firmware looks valid and safe',
            'detectedHardware' => $hwType
        ];
    }
}
