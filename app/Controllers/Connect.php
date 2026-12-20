<?php

namespace App\Controllers;

use App\Models\KeysModel;

class Connect extends BaseController
{
    protected $model, $game, $uKey, $sDev, $maintenance, $staticWords;

    public function __construct()
    {
        $this->initializeDatabase();
        $this->model = new KeysModel();
        $this->checkMaintenanceStatus();
        $this->staticWords = "Vm8Lk7Uj2JmsjCPVPVjrLa7zgfx3uz9E";
    }

    protected function initializeDatabase()
    {
        include('conn.php');
        $this->db = $conn; // Store the connection for reuse
    }

    protected function checkMaintenanceStatus()
    {
        $db = \Config\Database::connect();
        $status = $db->table('onoff')->where('id', 1)->select('status')->get()->getRowArray();
        $this->maintenance = ($status && $status['status'] == 'on');
    }

    public function index()
    {
        if ($this->request->getPost()) {
            return $this->index_post();
        }
        
        return $this->showErrorPage();
    }

    protected function showErrorPage()
    {
        // UPDATED: Dark & Neon (Cyberpunk-style) 403 Error Page
        $html = "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>TOPTEN - Error 403 - Forbidden</title>
  <link href='https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap' rel='stylesheet'>
  <style>
    :root {
      --bg: #151521;
      --danger: #ff4d6d;
      --accent: #00e5a0;
      --border: #2b2b40;
      --muted: #a1a5b7;
    }
    body {
      margin: 0;
      padding: 0;
      background-color: var(--bg);
      color: #fff;
      font-family: 'Space Mono', monospace;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      overflow: hidden;
    }
    .cyber-container {
      text-align: center;
      padding: 50px 40px;
      border: 1px solid var(--danger);
      background: rgba(255, 77, 109, 0.05);
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(255, 77, 109, 0.15), inset 0 0 20px rgba(255, 77, 109, 0.05);
      position: relative;
      max-width: 600px;
      width: 90%;
    }
    .cyber-container::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: var(--danger);
        box-shadow: 0 0 15px var(--danger);
        border-radius: 12px 12px 0 0;
    }
    .errorcode {
      font-size: 7em;
      margin: 0;
      color: var(--danger);
      text-shadow: 0 0 15px var(--danger), 4px 4px 0px rgba(0,0,0,0.5);
      font-weight: 700;
      letter-spacing: 5px;
      line-height: 1;
    }
    .errortitle {
      font-size: 1.5em;
      margin: 10px 0 30px 0;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 4px;
      text-shadow: 0 0 10px var(--accent);
    }
    .errortext {
      font-size: 1em;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 1px;
      line-height: 1.6;
    }
    .glitch {
      animation: glitch 1.5s infinite;
    }
    @keyframes glitch {
      0% { transform: translate(0) }
      20% { transform: translate(-2px, 2px) }
      40% { transform: translate(-2px, -2px) }
      60% { transform: translate(2px, 2px) }
      80% { transform: translate(2px, -2px) }
      100% { transform: translate(0) }
    }
    .icon {
      font-size: 40px;
      margin-bottom: 10px;
      color: var(--danger);
    }
  </style>
</head>
<body>
<div class='cyber-container'>
  <div class='icon'>⚠️</div>
  <h1 class='errorcode glitch'>403</h1>
  <div class='errortitle'>ACCESS DENIED</div>
  <div class='errortext'>
    Nikal Lode now!
  </div>
</div>
</body>
</html>";

        return $html;
    }

    public function index_post()
    {
        $isMT = $this->maintenance;
        $game = $this->request->getPost('game');
        $uKey = $this->request->getPost('user_key');
        $sDev = $this->request->getPost('serial');

        $form_rules = [
            'game' => 'required|alpha_dash',
            'user_key' => 'required|min_length[1]|max_length[36]',
            'serial' => 'required|alpha_dash'
        ];

        if (!$this->validate($form_rules)) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => "Bad Parameter"
            ]);
        }

        if ($isMT) {
            $db = \Config\Database::connect();
            $maintenanceData = $db->table('onoff')->where('id', 1)->select('myinput')->get()->getRowArray();
            
            return $this->response->setJSON([
                'status' => true,
                'reason' => $maintenanceData['myinput'] ?? 'Maintenance Mode'
            ]);
        }

        if (!$game || !$uKey || !$sDev) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => 'INVALID PARAMETER'
            ]);
        }

        $time = new \CodeIgniter\I18n\Time;
        $findKey = $this->model->getKeysGame(['user_key' => $uKey, 'game' => $game]);

        if (!$findKey) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => 'USER OR GAME NOT REGISTERED'
            ]);
        }

        if ($findKey->status != 1) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => 'USER BLOCKED'
            ]);
        }

        $id_keys = $findKey->id_keys;
        $duration = $findKey->duration;
        $expired = $findKey->expired_date;
        $max_dev = $findKey->max_devices;
        $devices = $findKey->devices;

        if (!$expired) {
            $setExpired = $time::now()->addHours($duration);
            $this->model->update($id_keys, ['expired_date' => $setExpired]);
            $expired = $setExpired;
        } elseif (!$time::now()->isBefore($expired)) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => 'EXPIRED KEY'
            ]);
        }

        $devicesAdd = $this->checkDevicesAdd($sDev, $devices, $max_dev);
        if ($devicesAdd === false) {
            return $this->response->setJSON([
                'status' => false,
                'reason' => 'MAX DEVICE REACHED'
            ]);
        }

        if (is_array($devicesAdd)) {
            $this->model->update($id_keys, $devicesAdd);
        }

        $featureData = $this->getFeatureData();
        $modData = $this->getModData();
        $textData = $this->getTextData();
        $expiryData = $this->getExpiryData($uKey);

        $real = "$game-$uKey-$sDev-$this->staticWords";
        $expiry = $expired ?: $time::now()->addDays($duration);

        return $this->response->setJSON([
            'status' => true,
            'data' => [
                'real' => $real,
                'token' => md5($real),
                'modname' => $modData['modname'],
                'mod_status' => $textData['_status'],
                'credit' => $textData['_ftext'],
                'ESP' => $featureData['ESP'],
                'Item' => $featureData['Item'],
                'AIM' => $featureData['AIM'],
                'SilentAim' => $featureData['SilentAim'],
                'BulletTrack' => $featureData['BulletTrack'],
                'Floating' => $featureData['Floating'],
                'Memory' => $featureData['Memory'],
                'Setting' => $featureData['Setting'],
                'expired_date' => $expiryData['expired_date'],
                'EXP' => $expiry,
                'exdate' => $expiry,
                'device'=> $max_dev,
                'rng' => $time->getTimestamp()
            ]
        ]);
    }

    protected function checkDevicesAdd($serial, $devices, $max_dev)
    {
        $lsDevice = explode(",", $devices);
        $cDevices = !empty($devices) ? count($lsDevice) : 0;
        $serialOn = in_array($serial, $lsDevice);

        if ($serialOn) {
            return true;
        }

        if ($cDevices < $max_dev) {
            $lsDevice[] = $serial;
            $setDevice = reduce_multiples(implode(",", $lsDevice), ",", true);
            return ['devices' => $setDevice];
        }

        return false;
    }

    protected function getFeatureData()
    {
        $db = \Config\Database::connect();
        return $db->table('Feature')->where('id', 1)->get()->getRowArray();
    }

    protected function getModData()
    {
        $db = \Config\Database::connect();
        return $db->table('modname')->where('id', 1)->select('modname')->get()->getRowArray();
    }

    protected function getTextData()
    {
        $db = \Config\Database::connect();
        return $db->table('_ftext')->where('id', 1)->get()->getRowArray();
    }

    protected function getExpiryData($uKey)
    {
        $db = \Config\Database::connect();
        return $db->table('keys_code')->where('user_key', $uKey)->select('expired_date')->get()->getRowArray();
    }
}