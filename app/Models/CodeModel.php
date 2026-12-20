<?php

namespace App\Models;

use CodeIgniter\Model;

class CodeModel extends Model
{
    protected $table      = 'referral_code';
    protected $primaryKey = 'id_reff';
    protected $allowedFields = ['code', 'Referral', 'set_saldo', 'level', 'used_by', 'created_by', 'acc_expiration', 'max_devices', 'used_count'];
    protected $useTimestamps = true;

    public function getCode($limit = 10, $order_by = 'DESC')
    {
        $this->limit($limit);
        $this->orderBy($this->primaryKey, $order_by);
        return $this->get()->getResultObject();
    }

    public function useReferral($code, $username)
    {
        $codeData = $this->checkCode($code);
        if ($codeData && $username) {
            // One referral can cover multiple devices (max_devices); count every use.
            $data = ['used_count' => (int) ($codeData->used_count ?? 0) + 1];
            if (empty($codeData->used_by)) {
                $data['used_by'] = $username; // keep the first user for history
            }
            return $this->update($codeData->id_reff, $data);
        }
        return false;
    }
    /*
     * Made by @DARKESPYT
     * checkCode
     * Maded By @Usir_Died_Real
     * @param  mixed $code
     * @param  mixed $dehash default true
     * @return object
     */
    public function checkCode($code, $dehash = true)
    {
        $code = $dehash ? create_password($code, false) : $code;
        return $this->getWhere(['code' => $code])
            ->getRowObject();
    }
}
